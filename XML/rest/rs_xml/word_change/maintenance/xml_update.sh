#!/bin/sh

##################
#                #
# ＸＭＬ更新実行 #
#                #
##################


PATH=/usr/local/bin:/bin:/usr/bin
LANG=ja_JP.UTF-8

export PATH LANG
export ORACLE_BASE=/usr/local/oracle/
export ORACLE_HOME=/usr/local/oracle/product/10.2.0/
export NLS_LANG=Japanese_Japan.UTF8
export ORACLE_SID=gnavi

host=`hostname`
pname=xml_update.sh
xml_update_file=xml_update.txt
up_dir=/home/www/rw/admin/restaurant/Admin/XML/upload/
hst_dir=/home/www/rw/admin/restaurant/Admin/XML/exe_histoty/
log=/home/www/batch/log/XML/rest/rs_xml/word_change/maintenance

cd /home/www/batch/bin/XML/rest/rs_xml/word_change/maintenance


#ファイル存在チェック
if test ! -s $up_dir$xml_update_file
then
   exit
fi

#ＸＭＬ更新実行
start=`date "+%Y-%m-%d %H:%M"`
(
    echo "-------- (`date "+%Y-%m-%d %H:%M"`)"
    if ln -s $pname $log/$pname.new.lock; then
           cat $up_dir$xml_update_file | tr -d \\r | perl ../option.pl | php /home/www/batch/bin/XML/rest/shop/Make_rs_search_xml.php | php /home/www/batch/bin/XML/rest/shop/xml_control_update.php 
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

#ＸＭＬ更新用ファイル過去(14日以前)分削除
ls $hst_dir$xml_update_file* | awk -v wk_date=`date --date '14 days ago' "+%Y%m%d"` '
{
if(substr($1,68,8) < wk_date) {
   system("rm "$1)
}
}'

#ＸＭＬ更新用ファイル移動
mv $up_dir$xml_update_file $hst_dir$xml_update_file.`date +%Y%m%d%H%M%S`
