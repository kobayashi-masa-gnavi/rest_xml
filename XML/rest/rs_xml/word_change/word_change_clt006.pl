#!/usr/bin/perl -w

###########################################################
#
#	title	:word_change_clt006.pl
#	
#	機能	:XMLファイルの更新対象ファイルのピックアップ
#
#
#---------------------------------------------------------
#	Note
#	13-07-19 : New Release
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

my $PNAME = "word_change_clt006";
my $SHNAME = $ENV{'pname'};
my $logger = logger->new($SHNAME);
my $mailer = '/home/www/batch/bin/XML/rest/rs_xml/pl_mail.php';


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

	# 引数チェック
	if(!defined($ARGV[0]) || !($ARGV[0] =~ /^\d{2}:\d{2}$/)){
		print "usage:perl ${PNAME}.pl FROM_TIME TO_TIME\n(ex. perl ${PNAME}.pl 03:00 05:00)\n";
		return;
	}
	if(!defined($ARGV[1]) || !($ARGV[1] =~ /^\d{2}:\d{2}$/)){
		print "usage:perl ${PNAME}.pl FROM_TIME TO_TIME\n(ex. perl ${PNAME}.pl 03:00 05:00)\n";
		return;
	}
	
	print STDERR "$PNAME: start\n";
	eval{
		my $restdb = db::open('restdb');

		my $date = &getTime();

		my %shop = ();
		my $n = 0;

		# 各テーブルのデータ変更をチェック
		%shop = &checkShop_word($restdb, $date, %shop);

		$n = &outputWord($restdb, $date, %shop);
		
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

	# 時間用変数
	my $date1 = from_time(time());
	my $date2 = to_time(time());


	# ハッシュに詰める
	my $date = {};
	$date->{date1} = $date1;
	$date->{date2} = $date2;

	
	print STDERR "$PNAME: date1 $date1\n";
	print STDERR "$PNAME: date2 $date2\n";

	return $date;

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
sub checkShop_word{


	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	# shopテーブルの更新が前回更新日以降かつ
	my $st = $con->prepare(qq{
		select 
			sid
		from 
			common.shop_word
		where 
			wid = 'CLT006'
			and updatedate >= str_to_date(?, '%Y-%m-%d %T')
			and updatedate <= str_to_date(?, '%Y-%m-%d %T')
		});
		
	$st->bind_param(1, $date1);
	$st->bind_param(2, $date2);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop} = 1;
			
			############ debug ###############
			#print STDERR "shop.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.common.shop_word ($n shops)\n";
	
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

	my ($con,$date,%shop) = @_;

	my $n = 0;
		
	# メソッドに必要な時間を取り出す
	my $date2 = $date->{date2};
	
	foreach my $sid (keys %shop) {
	
		print "$sid\n";
		$n++;

	}

	print STDERR "$PNAME: outputWord END\n";

	return $n;

}




# yyyy-mm-dd hh24:mi:ssに整形
sub from_time {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	
	# コマンドラインから引数を受け取る
	my $time = $ARGV[0];
	sprintf("%04d-%02d-%02d ".$time.":00", $y + 1900, $m + 1, $d);
}

# yyyy-mm-dd hh24:mi:ssに整形
sub to_time {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	
	# コマンドラインから引数を受け取る
	my $time = $ARGV[1];
	sprintf("%04d-%02d-%02d ".$time.":00", $y + 1900, $m + 1, $d);
}
