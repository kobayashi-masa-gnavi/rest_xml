<?php

//実行時の引数に対応するファイル
$shNames = array("1"=>"cron_word_change_xml_batch.sh", 
                 "2"=>"cron_shop_tmp_midnight.sh", 
                 "3"=>"cron_shop_tmp_early_morning.sh", 
                 "4"=>"cron_shop_tmp_morning.sh",
                 "5"=>"test");

//設定値以上の店舗数のとき検出する
define("SHOP_NUM_THRESHOLD", 10000);

//ログのディレクトリパス
define("LOG_PATH", "/home/www/batch/log/XML/rest/xml_update_alert/");

//前回バッチ起動時の処理で出力した最終更新日時ファイル
define("LAST_UPDATE_FILE", "xml_bat_lastupdate.txt");


//from:アラートメールのfromを設定ファイルで指定できるようにする
define("MAIL_FROM", "gn@gnavi.co.jp");

//to：アラートメールの宛先を設定ファイルで指定できるようにする(複数名を指定可能とする)
define("MAIL_TO", "ss-1g-search@gnavi.co.jp,sysreport-my@gnavi.co.jp,ss-2g-arch@gnavi.co.jp,ss-2g-cps-srch@gnavi.co.jp,ss-2g-cps-restcenter@gnavi.co.jp,tec-qc@gnavi.co.jp,soma@gnavi.co.jp,itohara@gnavi.co.jp,develop-search@gnavi.co.jp");

//件名：
define("MAIL_TITLE", "【ALERT】XML Update");

//内容：
define("MAIL_BODY", "更新日時：%s %s　更新店舗数：%s\n");
