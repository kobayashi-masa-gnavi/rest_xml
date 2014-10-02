#!/usr/bin/perl -w

###########################################################
#
#	title	:pr_option.pl
#	
#	機能	:XMLファイルの更新対象ファイルのピックアップ
#
#
#---------------------------------------------------------
#	Note
#	07-06-20 : Seki New Release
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

my $PNAME = "pr_option.pl";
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
	
	my %shop = ();
	my $n = 0;
	
	%shop = &getParam();

	$n = &outputWord(%shop);
	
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

	my (%shop) = @_;

	my $n = 0;
		
	
	foreach my $sid (keys %shop) {
		
		print "$sid,AB\n";
		
		$n++;
	}

	print STDERR "$PNAME: outputWord END ($n shops)\n";

	return $n;

}
