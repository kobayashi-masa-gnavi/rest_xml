#!/usr/bin/perl -w

###########################################################
#
#	title	:word_change_xml.pl
#	
#	機能	:XMLファイルの更新対象ファイルのピックアップ
#
#
#---------------------------------------------------------
#	Note
#	06-11-30 : Sano New Release
#	08-02-08 : Seki fix
#
###########################################################

use strict;
use utf8;
use Encode qw/decode encode/;
use Digest::MD5 qw(md5_hex);
use Time::Local;
require '/home/www/batch/bin/XML/rest/rs_xml/db.pl';
require '/home/www/batch/bin/XML/rest/rs_xml/log/logger.pl';

# [入出力関連] 出力の自動フラッシュ
# 0 以外が代入されると出力をバッファリングしなくなります。
$| = 1;

my $PNAME = "pr_search_word_change";
my $SHNAME = $ENV{'pname'};
my $logger = logger->new($SHNAME);
my $mailer = '/home/www/batch/bin/XML/rest/rs_xml/pl_mail.php';

my %WORDS = (
    'IAREA'     => {'WORD' => 'SVF080',   'PR_TYPE'=>2},
    'KANKO'     => {'WORD' => 'SVF06502', 'PR_TYPE'=>3},
    'NIKKEI'    => {'WORD' => 'SVF03002', 'PR_TYPE'=>4},
    'YAKATA'    => {'WORD' => 'SVF09202', 'PR_TYPE'=>5},
    'CHINATOWN' => {'WORD' => 'SVF03401', 'PR_TYPE'=>6},
    'BUFFET'    => {'WORD' => 'SVF01801', 'PR_TYPE'=>7},
    'WOMAN'    => {'WORD' => 'SVF07301', 'PR_TYPE'=>8}
);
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
	
		my $restdb = db::open('restdb');
		
		my $date = &getTime($restdb);

		my %shop = ();
		my %shopOrder = ();
		my %shopResult = ();
		my $n = 0;
		# 各テーブルのデータ変更をチェック
		%shop = &checkShopWord($restdb, $date);
		%shop = &checkShop($restdb, $date, %shop);
		%shop = &checkShopInfo($restdb, $date, %shop);
		#%shop = &checkCoupon($restdb, $date, %shop); #旧クーポン検出廃止 20150616
		%shop = &checkMode($restdb, $date, %shop);

	#-----upperprの処理を追加<始>------

		%shop = &getXMLUpdateTarget($restdb, $date, %shop);

	#	&outputTarget(%shop);

	#------upperprの処理を追加<終>-----


		$n = &outputWord($restdb, $date, %shop);
		
		# 更新時間の更新
		&updateWord($restdb, $date, $n);
		

	#	$premium_real->disconnect;						someya
		$restdb->disconnect;
		print STDERR "$PNAME: end (total $n shops)\n";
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
	my $st = $con->prepare("select date_format(updatedate - 1/1440,'%Y-%m-%d %T') from common.word where wid = 'SYS008'");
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

	#

	# デバッグのため時刻を設定			someya
	#$date1 = '2007-06-12 12:00:00';




	# ハッシュに詰める
	my $date = {};
	#4時間マイナス
	$date->{date0} = $date0;
	#前回更新日時
	$date->{date1} = $date1;
	#現在時刻
	$date->{date2} = $date2;

	
	print STDERR "$PNAME: date1 $date1\n";
	print STDERR "$PNAME: date2 $date2\n";


	#someya	デバッグのためのコード				someya
	#print "$PNAME: date1 $date1\n";
	#print "$PNAME: date2 $date2\n";



	return $date;

}


