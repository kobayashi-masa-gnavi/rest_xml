#!/usr/bin/perl -w

###########################################################
#
#	title	:member_distinction.pl
#	
#	機能	:更新対象店舗の会員判別
#
#
#---------------------------------------------------------
#	Note
#	06-12-04 : Sano New Release
#
###########################################################

use strict;
use utf8;
use Encode qw/decode encode/;
use Digest::MD5 qw(md5_hex);
use Time::Local;

require '/home/www/batch/bin/XML/rest/rs_xml/db.pl';
#require '/home/crossnet08/cron_xml/db.pl';
require '/home/www/batch/bin/XML/rest/rs_xml/log/logger.pl';

# [入出力関連] 出力の自動フラッシュ
# 0 以外が代入されると出力をバッファリングしなくなります。
$| = 1;

my $PNAME = "member_distinction";
my $SHNAME = $ENV{'pname'};
my $XML_DIR = '/home/www/XML/parts/rest/rest/';
my $logger = logger->new($SHNAME);
my $mailer = '/home/www/batch/bin/XML/rest/rs_xml/pl_mail.php';

# 会員種別に応じたシャッフルを行う場合：1
# 会員種別を考慮しないシャッフルを行う場合：1以外
my $CAT_ORDER_RNK = 1;
#######################
&main();
exit();
#######################


#--------------------------------
#
# METHOD_NAME : main
#
# IN	: -
# RETURN: -
# 機能	: 各種メソッドの呼び出し
#
#--------------------------------
sub main{

	eval{
		print STDERR "$PNAME: start\n";

		$logger->info("$PNAME: start\n");
		
		# DB接続
		my $restdb = db::open('restdb');
		
		my $date = &getTime($restdb);
		
		# 標準出力から渡された値を受け取る
		my %shop = &getData();
		
		# 正会員とかを抽出し、それぞれに掲出順序を振る
		%shop = &setOrder($restdb, %shop);
		
		# 更新対象店舗に条件次第で新着のオーダーを振る処理
		%shop = &checkShinchaku($restdb, $date, %shop);

		# 会員毎にオーダーシャッフルする場合に使う
		if($CAT_ORDER_RNK eq 1){
			%shop = &createRandomNumCat($restdb,%shop);
		}
		# 標準出力
		my $n = &outputWord(%shop);
		
		# 更新時間の更新
		&updateWord($restdb, $date, $n);
		
		# DB切断
		$restdb->disconnect;
		
		print STDERR "$PNAME: end (total $n shops)\n";
		$logger->info("$PNAME: end (total $n shops)\n");
	};	
	if($@){
		print STDERR "$@\n";
		$logger->error("$@\n");
		my $command = "php $mailer $SHNAME";
		system($command);
	}
}

#--------------------------------
#
# METHOD_NAME : getTime
#
# PARAM1: DB接続
# RETURN: 時間のハッシュリファレンス
# 機能	: 現在時刻等プログラムで必要な時刻の取得
#
#--------------------------------
sub getTime{

	my ($con) = @_;

	# 時間用変数
	my $date1 = ""; #前回更新日時を取得
	my $date2 = datetime(time());# 現在時刻を取得
	my $date0= datetime(time() - 4 * 3600); # 4時間マイナス

	# 時刻一時的保存用変数
	my $buf_date = "";

	# 前回更新時間を取得(夜間の基幹から書き込むタイミングで変化検出できない可能性があるので2分マイナス。)
	my $st = $con->prepare("select date_format(updatedate - 1/1440, '%Y-%m-%d %T') from common.word where wid = 'SYS017'");
	if ($st->execute) {
		if (my ($m) = $st->fetchrow_array) {
			$date1 = $m if $m;
			
		}
		# prepareの結果を開放
		$st->finish;
	}
	if (!$date1) {
		# 24時間前を代入
		$buf_date = time() - 24 * 3600;
		$date1 = datetime($buf_date);
	}

	######################################
	#$date1 = '2006-10-20 12:00:00';
	######################################

	# ハッシュに詰める
	my $date = {};
	$date->{date0} = $date0;
	$date->{date1} = $date1;
	$date->{date2} = $date2;

	
	print STDERR "$PNAME: date1 $date1\n";
	print STDERR "$PNAME: date2 $date2\n";
	$logger->info("$PNAME: date1 $date1\n");
	$logger->info("$PNAME: date2 $date2\n");

	return $date;

}


