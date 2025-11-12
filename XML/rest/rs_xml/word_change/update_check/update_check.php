<?php
/**
 * [処理概要]
 * ※バッチ実行時の変更shop_word抽出時刻([現在時刻 - 3時間])をWORD:SYS021に保持する
 * 
 * 1. XMLが更新されていない店舗の抽出プログラム
 * 1-1. shop_wordが変更された店舗を抽出
 *      COMMON.SHOP_WORD.SID, WID, UPDATEDATEを取得
 *      [条件]
 *      (UPDATEDATE between [前回バッチ実行時の抽出時刻] and [現在時刻 - 3時間])
 *        AND WID = PVSTA048 OR PVSTAxx以外
 *        AND SID = COMMON.SHOP_WORDにCLT017を持つ店舗
 * 1-2. 上記で取得した店舗のXML更新時刻等をチェックする
 *      下記の二つを満たす場合、XML更新対象とする
 *      ・common.shop_word.updatedate > restXMLの rest/update_date の値(XML更新時刻) であること
 *      ・通常の加盟店XML生成バッチで出力しているidlist.XXXに当該店舗番号が含まれていないこと
 *        idlist.XXX:
 *        /home/www/batch/log/XML/rest/rs_xml/word_change/idlist.XXX
 * 
 * 1-3. SYS021のupdatedateを、1のデータ抽出時の条件[現在時刻 - 3時間]の時刻に更新する
 * 1-4. XML更新対象となった店舗の下記情報を関係者にメール送信する
 *       [shop_word.sid][shop_word.wid][shop_word.updatedate][XML更新時刻]
 * 
 * 2. 上記1で抽出した店舗のXML再生成処理を行なう
 *    これ以降の処理は、cron_word_change_xml_batch.sh の
 *      member_distinction.pl
 *    以降の処理と同様とする。
 */

@define('STDERR', fopen('php://stderr', 'w'));

// 店舗番号正規表現
define("SHOP_ID_REGEXP" ,'/^[a-z][a-z0-9]{3}[0-9]{3}$/');
// restXMLのパス
define("XML_PATH", '/home/www/XML/parts/rest/rest/%s/%s.xml');
// 通常の加盟店XMLバッチが出力するidlist.XXX のパス
define("ID_LIST", '/home/www/batch/log/XML/rest/rs_xml/word_change/');
// idlist.XXX のファイル名取得正規表現
define("ID_LIST_REGEXP", '/idlist\.\d\d\d$/');
// 再作成するXMLパーツの指定 (全て更新)
define("XML_PARAM", '2ABCDEFGHIJK');
// 前回バッチ実行時刻保持用WID
define("WORD_LASTUPDATE","SYS021");

// 抽出条件 (何分間XMLが更新されていなければ再生成の対象するか)
define("SPECIFIED_MINUTES", 180);

// エラーメール送信アドレス
define("MAIL_TO","plan1-pfdev-search@gnavi.co.jp,develop-search@gnavi.co.jp");
// メールタイトル
define("MAIL_TITLE","XML再生成更新チェックバッチ 実行結果");

// kibana用servece_detail
define("PNAME","update_check.sh");

//PEARDB用イングルードパス
ini_set('include_path', "/home/www/batch/bin/XML/rest/shop/PEAR/:" . ini_get('include_path')); 

// DB接続情報を読み込む
require_once('/home/www/batch/bin/XML/rest/shop/config/dbconfig.php');
// DB接続情報を利用して環境を判断する
if($dsn["hostspec"] == "***"){
    define("ENV","本番");
}else{
    define("ENV","テスト");
}

require_once('/home/www/batch/bin/XML/rest/rs_xml/log/Logger.php');

include_once("MDB2.php");


$logger = new Logger(PNAME);