#--------------------------------
#
# METHOD_NAME : checkShopWord
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: common.shop_wordから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkShopWord{

	my ($con,$date) = @_;
	my $n = 0;
	
	my %shop;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};

	# DBが前回更新日以降に更新されたもの
	my $st = $con->prepare(qq{
		select
			sid
		from
			common.shop_word
		where
			sid in (select
							sid
						from
							common.shop_word
						where
							wid = 'CLT017'
							)
			and updatedate >= str_to_date(?, '%Y-%m-%d %T')


		});
	
	$st->bind_param(1, $date1);




	# デバッグのため
	#print "date_hiduke : $date1 \n";


	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop} = 1;						#someya
			
			############ debug ###############
			#print STDERR "shop_word.sid : $sid \n";
			##################################

			# デバッグのため
			#print "shop_word.sid_kakunin : $sid \n";


			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.common.shop_word ($n shops)\n";

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkShop
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.shopから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkShop{


	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	# shopテーブルの更新が前回更新日以降かつ
	my $st = $con->prepare(qq{
		select 
			id
		from 
			restaurant.shop 
		where 
			id in (select 
							sid 
						from 
							common.shop_word
						where 
							wid = 'CLT006'
							and state = 'A'
							)
			and updatedate >= str_to_date(?, '%Y-%m-%d %T')

		});
		
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop} = 1;						#someya
			
			############ debug ###############
			#print STDERR "shop.sid : $sid \n";
			##################################

			# デバッグのため
			#print "shop.sid : $sid \n";
			
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.shop ($n shops)\n";

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkShopInfo
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.shop_infoから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkShopInfo{


	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	# shopテーブルの更新が前回更新日以降かつ
	# 掲載中ワードの日付の関係が正しいもの
	my $st = $con->prepare(qq{
		select 
			id 
		from 
			restaurant.shop_info
		where 
			id in (select 
							sid 
						from 
							common.shop_word
						where 
							wid = 'CLT006'
							and state = 'A'
							)
			and updatedate >= str_to_date(?, '%Y-%m-%d %T')

		});

	$st->bind_param(1, $date1);

	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop} = 1;						#someya
			
			############ debug ###############
			#print STDERR "shop_info.sid : $sid \n";
			##################################

			# デバッグのため
			#print "shop_info.sid : $sid \n";


			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.shop_info ($n shops)\n";

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkCoupon
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: クーポンが始まるお店と終わるお店を取得
#
#--------------------------------
sub checkCoupon{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	# 前回更新日時
	my $date1 = $date->{date1};
	# 現在時刻
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
					select
						id
					from
						restaurant.shop
					where
						(couponstart > str_to_date(?, '%Y-%m-%d %T')
						and couponstart <= str_to_date(?, '%Y-%m-%d %T'))
						or
						(couponend > str_to_date(?, '%Y-%m-%d %T')
						and couponend <= str_to_date(?, '%Y-%m-%d %T'))


					});


	$st->bind_param(1, $date1);
	$st->bind_param(2, $date2);
	$st->bind_param(3, $date1);
	$st->bind_param(4, $date2);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop} = 1;						#someya
			
			############ debug ###############
			#print STDERR "lunch.sid : $sid \n";
			##################################


			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.shop coupon ($n shops)\n";

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkMode
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 変化のあった店舗の
#		  createdateとdeletedateを調べて
#		  新規か更新かを判断する
#		  
#
#--------------------------------
sub checkMode{

	print STDERR "$PNAME: selectMode START\n";

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date2 = $date->{date2};
	my $date1 = $date->{date1};
	
	my $st = $con->prepare(qq{
	
		select
			id
		from
			restaurant.shop_tmp
		where
			id in (	select
						id
					from 
						restaurant.shop_info
					where
						createdate > str_to_date(?, '%Y-%m-%d %T')
						and createdate <= str_to_date(?, '%Y-%m-%d %T'))
			and (deletedate > str_to_date(?, '%Y-%m-%d %T')
				or deletedate is null)
			
	});
	
	
	$st->bind_param(1,$date1);
	$st->bind_param(2,$date2);
	$st->bind_param(3,$date2);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop} = "1";						#someya

			# デバッグのため
			#print "checkMode.sid : $sid \n";

			$n++;
		}
	}
	

	print STDERR "$PNAME: selectMode ($n shops)\n";
	
	return %shop;
}


