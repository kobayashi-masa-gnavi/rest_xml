package logger;

use strict;
use warnings;

# サービスID
use constant SERVICE_ID => '00122';

# ログを出力するアプリのタイプ
use constant TYPE => 'batch';

# アプリケーションログディレクトリ
use constant APP_LOG_FILE_DIR => '/home/log/php_app/';

# アプリケーションログファイル名
use constant LOG_FILE_NAME => 'application_%s.log';

sub new {
    my ($class, $serviceDetail) = @_;
    my $hostname = `hostname`;
    chomp($hostname);
    my $self = bless {
        serviceDetail => $serviceDetail,
        host          => $hostname,
        pid           => $$,
        userName      => (getpwuid($<))[0],
    }, $class;
    $self->{logFilePath} = APP_LOG_FILE_DIR . sprintf(LOG_FILE_NAME, $self->{userName});
    return $self;
}

sub error {
    my ($self, $message) = @_;
    $self->_log('error', $message);
}

sub warning {
    my ($self, $message) = @_;
    $self->_log('warning', $message);
}

sub info {
    my ($self, $message) = @_;
    $self->_log('info', $message);
}

sub _log {
    my ($self, $level, $message) = @_;
    my $logContent = $self->_getLogContent($level, $message);
    open(my $logFile, '>>', $self->{logFilePath}) or die "Cannot open log file: $!";
    print $logFile $logContent;
    close $logFile;
}

sub _getLogContent {
    my ($self, $level, $message) = @_;
    my $logFormat = "time:%s\tservice_id:%s\tlevel:%s\thost:%s\tpid:%s\tuser:%s\tservice_detail:%s\ttype:%s\tmessage:%s\n";
    my $messageContent = $message;
    $messageContent =~ s/[\n\r\t]/ /g;
    my ($sec, $min, $hour, $mday, $mon, $year) = (localtime)[0, 1, 2, 3, 4, 5];
    $year += 1900;
    $mon++; 
    my $time = sprintf("%04d-%02d-%02d %02d:%02d:%02d", $year, $mon, $mday, $hour, $min, $sec);
    my @args = (
        $time,
        SERVICE_ID,
        $level,
        $self->{host},
        $self->{pid},
        $self->{userName},
        $self->{serviceDetail},
        TYPE,
        $messageContent,
    );
    return sprintf($logFormat, @args);
}

1;
