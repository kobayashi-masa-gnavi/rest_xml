<?php
error_reporting(E_ALL|'E_STRICT');
ini_set( 'date.timezone', 'Asia/Tokyo' );
require_once('./config.php');
require_once('/home/www/batch/bin/XML/rest/rs_xml/log/Logger.php');

$pname = "undefined";
if(getenv("pname")){
    $pname = getenv("pname");
}
$logger = new Logger($pname);

// どのファイルを対象とするか判定
if(!empty($argv[1]) && array_key_exists($argv[1], $shNames)) {
    $fileName = $shNames[$argv[1]];
    $filePath = LOG_PATH . $fileName . ".txt";

    if(!file_exists($filePath)) {
        echo "指定されたチェック対象ファイルが存在しません\n";
        $logger->warning("指定されたチェック対象ファイルが存在しません");
        exit;
    }

} else {
    echo "正しい引数を指定してください\n";
    $logger->warning("正しい引数を指定してください");
    exit;
}

//echo "start php!! \n";

// XML更新件数データファイルより、更新日時、更新店舗数を取得する
$lines = file($filePath);
if(!empty($lines)){
    foreach($lines as $key=>$line) {
        $lines[$key] = rtrim($line);
    }

    foreach($lines as $line) {
        $updateData[] = explode(' ', $line);
    }

    //前回バッチ起動時の処理で出力した最終処理更新日時情報を取得する
    if (file_exists(LOG_PATH.LAST_UPDATE_FILE)) {
        $fgetResult = file(LOG_PATH.LAST_UPDATE_FILE);
    }
    $insertData = "";   //出力内容

    if(!empty($fgetResult)){
        foreach($fgetResult as $data) {
            //該当ファイル分のみ適用
            if(strpos($data, $fileName)) {
                $result = explode(' ', $data);
                $lastupTime = changeToTimestamp($result[1], $result[2]);
                continue;
            }
            $insertData .= $data;
        }
    }

//echo 'lastupTime:' . $lastupTime . "\n";

    //前回の最終処理更新日時 < データファイルの更新日時の比較
    if(!empty($lastupTime)) {
        foreach($updateData as $data) {
            $time = changeToTimestamp($data[0], $data[1]);
            if($lastupTime < $time) {
                $checkList = shopamountCheck($data);
            } else {
                //チェック済み
                //echo $data[0]." ".$data[1]." ".$data[2]."\tチェック済み"."\n";
            }
        }
    } else {
        //前回の更新日時が得られなかった場合
        foreach($updateData as $data) {
            $checkList = shopamountCheck($data);
        }
    }

    //アラートメールを送信する
    if(!empty($checkList)) {
        //本文作成
        $body = "[".$fileName."]\n";
        foreach($checkList as $data) {
            $body .= sprintf(MAIL_BODY, $data[0],$data[1],$data[2]);
        }
        $logger->warning($body);
        $mResult = mailTo(MAIL_TO, MAIL_TITLE, $body, MAIL_FROM);
    }

    //XML更新件数データファイルの最終行の更新日、更新時間をファイルに出力する
    $endData = end($updateData);
    array_pop($endData);
    array_unshift($endData, "[".$fileName."]");
    $insertData .= implode(' ', $endData)."\n";

    //$fp = fopen(LAST_UPDATE_FILE,'w');
    $fp = fopen(LOG_PATH.LAST_UPDATE_FILE,'w');
    fwrite($fp, $insertData);

} else {
    echo $filePath."は空ファイルです\n";
    $logger->warning($filePath."は空ファイルです");
}


/**
 * 日にち、時間をUNIXタイムスタンプに変換
 * @access  public
 * @param   $day        日付
 * @param   $time       時間
 * @return  $result     UNIXタイムスタンプ
 */
function changeToTimestamp($day, $time) {
    $result = strtotime($day." ".$time);
    return $result;
}

/**
 * 更新店舗数が閾値を超えていたら、検出チェックリストに追加
 * @access  public
 * @param   $data       更新日時、店舗数の配列
 * @return  $checkList  検出されたリスト
 */
function shopamountCheck($data) {
    static $checkList = array();
    if($data[2] >= SHOP_NUM_THRESHOLD) {
        //更新店舗数が閾値を超えていたら、検出チェックリストに追加
        //echo $data[0]." ".$data[1]." ".$data[2]."\t要アラート！\n";
        $checkList[] = $data;
    } else {
        //echo $data[0]." ".$data[1]." ".$data[2]."\t\tチェックしたけど1000以下\n";
    }
    return $checkList;
}

/**
 * メール送信
 * @access  public
 * @param   $to     送信先
 * @param   $from   タイトル
 * @param   $body   メール本文
 * @param   $from   送信元
 * @return  $mResult送信結果
 */
function mailTo($to, $title, $body, $from) {
    mb_language('ja');
    mb_internal_encoding("utf-8");
    $header="From: ".$from."\nContent-Type: text/plain;";
    $mResult = mb_send_mail($to, $title, $body, $header);
    return $mResult;
}

?>