#--------------------------------
#
# METHOD_NAME : outputWord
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

	my ($con,$date,%shop) = @_;

	my $n = 0;
		
	# メソッドに必要な時間を取り出す
	my $date2 = $date->{date2};
	
	foreach my $sid (keys %shop) {
		my $print_val = '';
		
		# モードがなければ更新にする(新規以外は2)
#		unless($shop{$sid}->{mode}){
#			$shop{$sid}->{mode} = "2";
#		}

#		if($shop{$sid}->{mode} eq "2"){ # 更新

			
		if($shop{$sid}->{shop}){
		
			$print_val = "A";
		}
		
		if($shop{$sid}->{upperpr}){
		
			$print_val = "B";
		}
		
		if($shop{$sid}->{shop} && $shop{$sid}->{upperpr}){
		
			$print_val = "AB";
		}

#		print "$sid,2${print_val}\n";
		print "$sid,${print_val}\n";						#someya

		#テスト用デバッグ
		#if($sid =~ /i90050/){
		#	print "$sid,${print_val}\n";
		#}
			
#		}elsif($shop{$sid}->{mode} eq "1"){ # 新規
		
#			print "$sid,1\n";
			
#		}
		
		$n++;

	}

	print STDERR "$PNAME: outputWord END\n";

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

	my ($con,$date,$n) = @_;

	# メソッドに必要な時間を取り出す
	my $date2 = $date->{date2};

	if ($n > 0) {
		eval {
		
			#updateなのでコメントアウト中(SYS004とかでこのプログラム用の前回更新日時を設定する必要あり)
			my $st = $con->prepare(qq{update common.word set updatedate = str_to_date(?,'%Y-%m-%d %T') where wid = 'SYS008'});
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

	return $n;

}


# yyyy-mm-dd hh24:mi:ssに整形
sub datetime {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	sprintf("%04d-%02d-%02d %02d:%02d:%02d", $y + 1900, $m + 1, $d, $h, $mi, $s);
}


#-----------------------------------
#
#upperpr関連のソース
#
#-----------------------------------



#--------------------------------
#
# METHOD_NAME : getXMLUpdateTarget
#
# PARAM1: DBコネクション
# RETURN: 更新対象の店舗IDを格納したハッシュリファレンス
# 機能	: 当月の更新対象となる店舗IDの抽出
#
#--------------------------------
sub getXMLUpdateTarget{
	my ($con,$date,%shop) = @_;						#someya　upperprの変化検出を追加するために$date引数を追加
	my %pr_data;
	my %start_date;
	my %end_date;

	my %list_id_pr_type2;							#someya
	my %list_id_svf080;
	my %list_state;

	my $s_date = datetime(time());# 当月の一日を返す
	my $e_date = next_month_datetime(time());# 翌月の一日を返す

	print STDERR "s_date : $s_date\n";
	print STDERR "e_date : $e_date\n";


	my $n = 0;
	my $count = 0;

	my $st = $con->prepare(qq{
		select
			id,
			pr_type,
			start_date,
			end_date
		from
			restaurant.pr_banner
		where
			(pr_type = 0 or pr_type = 1)
			and  (( start_date > str_to_date(?, '%Y-%m-%d %T') and start_date <= str_to_date(?, '%Y-%m-%d %T') )
			or  ( end_date > str_to_date(?, '%Y-%m-%d %T') and end_date <= str_to_date(?, '%Y-%m-%d %T') )
			or  ( updatedate >= str_to_date(?, '%Y-%m-%d %T') ))
	});

	# 前回更新日時							someya
	$st->bind_param(1, $date->{date1});
	# 現在時刻								someya
	$st->bind_param(2, $date->{date2});
	# 前回更新日時							someya
	$st->bind_param(3, $date->{date1});
	# 現在時刻								someya
	$st->bind_param(4, $date->{date2});
	# 前回更新日時							someya
	$st->bind_param(5, $date->{date1});


	
	if ($st->execute) {
		while (my ($id, $pr_type, $st_date, $et_date) = $st->fetchrow_array) {
			if($pr_type == 0 || $pr_type == 1){
				print STDERR "id : $id   pr_type : $pr_type\n";
#				$shop{$id} = 1;
				$shop{$id}->{upperpr} = 1;						#someya


				# デバッグのため
				#print "pr_banner : $id \n";


				$n++;
#			} elsif($pr_type == 2){
#				$iarea{$id} = 1;
#				$start_date{$id} = $st_date;
#				$end_date{$id} = $et_date;
#				$n++;
			}
		}
		# prepareの結果を開放
		$st->finish;
	}
	
	#iエリア/観光出張/日経/屋形船/中華街の対応
        my $sql="
		select
			id,
			pr_type,
			start_date,
			end_date
		from
			restaurant.pr_banner
		where
			start_date <= NOW()
			and end_date >= NOW()
			and (#PR_TYPE)
        ";

	my $sql_pr_type="";
	my $word_num = keys %WORDS;
	foreach my $key1 (keys %WORDS){
		$sql_pr_type .= "pr_type =".$WORDS{$key1}->{'PR_TYPE'};
		if(--$word_num){
			$sql_pr_type .=" or ";
		}
	}
        $sql =~ s/#PR_TYPE/$sql_pr_type/s;

	$st = $con->prepare(qq{$sql});
	if ($st->execute) {
		while (my ($id, $pr_type, $st_date, $et_date) = $st->fetchrow_array) {
			foreach my $key1 (keys %WORDS){
    				if($pr_type == $WORDS{$key1}->{'PR_TYPE'}){
					$pr_data{lc $key1}{$id} = 1;
					$start_date{lc $key1}{$id} = $st_date;
					$end_date{lc $key1}{$id} = $et_date;
					$n++;
    				}
			}

		}

		# prepareの結果を開放
		$st->finish;
	}

	$sql = "
		select
			sid, state, wid
		from
			common.shop_word
		where
			(#WHERE)";


	my $sql_where="";

	$word_num = keys %WORDS;
	foreach my $key(keys %WORDS){
		$sql_where .= "wid =" . "'". $WORDS{$key}->{'WORD'} . "'";
		if(--$word_num){
			$sql_where .=" or ";
		}
	}
        $sql =~ s/#WHERE/$sql_where/s;
	$st = $con->prepare(qq{$sql});
	if ($st->execute) {
		$count = 0;
		while (my ($id, $state, $wid) = $st->fetchrow_array) {
			foreach my $key (keys %WORDS){
		 		if($wid =~ /^$WORDS{$key}->{'WORD'}$/){
					if($state =~ /^A$/){
						$pr_data{lc $key}{$id} += 2;
					} elsif($state =~ /^X$/){
						$pr_data{lc $key}{$id} += 4;
					}
				}

			}

			$count++;
		}
		$st->finish;
	}
	
	foreach my $pr_type(keys %pr_data){
		my $wid = "";
		foreach my $key (keys %WORDS){
			if($pr_type eq (lc $key)){
				$wid = $WORDS{$key}->{'WORD'};
			}
		}
		foreach my $sid(keys %{$pr_data{$pr_type}}){
		
			#insert
			if($pr_data{$pr_type}{$sid} == 1){
				print STDERR "id : $sid   pr_type : $pr_type insert\n";
				eval {
					$st = $con->prepare(qq{
						insert into common.shop_word
						 (SID, WID, START_DATE, END_DATE, PRIORITY, STATE, REGISTDATE, UPDATEDATE, REGIST_USER, UPDATE_USER, NOTE)
						values(?, ?, ?, ?, NULL, 'A', NOW(), NOW(), 'upperpr_change', 'upperpr_change', 'upperpr_change')
					});
					$st->bind_param(1, $sid);
					$st->bind_param(2, $wid);
					$st->bind_param(3, $start_date{$pr_type}{$sid});
					$st->bind_param(4, $end_date{$pr_type}{$sid});
					$st->execute;
					$st->finish;
				};
				# evalのエラーメッセージがあれば
				if ($@) {
					print STDERR "$PNAME: can't insert $wid $sid: $@\n";
				}
			#delete A->X
			} elsif($pr_data{$pr_type}{$sid} == 2){
				print STDERR "id : $sid   pr_type : $pr_type non active\n";
				eval {
					$st = $con->prepare(qq{
						update common.shop_word
						set STATE = 'X', UPDATEDATE = NOW(), UPDATE_USER = 'upperpr_change'
						where SID = ?
						and WID = ?
					});
					$st->bind_param(1, $sid);
					$st->bind_param(2, $wid);
					$st->execute;
					$st->finish;
				};
				if ($@) {
					print STDERR "$PNAME: can't updatet $wid $sid: $@\n";
				}
			#update X->A
			} elsif($pr_data{$pr_type}{$sid} == 5){
				print STDERR "id : $sid   pr_type : $pr_type active\n";
				eval {
					$st = $con->prepare(qq{
						update common.shop_word
						set START_DATE = ?, END_DATE = ?, STATE = 'A', UPDATEDATE = NOW(), UPDATE_USER = 'upperpr_change'
						where SID = ?
						and WID = ?
					});
					$st->bind_param(1, $start_date{$pr_type}{$sid});
					$st->bind_param(2, $end_date{$pr_type}{$sid});
					$st->bind_param(3, $sid);
					$st->bind_param(4, $wid);
					$st->execute;
					$st->finish;
				};
				if ($@) {
					print STDERR "$PNAME: can't updatet $wid $sid: $@\n";
				}
			}
		
		}
	
	}
	
	print STDERR "$PNAME: getXMLUpdateTarget ($n shops)\n";
	
	return %shop;

}


#--------------------------------
#
# METHOD_NAME : outputTarget
#
# PARAM1: 更新対象の店舗IDを格納したハッシュリファレンス
# RETURN: 更新店舗数
# 機能	: 店舗IDを出力する
#
#--------------------------------
sub outputTarget{

	my (%shop) = @_;
	my $n = 0;
	
	foreach my $id(keys %shop){
	
		print "$id,2E,,,\n";
		$n++;
	
	}


	print STDERR "$PNAME: outputTarget ($n shops)\n";

}


# yyyy-mm-dd hh24:mi:ssに整形
#sub datetime {
#	my ($t) = @_;
#	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
#	sprintf("%04d-%02d-01 00:00:00", $y + 1900, $m + 1);
#}


# yyyy-mm-dd hh24:mi:ssに整形
sub next_month_datetime {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	if($m != 11){
		sprintf("%04d-%02d-01 00:00:00", $y + 1900, $m+2);	
	}else{
		$m = 1;
		sprintf("%04d-%02d-01 00:00:00", $y + 1901, $m);
	}
}


#--------------------------------
#
# METHOD_NAME : in_array
#
# PARAM1: 検索値
# PARAM2: 対象配列
# RETURN: 検索対象が見つかった場合は１,エラーの場合は０
# 機能	: 配列の要素に特定の値(文字列)が存在するか確認。
#
#--------------------------------
sub in_array() {
    my $val = shift(@_);
 
    foreach my $elem(@_) {
		if($val eq $elem) {
            return 1;
        }
    }
    return 0;
}


