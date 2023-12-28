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

require '/home/www/batch/bin/XML/rest/rs_xml/db.pl';
require '/home/www/batch/bin/XML/rest/rs_xml/log/logger.pl';

# [入出力関連] 出力の自動フラッシュ
# 0 以外が代入されると出力をバッファリングしなくなります。
$| = 1;

my $PNAME = "option.pl";
my $XML_DIR = '/home/www/XML/parts/rest/rest/';
my $SHNAME = $ENV{'pname'};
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

	print STDERR "$PNAME: start\n";
	eval{
		my $restdb = db::open('restdb');
	
		my %shop = ();
		my $n = 0;
		
		%shop = &getParam();
		# 各テーブルのデータ変更をチェック
		%shop = &createShinkiNum($restdb, %shop);
		# 新着値の生成(新着システムリリースまで)
		%shop = &createShinchakuNum($restdb, %shop);
		%shop = &createMemberNum($restdb, %shop);

		# 会員毎にオーダーシャッフルする場合に使う
		if($CAT_ORDER_RNK eq 1){
			%shop = &createRandomNumCat($restdb,%shop);
		}
		%shop = &createRandomNum(%shop);


		$n = &outputWord($restdb, %shop);
		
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
# METHOD_NAME : getParam
#
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: パラメータの取得
#
#--------------------------------
sub getParam{

	my ($con) = @_;
	my $n = 0;
	
	my %shop;
	
	while(<STDIN>){
		chomp($_);
		# SQLに直埋めするため、id体系のチェックを入れる(チェックは緩め)
		if (/^[0-9a-z]+$/) {
			$shop{$_}->{update} = 1;

			print STDERR "shop id : $_ \n";

			$n++;
		} else {
			print STDERR "*** invalid *** shop id : $_ \n";
        }
	}

	print STDERR "$PNAME: getParam ($n shops)\n";
	
	return %shop;
}





#--------------------------------
#
# METHOD_NAME : createShinkiNum
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: common.shop_wordから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub createShinkiNum{

	my ($con,%shop) = @_;
	my $n = 0;
	
	
	# shopのnew_mark_limitがshop_wordのCLT006.start_dateの役目になっている
	my $st = $con->prepare(qq{
		select 
			date_format(new_mark_limit,'%Y-%m-%d %T') as new_mark_limit
		from 
			restaurant.shop
		where 
			id = ?
			and new_mark_limit >= (now() + interval 21 day)
			and new_mark_limit <= (now() + interval 365 day)
		});
	
	
	# 1件ずつ処理version
	foreach my $sid (keys %shop){
	
		# あらかじめ0を設定(新規がある店舗のみ0以上に)
		$shop{$sid}->{shinki} = 0;
	
		$st->bind_param(1,$sid);
	
		if ($st->execute) {
			while (my ($start_date) = $st->fetchrow_array) {

				my ($year, $month, $day, $hour, $min, $sec) = split(/[\-\s:]/,$start_date);
			
				$month = $month - 1;
				
				# 新着対応後
				#my $epoch_day =  int(timelocal($sec, $min, $hour, $day, $month, $year) / 86400);
				
				my $epoch_day = timelocal($sec, $min, $hour, $day, $month, $year);
				$shop{$sid}->{shinki} = $epoch_day;
				
				$n++;
			}
			$st->finish;
		}
		
	}
		
	print STDERR "$PNAME: createShinkiNum ($n shops)\n";
	
	return %shop;
}




#--------------------------------
#
# METHOD_NAME : createShinchakuNum
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: 新着値の設定
#
#--------------------------------
sub createShinchakuNum{

	my ($con,%shop) = @_;
	
	print STDERR "$PNAME: checkShinchaku START\n";
	
	# Statement用変数
	my $st = "";
	
	my $n = 0;

	foreach my $sid (keys %shop){
	
		if($shop{$sid}->{shinki}){
			next;
		}
	
		# 新着ワードチェック
		$st = $con->prepare(qq{
			
			select 
				sid
			from
				common.shop_word
			where 
				sid = ?
				and wid = 'SVF154'
				and state = 'A'
			
		});
		
		$st->bind_param(1,$sid);
		
		if ($st->execute) {
			while (my ($sid) = $st->fetchrow_array) {
			
				my $file = substr(md5_hex($sid),0,2) . "/$sid";
				my $xml_file = $XML_DIR . $file . ".xml";
				my $rst = `grep rs_priority $xml_file 2> /dev/null`;
				
				if($rst =~ /<rs_priority>([0-9]+)<\/rs_priority>/){
				
					#my $time = time; # エポックタイムの取得
					my ($sec,$min,$hour,$day,$month,$year,$wdy,$yday) = localtime(time());
					my $time = timelocal(0,0,0,$day,$month,$year);
					
					# rs_priorityの値と現在日時のエポックタイムを比べる
					if($1 < $time){
						$shop{$sid}->{shinki} = $time;
						$n++;
					}else{
						#rs_priorityの値の方が大きい場合はrs_priorityの値にする
						$shop{$sid}->{shinki} = $1;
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
# METHOD_NAME : createMemberNum
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.shopから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub createMemberNum{


	my ($con, %shop) = @_;
	my $n = 0;
	
	
	# 仕様変更 07.02.18 Sano
	#my $st = $con->prepare(qq{
	#	
	#	select 
	#		sid
	#	from
	#		common.shop_word
	#	where 
	#		sid = ?
	#		and wid in ('CLT001','CLT010','CLT002')
	#		and state = 'A'
	#	
	#});
	
	my $st = $con->prepare(qq{
		
		select 
			sid
		from
			common.shop_word
		where 
			sid = ?
			and wid = 'CLT001'
			and state = 'A'
		
	});
	
	
	# 1件ずつ処理version
	foreach my $sid (keys %shop){
	
		if($sid =~ /^2/){
			$shop{$sid}->{order} = 100;
			next;
		}elsif($sid =~ /^3/){
			$shop{$sid}->{order} = -100;
			next;
		}else{
			$shop{$sid}->{order} = 200;
		}
		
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
				
				$n++;
			}
		$st->finish;
		}
	}
	print STDERR "$PNAME: createMemberNum ($n shops)\n";
	
	return %shop;
}



#--------------------------------
#
# METHOD_NAME : createRandomNum
#
# PARAM1: DB接続
# PARAM2: 日付情報ハッシュ
# PARAM3: ショップ情報ハッシュ
# RETURN: 更新対象のIDを保存したハッシュ
# 機能	: restaurant.shop_infoから
#		  更新対象のお店IDの取得
#
#--------------------------------
sub createRandomNum{


	my (%shop) = @_;
	
	#日時の取得
	my ($sec,$min,$hour,$mday,$mon,$year,$wday) = localtime();

	#日時の調整
	$mon++;#月数には1を足す。
	$year = 1900+$year;#年数には、1900を足す。
	$mon = sprintf("%.2d",$mon);#2桁表示に統一する。
	$mday = sprintf("%.2d",$mday);
	
	my $n = 0;
	
	# ランダム値の作成
	foreach my $id (keys %shop) {
	
		my $_o = substr(md5_hex(sprintf("%s%s", $id, $year.$mon.$mday)),0,6);
		my $order = hex("0x".$_o);
		
		$shop{$id}->{shuffle} = $order;
		
		$n++;
	
	}
	
	print STDERR "$PNAME: setShuffleOrder END ($n shops)\n";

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
	#my $st = $con->prepare(qq{
	#		 select  /*+ INDEX(W SHOP_WORD_PKY) RULE */
	#		wid 
	#		 from 
	#		common.SHOP_WORD W
	#		 where 
	#		sid = ? 
	#		  and 
	#		wid like 'RNK%' 
	#		  and 
	#		state='A'
	#		}); 
	
	foreach my $id (keys %shop){
	my $st = $con->prepare(qq{
		 select 
		wid 
		 from 
		common.SHOP_WORD W
		 where 
		sid = '$id' 
		  and 
		wid like 'RNK%' 
		  and 
		state='A'
		}); 
		#$st->bind_param(1,$id);
        	if($st->execute){
			my $wid = $st->fetchrow_array;
			my $rand = int(rand(999999));
			my $order = "";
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

         }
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

	my ($con,%shop) = @_;

	my $n = 0;
		
	
	foreach my $sid (keys %shop) {
		
		my $random = $shop{$sid}->{shuffle};
		my $member = $shop{$sid}->{order};
		my $shinki = $shop{$sid}->{shinki};
		if($CAT_ORDER_RNK eq 1){
			my $random_cat = $shop{$sid}->{shuffle_cat};
			print "$sid,1,$random,$shinki,$member,$random_cat\n";
		}else{
			print "$sid,1,$random,$shinki,$member\n";
		}
		$n++;
	}

	print STDERR "$PNAME: outputWord END ($n shops)\n";

	return $n;

}