#--------------------------------
#
# METHOD_NAME : getData
#
# PARAM1: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 更新対象としてあがったものが
#		  新着の対象かどうかチェック
#
#--------------------------------
sub getData{

	my %shop = ();

	my $n = 0;


	# コマンドラインから引数を受け取る
	my $stdin = $ARGV[0];

	# コマンドラインから渡されたものがあるかチェック
	unless($stdin){

		# 標準出力で渡されたデータを取得する
		while(<>){
		
			chop;
			
			my($id, $state) = split(/\,/,$_);
			
			
			#print STDERR "state : $state\n";
			
			#店舗IDの体系変更 20071126
			#if ($id =~ /^[0-9a-z][0-9]{6}$/ && $state =~ /^[1-2]/) {
			if ($id =~ /^[a-z0-9]{4}[0-9]{3}$/ && $state =~ /^[1-2]/) {

				$shop{$id}->{state} = $state;
				$n++;
			}else{
			
				print STDERR "$PNAME: $id nothing to id\n";
				$logger->info("$PNAME: $id nothing to id\n");
				#exit(0);
			
			}
		
		}
	}else{
		my($id, $state) = split(/\,/,$stdin);
		#店舗IDの体系変更 20071126		
		#if ($id =~ /^[0-9a-z][0-9]{6}$/ && $state =~ /^[1-2]/) {
		if ($id =~ /^[a-z0-9]{4}[0-9]{3}$/ && $state =~ /^[1-2]/) {
			$shop{$id}->{state} = $state;
			$n++;
		}else{
		
			print STDERR "$PNAME: $id nothing to id\n";
			$logger->info("$PNAME: $id nothing to id\n");
			#exit(0);
		
		}
	
	}
	
	print STDERR "$PNAME: getData (total $n shops)\n";
	$logger->info("$PNAME: getData (total $n shops)\n");

	return %shop;

}


