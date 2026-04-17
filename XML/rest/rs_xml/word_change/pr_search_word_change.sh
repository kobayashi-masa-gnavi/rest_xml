#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8
pname=pr_search_word_change.sh
export PATH LANG pname

host=`hostname`

log=/home/www/batch/log/XML/rest/rs_xml/word_change

old_log=$log/$pname.`date --date '7 days ago' "+%Y%m%d"`
PHP=/usr/local/php56/bin/php

source '/home/www/batch/bin/XML/rest/rs_xml/log/logger.sh'

cd /home/www/batch/bin/XML/rest/rs_xml/word_change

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
	perl ./pr_search_word_change.pl | split -l 1000 - $log/$pname.tmp.
	if [ -f $log/$pname.tmp.aa ]; then
	    count=0
	    for i in $log/$pname.tmp.*
	    do
			ARRAY[$count]=$i
			count=`expr $count + 1`
	    done
	    
	    i=0
	    while (($i < $count))
	    do
	    	cat ${ARRAY[$i]} | $PHP /home/www/batch/bin/XML/rest/shop/Make_pr_search_xml.php &
	    	j=`expr $i + 1`
	    	if [ $j -lt $count ]; then
	    		cat ${ARRAY[$j]} | $PHP /home/www/batch/bin/XML/rest/shop/Make_pr_search_xml.php
	    	fi
	    	i=`expr $i + 2`
	    	
	    done
	    
	    sleep 10s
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

if [ -f $old_log ]; then
	rm -f $old_log
fi


	      