try{
    //DB接続
    $db = MDB2::connect($DSN['RESTDB']['DSN']);
    if (MDB2::isError($db)) {
        fputs(STDERR, $db->getMessage());
        throw new Exception($db->getMessage());
    }
    $db->setOption('portability', MDB2_PORTABILITY_ALL ^ MDB2_PORTABILITY_FIX_CASE);
    $db->query("set names utf8");


    //現在時刻
    $nowTime = date('Y-m-d H:i:s');
    //抽出条件の時刻
    $specifiedTime = date('Y-m-d H:i:s', strtotime(sprintf("-%d minute",SPECIFIED_MINUTES)));
    //SYS021の時刻
    $lastTime = getbatchLastTime($db);
    if( is_null($lastTime) ){
        printLog("前回バッチ実行時刻の取得エラー");
        exit;
    }
    //$lastTime= date('Y-m-d H:i:s', strtotime("-24 hours"));

    printLog("前回時刻：$lastTime \n");
    $logger->info("前回時刻：$lastTime");
    printLog("現在時刻：$nowTime \n");
    printLog("指定時刻：$specifiedTime \n");
    $logger->info("指定時刻：$specifiedTime \n");


    //shop_wordが変更された店舗を抽出
    $changeShops = getChangeShopWord($db, $lastTime, $specifiedTime);
    $logger->info("抽出店舗数:" . count($changeShops));

    //実行中のidlist.\d\d\d を読み込む
    $idlist = getIdList();
    $logger->info("idlist.XXX 店舗数:" . count($idlist));

    if(count($changeShops)){
        printLog("rest チェック中\n");
        $updateTarget = array();
        //店舗単位のループ
        foreach($changeShops as $sid=>$shopWord){
            //restの更新時刻
            $xmlUpdateDate = getXmlUpdateDate($sid);
            //取得できなければ次の店舗を処理
            if(!$xmlUpdateDate){
                continue;
            }
            //wid単位のループ
            foreach($shopWord as $value){
                //XML更新対象
                if($value['UPDATEDATE'] > $xmlUpdateDate){
                    $value['XML_UPDATEDATE'] = $xmlUpdateDate;
                    $updateTarget[]=$value;
                }
            }
        }
        
        if(count($updateTarget)){
            //標準出力で次のバッチに店舗番号を渡す
            foreach($updateTarget as $key=>$val){
                //出力はユニーク
                if(!isset($tmp[$val['SID']])){
                    // idlist.XXX に当該店舗番号が含まれていないこと
                    if(!isset($idlist[$val['SID']])){
                        print $val['SID'] . "," . XML_PARAM . "\n";
                        $tmp[$val['SID']] = 1;
                    } else {
                        unset($updateTarget[$key]);
                    }
                }
            }

            if(count($updateTarget)){
                //更新対象店舗をメールで通知
                sendMail(MAIL_TO,MAIL_TITLE,$updateTarget,ENV,$logger);
            }

        }
    }


    //前回バッチ実行時刻更新
    updateBatchLastTime($db,$specifiedTime);
} catch (Exception $e){
    $logger->error($e->getMessage() . "\n" . $e->getTraceAsString());
    sendErrorMail(MAIL_TO,ENV,PNAME);
}


/**
 * XML更新対象店舗をメールで通知する
 *
 */
function sendMail($to,$subject,$updateTarget,$env,$logger,$headers=null)
{
    $body  = "下記の店舗はSHOP_WORD更新後" . SPECIFIED_MINUTES . "分経過しましたが、XMLが生成されませんでした。\n\n";
    $body .= "[shop_word.sid][shop_word.wid][shop_word.updatedate][XML更新時刻]\n";


    $body .= "------------- ここから ----------------\n";
    foreach($updateTarget as $key=>$val){
        $body .= sprintf("%10s %15s %20s %20s", $val['SID'], $val['WID'], $val['UPDATEDATE'], $val['XML_UPDATEDATE']) . "\n";
    }
    $body .= "------------- ここまで ----------------\n";
    
    mb_language('ja');
    mb_internal_encoding("utf-8");

    $subject = "【" . $env . "】" . $subject . "[" . php_uname('n') . "]";
    $subject = mb_encode_mimeheader( mb_convert_encoding($subject, "ISO-2022-JP") );

    printLog($body);
    $kibana_msg = "SHOP_WORD更新後" . SPECIFIED_MINUTES . "分経過しましたが、生成されなかったXMLが発生しました。詳細はメール「" .MAIL_TITLE. "」を参照ください。";
    $logger->error($kibana_msg);

    $body    = mb_convert_encoding($body, "ISO-2022-JP");
    mail($to,$subject,$body,$headers);
    

}

/**
 * 異常をメールで通知する
 *
 */
function sendErrorMail($to,$env,$pname,$headers=null){
    $subject  = "【" . $env . "】[異常終了][加盟店XML生成バッチ：" . $pname . "][" . php_uname('n') . "]";
    $subject  = mb_convert_encoding($subject,"ISO-2022-JP", "UTF-8");
    $subject = '=?ISO-2022-JP?B?'.base64_encode($subject).'?=';
    $body     = "表題のバッチ処理が異常終了しました。エラー内容を確認してください。";
    $body     = mb_convert_encoding($body,"ISO-2022-JP", "UTF-8");
    mail($to,$subject,$body,$headers);
}


/**
 * XMLより<updatedate>を取得
 *  - rest から取得
 */
function getXmlUpdateDate($sid){

/*
    $parser= xml_parser_create('UTF-8');
    
    $xmlPath = sprintf(XML_PATH, substr(md5($sid),0,2), $sid);

    if(!file_exists($xmlPath)){
        printLog("XMLが存在しない:$xmlPath \n");
        return false;
    }

    $data = file_get_contents($xmlPath);
    $res = xml_parse_into_struct($parser,$data,$values,$index);
    if(!$res){
        printLog("XMLパースエラー:$xmlPath \n");
        return false;
    }else{
        printLog("$xmlPath \n");
    }
    foreach($values as $k=>$v){
        if($v['tag'] == 'UPDATE_DATE'){
            return $v['value'];
        }
    }
    return false;
*/
    $ret=false;

    $xmlPath = sprintf(XML_PATH, substr(md5($sid),0,2), $sid);
    $fp = @fopen($xmlPath, 'r');
    if ($fp){
        while (!feof($fp)) {
            $line = fgets($fp);
            if(preg_match('/^\s{4}<update_date>(.*)<\/update_date>/',$line,$m)){
                $ret = $m[1];
                break;
            }
        }
    }
    
    return $ret;

}

