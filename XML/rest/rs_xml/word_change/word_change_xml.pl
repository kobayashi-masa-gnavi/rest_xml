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
#
###########################################################

use strict;
use utf8;
use Encode qw/decode encode/;
use Digest::MD5 qw(md5_hex);
use Time::Local;
use Sys::Hostname;

require '/home/www/batch/bin/XML/rest/rs_xml/db.pl';
require '/home/www/batch/bin/XML/rest/rs_xml/log/logger.pl';

# [入出力関連] 出力の自動フラッシュ
# 0 以外が代入されると出力をバッファリングしなくなります。
$| = 1;

my $PNAME = "word_change_xml";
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

	eval{

		print STDERR "$PNAME: start\n";

		$logger->info("$PNAME: start\n");
		
		my $restdb = db::open('restdb');
		
		my $date = &getTime($restdb);

		my %shop = ();
		#my %shopOrder = ();
		#my %shopResult = ();
		my $n = 0;
		
		# 各テーブルのデータ変更をチェック
		%shop = &checkShopWord($restdb, $date);
		%shop = &checkShop($restdb, $date, %shop);
		%shop = &checkShopInfo($restdb, $date, %shop);
		#%shop = &checkMenu($restdb, $date, %shop);
		%shop = &checkMenuBase($restdb, $date, %shop);
		%shop = &checkMenuDetail($restdb, $date, %shop);
		#%shop = &checkMenuTab($restdb, $date, %shop);
		%shop = &checkMenuTabBase($restdb, $date, %shop);
		#%shop = &checkLunchTop($restdb, $date, %shop);
		#%shop = &checkLunchKeyword($restdb, $date, %shop);
		#%shop = &checkLunchMenu($restdb, $date, %shop);
		#%shop = &checkLunchSearch($restdb, $date, %shop);
		#%shop = &checkLunchSpecial($restdb, $date, %shop);
		#%shop = &checkLunchCoupon($restdb, $date, %shop);
		#%shop = &checkLunchShopinside($restdb, $date, %shop);
		#%shop = &checkLunchCategory($restdb, $date, %shop);
		#%shop = &checkLunchMenuTax($restdb, $date, %shop);
		%shop = &checkCustom($restdb, $date, %shop);
		%shop = &checkPremiumFlg($restdb, $date, %shop);
		%shop = &checkPremiumShop($restdb, $date, %shop);
		#%shop = &checkCoupon($restdb, $date, %shop); #旧クーポン検出廃止 20150616
		%shop = &checkRestrictShop($restdb, $date, %shop);
		%shop = &checkSeries($restdb, $date, %shop);
		%shop = &checkExRestTbl($restdb, $date, %shop);
		%shop = &checkPrBanner($restdb, $date, %shop);
		%shop = &checkExPromotionWord($restdb, $date, %shop);
		%shop = &checkTel($restdb, $date, %shop);
		%shop = &checkCouponSecret($restdb, $date, %shop);
		%shop = &checkCouponTbl($restdb, $date, %shop);
		%shop = &checkSecretaryFlg($restdb, $date, %shop);
		%shop = &checkSecretaryShop($restdb, $date, %shop);
		%shop = &checkGiftcard($restdb, $date, %shop);
		#%shop = &checkShopStyleGenre($restdb, $date, %shop);
		%shop = &checkShopDishGenre($restdb, $date, %shop);
		%shop = &checkShopParking($restdb, $date, %shop);
		%shop = &checkShopBusinessHour($restdb, $date, %shop);
		#%shop = &checkShopLatestNews($restdb, $date, %shop);
		%shop = &checkShopRegularClosed($restdb, $date, %shop);
		%shop = &checkShopIrregularClosed($restdb, $date, %shop);
		%shop = &checkShopExceptionBusinessHour($restdb, $date, %shop);

		%shop = &checkMode($restdb, $date, %shop);

		
		if(hostname() eq 'test-ora2.gnavi.co.jp'){
			
			my $numshop = keys %shop;
			
			if($numshop > 2000){
				$n = 1;
				&updateWord($restdb, $date, $n);
				exit();
			}
		}
		
		$n = &outputWord($restdb, $date, %shop);
		
		# 更新時間の更新
		&updateWord($restdb, $date, $n);
		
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
	my $st = $con->prepare("select date_format(updatedate - 1/1440,'%Y-%m-%d %T') from common.word where wid = 'SYS004'");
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
			and updatedate >= str_to_date(?,'%Y-%m-%d %T')
			and (wid = 'PVSTA048' or wid not like 'PVSTA%')
		
		});
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop_word} = 1;
			
			############ debug ###############
			print STDERR "shop_word.sid : $sid \n";
			$logger->info("shop_word.sid : $sid \n");
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.common.shop_word ($n shops)\n";
	$logger->info("$PNAME: restdb.common.shop_word ($n shops)\n");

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
			and updatedate >= str_to_date(?,'%Y-%m-%d %T')
			
		});
		
	$st->bind_param(1, $date1);
	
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
	print STDERR "$PNAME: restdb.restaurant.shop ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.shop ($n shops)");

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
			and updatedate >= str_to_date(?,'%Y-%m-%d %T')
			
		});

	$st->bind_param(1, $date1);

	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop_info} = 1;
			
			############ debug ###############
			#print STDERR "shop_info.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.shop_info ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.shop_info ($n shops)\n");

	return %shop;
}