#--------------------------------
#
# METHOD_NAME : setOrder
#
# PARAM1: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 更新対象としてあがったものが
#		  新着の対象かどうかチェック
#
#--------------------------------
sub setOrder{

	print STDERR "$PNAME: setOrder START\n";
	$logger->info("$PNAME: setOrder START\n");

	my ($con,%shop) = @_;
	
	# Statement用変数
	my $st = "";
	
	my $n = 0;
	
	# バインドを使用しないversionの準備
	#my $strid = "";
	#my $i = 0;
	#my $array_count = 0;
	#my %target_array = ();
	#foreach my $sid (keys %shop){
	#	$strid = $strid . "'" . $sid . "'" . ",";
	#	$i++;
	#	if($i >= 500){
	#		
	#		chop($strid);
	#		
	#		# 500件ずつ配列に
	#		$target_array{$array_count} = $strid;
	#		
	#		$strid = "";
	#		$i = 0;
	#		$array_count++;
	#		
	#	}
	#}
	
	# 残りを格納
	#chop($strid);
	#$target_array{$array_count} = $strid;
	
	#foreach my $num (keys %target_array){
	#
	#	# 正会員チェック部
	#	$st = $con->prepare(qq{
	#		
	#		select 
	#			sid,
	#			wid
	#		from
	#			common.shop_word
	#		where 
	#			sid in ($target_array{$num})
	#			and (wid = 'CLT001' or wid = 'CLT010' or wid = 'CLT002')
	#			and state = 'A'
	#			
	#	});
	#	
	#	if ($st->execute) {
	#		while (my ($sid, $wid) = $st->fetchrow_array) {
	#		
	#			if($wid eq 'CLT001' or $wid eq 'CLT010'){
	#				$shop{$sid}->{order} = 1000;
	#			}elsif($wid eq 'CLT002'){
	#				$shop{$sid}->{order} = 100;
	#			}
	#			#########################
	#			#print STDERR "$PNAME: $sid $shop{$sid}->{order}\n";
	#			#########################
	#			
	#			$n++;
	#		}
	#		$st->finish;
	#	}
	#	
	#	
	#}
	
	
	# 1件ずつ処理version
	foreach my $sid (keys %shop){
	
		if($sid =~ /^2/){
			$shop{$sid}->{order} = 100;
			next;
		}elsif($sid =~ /^3/){
			$shop{$sid}->{order} = -100;
			next;
		}
	
	
		# あらかじめ正会員以外の200をセット
		$shop{$sid}->{order} = 200;
	
		# 正会員チェック部
		#$st = $con->prepare(qq{
		#	
		#	select 
		#		sid,
		#		wid
		#	from
		#		common.shop_word
		#	where 
		#		sid = ?
		#		and wid in ('CLT001','CLT010','CLT002')
		#		and state = 'A'
		#	
		#});
		
		# 正会員チェック部
		$st = $con->prepare(qq{
			
			select 
				sid
			from
				common.shop_word
			where 
				sid = ?
				and wid = 'CLT001'
				and state = 'A'
			
		});
		
		
		$st->bind_param(1,$sid);
		
		if ($st->execute) {
			while (my ($sid) = $st->fetchrow_array) {
			
				$shop{$sid}->{order} = 300;
			
				# 仕様変更 07.02.18 Sano
				#if($wid eq 'CLT001' or $wid eq 'CLT010'){
				#	$shop{$sid}->{order} = 1000;
				#}elsif($wid eq 'CLT002'){
				#	$shop{$sid}->{order} = 100;
				#}
				#########################
				#print STDERR "$PNAME: $sid $shop{$sid}->{order}\n";
				#########################
				
				$n++;
			}
		$st->finish;
		}
	}
	
	

	print STDERR "$PNAME: CLT001 ($n shops)\n";
	$logger->info("$PNAME: CLT001 ($n shops)\n");

	$n = 0;
	
	# 前回更新日以降に退会した店舗で
	# プレミアム・秘書室掲出中のものは、priority2を0にする
#	$st = $con->prepare(qq{
#		select 
#			id
#		from
#			restaurant.shop_tmp
#		where 
#			id in (
#					select
#						sid
#					from
#						common.shop_word
#					where 
#						wid in ('SVF13101','SVF036','SVF03603')
#						and state = 'A'
#					)
#			and deletedate > (now() - interval 1 day)
#			and deletedate < now()
#	});
#	
#	if ($st->execute) {
#		while (my ($sid) = $st->fetchrow_array) {
#			$shop{$sid}->{order} = 0;
#			$n++;
#			
#			print STDERR "$PNAME: order 0 ($sid)\n";
#		}
#		$st->finish;
#		
#	}
	
	print STDERR "$PNAME: delete shop ($n shops)\n";
	$logger->info("$PNAME: delete shop ($n shops)\n");
	
	return %shop;
}



