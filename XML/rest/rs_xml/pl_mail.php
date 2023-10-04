<?php
// perl用テスト環境のmailモジュール
// （重要）最終的に：
//  pl_mail.php.prodとpl_mail.php.test両方作成し、Jenkinsを改修する

mb_language('ja');
mb_internal_encoding("utf-8");

define('MAIL_TO', 'develop-search@gnavi.co.jp');
$hostname = php_uname ( 'n' );
$pname = getenv("pname");
define("MAIL_SUBJECT", "【テスト】[異常終了][加盟店XML生成バッチ：" . $pname . "][" . $hostname . "]");

$to = MAIL_TO;
$subject = MAIL_SUBJECT;
$body = '表題のバッチ処理が異常終了しました。エラー内容を確認してください。';


$subject = mb_encode_mimeheader( mb_convert_encoding($subject, "ISO-2022-JP") );
$body    = mb_convert_encoding($body, "ISO-2022-JP");
$header  = null;

mail($to,$subject,$body,$header);

?>
