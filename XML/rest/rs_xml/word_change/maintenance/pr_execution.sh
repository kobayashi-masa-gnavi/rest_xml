#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8


host=`hostname`
pname=pr_execution.sh

log=/home/www/batch/log/XML/rest/rs_xml/word_change/maintenance

old_log=$log/$pname.`date --date '7 days ago' "+%Y%m%d"`

cd /home/www/batch/bin/XML/rest/rs_xml/word_change/maintenance

start=`date "+%Y-%m-%d %H:%M"`
(
    echo "-------- (`date "+%Y-%m-%d %H:%M"`)"
    if ln -s $pname $log/$pname.lock; then
	   cat pr_search_shop_id.txt | perl ./pr_option.pl | php /home/www/batch/bin/XML/rest/shop/Make_pr_search_xml.php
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
