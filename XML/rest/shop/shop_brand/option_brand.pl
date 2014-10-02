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

# [入出力関連] 出力の自動フラッシュ
# 0 以外が代入されると出力をバッファリングしなくなります。
$| = 1;

my $PNAME = "option_shoubun.pl";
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
	
	my $ora = db::open('test_ora');
	
	my %shop = ();
	my $n = 0;
	
	%shop = &getParam();
	
	# 各テーブルのデータ変更をチェック
	%shop = &createShinkiNum($ora, %shop);
	# 新着値の生成(新着システムリリースまで)
	%shop = &createShinchakuNum($ora, %shop);
	%shop = &createMemberNum($ora, %shop);
	%shop = &createRandomNum(%shop);


	$n = &outputWord($ora, %shop);
	
	$ora->disconnect;
	print STDERR "$PNAME: end (total $n shops)\n";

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
		$shop{$_}->{update} = 1;
	
		print STDERR "shop id : $_ \n";
	
		$n++;
	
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
			to_char(new_mark_limit,'yyyy-mm-dd hh24:mi:ss') as new_mark_limit
		from 
			restaurant.shop
		where 
			id = ?
			and new_mark_limit >= sysdate + 21
			and new_mark_limit <= sysdate + 365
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
						$shop{$sid}->{shinki} = $time;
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
		
		print "$sid,1,$random,-100,$member\n";
		print STDERR "$sid,1,$random,-100,$member\n";
		
		$n++;
	}

	print STDERR "$PNAME: outputWord END ($n shops)\n";

	return $n;

}