#--------------------------------
#
# METHOD_NAME : checkShinchaku
#
# PARAM1: DB接続
# PARAM2: 更新した店舗のハッシュリファレンス
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 更新対象としてあがったものが
#		  新着の対象かどうかチェック
#
#--------------------------------
sub checkShinchaku{

	print STDERR "$PNAME: checkShinchaku START\n";
	$logger->info("$PNAME: checkShinchaku START\n");

	my ($con,$date,%shop) = @_;
	
	# Statement用変数
	my $st = "";
	
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	foreach my $sid (keys %shop){
		
		$shop{$sid}->{shinchaku} = '0';
		
		# 新着ワードチェック
		$st = $con->prepare(qq{
			
			select
			    s.id as id,
			    sl.new_mark_limit as new_mark_limit,
			    ifnull(w.state, 'X') as state,
			    ifnull(wt.state, 'X') as new_flag
			   from
			    restaurant.shop s
			    left join (select 
			        sid, 
			        state, 
			        updatedate 
			       from 
			        common.shop_word 
			       where state = 'A' and 
			       sid = ? and 
			       wid = 'SVF154'
			    ) w
			    on s.id = w.sid
			    left join (select 
			        sid,
			        state
			       from
			        common.shop_word
			       where 
			        sid = ? and 
			        wid = 'SVF154' and 
			        state = 'A' 
			    ) wt
			    on s.id = wt.sid
			    left join (select
			        id,
			        new_mark_limit
			       from 
			        restaurant.shop
			       where 
			        id = ? and
			        new_mark_limit >= (now() + interval 21 day) and
			        new_mark_limit <= (now() + interval 365 day)
			    ) sl
                on s.id = sl.id
                where
			    s.id = ?
			
		});
		
		$st->bind_param(1,$sid);
		$st->bind_param(2,$sid);
		$st->bind_param(3,$sid);
		$st->bind_param(4,$sid);
		
		if ($st->execute) {
			while (my ($id, $start_date, $state, $flag) = $st->fetchrow_array) {
				if($state eq 'A'){
					$shop{$sid}->{shinchaku} = '';
				} else {
					$shop{$sid}->{shinchaku} = '0';
				}
				
				if($start_date){
					my ($year, $month, $day, $hour, $min, $sec) = split(/[\-\s:]/,$start_date);
					
					$month = $month - 1;
					
					# 新着対応後
					#my $epoch_day =  int(timelocal($sec, $min, $hour, $day, $month, $year) / 86400);
					
					my $epoch_day = timelocal($sec, $min, $hour, $day, $month, $year);
					
					$shop{$sid}->{shinchaku} = $epoch_day;
				}
				
				if($flag eq 'A'){
					my $file = substr(md5_hex($sid),0,2) . "/$sid";
					my $xml_file = $XML_DIR . $file . ".xml";
					my $rst = `grep rs_priority $xml_file 2> /dev/null`;
					
					if($rst =~ /<rs_priority>([0-9]+)<\/rs_priority>/){
					
						#my $time = time; # エポックタイムの取得
						my ($sec,$min,$hour,$day,$month,$year,$wdy,$yday) = localtime(time());
						my $time = timelocal(0,0,0,$day,$month,$year);
						
						# rs_priorityの値と現在日時のエポックタイムを比べる
						if($1 < $time){
							$shop{$sid}->{shinchaku} = $time;
							$n++;
						}
					}
				}
			}
			$st->finish;
		}
		
	}
	
	

	print STDERR "$PNAME: Shinchaku ($n shops)\n";
	$logger->info("$PNAME: Shinchaku ($n shops)\n");
	
	return %shop;
}

