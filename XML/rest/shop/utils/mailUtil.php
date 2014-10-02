<?php
/**
 * タイトルと本文をISO-2022-JPに変換し,mail()関数を用いてメール送信する
 *
 * @params
 * to      宛先
 * subject タイトル
 * body    本文
 * headers ヘッダー
 */
function send_mail($to,$subject,$body,$headers=null)
{
    mb_language('ja');
    mb_internal_encoding("utf-8");

    $subject = mb_encode_mimeheader( mb_convert_encoding($subject, "ISO-2022-JP") );
    $body    = mb_convert_encoding($body, "ISO-2022-JP");

    mail($to,$subject,$body,$headers);
}
?>
