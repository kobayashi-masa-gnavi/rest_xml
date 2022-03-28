#!/usr/bin/perl -w

use strict;
use utf8;
use Encode qw/decode encode/;
use Digest::MD5 qw(md5_hex);
use Time::Local;

require '/home/www/batch/bin/XML/rest/rs_xml/db.pl';

my $PNAME = "set_sinchaku_flg.pl"; #仮

my $svfcp = 'SVF154';

#######################
&main();
exit();
#######################

sub main{

	print STDERR "$PNAME: start\n";
	
	my $aws_aurora = db::open('aws_aurora');
	
	my $n = 0;

	my $date = datetime(time());

	my $d = &getLastDate($aws_aurora);

	resetWord($aws_aurora);
	my %words = &getWordDate($aws_aurora,$d);
	$n = &setWordDate($aws_aurora,%words);

	setLastDate($aws_aurora,$date);

	$aws_aurora->disconnect;
	print STDERR "$PNAME: end (total $n)\n";

}

# SVF015更新日保存用WORDを'X'で更新する
sub resetWord{

	my ($con) = @_;
	my $n = 0;

	# Statement用変数
	my $st = "";

	print STDERR "$PNAME: resetWord START\n";
	
	$st = $con->prepare(qq{
		
		update 
			common.shop_word 
		set 
			state = 'X' 
		where 
			wid = ? 
			and state = 'A' 
		
	});
	
	$st->bind_param(1,$svfcp);
	$st->execute;
	$st->finish;
}


# SVF015の更新日時を取得する
sub getWordDate{

	my ($con,$date) = @_;
	
	print STDERR "$PNAME: getWordDate START\n";
	
	# Statement用変数
	my $st = "";
	
	my $n = 0;
	my %words;

	$st = $con->prepare(qq{
		
		select 
			sid, 
			to_char(updatedate,'yyyy-mm-dd hh24:mi:ss') as updatedate 
		from 
			common.shop_word 
		where 
			wid = 'SVF015' 
			and state = 'A' 
			and updatedate >= ? 
		
	});
		$st->bind_param(1,$date);
	
	if ($st->execute) {
		while (my ($sid,$updatedate) = $st->fetchrow_array) {
			
			$words{$sid}->{updatedate} = $updatedate;
		}
	$st->finish;
	}
	
	

	return %words;
}

# SVF015の更新日時をコピーする
sub setWordDate{

	my ($con,%words) = @_;
	
	print STDERR "$PNAME: setWordDate START\n";
	
	# Statement用変数
	my $st = "";
	
	my $n = 0;

	foreach my $sid (keys %words) {
		
		$st = $con->prepare(qq{
			
			MERGE INTO 
				common.shop_word 
			USING DUAL ON 
				(sid = ? AND wid = ?) 
			WHEN MATCHED THEN 
				UPDATE SET 
					state='A', 
					updatedate=?, 
					update_user='order_change' 
			WHEN NOT MATCHED THEN 
				INSERT 
					(sid,wid,state,registdate,regist_user,updatedate,update_user) 
			VALUES 
					(?,?,'A',SYSTIMESTAMP,'order_change',?,'order_change') 
			
		});
		
		$st->bind_param(1,$sid);
		$st->bind_param(2,$svfcp);

		$st->bind_param(3,$words{$sid}->{updatedate});

		$st->bind_param(4,$sid);
		$st->bind_param(5,$svfcp);
		$st->bind_param(6,$words{$sid}->{updatedate});

		$st->execute;
		$st->finish;
		
		$n++;
	}
	
	return $n;

}


# 前回実行日時を取得する
sub getLastDate{

	my ($con) = @_;
	
	print STDERR "$PNAME: getLastDate START\n";
	
	# Statement用変数
	my $st = "";
	my $lastdate;
	
	$st = $con->prepare(qq{
		
		select 
			to_char(updatedate,'yyyy-mm-dd hh24:mi:ss') as updatedate 
		from 
			common.word 
		where 
			wid = 'SYS020' 
	});
	
	if ($st->execute) {
		$lastdate = $st->fetchrow_array;
		$st->finish;
	}
	
	if(!$lastdate){
		#取得できなかった場合
		$lastdate = datetime(time() - (24 * 60 * 60));
	}

	print STDERR "$PNAME: LastDate:{$lastdate}\n";

	return $lastdate;
}

# 実行日時を更新する
sub setLastDate{

	my ($con,$date) = @_;
	
	print STDERR "$PNAME: setLastDate START\n";
	
	# Statement用変数
	my $st = "";
	my $lastdate;
	
	$st = $con->prepare(qq{
		
		update 
			common.word 
		set 
			updatedate = to_date(?,'yy-mm-dd hh24:mi:ss')
		where 
			wid = 'SYS020' 
	});
	
	$st->bind_param(1,$date);
	$st->execute;
	$st->finish;

	return 0;
}

# yyyy-mm-dd hh24:mi:ssに整形
sub datetime {
	my ($t) = @_;
	my ($s, $mi, $h, $d, $m, $y) = (localtime($t))[0,1,2,3,4,5];
	sprintf("%04d-%02d-%02d %02d:%02d:%02d", $y + 1900, $m + 1, $d, $h, $mi, $s);
}
