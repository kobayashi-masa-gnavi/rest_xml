#!/usr/bin/perl -w

###########################################################
#
#	title	:order_change_xml.pl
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

#require '/home/crossnet08/cron_xml/db.pl';
require '/home/www/batch/bin/XML/rest/rs_xml/db.pl';
require '/home/www/batch/bin/XML/rest/rs_xml/log/logger.pl';

# [入出力関連] 出力の自動フラッシュ
# 0 以外が代入されると出力をバッファリングしなくなります。
$| = 1;

my $PNAME = "order_change_xml";
my $SHNAME = $ENV{'pname'};
my $logger = logger->new($SHNAME);
my $mailer = '/home/www/batch/bin/XML/rest/rs_xml/pl_mail.php';

#会員種別ごとにシャッフルする場合：1
#会員種別を考慮しない場合:1以外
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
	
		my %svf_shop = ();
		my %shop = ();
		my $n = 0;

		my $restdb = db::open('restdb');
		# SVF001,SVF002を落とす対象を取得
		%svf_shop = &shop_SVF_target($restdb);
		
		# SVF001,SVF002を落とす対象を出力
		$n = &output_SVF_target(%svf_shop);
		
		#print STDERR "$PNAME: end (svf_change total $n shops)\n";
		$n = 0;
		
		# 有効な店舗を取得
		%shop = &selectActiveShop($restdb);
		
		# シャッフルオーダーを設定
		%shop = &setShuffleOrder(%shop);

		# 新規順序作成部
		%shop = &selectShinki($restdb,%shop);

		# 新規オーダーを設定
		%shop = &setShinkiOrder(%shop);

		# 会員毎にオーダーシャッフルする場合に使う
		if($CAT_ORDER_RNK eq 1){
			%shop = &createRandomNumCat($restdb,%shop);
		}

		
		# シャッフル＆新規オーダー出力
		$n = &output(%shop);

		$restdb->disconnect;
		print STDERR "$PNAME: end (total $n shops)\n";
		$logger->info("$PNAME: end (total $n shops)\n");
	};
	# evalのエラーメッセージがあれば
	if ($@) {
		print STDERR "$@\n";
		$logger->error("$@\n");
		my $command = "php $mailer $SHNAME";
		system($command);
	}

}


#--------------------------------
#
# METHOD_NAME : shop_SVF_target
#
# PARAM1: DB接続
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: SVF001,SVF002の期限が切れるものを抽出
#
#--------------------------------
sub shop_SVF_target{

	my ($con) = @_;
	my $n = 0;
	
	my %shop;


	# SVF001,SVF002の期限が切れるものを抽出
	my $st = $con->prepare(qq{
		select
		    id
		from 
		    restaurant.shop
		where
		    new_mark_limit < NOW()
		    and new_mark_limit > (NOW() - INTERVAL 2 DAY)
		});
	

	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			$shop{$sid}->{shop} = 1;
			
			############ debug ###############
			#print STDERR "shop_word.sid : $sid\n";
			##################################
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: shop_SVF_target ($n shops)\n";
	
	return %shop;
}



#--------------------------------
#
# METHOD_NAME : output_SVF_target
#
# PARAM1: ショップ情報ハッシュ
# RETURN: 出力件数
# 機能	: XML出力プログラムに標準出力で渡す
#
#--------------------------------
sub output_SVF_target{

	my (%shop) = @_;

	my $n = 0;

	foreach my $sid (keys %shop) {
		print "$sid,2A,,,\n";
		$n++;
	}

	print STDERR "$PNAME: output_SVF_target $n\n";

	return $n;

}


#--------------------------------
#
# METHOD_NAME : selectActiveShop
#
# PARAM1: DB接続
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: CLT007が有効ではない店舗を抽出
#
#--------------------------------
sub selectActiveShop{

	my ($con) = @_;
	my $n = 0;
	
	my %shop;


	# 現在有効な店舗を取得
	my $st = $con->prepare(qq{
		select
			distinct sid
		from
			common.shop_word
		where
			sid REGEXP '^[2a-z][0-9a-z]{6}'
			and ((wid = 'CLT007' and state <> 'A') or (wid != 'CLT007'))
		});
	

	if ($st->execute) {
		while (my ($sid) = $st->fetchrow_array) {
			#店舗IDの体系変更20071126
			#if($sid =~ /^[0-9a-z][0-9]{6}$/){
			if($sid =~ /^[0-9a-z]{4}[0-9]{3}$/){
				$shop{$sid}->{shop} = 1;
			}
			
			############ debug ###############
			#print STDERR "shop_word.sid : $sid\n";
			##################################
			$n++;
		}
		$st->finish;
	}
	print STDERR "$PNAME: selectActiveShop ($n shops)\n";
	
	return %shop;
}



#--------------------------------
#
# METHOD_NAME : setShuffleOrder
#
# PARAM1: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 有効な全店舗にシャッフル値の設定
#		  
#
#--------------------------------
sub setShuffleOrder{

	my (%shop) = @_;
	
	#日時の取得
	my ($sec,$min,$hour,$mday,$mon,$year,$wday) = localtime();

	#日時の調整
	$mon++;#月数には1を足す。
	$year = 1900+$year;#年数には、1900を足す。
	$mon = sprintf("%.2d",$mon);#2桁表示に統一する。
	$mday = sprintf("%.2d",$mday);
	
	#print STDERR "$PNAME: setShuffleOrder ${year}${mon}${mday}\n";
	
	my $n = 0;
	
	# ランダム値の作成
	foreach my $id (keys %shop) {
	
		my $_o = substr(md5_hex(sprintf("%s%s", $id, $year.$mon.$mday)),0,6);
		my $order = hex("0x".$_o);
		
		$shop{$id}->{shuffle} = $order;
		
		#print STDERR "$PNAME: setShuffleOrder $order\n";
		$n++;
	
	}
	
	print STDERR "$PNAME: setShuffleOrder END ($n shops)\n";

	return %shop;

}