#--------------------------------
#
# METHOD_NAME : checkMenu
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.menuから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkMenu{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select distinct id from restaurant.menu where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{menu} = 1;
			
			############ debug ###############
			#print STDERR "menu.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.menu ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.menu ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkMenuTab
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.menutabから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkMenuTab{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select distinct id from restaurant.menutab where menutab_show = 1 and menutab_updatetime >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{menutab} = 1;
			
			############ debug ###############
			#print STDERR "menutab.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.menutab ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.menutab ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkMenuBase
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.menu_base_infoから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkMenuBase{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select distinct shop_id from restaurant.menu_base_info where up_datetime >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{menu} = 1;
			
			############ debug ###############
			#print STDERR "menu.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.menu_base_info ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.menu_base_info ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkMenuDetail
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.menu_detail_infoから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkMenuDetail{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select distinct shop_id from restaurant.menu_detail_info where up_datetime >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{menu} = 1;
			
			############ debug ###############
			#print STDERR "menu.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.menu_detail_info ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.menu_detail_info ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkMenuDetail
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.menutab_base_infoから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkMenuTabBase{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select distinct shop_id from restaurant.menutab_base_info where up_datetime >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{menu} = 1;
			
			############ debug ###############
			#print STDERR "menu.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.menutab_base_info ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.menutab_base_info ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkLunchTop
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_topから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchTop{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_top where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchtop} = 1;
			
			############ debug ###############
			#print STDERR "lunchtop.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_top ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_top ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkLunchKey
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_keywordから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchKeyword{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_keyword where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchkeyword} = 1;
			
			############ debug ###############
			#print STDERR "lunchkeyword.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_keyword ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_keyword ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkLunchMenu
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_menuから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchMenu{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_menu where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchmenu} = 1;
			
			############ debug ###############
			#print STDERR "lunchmenu.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_menu ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_menu ($n shops)\n");

	return %shop;
}



#--------------------------------
#
# METHOD_NAME : checkLunchSearch
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_searchから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchSearch{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_search where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchsearch} = 1;
			
			############ debug ###############
			#print STDERR "lunchkey.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_search ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_search ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkLunchSpecial
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_specialから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchSpecial{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_special where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchspecial} = 1;
			
			############ debug ###############
			#print STDERR "lunchspecial.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_special ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_special ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkLunchCoupon
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_couponから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchCoupon{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_coupon where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchcoupon} = 1;
			
			############ debug ###############
			#print STDERR "lunchcoupon.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_coupon ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_coupon ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkLunchShopinside
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_shopinsideから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchShopinside{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_shopinside where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchshopinside} = 1;
			
			############ debug ###############
			#print STDERR "lunchshopinside.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_shopinside ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_shopinside ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkLunchCategory
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_categoryから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchCategory{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_category where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchcategory} = 1;
			
			############ debug ###############
			#print STDERR "lunchcategory.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_category ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_category ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkLunchMenuTax
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: lunch_categoryから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkLunchMenuTax{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("select id from restaurant.lunch_menutax where updatedate >= str_to_date(?,'%Y-%m-%d %T')");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{lunchmenutax} = 1;
			
			############ debug ###############
			#print STDERR "lunchmenutax.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.lunch_menutax ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.lunch_menutax ($n shops)\n");

	return %shop;
}






#--------------------------------
#
# METHOD_NAME : checkCustom
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: カスタム対応店舗の変化検出
#
#--------------------------------
sub checkCustom{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				sid
			from 
				common.shop_word
			where 
				wid in ('CLT001','SVF066')
				and updatedate >= str_to_date(?,'%Y-%m-%d %T')
				
				});
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{custom} = 1;
			############ debug ###############
			#print STDERR "textbanner.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: Custom ($n shops)\n";
	$logger->info("$PNAME: Custom ($n shops)\n");
	
	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkPremiumFlg
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: プレミアム対象店舗の変化検出
#
#--------------------------------
sub checkPremiumFlg{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				sid
			from 
				common.shop_word
			where 
				wid in ('SVF131','SVF13101','SVF172','SVF17201')
				and updatedate >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{premium} = 1;
			############ debug ###############
			#print STDERR "textbanner_mobile.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: Premium ($n shops)\n";
	$logger->info("$PNAME: Premium ($n shops)\n");
	
	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkSecretaryFlg
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 秘書室対象店舗の変化検出
#
#--------------------------------
sub checkSecretaryFlg{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				sid
			from 
				common.shop_word
			where 
				wid in ('SVF036','SVF03603')
				and updatedate >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{secretary} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: Secretary ($n shops)\n";
	$logger->info("$PNAME: Secretary ($n shops)\n");
	
	return %shop;
	
}


#--------------------------------
#
# METHOD_NAME : checkPremiumShop
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: プレミアム用変化検出
#
#--------------------------------
sub checkPremiumShop{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	# プレミアム店舗情報の変化を検出
	my $st = $con->prepare(qq{
			select 
				id
			from
				restaurant.shop_tmp
			where 
				id in (select sid from common.shop_word where (wid = 'SVF131' or wid = 'SVF172') and state = 'A')
				and updatedate >= str_to_date(?,'%Y-%m-%d %T')
			
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{premium} = 1;
			
			############ debug ###############
			#print STDERR "$sid\n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	
	print STDERR "$PNAME: PremiumShop ($n shops)\n";
	$logger->info("$PNAME: PremiumShop ($n shops)\n");
	
	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkSecretaryShop
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 秘書室用変化検出
#
#--------------------------------
sub checkSecretaryShop{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	# プレミアム店舗情報の変化を検出
	my $st = $con->prepare(qq{
			select 
				id
			from
				restaurant.shop_tmp
			where 
				id in (select sid from common.shop_word where wid = 'SVF036' and state = 'A')
				and updatedate >= str_to_date(?,'%Y-%m-%d %T')
			
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{premium} = 1;
			
			############ debug ###############
			#print STDERR "$sid\n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	
	print STDERR "$PNAME: SecretaryShop ($n shops)\n";
	$logger->info("$PNAME: SecretaryShop ($n shops)\n");
	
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
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
					select 
						id 
					from 
						restaurant.shop 
					where 
						(couponstart > str_to_date(?,'%Y-%m-%d %T')
						and couponstart <= str_to_date(?,'%Y-%m-%d %T'))
						or
						(couponend > str_to_date(?,'%Y-%m-%d %T')
						and couponend <= str_to_date(?,'%Y-%m-%d %T'))
						and
						not exists(select distinct sid from common.shop_word where sid = id and wid = 'CLT007' and state = 'A')
						
					});
	
	$st->bind_param(1, $date1);
	$st->bind_param(2, $date2);
	$st->bind_param(3, $date1);
	$st->bind_param(4, $date2);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{coupon} = 1;
			
			############ debug ###############
			#print STDERR "lunch.sid : $sid \n";
			##################################
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.shop coupon ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.shop coupon ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkRestrictShop
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restrict_shopの変化検出
#
#--------------------------------
sub checkRestrictShop{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				id
			from 
				restaurant.restrict_shop
			where 
				updatedate >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:restaurant.restrict_shop ($n shops)\n";
	$logger->info("$PNAME: restdb:restaurant.restrict_shop ($n shops)\n");

	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkSeries
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.seriesから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkSeries{


	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	# shopテーブルの更新が前回更新日以降かつ
	my $st = $con->prepare(qq{
		select 
			id
		from 
			restaurant.series 
		where 
			update_date > str_to_date(?,'%Y-%m-%d %T') and 
			update_date <= str_to_date(?,'%Y-%m-%d %T')
			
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
	print STDERR "$PNAME: restdb.restaurant.series ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.series ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkExRestTbl
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: gbase.ex_rest_tblから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkExRestTbl{


	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	# shopテーブルの更新が前回更新日以降かつ
	my $st = $con->prepare(qq{
		select 
			custcd
		from 
			gbase.ex_rest_tbl 
		where 
			ex_rest_change_date > str_to_date(?,'%Y-%m-%d %T') and 
			ex_rest_change_date <= str_to_date(?,'%Y-%m-%d %T') and 
			custcd is not null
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
	print STDERR "$PNAME: restdb.restaurant.ExRestTbl ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.ExRestTbl ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkPrBanner
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.pr_bannerから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkPrBanner{


	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	# shopテーブルの更新が前回更新日以降かつ
	my $st = $con->prepare(qq{
		select
			id
		from
			restaurant.pr_banner
		where
			(pr_type = 0 or pr_type = 1) 
			and  (( start_date > str_to_date(?,'%Y-%m-%d %T') and start_date <= str_to_date(?,'%Y-%m-%d %T') ) 
			or  ( end_date > str_to_date(?,'%Y-%m-%d %T') and end_date <= str_to_date(?,'%Y-%m-%d %T') ) 
			or  ( updatedate >= str_to_date(?,'%Y-%m-%d %T') ))
	});
		
	$st->bind_param(1, $date1);
	$st->bind_param(2, $date2);
	$st->bind_param(3, $date1);
	$st->bind_param(4, $date2);
	$st->bind_param(5, $date1);
	
	if ($st->execute) {
		while (my ($id) = $st->fetchrow_array) {
			if($id){
				$shop{$id}->{upperpr} = 1;
				$n++;
			}
			############ debug ###############
			#print STDERR "shop.sid : $sid \n";
			##################################
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.PrBanner ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.PrBanner ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkExPromotionWord
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: gbase.ex_promotion_wordから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkExPromotionWord{


	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	# shopテーブルの更新が前回更新日以降かつ
	my $st = $con->prepare(qq{
		select
			a.custcd
		from
			gbase.ex_rest_tbl a,
			gbase.ex_promotion_word b
		where
			a.unified_cd=b.unified_cd and
			a.shop_type = '30' and
			a.delflg = '0' and
			a.outer_del_flg = '0' and
			a.close_flg = '0' and
			b.update_date > str_to_date(?,'%Y-%m-%d %T') and
			b.update_date <= str_to_date(?,'%Y-%m-%d %T') and
			b.custcd is not null
	});
		
	$st->bind_param(1, $date1);
	$st->bind_param(2, $date2);
	
	if ($st->execute) {
		while (my ($id) = $st->fetchrow_array) {
			if($id){
				$shop{$id}->{shop_word} = 1;
				$n++;
			}
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.gbase.ex_promotion_word ($n shops)\n";
	$logger->info("$PNAME: restdb.gbase.ex_promotion_word ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : restaurantTel
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.telから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub checkTel{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("
		SELECT
			SID
		FROM
			RESTAURANT.TEL
		WHERE
			UPDATEDATE >= str_to_date(?,'%Y-%m-%d %T')"
		);
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{tel} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.tel ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.tel ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkCouponSecret
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.coupon_secretから
#		  更新対象の店IDの取得
#
#--------------------------------
sub checkCouponSecret{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("
		SELECT
			SID
		FROM
			RESTAURANT.COUPON_SECRET
		WHERE
			UPDATE_DATE >= str_to_date(?,'%Y-%m-%d %T')
		");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{coupontbl} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.coupon_secret ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.coupon_secret ($n shops)\n");

	return %shop;
}


#--------------------------------
#
# METHOD_NAME : checkCouponTbl
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.coupon_secretから
#		  更新対象の店IDの取得
#
#--------------------------------
sub checkCouponTbl{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	
	my $st = $con->prepare("
		SELECT
			SHOP_ID
		FROM
			RESTAURANT.COUPON
		WHERE
			UP_DATETIME >= str_to_date(?,'%Y-%m-%d %T')
		");
	
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{coupontbl} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.coupon ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.coupon ($n shops)\n");

	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkGiftcard
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.giftcardから
#		  更新対象の店IDの取得
#
#--------------------------------
sub checkGiftcard{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare("
		SELECT
			sid
		FROM
			restaurant.giftcard
		WHERE
			update_date >= str_to_date(?,'%y-%m-%d %T') and
			update_date <= str_to_date(?,'%y-%m-%d %T')
		");
	
	$st->bind_param(1, $date1);
	$st->bind_param(2, $date2);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.restaurant.giftcard ($n shops)\n";
	$logger->info("$PNAME: restdb.restaurant.giftcard ($n shops)\n");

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
	$logger->info("$PNAME: selectMode START\n");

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
						createdate > str_to_date(?,'%Y-%m-%d %T')
						and createdate <= str_to_date(?,'%Y-%m-%d %T'))
			and (deletedate > str_to_date(?,'%Y-%m-%d %T')
				or deletedate is null)
			
	});
	
	
	$st->bind_param(1,$date1);
	$st->bind_param(2,$date2);
	$st->bind_param(3,$date2);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{mode} = "1";
			$n++;
		}
	}
	

	print STDERR "$PNAME: selectMode ($n shops)\n";
	$logger->info("$PNAME: selectMode ($n shops)\n");
	
	return %shop;
}

#--------------------------------
#
# METHOD_NAME : checkShopStyleGenre
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: shop_style_genreの変化検出
#
#--------------------------------
sub checkShopStyleGenre{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				distinct id
			from 
				common.shop_style_genre
			where 
				updatedate >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:common.shop_style_genre ($n shops)\n";
	$logger->info("$PNAME: restdb:common.shop_style_genre ($n shops)\n");

	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkShopDishGenre
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: shop_dish_genreの変化検出
#
#--------------------------------
sub checkShopDishGenre{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				distinct shop_id
			from 
				restaurant.shop_dish_genre
			where 
				up_datetime >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:restaurant.shop_dish_genre ($n shops)\n";
	$logger->info("$PNAME: restdb:restaurant.shop_dish_genre ($n shops)\n");

	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkShopParking
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: shop_parkingの変化検出
#
#--------------------------------
sub checkShopParking{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				distinct shop_id
			from 
				restaurant.shop_parking
			where 
				up_datetime >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:restaurant.shop_parking ($n shops)\n";
	$logger->info("$PNAME: restdb:restaurant.shop_parking ($n shops)\n");

	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkShopBusinessHour
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: shop_business_hourの変化検出
#
#--------------------------------
sub checkShopBusinessHour{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				distinct shop_id
			from 
				restaurant.shop_business_hour
			where 
				UPDATEDATE >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:restaurant.shop_business_hour ($n shops)\n";
	$logger->info("$PNAME: restdb:restaurant.shop_business_hour ($n shops)\n");

	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkShopLatestNews
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: shop_latest_newsの変化検出
#
#--------------------------------
sub checkShopLatestNews{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				distinct shop_id
			from 
				restaurant.shop_latest_news
			where 
				up_datetime >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:restaurant.shop_latest_news ($n shops)\n";
	$logger->info("$PNAME: restdb:restaurant.shop_latest_news ($n shops)\n");

	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkShopRegularClosed
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: shop_regular_closedの変化検出
#
#--------------------------------
sub checkShopRegularClosed{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				distinct shop_id
			from 
				restaurant.shop_regular_closed
			where 
				up_datetime >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:restaurant.shop_regular_closed ($n shops)\n";
	$logger->info("$PNAME: restdb:restaurant.shop_regular_closed ($n shops)\n");

	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkShopIrregularClosed
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: shop_irregular_closedの変化検出
#
#--------------------------------
sub checkShopIrregularClosed{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				distinct shop_id
			from 
				restaurant.shop_irregular_closed
			where 
				up_datetime >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:restaurant.shop_irregular_closed ($n shops)\n";
	$logger->info("$PNAME: restdb:restaurant.shop_irregular_closed ($n shops)\n");

	return %shop;
	
}

#--------------------------------
#
# METHOD_NAME : checkShopExceptionBusinessHour
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: shop_exception_business_hourの変化検出
#
#--------------------------------
sub checkShopExceptionBusinessHour{

	my ($con,$date,%shop) = @_;
	my $n = 0;
	
	# メソッドに必要な時間を取り出す
	my $date1 = $date->{date1};
	my $date2 = $date->{date2};
	
	my $st = $con->prepare(qq{
			select 
				distinct shop_id
			from 
				restaurant.shop_exception_business_hour
			where 
				up_datetime >= str_to_date(?,'%Y-%m-%d %T')
			});
				
	$st->bind_param(1, $date1);
	
	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			
			$shop{$sid}->{restrict} = 1;
			
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb:restaurant.shop_exception_business_hour ($n shops)\n";
	$logger->info("$PNAME: restdb:restaurant.shop_exception_business_hour ($n shops)\n");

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
	$logger->info("$PNAME: outputWord START\n");

	my ($con,$date,%shop) = @_;

	my $n = 0;
		
	# メソッドに必要な時間を取り出す
	my $date2 = $date->{date2};
	
	foreach my $sid (keys %shop) {
		my $print_val = '';
		
		# モードがなければ更新にする(新規以外は2)
		unless($shop{$sid}->{mode}){
			$shop{$sid}->{mode} = "2";
		}

		if($shop{$sid}->{mode} eq "2"){ # 更新
			
			if($shop{$sid}->{shop_word} || $shop{$sid}->{shop} || $shop{$sid}->{shop_info}
				|| $shop{$sid}->{lunchtop} || $shop{$sid}->{lunchkeyword} || $shop{$sid}->{lunchsearch}
				|| $shop{$sid}->{lunchspecial} || $shop{$sid}->{lunchcoupon} || $shop{$sid}->{lunchshopinside}
				|| $shop{$sid}->{lunchcategory} || $shop{$sid}->{lunchmenutax}
				|| $shop{$sid}->{coupon} || $shop{$sid}->{restrict} || $shop{$sid}->{tel}
				|| $shop{$sid}->{visitpoint} || $shop{$sid}->{secretary} ){
			
				$print_val = "A";
			}
			
			# rest_word
			if($shop{$sid}->{shop_word}){
				$print_val .= "B";
			}
			
			# rest_menu
			if($shop{$sid}->{menu} || $shop{$sid}->{menutab} || $shop{$sid}->{shop} || $shop{$sid}->{lunchmenu}){
				$print_val .= "C";
			}
			
			# rest_dd
			if($shop{$sid}->{shop} || $shop{$sid}->{shop_word}){
				$print_val .= "D";
			}
			
			# rest_upperpr
			if($shop{$sid}->{upperpr}){
				$print_val .= "E";
			}
			
			# rest_premium
			if($shop{$sid}->{premium}){
				$print_val .= "F";
			}
			
			# rest_custom
			if($shop{$sid}->{custom}){
				$print_val .= "G";
			}
			
			# rest_suica
			if($shop{$sid}->{suica}){
				$print_val .= "H";
			}

			# rest_coupon
			if($shop{$sid}->{coupontbl}){
				$print_val .= "J";
			}
			
			
			print "$sid,2${print_val}\n";
			
		}elsif($shop{$sid}->{mode} eq "1"){ # 新規
		
			print "$sid,1\n";
			
		}
		
		$n++;

	}

	print STDERR "$PNAME: outputWord $n END\n";
	$logger->info("$PNAME: outputWord $n END\n");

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
			my $st = $con->prepare(qq{update common.word set updatedate = str_to_date(?,'%Y-%m-%d %T') where wid = 'SYS004'});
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

