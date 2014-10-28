#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8
export PATH LANG
export ORACLE_BASE=/usr/local/oracle/instantclient10_1
export ORACLE_HOME=/usr/local/oracle/instantclient10_1
export NLS_LANG=Japanese_Japan.UTF8
export ORACLE_SID=GNAVIDB.GNAVI.CO.JP


host=`hostname`
pname=execution_word.sh

log=/home/www/batch/log/XML/rest/rs_xml/word_change/maintenance
#log=/home/crossnet08/cron_xml/word_change

old_log=$log/$pname.`date --date '7 days ago' "+%Y%m%d"`

cd /home/www/batch/bin/XML/rest/rs_xml/word_change/maintenance
#cd /home/crossnet08/cron_xml/word_change

start=`date "+%Y-%m-%d %H:%M"`
(
    echo "-------- (`date "+%Y-%m-%d %H:%M"`)"
    if ln -s $pname $log/$pname.lock; then
	   cat update_word_file.txt | php ../xml2word_execution.php | perl ../word_html.pl
	rm -f $log/$pname.lock
    else
	echo 'already running'
    fi
    echo "end (`date "+%Y-%m-%d %H:%M"`)"
) 2>&1 |
while read msg;
do
    echo `date "+%Y-%m-%d %H:%M:%S "`"$host $msg" >> $log/$pname.`date "+%Y%m%d"`
done

if [ -f $old_log ]; then
	rm -f $old_log
fi
