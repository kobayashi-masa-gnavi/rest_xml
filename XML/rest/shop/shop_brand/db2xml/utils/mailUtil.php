<?php
 
/**
 * タイトルと本文をISO-2022-JPに変換し,mail()関数を用いてメール送信する
 *
 * @params
 * string $to      宛先(複数指定は','区切り)
 * string $subject タイトル
 * string $body    本文
 * string $headers ヘッダー
 */
function send_mail($to,$subject,$body,$headers=null)
{
    mb_language('ja');
    mb_internal_encoding("utf-8");

    $subject = i18n_mime_header_encode( i18n_convert($subject, "ISO-2022-JP") );
    $body    = i18n_convert($body, "ISO-2022-JP");

    mail($to,$subject,$body,$headers);
}
?>
