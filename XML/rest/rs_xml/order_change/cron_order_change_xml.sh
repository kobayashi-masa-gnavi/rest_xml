#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8
pname=cron_order_change_xml.sh
export PATH LANG pname


host=`hostname`
log=/home/www/batch/log/XML/rest/rs_xml/order_change

old_log=$log/$pname.`date --date '7 days ago' "+%Y%m%d"`
PHP=/usr/local/php56/bin/php

source '/home/www/batch/bin/XML/rest/rs_xml/log/logger.sh'

cd /home/www/batch/bin/XML/rest/rs_xml/order_change

start=`date "+%Y-%m-%d %H:%M"`
(
    echo "-------- (`date "+%Y-%m-%d %H:%M"`)"
    createLog info "running"
    if ln -s $pname $log/$pname.lock; then
	if [ ! -x "$PHP" ]; then
	    echo "[ERROR] php executable not found: $PHP"
	    createLog error "php executable not found: $PHP"
	    rm -f $log/$pname.lock
	    exit 1
	fi
	./order_change_xml.pl | split -l 2000 - $log/$pname.tmp.
	if [ -f $log/$pname.tmp.aa ]; then
	    for i in $log/$pname.tmp.*
	    do
	      cat $i | $PHP /home/www/batch/bin/XML/rest/shop/Make_rs_search_xml.php | $PHP /home/www/batch/bin/XML/rest/shop/xml_control_update.php 
	    done
	    rm -f $log/$pname.tmp.*
	fi
	rm -f $log/$pname.lock
    else
	echo 'already running'
	createLog warning 'already running'
    fi
    echo "end (`date "+%Y-%m-%d %H:%M"`)"
    createLog info "end (`date "+%Y-%m-%d %H:%M"`)"
) 2>&1 |
while read msg;
do
    echo `date "+%Y-%m-%d %H:%M:%S "`"$host $msg" >> $log/$pname.`date "+%Y%m%d"`
done

$PHP /home/www/batch/bin/XML/rest/rs_xml/order_change/end_mail.php

if [ -f $old_log ]; then
	rm -f $old_log
fi
