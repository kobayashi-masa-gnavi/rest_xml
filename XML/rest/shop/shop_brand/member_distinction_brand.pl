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

# [入出力関連] 出力の自動フラッシュ
# 0 以外が代入されると出力をバッファリングしなくなります。
$| = 1;

my $PNAME = "member_distinction";
my $XML_DIR = '/home/www/XML/parts/rest/rest/';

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

	print STDERR "$PNAME: start\n";
	
	# DB接続
	my $ora = db::open('test_ora');
	
	# 標準出力から渡された値を受け取る
	my %shop = &getData();
	
	# 正会員とかを抽出し、それぞれに掲出順序を振る
	%shop = &setOrder($ora, %shop);
	
	# 更新対象店舗に条件次第で新着のオーダーを振る処理
	%shop = &checkShinchaku($ora, %shop);
	
	# 標準出力
	my $n = &outputWord(%shop);
	
	# DB切断
	$ora->disconnect;
	
	print STDERR "$PNAME: end (total $n shops)\n";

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
			
				print STDERR "$PNAME: nothing to do\n";
				exit(0);
			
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
		
			print STDERR "$PNAME: nothing to do\n";
			exit(0);
		
		}
	
	}
	
	print STDERR "$PNAME: getData (total $n shops)\n";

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

	$n = 0;
	
	# 前回更新日以降に退会した店舗で
	# プレミアム掲出中のものは、priority2を0にする
	$st = $con->prepare(qq{
		select 
			id
		from
			restaurant.shop_tmp
		where 
			id in (
					select
						sid
					from
						common.shop_word
					where 
						wid = 'SVF06302'
						and state = 'A'
					)
			and deletedate > sysdate -1 
			and deletedate < sysdate
	});
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{order} = 0;
			$n++;
			
			print STDERR "$PNAME: order 0 ($sid)\n";
		}
		$st->finish;
		
	}
	
	print STDERR "$PNAME: delete shop ($n shops)\n";
	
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

	my ($con,%shop) = @_;
	
	# Statement用変数
	my $st = "";
	
	my $n = 0;

	foreach my $sid (keys %shop){
	
		# 新着ワードチェック
		$st = $con->prepare(qq{
			
			select 
				sid
			from
				common.shop_word
			where 
				sid = ?
				and wid = 'SVF015'
				and state = 'A'
			
		});
		
		$st->bind_param(1,$sid);
		
		if ($st->execute) {
			while (my ($sid) = $st->fetchrow_array) {
			
				my $file = substr(md5_hex($sid),0,2) . "/$sid";
				my $xml_file = $XML_DIR . $file . ".xml";
				my $rst = `grep rs_priority $xml_file 2> /dev/null`;
				
				if($rst =~ /<rs_priority>([0-9]+)<\/rs_priority>/){
				
					my $time = time; # エポックタイムの取得
					
					# rs_priorityの値と現在日時のエポックタイムを比べる
					if($1 < $time){
						$shop{$sid}->{shinchaku} = $time;
						$n++;
					}
				
				
				}
			}
		$st->finish;
		}
	}
	
	

	print STDERR "$PNAME: Shinchaku ($n shops)\n";
	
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

	my (%shop) = @_;

	my $n = 0;
		

	foreach my $sid(keys %shop){
	
		my $state = $shop{$sid}->{state};
		my $order = $shop{$sid}->{order};
		my $shinchaku = ($shop{$sid}->{shinchaku} ? $shop{$sid}->{shinchaku} : '');
		# オーダーがあればそのまま出力


		if($order){
			print "$sid,$state,,-100,$order\n";
			print STDERR "$PNAME: $sid,$state,,-100,$order\n";
		}
		
		
		$n++;
	}


	print STDERR "$PNAME: outputWord ($n shops)\n";

	return $n;

}






# yyyy-mm-dd hh24:mi:ssに整形
sub datetime {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	sprintf("%04d-%02d-%02d %02d:%02d:%02d", $y + 1900, $m + 1, $d, $h, $mi, $s);
}
