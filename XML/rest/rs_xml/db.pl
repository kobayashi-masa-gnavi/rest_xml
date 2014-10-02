package db;

use DBI;

my $ORACLE_TEST  = 'test-ora2';
my $ORACLE  = 'gnavidb.gnavi.co.jp';
my $PREMIUM_REAL = 'rdb';
my $XML_CTRL_TEST = 'test-db6';
my $XML_CTRL = 'bdb01a';
my $SUICA = 'db4';
my $REL_BUSINESS = 'fdb02a';

my %DB = (
  ora => {
      dbname => 'batch',
      user => 'restaurant_batch',
      passwd => 'M^TEPlb%',
      dbd => 'Oracle',
  },
#  premium_real => {
#      host => $PREMIUM_REAL,
#      dbname => 'premium_real',
#      user => 'postgres',
#  },
  xml_ctrl_test => {
      host => $XML_CTRL_TEST,
      dbname => 'xml_control',
      user => 'rs', passwd => 'G=S~xBiw',
      dbd => 'mysql',
  },
  xml_ctrl => {
      host => $XML_CTRL,
      dbname => 'xml_control',
      user => 'rs', passwd => 'G=S~xBiw',
      dbd => 'mysql',
  },
  # suica => {
  #     host => $SUICA,
  #     dbname => 'suica',
  #     user => 'suica', passwd => 'oYCTdUEI',
  #     dbd => 'mysql',
  # },
  rel_business => {
      host => $REL_BUSINESS,
      dbname => 'rel_business',
      user => 'rs', passwd => 'NKDJJ4-Y',
      dbd => 'mysql',
  },

);


sub open {
    my ($id) = @_;
    my $dbd = $DB{$id}->{dbd} ? $DB{$id}->{dbd} : 'Pg';
    my $host = $DB{$id}->{host} ? $DB{$id}->{host} : 'db1';
    my $port = $DB{$id}->{port};
    $port = $dbd eq 'mysql' ? 3306 : 5432 if !$port;
    my $dbname = $DB{$id}->{dbname} ? $DB{$id}->{dbname} : 'world';
    my $user = $DB{$id}->{user};
    my $passwd = $DB{$id}->{passwd} ? $DB{$id}->{passwd} : '';
    my $dbh = "";
    
    if($dbd ne 'Oracle'){
	    $dbh = DBI->connect("dbi:$dbd:dbname=$dbname;host=$host;port=$port",
				   $user, $passwd);
	}else{
		$dbh = DBI->connect("dbi:Oracle:$DB{$id}->{dbname}","$user","$passwd");
	}
    if ($dbd eq 'Pg') {
		# エラーは即死。AutoCommitを操作しつつevalを使うべし。
		$dbh->{RaiseError} = 1;
		$dbh->{PrintError} = 0;
#		$dbh->{pg_enable_utf8} = 1;
    } elsif ($dbd eq 'mysql') {
    	if($dbh){
			$dbh->{RaiseError} = 1;
			$dbh->{PrintError} = 0;
			$dbh->do("set names utf8");
		}
    } elsif ($dbh eq 'Oracle') {
    	$dbh->{RaiseError} = 1;
		$dbh->{PrintError} = 0;
    }
    $dbh;
}

1;
