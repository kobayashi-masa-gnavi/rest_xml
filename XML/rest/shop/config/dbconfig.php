<?php

/**
 *	or文 細分化数
 *
 */

define('FREQ_SQL_OR', 30);


/**
 *	DBアクセス時のユーザー設定
 *
 */
$DSN['ORACLE']['DSN'] = 'oci8://restaurant_batch:' . rawurlencode('M^TEPlb%') . '@batch';
$DSN['ORACLE']['exterr'] = 1;

$DSN['POSTGRE']['DSN'] = 'oci8://premium_batch:' . rawurlencode('A4CVTN-J') . '@batch';
$DSN['POSTGRE']['exterr'] = 1;

//20101012 MYSQLPOINT追加
//20140701 廃止
//$DSN['MYSQLPOINT']['DSN'] = 'mysql://rs:' . rawurlencode('NKDJJ4-Y') . '@fdb02a/rel_business';
//$DSN['MYSQLPOINT']['exterr'] = 1;
//$DSN['MYSQLPOINT']['first_sql'] = "SET NAMES utf8";

//MYSQLNEWTOUCH追加
//20140701 廃止
//$DSN['MYSQLNEWTOUCH']['DSN'] = 'mysql://newtouch:' . rawurlencode('vE45yC') . '@fdb04a/newtouch';
//$DSN['MYSQLNEWTOUCH']['exterr'] = 1;
//$DSN['MYSQLNEWTOUCH']['first_sql'] = "SET NAMES utf8";

?>
