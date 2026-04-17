#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8
pname=cron_word_change_xml_sub_batch3.sh

export PATH LANG pname

host=`/bin/hostname`
log=/home/www/batch/log/XML/rest/rs_xml/word_change
old_log=$log/$pname.`/bin/date --date '7 days ago' "+%Y%m%d"`

# ADD 2008/03/17
PHP=/usr/local/php56/bin/php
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
    	for i in $log/idlist.??[890]
        	do
        		ARRAY[$count]=$i
        		count=`/usr/bin/expr $count + 1`
        	done
    	
    	if [ -f ${ARRAY[0]} ] ; then
    		echo "-------- (`/bin/date "+%Y-%m-%d %H:%M"`)"
    		echo 'running'
    		createLog info 'running'
			if [ ! -x "$PHP" ]; then
				echo "[ERROR] php executable not found: $PHP"
				createLog error "php executable not found: $PHP"
				/bin/rm -f $LOCK
				exit 1
			fi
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
    done

if [ -f $old_log ]; then
	/bin/rm -f $old_log
fi

exit 0
