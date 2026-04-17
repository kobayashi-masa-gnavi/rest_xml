#!/bin/sh

DATA_DIR=/home/www/batch/log/XML/rest/xml_update_alert/
LOG_DIR=/home/www/batch/log/XML/rest/rs_xml/word_change/

LOG_WORD_CHANGE=cron_word_change_xml_batch.sh.`date '+%Y%m%d'`
LOG_MIDNIGHT=cron_shop_tmp_midnight.sh.`date '+%Y%m%d'`
LOG_EARLY_MORNING=cron_shop_tmp_early_morning.sh.`date '+%Y%m%d'`
LOG_MORNING=cron_shop_tmp_morning.sh.`date '+%Y%m%d'`

FILES=($LOG_WORD_CHANGE $LOG_MIDNIGHT $LOG_EARLY_MORNING $LOG_MORNING)
MESSAGES=('word_change_xml: end' 'word_change_shop_tmp_midnight: end' 'word_change_shop_tmp_early_morning: end' 'word_change_shop_tmp_morning: end')
DATAFILES=(cron_word_change_xml_batch.sh.txt cron_shop_tmp_midnight.sh.txt cron_shop_tmp_early_morning.sh.txt cron_shop_tmp_morning.sh.txt)

WORK_DIR=/home/www/batch/bin/XML/rest/xml_update_alert/
PHP=/usr/local/php56/bin/php

pname=xml_update_alert.sh
export pname
host=`hostname`
source '/home/www/batch/bin/XML/rest/rs_xml/log/logger.sh'

if [ $# -ne 1 ]; then
  echo "usage: $0 strings" 1>&2
  createLog warning "usage: $0 strings"
  exit 1
fi

numeric_check=`echo $1 | grep '[^1-4]'`
if [ "$numeric_check" != "" ] ;then
  echo "Invalid argument" 1>&2
  createLog warning "Invalid argument"
  exit 1
fi


target=`expr $1 - 1` 
target_php=$1 

echo 'start' $target_php '(' $target ')'
createLog info 'start' $target_php '(' $target ')'

cd ${LOG_DIR}

if [ -f ${FILES[$target]} ]; then
  #echo ${FILES[$target]} is exit
  #echo ${MESSAGES[$target]}
  #echo ${DATAFILES[$]}
  grep "${MESSAGES[$target]}" ${LOG_DIR}${FILES[$target]} | awk '{printf("%s %s %s\n",$1,$2,$7)}' > ${DATA_DIR}${DATAFILES[$target]}
 else
  #echo ${FILES[$target]} is not exit
  #echo ${MESSAGES[$target]} 
  #echo ${DATAFILES[$target]}
  cat /dev/null > ${DATA_DIR}${DATAFILES[$target]}
fi

echo 'end'
createLog info 'end'

if [ ! -x "$PHP" ]; then
  echo "[ERROR] php executable not found: $PHP" 1>&2
  createLog error "php executable not found: $PHP"
  exit 1
fi

cd ${WORK_DIR}
${PHP} xmlbat_check.php $target_php

