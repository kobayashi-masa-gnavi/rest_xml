#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8
export PATH LANG
export ORACLE_BASE=/usr/local/oracle
export ORACLE_HOME=/usr/local/oracle
export NLS_LANG=Japanese_Japan.UTF8
export ORACLE_SID=GNAVIDB.GNAVI.CO.JP


host=`hostname`
pname=execution_one.sh

log=/home/www/batch/log/XML/rest/rs_xml/word_change/maintenance
#log=/home/crossnet08/cron_xml/word_change

old_log=$log/$pname.`date --date '7 days ago' "+%Y%m%d"`

cd /home/www/batch/bin/XML/rest/rs_xml/word_change/maintenance
#cd /home/crossnet08/cron_xml/word_change

if [ $# -ne 1 ] ; then
	echo " non args! need shop ID!!"
else
	start=`date "+%Y-%m-%d %H:%M"`
	(
	    echo "-------- (`date "+%Y-%m-%d %H:%M"`)"
	    echo "USER:"`logname`
	    if ln -s $pname $log/$pname.new.lock; then
		   echo "$1" | perl ../option.pl | php /home/www/batch/bin/XML/rest/shop/Make_rs_search_xml.php | php /home/www/batch/bin/XML/rest/shop/xml_control_update.php
		rm -f $log/$pname.new.lock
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
fi
