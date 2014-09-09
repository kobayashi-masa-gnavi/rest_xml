#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8
export PATH LANG
export ORACLE_BASE=/usr/local/oracle/
export ORACLE_HOME=/usr/local/oracle/
export NLS_LANG=Japanese_Japan.UTF8
export ORACLE_SID=batch


host=`hostname`
pname=cron_order_change_xml.sh
log=/home/www/batch/log/XML/rest/rs_xml/order_change

old_log=$log/$pname.`date --date '7 days ago' "+%Y%m%d"`

cd /home/www/batch/bin/XML/rest/rs_xml/order_change
#cd /home/crossnet08/cron_xml/order_change

start=`date "+%Y-%m-%d %H:%M"`
(
    echo "-------- (`date "+%Y-%m-%d %H:%M"`)"
    if ln -s $pname $log/$pname.lock; then
	./order_change_xml.pl | split -l 2000 - $log/$pname.tmp.
	if [ -f $log/$pname.tmp.aa ]; then
	    for i in $log/$pname.tmp.*
	    do
	      cat $i | php /home/www/batch/bin/XML/rest/shop/Make_rs_search_xml.php | php /home/www/batch/bin/XML/rest/shop/xml_control_update.php 
	    done
	    rm -f $log/$pname.tmp.*
	fi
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

# 2013/06/17 リニューアルにて新着廃止
#(
#	perl /home/www/batch/bin/XML/rest/rs_xml/order_change/order_change_shinchaku.pl | php /home/www/batch/bin/XML/rest/shop/M#ake_rs_search_xml.php | php /home/www/batch/bin/XML/rest/shop/xml_control_update.php 
#) 2>&1 |
#while read msg;
#do
#    echo `date "+%Y-%m-%d %H:%M:%S "`"$host $msg" >> $log/$pname.`date "+%Y%m%d"`
#done

php /home/www/batch/bin/XML/rest/rs_xml/order_change/end_mail.php

if [ -f $old_log ]; then
	rm -f $old_log
fi
