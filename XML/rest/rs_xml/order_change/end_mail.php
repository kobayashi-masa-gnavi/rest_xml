<?php

mb_language('ja');
mb_internal_encoding("utf-8");

define('MAIL_TO', 'develop-search@gnavi.co.jp');
$hostname = php_uname ( 'n' );
if (preg_match ( '/^test/', $hostname )){
    define("MAIL_SUBJECT", "【テスト】[シャッフルバッチ終了][加盟店XML生成バッチ：cron_order_change_xml][" . $hostname . "]");
} else {
    define("MAIL_SUBJECT", "【本番】[シャッフルバッチ終了][加盟店XML生成バッチ：cron_order_change_xml][" . $hostname . "]");
}

$to = MAIL_TO;
$subject = MAIL_SUBJECT;
$body = 'レストランXML 通常シャッフルが完了しました' . "\r\n" . 
        "\r\n" . 
        '/home/www/batch/bin/XML/rest/rs_xml/order_change/cron_order_change_xml.sh' . "\r\n" . 
        '終了時刻 : ' . date("Y-m-d H:i:s", time())  . "\r\n";


$subject = mb_encode_mimeheader( mb_convert_encoding($subject, "ISO-2022-JP") );
$body    = mb_convert_encoding($body, "ISO-2022-JP");
$header  = null;

mail($to,$subject,$body,$header);

?>
