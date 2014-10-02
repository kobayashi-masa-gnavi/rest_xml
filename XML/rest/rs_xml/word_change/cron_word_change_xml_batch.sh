#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8

export PATH LANG
export ORACLE_BASE=/usr/local/oracle

export ORACLE_HOME=/usr/local/oracle
export NLS_LANG=Japanese_Japan.UTF8
export ORACLE_SID=batch

host=`/bin/hostname`
pname=cron_word_change_xml_batch.sh
log=/home/www/batch/log/XML/rest/rs_xml/word_change
old_log=$log/$pname.`/bin/date --date '7 days ago' "+%Y%m%d"`

# ADD 2008/03/17
PHP=/usr/local/bin/php
PERL=/usr/bin/perl
CURRENT_DIR=/home/www/batch/bin/XML/rest/shop
LOCK=$log/$pname.lock

LOCK2=$log/status/cron_word_change_xml_batch.stop

(
if [ -e $LOCK2 ] ; then
    echo "can't running! File '$LOCK2' exists."
elif [ -e $LOCK ] ; then
    echo "already running"
else
    /bin/touch $LOCK

    if [ -e $LOCK ] ; then
    	echo "-------- (`/bin/date "+%Y-%m-%d %H:%M"`)"
    	echo 'running'
    	cd /home/www/batch/bin/XML/rest/rs_xml/word_change
    	./word_change_xml.pl | ./member_distinction.pl | /usr/bin/split -l 500 - $log/$pname.tmp.
    	CNT=1
    	for SNAME in $log/$pname.tmp.?? ;
            do
        		CNTZ=$(expr 00$CNT : ".*\(...\)")
        		while [ -f $log/idlist.$CNTZ ]
            		do
            			CNT=$(/usr/bin/expr $CNT + 1)
            			CNTZ=$(/usr/bin/expr 00$CNT : ".*\(...\)")
            		done

        		echo $log/idlist.$CNTZ
        		/bin/mv $SNAME $log/idlist.$CNTZ
        		CNT=$(/usr/bin/expr $CNT + 1)
    	    done
    	
    	count=0
    	for i in $log/idlist.??[147]
        	do
        		ARRAY[$count]=$i
        		count=`/usr/bin/expr $count + 1`
        	done
    	
    	i=0
    	while (($i < $count))
        	do
        		if [ $(/usr/bin/expr $count - $i) -ge 2 ]; then
        		#２以上
        			/bin/cat ${ARRAY[$i]} | $PHP $CURRENT_DIR/Make_rs_search_xml.php | $PHP $CURRENT_DIR/xml_control_update.php &
        			i=`/usr/bin/expr $i + 1`
        			
        			/bin/cat ${ARRAY[$i]} | $PHP $CURRENT_DIR/Make_rs_search_xml.php | $PHP $CURRENT_DIR/xml_control_update.php
                    wait
                    /bin/rm ${ARRAY[$i - 1]}
        			/bin/rm ${ARRAY[$i]}
        			i=`/usr/bin/expr $i + 1`
        		fi
        		if [ $(/usr/bin/expr $count - $i) -eq 1 ]; then
        		#１のみ
        			/bin/cat ${ARRAY[$i]} | $PHP $CURRENT_DIR/Make_rs_search_xml.php | $PHP $CURRENT_DIR/xml_control_update.php
        			/bin/rm ${ARRAY[$i]}
        			i=`/usr/bin/expr $i + 1`
        		fi
        	done
    	
    	/bin/rm $LOCK
    	echo "end (`/bin/date "+%Y-%m-%d %H:%M"`)"
    fi
fi
) 2>&1 |
while read MSG ;
    do
        echo `/bin/date "+%Y-%m-%d %H:%M:%S "`"$host $MSG" >> $log/$pname.`/bin/date "+%Y%m%d"`
    done

if [ -f $old_log ]; then
	/bin/rm -f $old_log
fi

exit 0