#--------------------------------
#
# METHOD_NAME : selectShinki
#
# PARAM1: DB接続
# PARAM2: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 新規掲出対象を抽出
#		  
#
#--------------------------------
sub selectShinki{

	my ($con,%shop) = @_;
	my $n = 0;
	
	
	# shopのnew_mark_limitがshop_wordのCLT006.start_dateの役目になっている
	my $st = $con->prepare(qq{
		select
			id,
			DATE_FORMAT(new_mark_limit,'%Y-%m-%d %T') as start_date
		from
			restaurant.shop
		where
			new_mark_limit >= (NOW() + INTERVAL 21 DAY)
			and new_mark_limit <= (NOW() + INTERVAL 365 DAY)
		});
	
	if ($st->execute) {
		while (my ($sid, $start_date) = $st->fetchrow_array) {
		
			#if($sid ne 'i900114' &&){ #この店舗はstart_dateがでかすぎる
				$shop{$sid}->{shinki} = 1;
				$shop{$sid}->{start_date} = $start_date;
				############ debug ###############
				#print STDERR "Shinki : $sid\n";
				##################################
				$n++;
			#}

		}
		$st->finish;
	}
	print STDERR "$PNAME: restdb.shop_word Shinki($n shops)\n";

	return %shop;



}


#--------------------------------
#
# METHOD_NAME : setShinkiOrder
#
# PARAM1: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 新規掲出用順序を設定
#		  
#
#--------------------------------
sub setShinkiOrder{

	my (%shop) = @_;
	
	my $n = 0;
	foreach my $id (keys %shop) {
		if($shop{$id}->{start_date}){
			my ($year, $month, $day, $hour, $min, $sec) = split(/[\-\s:]/,$shop{$id}->{start_date});
			
			########################  debug start ###############################################
			#print STDERR "$PNAME: $shop{$id}->{start_date}\n";
			#print STDERR "$PNAME: $id\n\n";
			#print STDERR "$PNAME: y:$year m:$month d:$day h:$hour min:$min s:$sec\n";
			#####################################################################################
			
			$month = $month - 1;
			# 新着システムリリースまでの間、エポックデイではなくエポックタイムにする
			#my $epoch_day =  int(timelocal($sec, $min, $hour, $day, $month, $year) / 86400);
			my $epoch_day =  timelocal($sec, $min, $hour, $day, $month, $year);
			$shop{$id}->{shinki} = $epoch_day;
		
			
		}else{
			$shop{$id}->{shinki} = 0;
		}
		$n++;
	
	}
	
	print STDERR "$PNAME: setShinkiOrder END ($n shops)\n";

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
	my ($con,%shop) = @_;

	my $st = $con->prepare(qq{
                     select 
			sid,wid 
		     from 
			common.SHOP_WORD 
		     where 
			wid like 'RNK%' 
			  and 
			state='A'
                 });

	# 有効なランクが無い場合に最下位となるように初期化しておく
        foreach my $id (keys %shop){
		$shop{$id}->{shuffle_cat} = int(rand(999999))+1000000;
	}

	my $c = keys(%shop);

        if($st->execute){
		while (my ($sid,$wid) = $st->fetchrow_array ){
			my $rand = int(rand(999999));

                        if(!$wid){
                                $shop{$sid}->{shuffle_cat} = $rand + 1000000;
                        }
			if($wid eq "RNK010" || $wid eq "RNK020" || $wid eq "RNK030" ||
			   $wid eq "RNK040" || $wid eq "RNK050" || $wid eq "RNK060" ||
			   $wid eq "RNK070" || $wid eq "RNK080" || $wid eq "RNK090"){
				$shop{$sid}->{shuffle_cat} = $rand + 4000000;
			}
			elsif($wid eq "RNK100" || $wid eq "RNK110"){
				$shop{$sid}->{shuffle_cat} = $rand + 3000000;
			}
			elsif($wid eq "RNK120" || $wid eq "RNK130"){
				$shop{$sid}->{shuffle_cat} = $rand + 1000000;
			}
		}
         }
        return %shop;
}


#--------------------------------
#
# METHOD_NAME : output
#
# PARAM1: ショップ情報ハッシュ
# RETURN: 出力件数
# 機能	: XML出力プログラムに標準出力で渡す
#
#--------------------------------
sub output{

	my (%shop) = @_;

	my $n = 0;

	foreach my $sid (keys %shop) {
		my $buf = $shop{$sid}->{shinki};
		my $buf2 = $shop{$sid}->{shuffle};
		if($CAT_ORDER_RNK eq 1){
			my $random_cat = $shop{$sid}->{shuffle_cat};
	        	print "$sid,5,$buf2,$buf,,$random_cat\n";
		}else{
	        	print "$sid,5,$buf2,$buf,\n";
		}
		$n++;
		
		#if($n >= 10){
		#	last;
		#}
		
	}

	print STDERR "$PNAME: output $n\n";

	return $n;

}



# yyyy-mm-dd hh24:mi:ssに整形
sub datetime {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	sprintf("%04d-%02d-%02d %02d:%02d:%02d", $y + 1900, $m + 1, $d, $h, $mi, $s);
}
