#!/usr/bin/perl -w

use strict;
use utf8;
use Encode qw/decode encode/;
use Digest::MD5 qw(md5_hex);
use Time::Local;

require '/home/www/batch/bin/XML/rest/rs_xml/db.pl';

my $PNAME = "order_change_shinchaku.pl";

my $svfcp = 'SVF154';

#######################
&main();
exit();
#######################

sub main{

	print STDERR "$PNAME: start\n";
	
	my $restdb = db::open('restdb');
	
	my $n = 0;

	#$d = &getRunDate($restdb)

	my %shops = &getTargetShop($restdb);

	$n = &outputData($restdb, %shops);

	$restdb->disconnect;
	print STDERR "$PNAME: end (total $n)\n";

}

# 対象店舗を取得する
sub getTargetShop{

	my ($con) = @_;
	
	print STDERR "$PNAME: getTargetShop START\n";
	
	# Statement用変数
	my $st = "";
	
	my $n = 0;
	my %shops;

	$st = $con->prepare(qq{
		
		select 
                        sw.sid, 
                        sl.new_mark_limit 
                from 
                        common.shop_word sw
                left join(
                		select
                                id,
                                new_mark_limit
                        from 
                                restaurant.shop
                        where 
                                 new_mark_limit >= (now() + interval 21 day) and
                                new_mark_limit <= (now() + interval 365 day)
                        ) as sl
                on sw.sid = sl.id
                where 
                        wid = ?
                        and state = 'A' 
                        and updatedate < NOW()
		
	});
	$st->bind_param(1,$svfcp);
	
	if ($st->execute) {
		while (my ($sid,$new_mark_limit) = $st->fetchrow_array) {
			
			$shops{$sid}->{sid} = $sid;
#print $sid . "\n";
			if($new_mark_limit){
				my ($year, $month, $day, $hour, $min, $sec) = split(/[\-\s:]/,$new_mark_limit);
				$month = $month - 1;
				my $epoch_day = timelocal($sec, $min, $hour, $day, $month, $year);
				$shops{$sid}->{new_mark_limit} = $epoch_day;
			}else{
				$shops{$sid}->{new_mark_limit} = 0;
			}
		}
	$st->finish;
	}
	
	

	return %shops;
}

sub outputData{

	print STDERR "$PNAME: outputData START\n";

	my ($con,%shops) = @_;

	my $n = 0;
	my $rs_priorty = 0;
	
	my ($sec,$min,$hour,$day,$month,$year,$wdy,$yday) = localtime(time());
	my $shinki = timelocal(0,0,0,$day,$month,$year);

	foreach my $sid (keys %shops) {
		
		if($shinki < $shops{$sid}->{new_mark_limit}){
			$rs_priorty = $shops{$sid}->{new_mark_limit};
		}else{
			$rs_priorty = $shinki;
		}
		print "$sid,5,,$rs_priorty,,\n";
		$n++;
	}

	return $n;

}
