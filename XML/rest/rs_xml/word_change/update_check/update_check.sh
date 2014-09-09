#!/bin/sh

PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8

export PATH LANG
export ORACLE_BASE=/usr/local/oracle/
export ORACLE_HOME=/usr/local/oracle/
export NLS_LANG=Japanese_Japan.UTF8
export ORACLE_SID=t_batch

#export PATH LANG
#export ORACLE_BASE=/usr/local/oracle/instantclient10_1
#export ORACLE_HOME=/usr/local/oracle/instantclient10_1
#export NLS_LANG=Japanese_Japan.UTF8
#export ORACLE_SID=GNAVIDB.GNAVI.CO.JP

host=`/bin/hostname`
pname=update_check.sh
log=/home/www/batch/log/XML/rest/rs_xml/word_change/update_check
old_log=$log/$pname.`/bin/date --date '7 days ago' "+%Y%m%d"`

PHP=/usr/local/bin/php
PERL=/usr/bin/perl
CURRENT_DIR=/home/www/batch/bin/XML/rest/shop
LOCK=$log/$pname.lock

(
if [ -e $LOCK ] ; then
    echo "already running"
else
    /bin/touch $LOCK

    if [ -e $LOCK ] ; then
        echo "-------- (`/bin/date "+%Y-%m-%d %H:%M"`)"
        echo 'running'
        cd /home/www/batch/bin/XML/rest/rs_xml/word_change/update_check
        idlist=`$PHP -q ./update_check.php`
        #echo -en "${idlist}" > $log/idlist.test
        if [ -z "${idlist}" ] ; then
            echo "no target id.";
        else
            echo "${idlist}" | ../member_distinction.pl | /usr/bin/split -l 500 - $log/$pname.tmp.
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
            for i in $log/idlist.???
                do
                    ARRAY[$count]=$i
                    count=`/usr/bin/expr $count + 1`
                done
            
            i=0
            while (($i < $count))
                do
                    /bin/cat ${ARRAY[$i]} | $PHP $CURRENT_DIR/Make_rs_search_xml.php | $PHP $CURRENT_DIR/xml_control_update.php
                    /bin/rm ${ARRAY[$i]}
                    i=`/usr/bin/expr $i + 1`
                done
            
        fi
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