#--------------------------------
#
# METHOD_NAME : createRandomNumCat
#
# PARAM1: DB接続
# PARAM2: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: common.shop_wordよりRNKの値を取得し
#	　ランクに応じた乱数を生成する	 
#
#--------------------------------
sub createRandomNumCat{
	
	print STDERR "$PNAME: createRandomNumCat START\n";
	$logger->info("$PNAME: createRandomNumCat START\n");
	
	my ($con,%shop) = @_;
	my $st = '';
	my $n = 0;
#	my $st = $con->prepare(qq{
#                     select 
#			wid 
#		     from 
#			common.SHOP_WORD 
#		     where 
#			sid = ? 
#			  and 
#			wid like 'RNK%' 
#			  and 
#			state='A'
#                 }); 
	
	foreach my $id (keys %shop){
		$st = $con->prepare("
	                     select 
				wid 
			     from 
				common.SHOP_WORD 
			     where 
				sid = '$id' 
				  and 
				wid like 'RNK%' 
				  and 
				state='A'"
				); 
#		$st->bind_param(1,$id);
       	if($st->execute){
			my $wid = $st->fetchrow_array;
			my $rand = int(rand(999999));
			if(!$wid){
				$shop{$id}->{shuffle_cat} = $rand + 1000000;
			}
			elsif($wid eq "RNK010" || $wid eq "RNK020" || $wid eq "RNK030" ||
			   $wid eq "RNK040" || $wid eq "RNK050" || $wid eq "RNK060" ||
			   $wid eq "RNK070" || $wid eq "RNK080" || $wid eq "RNK090"){
				$shop{$id}->{shuffle_cat} = $rand + 4000000;
			}
			elsif($wid eq "RNK100" || $wid eq "RNK110"){
				$shop{$id}->{shuffle_cat} = $rand + 3000000;
			}
			elsif($wid eq "RNK120" || $wid eq "RNK130"){
				$shop{$id}->{shuffle_cat} = $rand + 1000000;
			}
		}
		$n++;
	}
	
	print STDERR "$PNAME: createRandomNumCat ($n shops)\n";
	$logger->info("$PNAME: createRandomNumCat ($n shops)\n");
	
	return %shop;
}



#--------------------------------
#
# METHOD_NAME : updateWord
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: common.wordの前回更新時刻の更新
#
#--------------------------------
sub outputWord{

	print STDERR "$PNAME: outputWord START\n";
	$logger->info("$PNAME: outputWord START\n");

	my (%shop) = @_;

	my $n = 0;
		

	foreach my $sid(keys %shop){
		my $state = $shop{$sid}->{state};
		my $order = $shop{$sid}->{order};
		#my $shinchaku = ($shop{$sid}->{shinchaku} ? $shop{$sid}->{shinchaku} : '');
		my $shinchaku = $shop{$sid}->{shinchaku};

		# オーダーがあればそのまま出力

		if($order){
			if($CAT_ORDER_RNK eq 1){
				my $random_cat = $shop{$sid}->{shuffle_cat};
				print "$sid,$state,,$shinchaku,$order,$random_cat\n";
			}else{
				print "$sid,$state,,$shinchaku,$order\n";
			}
		}
		
		
		$n++;
	}


	print STDERR "$PNAME: outputWord ($n shops)\n";
	$logger->info("$PNAME: outputWord ($n shops)\n");

	return $n;

}


#--------------------------------
#
# METHOD_NAME : updateWord
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: common.wordの前回更新時刻の更新
#
#--------------------------------
sub updateWord{

	print STDERR "$PNAME: updateWord START\n";
	$logger->info("$PNAME: updateWord START\n");

	my ($con,$date,$n) = @_;

	# メソッドに必要な時間を取り出す
	my $date2 = $date->{date2};

	if ($n > 0) {
		eval {
		
			#updateなのでコメントアウト中(SYS004とかでこのプログラム用の前回更新日時を設定する必要あり)
			my $st = $con->prepare(qq{update common.word set updatedate = str_to_date(?,'%Y-%m-%d %T') where wid = 'SYS017'});
			#shop_wordの更新時間をupdateするSQLに変更する
			$st->bind_param(1, $date2);
			$st->execute;
		
		};
		# evalのエラーメッセージがあれば
		if ($@) {
			print STDERR "$PNAME: can't set updatedate = '$date2': $@\n";
			$logger->error("$PNAME: can't set updatedate = '$date2': $@\n");
		}
	}

	print STDERR "$PNAME: updateWord END\n";
	$logger->info("$PNAME: updateWord END\n");

	return $n;

}



# yyyy-mm-dd hh24:mi:ssに整形
sub datetime {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	sprintf("%04d-%02d-%02d %02d:%02d:%02d", $y + 1900, $m + 1, $d, $h, $mi, $s);
}
