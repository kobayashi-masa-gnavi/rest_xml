#!/usr/bin/perl -w

use strict;
use utf8;
use CGI;
use File::Basename;
use Time::Local;

require '/home/www/rs/rss/divide.pl';

my $WORDDIR = "/home/www/rs/word";
my $WORDSPDIR = "/home/www/rs/word_sp";
my $CACHE = "/home/www/rs/cache";
my $PNAME = "word_html";

print STDERR "$PNAME: start\n";

my %n_html;

while (<STDIN>) {
    my %word;
#    if ($_ =~ /^[0-9a-f]{2}\/[0-9a-z][0-9]{6}\/(update|delete)$/) {
    if ($_ =~ /^[0-9a-f]{2}\/[0-9a-z]{4}[0-9]{3}\/(update|delete)$/) {
        print $_;
    }
    
    chop;
    my ($dir, $sid) = split(/\//);
    my $file = "$WORDDIR/$dir/$sid";
    if (-f $file) {
	getword($file, \%word);
    }
    my $file_sp = "$WORDSPDIR/$dir/$sid";
    if (-f $file_sp) {
	getword($file_sp, \%word);
    }
    if ($word{link}
	&& $word{title}
	&& $word{district}
	&& $word{subject}) {
	if ($word{district} >= 110 && $word{district} <= 200) {
	    my $words = words($sid, \%word);
	    rs($sid, \%word, $words);
	    rs_coupon($sid, \%word, $words);
	    rs_menu($sid, \%word, $words);
	    pr($sid, \%word, $words);
	    mpr($sid, \%word, $words);
	    mobile($sid, \%word, $words);
	    if ($sid =~ /^[2a-z]/ && $word{link} =~ /gnavi\.(co|joy\.ne)\.jp/) {
		lunch($sid, \%word, $words);
		lunch_coupon($sid, \%word, $words);
		lunch_menu($sid, \%word, $words);
	    }
	}
    }
}

foreach my $id (sort keys %n_html) {
    print STDERR "$PNAME: $id ($n_html{$id} pages)\n";
}

print STDERR "$PNAME: end\n";


sub getword {
    my ($file, $word) = @_;
    open(F, $file);
    binmode F, ":utf8";
    while (<F>) {
	chop;
	my ($wid, $value) = split(/\t/);
	$word->{$wid} = $value;
    }
    close(F);
}

sub rs {
    my ($sid, $word, $words) = @_;
    my $file = filename("rs$word->{district}", $word->{link});
    my $filx = filename("rx$word->{district}", $word->{link});
    if ($word->{subject} eq 'update') {
	my %html;
	$html{keywords} = $word->{keywords};
	$html{title} = title($word);
	$html{body} = desc_rs($sid, $word) . $words;
	if ($word->{CLT001} || !$word->{CLT003} || $word->{CLT004} ||
        $word->{CLT013} || $word->{CLT014} || $word->{SVF051} ||
		$word->{SVF050} || $word->{SVF052}) {
	    update_html($file, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	    unlink $filx;
	    $n_html{"rs$word->{district}"}++;
	} else {
	    update_html($filx, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	    unlink $file;
	    $n_html{"rx$word->{district}"}++;
	}
    } else {
	unlink $file;
	unlink $filx;
    }
}

sub rs_coupon {
    my ($sid, $word, $words) = @_;
    my $file = filename("rs_coupon$word->{district}", $word->{link});
    if ($word->{subject} eq 'update' && $word->{coupon_f}
	&& ($word->{coupon1} || $word->{coupon2} || $word->{coupon3})
	&& ($word->{CLT001} || !$word->{CLT003} || $word->{CLT004} ||
        $word->{CLT013} || $word->{CLT014} || $word->{SVF051} ||
		$word->{SVF050} || $word->{SVF052})) {
	my $coupon1 = $word->{coupon1} ? $word->{coupon1} : '';
	my $coupon2 = $word->{coupon2} ? $word->{coupon2} : '';
	my $coupon3 = $word->{coupon3} ? $word->{coupon3} : '';
	my %html;
	$html{title} = $word->{link};
	$html{body} = "$coupon1,$coupon2,$coupon3,\n" . $words;
	update_html($file, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	$n_html{"rs_coupon$word->{district}"}++;
    } else {
	unlink $file;
    }
}

sub rs_menu {
    my ($sid, $word, $words) = @_;
    my $file = filename("rs_menu$word->{district}", $word->{link});
    if ($word->{subject} eq 'update' && $word->{menu}
	&& ($word->{CLT001} || !$word->{CLT003} || $word->{CLT004} ||
        $word->{CLT013} || $word->{CLT014} || $word->{SVF051} ||
		$word->{SVF050} || $word->{SVF052})) {
	my %html;
	$html{title} = $word->{link};
	$html{body} = menu2($word->{menu}) . $words;
	update_html($file, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	$n_html{"rs_menu$word->{district}"}++;
    } else {
	unlink $file;
    }
}

sub pr {
    my ($sid, $word, $words) = @_;
    my $file = filename("pr$word->{district}", $word->{link});
    if ($word->{subject} eq 'update' && $word->{textbanner}) {
	my %html;
	$html{keywords} = $word->{keywords};
	$html{title} = title($word);
	$html{body} = desc_pr($sid, $word) . $words;
	update_html($file, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	$n_html{"pr$word->{district}"}++;
    } else {
	unlink $file;
    }
}

sub mpr {
    my ($sid, $word, $words) = @_;
    my $file = filename("mpr$word->{district}", $word->{link});
    if ($word->{subject} eq 'update' && $word->{textbanner_mobile}) {
	my %html;
	$html{keywords} = $word->{keywords};
	$html{title} = title($word);
	$html{body} = desc_mpr($sid, $word) . $words;
	update_html($file, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	$n_html{"mpr$word->{district}"}++;
    } else {
	unlink $file;
    }
}

sub lunch {
    my ($sid, $word, $words) = @_;
    my $file = filename("lunch$word->{district}", $word->{link});
    my $filx = filename("luncx$word->{district}", $word->{link});
    my $file0 = $file;
    my $filx0 = $filx;
    my $date = $word->{date};
    if ($word->{lunch_f}) {
	$file = lunch_filename($file);
	$filx = lunch_filename($filx);
    } else {
	$file0 = lunch_filename($file);
	$filx0 = lunch_filename($filx);
	# 非ランチ契約店は、契約店に対し下位にする。
	my $y = int(substr($date, 0, 4)) - 4;
	$date = sprintf("%04d%s", $y, substr($date, 4));
    }
    if ($word->{subject} eq 'update' && ($word->{lunch_f} || $word->{lunchtime_f})) {
	my %html;
	$html{keywords} = $word->{lunch_keywords};
	$html{title} = title($word);
	$html{body} = desc_lunch($sid, $word) . $words;
	if ($word->{CLT001} || !$word->{CLT003} || $word->{CLT004} || 
        $word->{CLT013} || $word->{CLT014} || $word->{SVF051} || 
		$word->{SVF050} || $word->{SVF052} ||
        $word->{lunch_f}) {
	    update_html($file, \%html, $date, $word->{CLT008} || $word->{SVF015});
	    unlink $filx;
	    $n_html{"lunch$word->{district}"}++;
	} else {
	    update_html($filx, \%html, $date, $word->{CLT008} || $word->{SVF015});
	    unlink $file;
	    $n_html{"luncx$word->{district}"}++;
	}
    } else {
	unlink $file;
	unlink $filx;
    }
    if ($sid =~ /^[a-z]/) {
	unlink $file0;
	unlink $filx0;
    }
}

sub lunch_coupon {
    my ($sid, $word, $words) = @_;
    my $file = filename("lunch_coupon$word->{district}", $word->{link});
    $file = lunch_filename($file);
    if ($word->{subject} eq 'update' && $word->{lunch_f} && $word->{lunch_coupon_f}
	&& ($word->{lunch_coupon1} || $word->{lunch_coupon2} || $word->{lunch_coupon3})) {
	my $coupon1 = $word->{lunch_coupon1} ? $word->{lunch_coupon1} : '';
	my $coupon2 = $word->{lunch_coupon2} ? $word->{lunch_coupon2} : '';
	my $coupon3 = $word->{lunch_coupon3} ? $word->{lunch_coupon3} : '';
	my %html;
	$html{title} = $word->{link};
	$html{body} = "$coupon1,$coupon2,$coupon3,\n" . $words;
	update_html($file, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	$n_html{"lunch_coupon$word->{district}"}++;
    } else {
	unlink $file;
    }
}

sub lunch_menu {
    my ($sid, $word, $words) = @_;
# レストラン共通使用のメニューはmenub(めにゅぶ)と命名する。
    my $file = filename("lunch_menub$word->{district}", $word->{link});
    $file = lunch_filename($file);
    if ($word->{subject} eq 'update' && $word->{lunch_f} && $word->{lunchmenu}) {
	my %html;
	$html{title} = $word->{link};
	$html{body} = menu2($word->{lunchmenu}) . $words;
	update_html($file, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	$n_html{"lunch_menub$word->{district}"}++;
    } else {
	unlink $file;
    }
}

sub mobile {
    my ($sid, $word, $words) = @_;
    my $file = filename("mobile$word->{district}", $word->{link});
    if ($word->{subject} eq 'update' && $word->{SVF003}) {
	my %html;
	$html{keywords} = $word->{address};
	$html{title} = title($word);
	$html{body} = desc_mobile($sid, $word) . $words;
	update_html($file, \%html, $word->{date}, $word->{CLT008} || $word->{SVF015});
	$n_html{"mobile$word->{district}"}++;
    } else {
	unlink $file;
    }
}

sub title {
    my ($word) = @_;
    my $title = CGI::escapeHTML($word->{title});
    if ($word->{kana}) {
	my $kata = $word->{kana};
	my $hira = $kata;
	$hira =~ tr/ァ-ン/ぁ-ん/;
	$title .= "<HR>$kata<HR>$hira";
    }
    $title;
}

sub desc_rs {
    my ($sid, $word) = @_;
    my $desc = $sid;
    $desc .= ',' . ($word->{new} ? '1' : '');
    $desc .= ',' . ($word->{renew} ? '1' : '');
    $desc .= ',' . ($word->{coupon_f} ? '1' : '');
    $desc .= ',' . ((($word->{i_coupon_f} || $word->{sp_coupon}) && $word->{coupon_f}) ? '1' : '');
    $desc .= ',' . ($word->{lunch_coupon_f} ? '1' : '');
    $desc .= ',' . ($word->{lunch_f} ? '1' : '');
    $desc .= ',' . ($word->{reservation_f} ? '1' : '');
    $desc .= ',' . ($word->{bbs_f} ? '1' : '');
    $desc .= ',' . ($word->{post_f} ? '1' : '');
    $desc .= ',' . ($word->{SVF015} ? '1' : '');
    #$desc .= ',' . (($word->{CLT001} && !$word->{non_thumb_f} && !$word->{CLT013} && !$word->{CLT014}) ? '1' : '');
    $desc .= ',' . (($word->{CLT001} && !$word->{CLT013} && !$word->{CLT014}) ? '1' : '');
    #$desc .= ',' . (($word->{CLT001} && !$word->{non_thumb_f}) ? '1' : '');
    $desc .= ',' . ($word->{category} ? $word->{category} : '');
    $desc .= ',' . ($word->{station} ? $word->{station} : '');
    $desc .= ",\n" . ($word->{pr50} ? $word->{pr50} : '');
    $desc .= ',' . ($word->{walk} ? $word->{walk} : '');
    $desc .= ',' . ($word->{holiday} ? $word->{holiday} : '');
    $desc .= ',' . ($word->{address} ? $word->{address} : '');
    $desc .= ',' . ($word->{budget1} ? $word->{budget1} : '');
# 以下、荒野が始める。
    $desc .= ',' . ($word->{ensen_station} ? $word->{ensen_station} : '');
    $desc .= ',' . ($word->{ensen_line} ? $word->{ensen_line} : '');
    $desc .= ',' . ($word->{tokyu_station} ? $word->{tokyu_station} : '');
    $desc .= ',' . ($word->{tokyu_line} ? $word->{tokyu_line} : '');
    $desc .= ',' . ($word->{tobu_station} ? $word->{tobu_station} : '');
    $desc .= ',' . ($word->{tobu_line} ? $word->{tobu_line} : '');
    $desc .= ',' . ($word->{meitetsu_station} ? $word->{meitetsu_station} : '');
    $desc .= ',' . ($word->{meitetsu_line} ? $word->{meitetsu_line} : '');
    $desc .= ',' . ($word->{kintetsu_station} ? $word->{kintetsu_station} : '');
    $desc .= ',' . ($word->{kintetsu_line} ? $word->{kintetsu_line} : '');
    $desc .= ',' . ($word->{hankyu_station} ? $word->{hankyu_station} : '');
    $desc .= ',' . ($word->{hankyu_line} ? $word->{hankyu_line} : '');
    $desc .= ',' . ($word->{nankai_station} ? $word->{nankai_station} : '');
    $desc .= ',' . ($word->{nankai_line} ? $word->{nankai_line} : '');
    $desc .= ',' . ($word->{tel} ? $word->{tel} : '');
    $desc .= ',' . ($word->{hanshin_station} ? $word->{hanshin_station} : '');
    $desc .= ',' . ($word->{hanshin_line} ? $word->{hanshin_line} : '');
    $desc .= ',' . ($word->{capacity} ? $word->{capacity} : '');
    $desc .= ',' . ($word->{non_thumb_f} ? '1' : '');
    $desc .= ',' . ($word->{sp_coupon_f} ? '1' : '');
    $desc .= ',' . ($word->{coupon_weekend} ? $word->{coupon_weekend} : '');
    $desc .= ',' . ($word->{TABETIME001} ? '1' : '');
    $desc .= ',' . ($word->{TABETIME002} ? '1' : '');
    $desc .= ',' . ($word->{SVF045} ? '1' : '');
    $desc .= ',' . ($word->{hiroden_station} ? $word->{hiroden_station} : '');
    $desc .= ',' . ($word->{hiroden_line} ? $word->{hiroden_line} : '');
    $desc .= ',' . ($word->{seibu_station} ? $word->{seibu_station} : '');
    $desc .= ',' . ($word->{seibu_line} ? $word->{seibu_line} : '');
    $desc .= ',' . ($word->{keio_station} ? $word->{keio_station} : '');
    $desc .= ',' . ($word->{keio_line} ? $word->{keio_line} : '');
    $desc .= ',' . ($word->{SVF050} ? '1' : '');
    $desc .= ',' . ($word->{SVF08607} ? '1' : '');
    $desc .= ',' . ($word->{MTL112} ? '1' : '');
    $desc .= ',' . ($word->{uri_keyword1} ? $word->{uri_keyword1} : '');
    $desc .= ',' . ($word->{uri_keyword2} ? $word->{uri_keyword2} : '');
    $desc .= ',' . ($word->{uri_keyword3} ? $word->{uri_keyword3} : '');
    $desc .= ',' . ($word->{eco_f} ? '1' : '');
    $desc .= ",\n";
    $desc;
}

sub desc_pr {
    my ($sid, $word) = @_;
    my $desc = $sid;
    $desc .= ',' . ($word->{new} ? '1' : '');
    $desc .= ',' . ($word->{renew} ? '1' : '');
    $desc .= ',' . ($word->{coupon_f} ? '1' : '');
    $desc .= ',' . ((($word->{i_coupon_f} || $word->{sp_coupon}) && $word->{coupon_f}) ? '1' : '');
    $desc .= ',' . ($word->{lunch_coupon_f} ? '1' : '');
    $desc .= ',' . ($word->{lunch_f} ? '1' : '');
    $desc .= ',' . ($word->{reservation_f} ? '1' : '');
    $desc .= ',' . ($word->{bbs_f} ? '1' : '');
    $desc .= ',' . ($word->{post_f} ? '1' : '');
    $desc .= ',' . ($word->{SVF015} ? '1' : '');
    $desc .= ',' . ($word->{CLT001} ? '1' : '');
    $desc .= ',' . ($word->{category} ? $word->{category} : '');
    $desc .= ',' . ($word->{station} ? $word->{station} : '');
    my $pr50 = $word->{pr50};
    $pr50 = $word->{textbanner_pr50} if $word->{textbanner_pr50};
    $desc .= ",\n" . ($pr50 ? $pr50 : '');
    $desc .= ',' . ($word->{walk} ? $word->{walk} : '');
    $desc .= ',' . ($word->{holiday} ? $word->{holiday} : '');
    $desc .= ',' . ($word->{address} ? $word->{address} : '');
    $desc .= ',' . ($word->{budget1} ? $word->{budget1} : '');
    $desc .= ",\n";
    $desc;
}

sub desc_mpr {
    my ($sid, $word) = @_;
    my $desc = $sid;
    $desc .= ',' . ($word->{new} ? '1' : '');
    $desc .= ',' . ($word->{renew} ? '1' : '');
    $desc .= ',' . ($word->{coupon_f} ? '1' : '');
    $desc .= ',' . ((($word->{i_coupon_f} || $word->{sp_coupon}) && $word->{coupon_f}) ? '1' : '');
    $desc .= ',' . ($word->{lunch_coupon_f} ? '1' : '');
    $desc .= ',' . ($word->{lunch_f} ? '1' : '');
    $desc .= ',' . ($word->{reservation_f} ? '1' : '');
    $desc .= ',' . ($word->{bbs_f} ? '1' : '');
    $desc .= ',' . ($word->{post_f} ? '1' : '');
    $desc .= ',' . ($word->{SVF015} ? '1' : '');
    $desc .= ',' . ($word->{CLT001} ? '1' : '');
    $desc .= ',' . ($word->{category} ? $word->{category} : '');
    $desc .= ',' . ($word->{station} ? $word->{station} : '');
    my $pr50 = $word->{pr50};
    $pr50 = $word->{textbanner_mobile_pr50} if $word->{textbanner_mobile_pr50};
    $desc .= ",\n" . ($pr50 ? $pr50 : '');
    $desc .= ',' . ($word->{walk} ? $word->{walk} : '');
    $desc .= ',' . ($word->{holiday} ? $word->{holiday} : '');
    $desc .= ',' . ($word->{address} ? $word->{address} : '');
    $desc .= ',' . ($word->{budget1} ? $word->{budget1} : '');
    $desc .= ",\n";
    $desc;
}

sub desc_lunch {
    my ($sid, $word) = @_;
    my $desc = $sid;
    $desc .= ',' . ($word->{new} ? '1' : '');
    $desc .= ',' . ($word->{renew} ? '1' : '');
    $desc .= ',' . ($word->{coupon_f} ? '1' : '');
    $desc .= ',' . ((($word->{i_coupon_f} || $word->{sp_coupon}) && $word->{coupon_f}) ? '1' : '');
    $desc .= ',' . ($word->{lunch_coupon_f} ? '1' : '');
    $desc .= ',' . ($word->{lunch_f} ? '1' : '');
    $desc .= ',' . ($word->{reservation_f} ? '1' : '');
    $desc .= ',' . ($word->{lunch_bbs_f} ? '1' : '');
    $desc .= ',' . ($word->{post_f} ? '1' : '');
#    $desc .= ',' . ($word->{SVF015} ? '1' : '');
#    $desc .= ',' . ($word->{CLT001} ? '1' : '');
    $desc .= ',' . ($word->{category} ? $word->{category} : '');
    $desc .= ',' . ($word->{station} ? $word->{station} : '');
    my $pr50 = $word->{pr50};
    $pr50 = $word->{lunch_pr50} if $word->{lunch_pr50};
    $desc .= ",\n" . ($pr50 ? $pr50 : '');
    $desc .= ',' . ($word->{walk} ? $word->{walk} : '');
    $desc .= ',' . ($word->{holiday} ? $word->{holiday} : '');
    $desc .= ',' . ($word->{address} ? $word->{address} : '');
    $desc .= ',' . ($word->{budget1} ? $word->{budget1} : '');
# 以下、無法地帯。
    $desc .= ',' . ($word->{ensen_station} ? $word->{ensen_station} : '');
    $desc .= ',' . ($word->{ensen_line} ? $word->{ensen_line} : '');
    $desc .= ',' . ($word->{tokyu_station} ? $word->{tokyu_station} : '');
    $desc .= ',' . ($word->{tokyu_line} ? $word->{tokyu_line} : '');
    $desc .= ',' . ($word->{tobu_station} ? $word->{tobu_station} : '');
    $desc .= ',' . ($word->{tobu_line} ? $word->{tobu_line} : '');
    $desc .= ',' . ($word->{meitetsu_station} ? $word->{meitetsu_station} : '');
    $desc .= ',' . ($word->{meitetsu_line} ? $word->{meitetsu_line} : '');
    $desc .= ',' . ($word->{kintetsu_station} ? $word->{kintetsu_station} : '');
    $desc .= ',' . ($word->{kintetsu_line} ? $word->{kintetsu_line} : '');
    $desc .= ',' . ($word->{hankyu_station} ? $word->{hankyu_station} : '');
    $desc .= ',' . ($word->{hankyu_line} ? $word->{hankyu_line} : '');
    $desc .= ',' . ($word->{nankai_station} ? $word->{nankai_station} : '');
    $desc .= ',' . ($word->{nankai_line} ? $word->{nankai_line} : '');
    $desc .= ',' . ($word->{tel} ? $word->{tel} : '');
    $desc .= ',' . ($word->{TABETIME001} ? '1' : '');
    $desc .= ',' . ($word->{TABETIME002} ? '1' : '');
    $desc .= ",\n";
    $desc;
}

sub desc_mobile {
    my ($sid, $word) = @_;
    my $desc = $sid;
    $desc .= ',' . ($word->{new} ? '1' : '');
    $desc .= ',' . ($word->{renew} ? '1' : '');
    $desc .= ',' . ($word->{coupon_f} ? '1' : '');
    $desc .= ',' . ((($word->{i_coupon_f} || $word->{sp_coupon}) && $word->{coupon_f}) ? '1' : '');
    $desc .= ',' . ($word->{lunch_coupon_f} ? '1' : '');
    $desc .= ',' . ($word->{lunch_f} ? '1' : '');
    $desc .= ',' . ($word->{reservation_f} ? '1' : '');
    $desc .= ',' . ($word->{bbs_f} ? '1' : '');
    $desc .= ',' . ($word->{post_f} ? '1' : '');
    $desc .= ',' . ($word->{SVF015} ? '1' : '');
    $desc .= ',' . ($word->{CLT001} ? '1' : '');
    $desc .= ',' . ($word->{category} ? $word->{category} : '');
    $desc .= ',' . ($word->{station_name} ? $word->{station_name} : '');
    $desc .= ",\n" . ($word->{pr50} ? $word->{pr50} : '');
    $desc .= ',' . ($word->{walk} ? $word->{walk} : '');
    $desc .= ',' . ($word->{holiday} ? $word->{holiday} : '');
    $desc .= ',' . ($word->{address} ? $word->{address} : '');
    $desc .= ',' . ($word->{budget1} ? $word->{budget1} : '');
# 以下、もう知らない。
    $desc .= ',' . ($word->{ensen_station} ? $word->{ensen_station} : '');
    $desc .= ',' . ($word->{ensen_line} ? $word->{ensen_line} : '');
    $desc .= ',' . ($word->{store_hours} ? $word->{store_hours} : '');
    $desc .= ',' . ($word->{cwtav} ? "CWTAV$word->{cwtav}" : '');
    $desc .= ',' . ($word->{lat_ms} ? $word->{lat_ms} : '');
    $desc .= ',' . ($word->{lon_ms} ? $word->{lon_ms} : '');
    $desc .= ',' . ($word->{ensen_station} ? $word->{ensen_station} : '');
    $desc .= ',' . ($word->{ensen_line} ? $word->{ensen_line} : '');
    $desc .= ',' . ($word->{tokyu_station} ? $word->{tokyu_station} : '');
    $desc .= ',' . ($word->{tokyu_line} ? $word->{tokyu_line} : '');
    $desc .= ',' . ($word->{tobu_station} ? $word->{tobu_station} : '');
    $desc .= ',' . ($word->{tobu_line} ? $word->{tobu_line} : '');
    $desc .= ',' . ($word->{meitetsu_station} ? $word->{meitetsu_station} : '');
    $desc .= ',' . ($word->{meitetsu_line} ? $word->{meitetsu_line} : '');
    $desc .= ',' . ($word->{kintetsu_station} ? $word->{kintetsu_station} : '');
    $desc .= ',' . ($word->{kintetsu_line} ? $word->{kintetsu_line} : '');
    $desc .= ',' . ($word->{hankyu_station} ? $word->{hankyu_station} : '');
    $desc .= ',' . ($word->{hankyu_line} ? $word->{hankyu_line} : '');
    $desc .= ',' . ($word->{nankai_station} ? $word->{nankai_station} : '');
    $desc .= ',' . ($word->{nankai_line} ? $word->{nankai_line} : '');
    $desc .= ',' . ($word->{tel} ? $word->{tel} : '');
    $desc .= ',' . ($word->{sp_coupon_f} ? '1' : '');
    $desc .= ',' . ($word->{hiroden_station} ? $word->{hiroden_station} : '');
    $desc .= ',' . ($word->{hiroden_line} ? $word->{hiroden_line} : '');
    $desc .= ",\n";
    $desc;
}

sub words {
    my ($sid, $word) = @_;
    my $w = $sid;
    my $i = 1;
    foreach my $wid (keys %$word) {
	# 頭が大文字だったら検索ワード。
	if ($wid =~ /^[A-Z]/) {
	    if ($i % 8 == 0) {
		$w .= "\n";
	    } else {
		$w .= " ";
	    }
	    $w .= divide::A_Z($sid, $wid);
	    $i++;
	}
    }
    $w;
}

sub menu {
    my ($menu) = @_;
    if ($menu) {
	my %x;
	foreach my $i (split(/\f/, $menu)) {
	    $x{$i} = 1;
	}
	$menu = '';
	foreach my $i (keys %x) {
	    $menu .= "$i\n";
	}
    }
    $menu;
}

sub menu2 {
    my ($menu) = @_;
    my ($_menu) = '';
    if ($menu) {
        my %x;
        foreach my $i (split(/\f/, $menu)) {
            if (!exists($x{$i})) {
                $_menu .= "$i\n";
            }
            $x {$i} = 1;
        }
    }
    $_menu;
}


sub filename {
    my ($id, $link) = @_;
    my $file = "$CACHE/$id/file" . substr($link, 6);
    $file .= "index.html" if $file =~ /\/$/;
    $file;
}

sub lunch_filename {
    my ($file) = @_;
    $file =~ s/\/index\.html$/\/lunch\/index\.html/;
    $file;
}

sub update_html {
    my ($file, $html, $date, $date_update) = @_;
    my $mtime;
    $mtime = date_epoch($date) if $date;
    $mtime = (stat($file))[9] + 1 if -f $file && !$date_update;
    make_dir($file);
    my $keywords = $html->{keywords} ? CGI::escapeHTML($html->{keywords}) : '';
    my $title = $html->{title} ? $html->{title} : '';
    my $body = $html->{body} ? $html->{body} : '';
    if ($keywords) {
	$keywords = "\n<meta name=\"keywords\" content=\"$keywords\">";
    }
    my $content = <<EOF;
<html>
<head>
<meta name="mindsearch" content="__description_only__">
<meta http-equiv=Content-Type content="text/html; charset=EUC-JP">$keywords
<title>$title</title>
</head>
<body>
$body
</body>
</html>
EOF
    eval {
	open(F, ">$file");
	binmode F, ":encoding(euc-jp)";
    $content =~ s/\x{ff5e}/〜/gm;
    $content =~ s/\x{ff0d}/−/gm;
	print F $content;
	close(F);
    };
    if ($@) {
	print STDERR "$PNAME: $file: $@\n";
    }
    if ($mtime && -f $file) {
	utime($mtime, $mtime, $file);
    }
}

sub make_dir {
    my ($file) = @_;
    my $dir = dirname($file);
    if (! -d $dir) {
	my $path;
	foreach my $d (split(/\//, $dir)) {
	    $path .= "/$d";
	    mkdir $path if ! -d $path;
	}
    }
}

sub date_epoch {
    my ($date) = @_;
    my $year = substr($date, 0, 4) - 1900;
    my $month = substr($date, 5, 2) - 1;
    my $day = substr($date, 8, 2);
    my $hour = substr($date, 11, 2);
    my $min = substr($date, 14, 2);
    my $sec = substr($date, 17, 2);
    timelocal($sec, $min, $hour, $day, $month, $year);
}
