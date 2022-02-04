#!/usr/bin/perl -w

###########################################################
#
#	title	:word_change_shop_tmp_check.pl
#	
#	機能	:shop_tmpの更新件数のチェック
#
#
#---------------------------------------------------------
#	Note
#	06-11-30 : Sano New Release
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

my $PNAME = "word_change_shop_tmp_check.pl";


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

	my $aws_aurora = db::open('aws_aurora');
	
	my $date = &getTime($aws_aurora);

	my %shop = ();
	my $n = 0;
	
	# 各テーブルのデータ変更をチェック
	&checkShop($aws_aurora, $date, %shop);
	&checkShop_tmp($aws_aurora, $date, %shop);

	# 更新時間の更新
	&updateWord($aws_aurora, $date);

	$aws_aurora->disconnect;
	print STDERR "$PNAME: end\n";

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
	my $st = $con->prepare("select to_char(updatedate,'yyyy-mm-dd hh24:mi:ss') from common.word where wid = 'SYS007'");
	if ($st->execute) {
		if (my ($m) = $st->fetchrow_array) {
			# ORACLEのtimestamp型をyyyy-mm-dd hh24:mi:ssに整形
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

	return $date;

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
	my $date2 = $date->{date2};
	
	# shopテーブルの更新が前回更新日以降かつ
	my $st = $con->prepare(qq{
		select 
			count(id)
		from 
			restaurant.shop
		where 
			updatedate > to_date(?,'yyyy-mm-dd hh24:mi:ss')
			and updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss')
		});
		
	$st->bind_param(1, $date1);
	$st->bind_param(2, $date2);
	
	if ($st->execute) {
		while (my ($count) = $st->fetchrow_array) {
			
			$n = $count;
			
		}
		$st->finish;
	}
	print STDERR "$PNAME: oracle.restaurant.shop ($n shops)\n";
	
	return $n;
}


#--------------------------------
#
# METHOD_NAME : checkShop_tmp
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.shopから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkShop_tmp{


	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	# shopテーブルの更新が前回更新日以降かつ
	my $st = $con->prepare(qq{
		select 
			count(id)
		from 
			restaurant.shop_tmp 
		where 
			updatedate > to_date(?,'yyyy-mm-dd hh24:mi:ss')
			and updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss')
		});
		
	$st->bind_param(1, $date1);
	$st->bind_param(2, $date2);
	
	if ($st->execute) {
		while (my ($count) = $st->fetchrow_array) {
			
			$n = $count;
			
		}
		$st->finish;
	}
	print STDERR "$PNAME: oracle.restaurant.shop_tmp ($n shops)\n";
	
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

	my ($con,$date) = @_;

	# メソッドに必要な時間を取り出す
	my $date2 = $date->{date2};

	eval {
	
		#updateなのでコメントアウト中(SYS004とかでこのプログラム用の前回更新日時を設定する必要あり)
		my $st = $con->prepare(qq{update common.word set updatedate = to_date(?,'yy-mm-dd hh24:mi:ss') where wid = 'SYS007'});
		#shop_wordの更新時間をupdateするSQLに変更する
		$st->bind_param(1, $date2);
		$st->execute;
	
	};
	# evalのエラーメッセージがあれば
	if ($@) {
		print STDERR "$PNAME: can't set updatedate = '$date2': $@\n";
	}
	

	print STDERR "$PNAME: updateWord END\n";

}



# yyyy-mm-dd hh24:mi:ssに整形
sub datetime {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	sprintf("%04d-%02d-%02d %02d:%02d:%02d", $y + 1900, $m + 1, $d, $h, $mi, $s);
}

