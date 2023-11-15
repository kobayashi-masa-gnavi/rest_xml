#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8
pname=cron_word_change_xml_sub_batch.sh

export PATH LANG

host=`/bin/hostname`
log=/home/www/batch/log/XML/rest/rs_xml/word_change
old_log=$log/$pname.`/bin/date --date '7 days ago' "+%Y%m%d"`

# ADD 2008/03/17
PHP=/usr/local/bin/php
PERL=/usr/bin/perl
CURRENT_DIR=/home/www/batch/bin/XML/rest/shop
LOCK=$log/$pname.lock

source '/home/www/batch/bin/XML/rest/rs_xml/log/logger.sh'

(
if [ -e $LOCK ] ; then
    echo 'already running'
	createLog warning 'already running'
else

    /bin/touch $LOCK
    
    if [ -e $LOCK ] ; then
    	cd /home/www/batch/bin/XML/rest/rs_xml/word_change
    	count=0
    	for i in $log/idlist.??[25]
        	do
        		ARRAY[$count]=$i
        		count=`/usr/bin/expr $count + 1`
        	done
    	
    	if [ -f ${ARRAY[0]} ] ; then
    		echo "-------- (`/bin/date "+%Y-%m-%d %H:%M"`)"
    		echo 'running'
			createLog info 'running'
    		i=0
    		while (($i < $count))
        		do
        			if [ $(/usr/bin/expr $count - $i) -ge 2 ] ; then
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
                
    		echo "end (`/bin/date "+%Y-%m-%d %H:%M"`)"
			createLog info "end (`/bin/date "+%Y-%m-%d %H:%M"`)"
    	fi
        
    	/bin/rm $LOCK
    fi
fi
) 2>&1 |
while read MSG;
    do
        echo `/bin/date "+%Y-%m-%d %H:%M:%S "`"$host $MSG" >> $log/$pname.`/bin/date "+%Y%m%d"`
		createLog info `/bin/date "+%Y-%m-%d %H:%M:%S "`"$host $MSG"
    done

if [ -f $old_log ]; then
	/bin/rm -f $old_log
fi

exit 0