/**
 * 前回バッチ実行時刻の取得
 *
 */
function getbatchLastTime($db){

    printLog(__FUNCTION__ . " 前回バッチ実行時刻の取得:" . WORD_LASTUPDATE . "\n");

    $sql = "
        SELECT
          WID,
          DATE_FORMAT(UPDATEDATE, '%Y-%m-%d %T') AS UPDATEDATE
        FROM
          COMMON.WORD
        WHERE
          WID = '" . WORD_LASTUPDATE . "'";
    
    $res = $db -> query($sql);
    if (MDB2::isError($res)) {
        printLog(__FUNCTION__ . " SQLエラー:" . $res->getMessage() . "\n");
        throw new Exception(" SQLエラー:" . $res->getMessage());
    }
    $row =& $res -> fetchRow(MDB2_FETCHMODE_ASSOC);

    return $row['UPDATEDATE'];
}

/**
 * 前回バッチ実行時刻の更新
 *
 */
function updateBatchLastTime($db,$updateDate){

    printLog(__FUNCTION__ . " 前回バッチ実行時刻の更新:" . WORD_LASTUPDATE . " ($updateDate) \n");

    $sql = "
        UPDATE
          COMMON.WORD
        SET
          UPDATEDATE = '$updateDate'
        WHERE
          WID = '". WORD_LASTUPDATE . "'";
         

    $res = $db -> query($sql);
    if (MDB2::isError($res)) {
        printLog(__FUNCTION__ . " SQLエラー:" . $res->getMessage() . "\n");
        throw new Exception(" SQLエラー:" . $res->getMessage());
    }
    
}

/**
 * SHOP_WORDより変化があった店舗を取得
 *
 */
function getChangeShopWord($db, $between1, $between2){

    printLog(__FUNCTION__ . " SHOP_WORDより変化のあった店舗を抽出($between1 ～ $between2)\n");

    $returnVal = array();
    $sql = "
        SELECT
          SID,
          WID,
          DATE_FORMAT(UPDATEDATE, '%Y-%m-%d %T') AS UPDATEDATE
        FROM
          COMMON.SHOP_WORD
        WHERE
          UPDATEDATE  BETWEEN '$between1' AND '$between2'
          AND (WID = 'PVSTA048' OR WID NOT LIKE 'PVSTA%')
          AND SID IN (SELECT SID FROM COMMON.SHOP_WORD WHERE WID = 'CLT017')
          AND SID IN (
            -- 有効な契約を1つでも持つ店舗のみを抽出
            -- Make_rs_search_xml.phpでXMLが生成される条件
            SELECT DISTINCT SID
            FROM COMMON.SHOP_WORD
            WHERE
              (WID = 'CLT017' AND STATE = 'A')
              OR (WID = 'SVF131' AND STATE IN ('A', 'X'))
              OR (WID = 'SVF172' AND STATE = 'A')
              OR (WID = 'SVF036' AND STATE = 'A')
              OR (WID = 'SVF03603' AND STATE = 'A')
          )
      ";
    $res = $db -> query($sql);
    if (MDB2::isError($res)) {
        printLog(__FUNCTION__ . " SQLエラー:" . $res->getMessage() . "\n");
        throw new Exception(" SQLエラー:" . $res->getMessage());
    }
    while($row =& $res -> fetchRow(MDB2_FETCHMODE_ASSOC)){
        if(preg_match(SHOP_ID_REGEXP,$row['SID'])){
            $returnVal[$row['SID']][$row['WID']] = $row;
        }
    }

    printLog("抽出店舗数:" . count($returnVal) ."\n");

    return $returnVal;
}

/**
 * 既存のidlistを取得する
 *  - 通常の加盟店XML生成バッチで出力しているidlist.XXX
 *
 */
function getIdList() {

    $idlist = array();

    // ディレクトリの存在チェック
    if (is_dir(ID_LIST)) {

        if ($dir = opendir(ID_LIST)) {

            // ファイルの読み込み
            while (($file = readdir($dir)) !== false) {

                // idlist のみ読み込む
                if (preg_match(ID_LIST_REGEXP, $file)) {

                    $fp = fopen(ID_LIST . $file, 'r');
                    while ($line = fgets($fp)) {
                        $list = explode(',' ,$line);
                        // 初期化処理
                        if (!isset($idlist[$list[0]])) {
                            $idlist[$list[0]] = 0;
                        }
                        $idlist[$list[0]]++;
                    }
                    fclose($fp);

                }

            }

        }
        closedir($dir);
    }

    printLog("idlist.XXX 店舗数:" . count($idlist) . "\n");

    return $idlist;

}


/**
 * ログ出力
 *
 */
function printLog($msg){
    fputs(STDERR,$msg);
}

