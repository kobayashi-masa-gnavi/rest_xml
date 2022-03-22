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

//$DSN['ORACLE']['DSN'] = 'oci8://restaurant_batch:' . rawurlencode('M^TEPlb%') . '@gnavidb.gnavi.co.jp/gnavidb.gnavi.co.jp';
$DSN['AWS_AURORA']['DSN'] = 'oci8://crossnet09:' . rawurlencode('Y.S%cCsZ') . '@gnavi';

/**
 *	エラー時にエラーを出すか出さないか
 *  1 : エラーを出す    0 : エラーを出さない
 */
$DSN['AWS_AURORA']['exterr'] = 1;

/**
 *	ＳＱＬ文発行の前に実行するクエリ
 *  
 */
//$DSN['ORACLE']['first_sql'] = "";

?>