<?php
error_reporting(E_ERROR | E_WARNING | E_PARSE);

ini_set('memory_limit','512M');

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop');
define('STDIN', fopen("php://stdin", "r"));
define('STDERR', fopen('php://stderr', 'w'));

define('MAIL_TO', 'itohara@gnavi.co.jp,develop-search@gnavi.co.jp');
//define('MAIL_TO', 'tomiyama-d@gnavi.co.jp,itohara@gnavi.co.jp');

define('PRE_MAIL_SUBJECT','【本番環境】');
define('MAIL_SUBJECT_SQL_FAILD', PRE_MAIL_SUBJECT.'DB問い合わせエラー');
define('MAIL_SUBJECT_DB_CONNECTION_FAILD', PRE_MAIL_SUBJECT.'DB接続エラー');
define('MAIL_SUBJECT_FILEWRITE_FAILD', PRE_MAIL_SUBJECT.'ファイル生成エラー');
define('MAIL_SUBJECT_UNKNOWN_ERROR', PRE_MAIL_SUBJECT.'原因不明エラー');
define('MAIL_SUBJECT_RNK_ERROR', PRE_MAIL_SUBJECT.'トレンドランキングデータエラー');

ini_set('default_mimetype','text/plain');

set_time_limit(0);

//set_include_path(XML_PHP_BASE_DIR . '/database');

require_once( XML_PHP_BASE_DIR . "/utils/fileUtil.php");
require_once( XML_PHP_BASE_DIR . "/utils/xmlUtil.php");
require_once( XML_PHP_BASE_DIR . "/utils/mailUtil.php");
require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");
require_once( XML_PHP_BASE_DIR . "/classes/DbConnection.class.php");
require_once( XML_PHP_BASE_DIR . "/classes/SqlTree.class.php");
require_once( XML_PHP_BASE_DIR . "/classes/XmlTree.class.php");
require_once( XML_PHP_BASE_DIR . "/getLogicWord.php");
require_once( XML_PHP_BASE_DIR . "/searchNaviWord.php");

set_error_handler('unknown_error');

$error_gid_buffer = '';
$fwite_error_gid_buffer = array();

//XMLツリークラスを最初に全て作成する
for($i = 0; $i < count($const_xml_name); $i++){
    //echo $const_xml_name[$i] . "\n";
    $xmltree[$const_xml_name[$i]] = new XmlTree(get_xml_setting(openCsvFile( XML_DIR . "/" . $const_xml_name[$i] . ".csv")), 'root');
}

if(!empty($premium_line)){
    
    $argv[1] = $premium_line;
    
}

$idlist_all = array();

//引数があれば、その値を使用する
if(!empty($argv[1])){
    for($i = 1; $i < $argc; $i++){
        
        $error_gid_buffer .= $argv[$i];
        $line = trim($argv[$i]);
        
        $request = explode(',', $line);
        if(intval(substr($request[1], 0, 1)) === 5){
            if(empty($order_change)){
                $order_change[0] = $request;
            }else{
                $order_change[count($order_change)] = $request;
            }
        }
        if(substr($request[0], 0, 1) != '1' && substr($request[0], 0, 1) != '2' && substr($request[0], 0, 1) != '3'){
            $idlist_all[$request[0]] = 1;
            
            if(intval(substr($request[1], 0, 1)) === 1){
                if(empty($create)){
                    $create[0] = $request;
                }else{
                    $create[count($create)] = $request;
                }
            } else if(intval(substr($request[1], 0, 1)) === 2){
                if(empty($update)){
                    $update[0] = $request;
                }else{
                    $update[count($update)] = $request;
                }
            } else if(intval(substr($request[1], 0, 1)) === 3){
                if(empty($delete)){
                    $delete[0] = $request;
                }else{
                    $delete[count($delete)] = $request;
                }
            } else if(intval(substr($request[1], 0, 1)) === 4){
                if(empty($remove)){
                    $remove[0] = $request;
                }else{
                    $remove[count($remove)] = $request;
                }
            }
        }
    }
//引数が無い場合はCATなどで渡された値を使用する
} else {
    
    while(($line = fgets(STDIN))){
        
        $error_gid_buffer .= $line;
        $line = trim($line);
        
        $request = explode(',', $line);
        if(intval(substr($request[1], 0, 1)) === 5){
            if(empty($order_change)){
                $order_change[0] = $request;
            }else{
                $order_change[count($order_change)] = $request;
            }
        }
        if(substr($request[0], 0, 1) != '1' && substr($request[0], 0, 1) != '2' && substr($request[0], 0, 1) != '3'){
            $idlist_all[$request[0]] = 1;
            
            if(intval(substr($request[1], 0, 1)) === 1){
                if(empty($create)){
                    $create[0] = $request;
                }else{
                    $create[count($create)] = $request;
                }
            } else if(intval(substr($request[1], 0, 1)) === 2){
                if(empty($update)){
                    $update[0] = $request;
                }else{
                    $update[count($update)] = $request;
                }
            } else if(intval(substr($request[1], 0, 1)) === 3){
                if(empty($delete)){
                    $delete[0] = $request;
                }else{
                    $delete[count($delete)] = $request;
                }
            } else if(intval(substr($request[1], 0, 1)) === 4){
                if(empty($remove)){
                    $remove[0] = $request;
                }else{
                    $remove[count($remove)] = $request;
                }
            }
        }
    }
}

$non_rs_search_f = 0;

$rpo = @fopen(RNK_FILE, "r") or $non_rs_search_f = 1;
$rnk_all = array();
$rnk_low = 999999999;

//クエリエラー時のエラー文
$body = "ランキング用データが存在しません\n";
$body .= "XMLが作成できませんでした\n＜対象店舗＞\n\n";
$body .= "/////ここから//////\n";
$body .= $error_gid_buffer;
$body .= "\n/////ここまで//////" . PHP_EOL;
if($non_rs_search_f == 1){
    send_mail(MAIL_TO, MAIL_SUBJECT_RNK_ERROR, $body);
}

while(($line = fgets($rpo))){
    $rnk_array = explode(',',$line);
    if(isset($idlist_all[$rnk_array[1]])){
	    $rnk_all[$rnk_array[1]]['trend'] = trim((string)$rnk_array[2]);
	    $rnk_all[$rnk_array[1]]['point'] = trim((string)$rnk_array[3]);
	    $rnk_all[$rnk_array[1]]['ppref'] = trim((string)$rnk_array[5]);
    }
    $rnk_float = (float)$rnk_array[2];
    if($rnk_low > $rnk_float){
        $rnk_low = $rnk_float;
    }
    unset($rnk_array);
}

fclose($rpo);



$xml_control = array();
//新規
if(!empty($create)){

    //DBコネクション作成;
    $db = new DbConnection();
    $db_err = $db->getErrorFlag();
    if($db_err){
        $body = "DB接続エラー:Make_rs_search_xml.php\n下記の店舗がXMLを新規作成する際、DBに接続できず作成できませんでした\n＜対象店舗＞\n\n";
        $body .= "/////ここから//////\n";
        $body .= $error_gid_buffer;
        $body .= "\n/////ここまで//////" . PHP_EOL;
        fputs(STDERR,$body);
        send_mail(MAIL_TO, MAIL_SUBJECT_DB_CONNECTION_FAILD, $body);
        exit;
    }
    
    $row = openCsvFile(SQL_DIR . "/" . SQL_CSV_FILE);
    $row2 = openCsvFile(SQL_DIR . "/" . "sql_rest2.csv");
    $row3 = openCsvFile(SQL_DIR . "/" . "sql_rest3.csv");
    $row4 = openCsvFile(SQL_DIR . "/" . "sql_rest4.csv");
    $row5 = openCsvFile(SQL_DIR . "/" . "sql_rest5.csv");
    $row6 = openCsvFile(SQL_DIR . "/" . "sql_rest6.csv");
    
    //配列名を連想配列名にする
    for($i = 0; $i < count($row); $i++){
        $row_name[trim($row[$i][0])] = $row[$i];
    }
    for($i = 0; $i < count($row2); $i++){
        $row_name2[trim($row2[$i][0])] = $row2[$i];
    }
    for($i = 0; $i < count($row3); $i++){
        $row_name3[trim($row3[$i][0])] = $row3[$i];
    }
    for($i = 0; $i < count($row4); $i++){
        $row_name4[trim($row4[$i][0])] = $row4[$i];
    }
    for($i = 0; $i < count($row5); $i++){
        $row_name5[trim($row5[$i][0])] = $row5[$i];
    }
    for($i = 0; $i < count($row6); $i++){
        $row_name6[trim($row6[$i][0])] = $row6[$i];
    }
    for($freq = 0; $freq < count($create) / FREQ_EXE; $freq++){
        
        //SqlTreeクラス作成
        $tree = new SqlTree($db, $row_name, 'root');
        $tree2 = new SqlTree($db, $row_name2, 'root');
        $tree3 = new SqlTree($db, $row_name3, 'root');
        $tree4 = new SqlTree($db, $row_name4, 'root');
        $tree5 = new SqlTree($db, $row_name5, 'root');
        $tree6 = new SqlTree($db, $row_name6, 'root');
        $i = 0;
        $res = array();
        $database = array();
        $database2 = array();
        $database3 = array();
        $database4 = array();
        $database5 = array();
        $database6 = array();
        $special = array();
        $sqltree_error = true;
        //クエリエラー時のエラー文
        $body = "DB問い合わせエラー:Make_rs_search_xml.php\n下記の店舗はXMLを新規作成する際SQLクエリ実行でエラーとなり\n";
        $body .= "XMLが作成できませんでした\n＜対象店舗＞\n\n";
        $body .= "/////ここから//////\n";
        $body .= $error_gid_buffer;
        $body .= "\n/////ここまで//////" . PHP_EOL;
        
        for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){

            $res['key'][$i]['root'] = $create[$freq_s][0];
            
            $i++;
        }   
        
        $sqltree_error = $tree -> exeAllQuery($res);
        if($sqltree_error === false){
            fputs(STDERR,$body);
            send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
            exit;
        } else {
            $database = $tree -> getRes();
        }
        
        //print_r($database['word']);
        //print_r($database['word_all']);
        
        $ensen_res = '';
        if(is_array($database['word_all'])){
            foreach($database['word_all'] as $key => $value){
                
                unset($shop_word_tmp);
                
                for($i = 0; $i < count($value); $i++){
                    if( preg_match("/TOKYUSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/HIROSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/SEIBUSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/MEISTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/KINSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/KEIOSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/OSAKAKANJYOSTA(\d*)/", $value[$i]['WID']) ){
                        $ensen_res[$key][(isset($ensen_res[$key][0]) ? count($ensen_res[$key]) : 0 )] = $value[$i];
                    }
                    
                    //不必要、削除対象は除外
                    if($value[$i]['WID'] != 'SVF001' && $value[$i]['WID'] != 'SVF002'){
                        $shop_word_tmp[(empty($shop_word_tmp) ? 0 : count($shop_word_tmp))] = $value[$i];
                    }
                }
                
                $database['word_all'][$key] = $shop_word_tmp;
                
            }
            $sqltree_error = $tree3 -> exeAllQuery($ensen_res);
            if($sqltree_error === false){
                fputs(STDERR,$body);
                send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
                exit;
            } else {
                $database3 = $tree3 -> getRes();
            }
            $database['ensen_word'] = $database3['ensen_word'];
            $database['ensen_word_name'] = $database3['ensen_word_name'];
        
        }
        
        for($i = 0 ; $i < count($res['key']) ; $i++){
            if(!empty($res['key'][$i]['root'])){
                getLogicWord($database, $res['key'][$i]['root']);
                searchNaviWord($database, $res['key'][$i]['root']);
            }
        }
        if(is_array($database['special_word'])){
            $sqltree_error = $tree6 -> exeAllQuery($database['special_word']);
            if($sqltree_error === false){
                fputs(STDERR,$body);
                send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
                exit;
            } else {
                $special = $tree6 -> getRes();
            }
            $database['special_word_name'] = $special['special_word_name'];
        }
        
        $sqltree_error = $tree4 -> exeAllQuery($database['word_all']);
        if($sqltree_error === false){
            fputs(STDERR,$body);
            send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
            exit;
        } else {
            $database4 = $tree4 -> getRes();
        }
        
        $sqltree_error = $tree2 -> exeAllQuery($database4['ag_word_all']);
        if($sqltree_error === false){
            fputs(STDERR,$body);
            send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
            exit;
        } else {
            $database2 = $tree2 -> getRes();
        }
        
        $sqltree_error = $tree5 -> exeAllQuery($database2['aggregation_all']);
        if($sqltree_error === false){
            fputs(STDERR,$body);
            send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
            exit;
        } else {
            $database6 = $tree5 -> getRes();
        }
        $database['aggregation_cat_d'] = $database2['aggregation_1'];
        $database['aggregation_cat_c'] = $database2['aggregation_2'];
        $database['aggregation_cat_b'] = $database2['aggregation_3'];
        $database['aggregation_cat_a'] = $database2['aggregation_4'];
        $database['aggregation_all'] = $database6['status_a_word'];
        $database['aggregation_all_name'] = $database6['status_a_word_name'];
        
        for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
        
        //fputs(STDERR,$create[$freq_s][0]."(N)\n");
        
            $database['shop'][$create[$freq_s][0]][0]['PRIORITY_RS'] = (empty($create[$freq_s][3]) ? 0 : $create[$freq_s][3]);
            $database['shop'][$create[$freq_s][0]][0]['PRIORITY_GS'] = (empty($create[$freq_s][4]) ? 0 : $create[$freq_s][4]);
            $database['shop_tmp'][$create[$freq_s][0]][0]['PRIORITY_RS'] = (empty($create[$freq_s][3]) ? 0 : $create[$freq_s][3]);
            $database['shop_tmp'][$create[$freq_s][0]][0]['PRIORITY_GS'] = (empty($create[$freq_s][4]) ? 0 : $create[$freq_s][4]);
            
            if(isset($create[$freq_s][0])){
                
                //掲出フラグ
                $RESTAURANT = 'N';          //CLT017
                $PREMIUM = 'N';             //SVF131
                $PREMIUM_AMEX = 'N';        //SVF172
                $TRUEREST = 'N';            //CLT001
                $SOKUHAN = 'N';             //CLT013, CLT014
                $CUSTOM = 'N';              //SVF066
                $BLOG = 'N';
                $NOMENU = 'N';              //SVF136
                
                $KUTIKOMI = 'N';
                $OTOKU = 'N';
                
                $SUICA = 'N';
                
                $UPPERPR = 'N';
                
                $SENIOR = 'N';
                
                $SECRETARY = 'N';
                
                //SHOP_WORDにIDが有るか無いか判別
                $if_false = 0;
                
                //タスクを入れる配列
                $xml_name = array();
                $xml_file = array();
                $xml_remove = array();
                
                //単にエンティティを加えるのみ
                $xml_add_entity = array();
                
                $shop_word = $database['shop_word'][$create[$freq_s][0]];
                
                if(!empty($shop_word)){
                    for($i = 0; $i < count($shop_word); $i++){
                        
                        //CLT017
                        if($shop_word[$i]['WID'] == 'CLT017' && $shop_word[$i]['STATE'] == 'A'){
                            $RESTAURANT = 'A';
                        }
                        
                        //SVF131
                        if($shop_word[$i]['WID'] == 'SVF131' && $shop_word[$i]['STATE'] == 'A'){
                            $PREMIUM = 'A';
                        }
                        
                        //SVF172
                        if($shop_word[$i]['WID'] == 'SVF172' && $shop_word[$i]['STATE'] == 'A'){
                            $PREMIUM_AMEX = 'A';
                        }

                        //CLT001
                        if($shop_word[$i]['WID'] == 'CLT001' && $shop_word[$i]['STATE'] == 'A'){
                            $TRUEREST = 'A';
                        }
                        
                        //CLT013, CLT014
                        if(($shop_word[$i]['WID'] == 'CLT013' && $shop_word[$i]['STATE'] == 'A') || 
                           ($shop_word[$i]['WID'] == 'CLT014' && $shop_word[$i]['STATE'] == 'A') ){
                            $SOKUHAN = 'A';
                        }
                        
                        //SVF066
                        if($shop_word[$i]['WID'] == 'SVF066' && $shop_word[$i]['STATE'] == 'A'){
                            $CUSTOM = 'A';
                        }
                        
                        //SVF072口コミ
                        if($shop_word[$i]['WID'] == 'SVF072' && $shop_word[$i]['STATE'] == 'A'){
                            $KUTIKOMI = 'A';
                        }
                        //SVF006お得掲示板
                        if($shop_word[$i]['WID'] == 'SVF006' && $shop_word[$i]['STATE'] == 'A'){
                            $OTOKU = 'A';
                        }
                        
                        //SVF060ぐるなびシニア
                        if($shop_word[$i]['WID'] == 'SVF060' && $shop_word[$i]['STATE'] == 'A'){
                            $SENIOR = 'A';
                        }
                        
                        //SVF136
                        if($shop_word[$i]['WID'] == 'SVF136' && $shop_word[$i]['STATE'] == 'A'){
                            $NOMENU = 'A';
                        }
                        //秘書室
                        if(($shop_word[$i]['WID'] == 'SVF036' && $shop_word[$i]['STATE'] == 'A') || 
                           ($shop_word[$i]['WID'] == 'SVF03603' && $shop_word[$i]['STATE'] == 'A') ){
                            $SECRETARY = 'A';
                        }
                        
                    }
                    
                    if($PREMIUM == 'N'){
                        $shop_word_pre = $database['rest_word_use'][$create[$freq_s][0]];
                        if(!empty($shop_word_pre)){
                            for($i = 0; $i < count($shop_word_pre); $i++){
                                if($shop_word_pre[$i]['WID'] == 'SVF131' && ($shop_word_pre[$i]['STATE'] == 'E' || $shop_word_pre[$i]['STATE'] == 'X')){
                                    $PREMIUM = 'X';
                                }
                            }
                        }
                    }
                    if($SECRETARY == 'N'){
                        $shop_word_pre = $database['rest_word_use'][$create[$freq_s][0]];
                        if(!empty($shop_word_pre)){
                            for($i = 0; $i < count($shop_word_pre); $i++){
                                if($shop_word_pre[$i]['WID'] == 'SVF036' && ($shop_word_pre[$i]['STATE'] == 'E' || $shop_word_pre[$i]['STATE'] == 'X')){
                                    $SECRETARY = 'X';
                                }
                            }
                        }
                    }

                    
                    for($i = 0; $i < count($shop_word); $i++){
                        if($shop_word[$i]['WID'] == 'CLT007' && $shop_word[$i]['STATE'] == 'A'){
                            $RESTAURANT = 'N';
                        }
                        if($shop_word[$i]['WID'] == 'CLT005' && $shop_word[$i]['STATE'] == 'A'){
                            $RESTAURANT = 'N';
                        }
                        if($shop_word[$i]['WID'] == 'CLT019' && $shop_word[$i]['STATE'] == 'A'){
                            $RESTAURANT = 'N';
                        }
                    }
                    
                    if((!empty($database['pr_banner_0'][$create[$freq_s][0]][0]['ID']) || !empty($database['pr_banner_1'][$create[$freq_s][0]][0]['ID'])) && $RESTAURANT == 'A'){
                        $UPPERPR = 'A';
                    }
                    
					//if(!empty($database['suica'][$create[$freq_s][0]][0]['gid'])){
					//	$SUICA = 'A';
					//}
                    
                    if(@file_exists(OUTPUT_DIR . "/" . PARTS_DIR . "/rest_blog/" . substr(md5($create[$freq_s][0]), 0, 2) . "/" . $create[$freq_s][0] . ".xml")){
                        $BLOG = 'A';
                    }
                    
                    //xml_controlへの書き込みフラグ
                    $xml_control[$create[$freq_s][0]]['rest'] = 1;
                    $xml_control[$create[$freq_s][0]]['rest_word'] = 1;
                    //$xml_control[$create[$freq_s][0]]['rest_menu'] = 1;
                    $xml_control[$create[$freq_s][0]]['rest_dd'] = 1;
                    $xml_control[$create[$freq_s][0]]['rest_premium'] = 1;
                    $xml_control[$create[$freq_s][0]]['rest_custom'] = 1;
                    $xml_control[$create[$freq_s][0]]['rest_upperpr'] = 1;
					$xml_control[$create[$freq_s][0]]['rest_suica'] = 0;
                    $xml_control[$create[$freq_s][0]]['rest_bom'] = 0;
                    $xml_control[$create[$freq_s][0]]['rest_otoku'] = 0;
                    $xml_control[$create[$freq_s][0]]['rest_coupon'] = 1;
                    $xml_control[$create[$freq_s][0]]['rest_seo'] = 1;

					if($SENIOR == 'A'){
						$xml_control[$create[$freq_s][0]]['rest_senior'] = 1;
						$xml_name['I'] = 'rest_senior';
						$xml_file['I'] = 'rest_senior';
					} else {
                        $xml_control[$create[$freq_s][0]]['rest_senior'] = 0;
					}
                    
                    //作成する時のXML名
                    $xml_name['A'] = 'rest';
                    $xml_name['B'] = 'rest_word';
                    //$xml_name['C'] = 'rest_menu';
                    $xml_name['D'] = 'rest_dd';
                    $xml_name['E'] = 'rest_upperpr';
                    $xml_name['F'] = 'rest_premium';
                    $xml_name['G'] = 'rest_custom';
					$xml_name['H'] = 'rest_suica';
                    $xml_name['J'] = 'rest_coupon';
                    $xml_name['K'] = 'rest_seo';
                        
                    //作成する時のXML名
                    $xml_file['A'] = 'rest';
                    $xml_file['B'] = 'rest_word';
                    //$xml_file['C'] = 'rest_menu';
                    $xml_file['D'] = 'rest_dd';
                    $xml_file['E'] = 'rest_upperpr';
                    $xml_file['F'] = 'rest_premium';
                    $xml_file['G'] = 'rest_custom';
					$xml_file['H'] = 'rest_suica';
                    $xml_file['J'] = 'rest_coupon';
                    $xml_file['K'] = 'rest_seo';
                    
                    if($RESTAURANT == 'N' && ($PREMIUM == 'A' || $SECRETARY == 'A') ){
                        $xml_file['A'] = 'rest_tmp';
                    }
                    if($RESTAURANT == 'N' && $PREMIUM_AMEX == 'A'){
                        $xml_file['A'] = 'rest_tmp';
                    }
                    if($NOMENU == 'A'){
                        $database['menutab'][$create[$freq_s][0]] = '';
                    }
                    
                } else {
                    
                    $if_false = 1;
                    
                }
                
                if($if_false == 0){
                    
                    $hash2 = substr(md5($create[$freq_s][0]), 0, 2);
                    $entitiy_value = "";
                    $word_value = "";
                    
                    if(!empty($xml_name)){
                        foreach($xml_name as $key => $value){
                            
                            $xmltree[$xml_file[$key]] -> getDBConnection($database);
                            $source['ID'] = $create[$freq_s][0];
                            
                            if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value)){
                                mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                                system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                            }
                            
                            if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2)){
                                mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                                system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                            }
                            
                            
                            $chmod = 0;
                            if(!file_exists(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml")){
                                $chmod = 1;
                            }
                            
                            $parts_data = $xmltree[$xml_file[$key]] -> getXml($source);
                            
//                          if(!$fp = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml", "w")){
//                              $fwite_error_gid_buffer[$source['ID']] .= "fileOpen_" . $xml_file[$key] . ",";
//                          }
                            // ファイル書込み方法変更
                            $ret = make_file(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml",$parts_data,$xml_file[$key],"create");
                            if($ret){
                                $fwite_error_gid_buffer[$source['ID']] .= $ret;
                            }
                            
                            if($chmod == 1){
                                system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml");
                            }
                            
                            //echo "start fwrite (" . $value . " : " . $create[$freq_s][0] . ") " . microtime() . "\n";
                            
//                          flock($fp, LOCK_EX);
//                          if(!fwrite($fp, $parts_data)){
//                              $fwite_error_gid_buffer[$source['ID']] .= "create_" . $xml_file[$key] . ",";
//                          }
//                          flock($fp, LOCK_UN);
//                          fclose($fp);
                            
                            //echo "end fwrite (" . $value . " : " . $create[$freq_s][0] . ") " . microtime() . "\n";
                            
                        }
                        
                        $xml_entity = array();
                        
                        if($RESTAURANT == 'N' && $PREMIUM == 'X'){
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['F'] = 'rest_premium';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'N' && $PREMIUM == 'A'){
                            //REST_TMP＋プレミアム有り
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['F'] = 'rest_premium';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'A' && ($PREMIUM == 'N' || $PREMIUM == 'X') && $TRUEREST == 'N'){
                            //プレミアム無し＋カスタム無し
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'A' && ($PREMIUM == 'N' || $PREMIUM == 'X') && $TRUEREST == 'A' && $SOKUHAN == 'N'){
                            //プレミアム無し＋カスタム有り
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['G'] = 'rest_custom';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'A' && ($PREMIUM == 'N' || $PREMIUM == 'X') && $TRUEREST == 'A' && $SOKUHAN == 'A' && $CUSTOM == 'N'){
                            //プレミアム無し＋カスタム無し
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'A' && ($PREMIUM == 'N' || $PREMIUM == 'X') && $TRUEREST == 'A' && $SOKUHAN == 'A' && $CUSTOM == 'A'){
                            //プレミアム無し＋カスタム有り
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['G'] = 'rest_custom';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'A' && $PREMIUM == 'A' && $TRUEREST == 'N'){
                            //プレミアム有り＋カスタム無し
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['F'] = 'rest_premium';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'A' && $PREMIUM == 'A' && $TRUEREST == 'A' && $SOKUHAN == 'N'){
                            //プレミアム有り＋カスタム有り
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['F'] = 'rest_premium';
                            $xml_entity['G'] = 'rest_custom';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'A' && $PREMIUM == 'A' && $TRUEREST == 'A' && $SOKUHAN == 'A' && $CUSTOM == 'N'){
                            //プレミアム有り＋カスタム無し
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['F'] = 'rest_premium';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } elseif($RESTAURANT == 'A' && $PREMIUM == 'A' && $TRUEREST == 'A' && $SOKUHAN == 'A' && $CUSTOM == 'A'){
                            //プレミアム有り＋カスタム有り
                            
                            //作成する時のXML名
                            $xml_entity['A'] = 'rest';
                            $xml_entity['B'] = 'rest_word';
                            //$xml_entity['C'] = 'rest_menu';
                            $xml_entity['D'] = 'rest_dd';
                            $xml_entity['F'] = 'rest_premium';
                            $xml_entity['G'] = 'rest_custom';
                            $xml_entity['J'] = 'rest_coupon';
                            $xml_entity['K'] = 'rest_seo';
                            
                        } else{
                            //秘書室契約のみ
                            if($RESTAURANT == 'N' && $SECRETARY == 'A'){
                                $xml_entity['A'] = 'rest';
                                $xml_entity['B'] = 'rest_word';
                            }
                        
                        }
                        
                        //上位PRグループ
                        if($UPPERPR == 'A'){
                            $xml_entity['E'] = 'rest_upperpr';
                        }
                        
                        //スイカグループ
						if($SUICA == 'A'){
							$xml_entity['H'] = 'rest_suica';
						}
                        
                        //口コミ
                        if($KUTIKOMI == 'A'){
                            $xml_entity['ADD1'] = 'rest_review';
                        }
                        
                        //お得掲示板
                        if($OTOKU == 'A'){
                            $xml_entity['ADD2'] = 'rest_otoku';
                        }
                        
                        //ブログ
                        if($BLOG == 'A'){
                            $xml_entity['ADD3'] = 'rest_blog';
                        }
                        
                        //ぐるなびシニア
						if($SENIOR == 'A'){
							$xml_entity['I'] = 'rest_senior';
						}
                        
                    }
            
                    //"rest"のエンティティを組まない場合はSEARCHは作る必要が無い
                    if(in_array('rest',$xml_entity) === false){
                        $search_xml_path = OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml";
                        //既に存在している場合はSEARCHを消す
                        if(file_exists($search_xml_path)){
                            //@unlink($search_xml_path);
                        }
                        continue;
                    }

                
                    if(!empty($xml_entity)){
                        
                        $entitiy_value = "";
                        $word_value = "";
                        
                        foreach($xml_entity as $key => $value){
                            $entitiy_value .= "    <!ENTITY " . $value . " SYSTEM \"../../../" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml\">\n";
                            $word_value .= "    &" . $value . ";\n";
                            
                            if(preg_match("/^ADD/", $key)){
                                
                                if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value)){
                                    mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                                    system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                                }
                                if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2)){
                                    mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                                    system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                                }
                                
                                if(!file_exists(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml")){
                                    touch(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml");
                                }
                            }
                        }
                        
                        $entitiy_value = preg_replace("/\n$/", "", $entitiy_value);
                        $word_value = preg_replace("/\n$/", "", $word_value);
                        
                    }
                    
                    
                    
                    
                    if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR)){
                        mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR);
                        system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR);
                        
                    }
                    
                    if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2)){
                        mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2);
                        system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2);
                    }
                    
                    $chmod = 0;
                    if(!file_exists(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml")){
                        $chmod = 1;
                    }
                    
                    if(!$fpr = fopen(XML_DIR . "/" . RS_SEARCH, "r")){
                        $fwite_error_gid_buffer[$create[$freq_s][0]] .= "fileOpen_rs_search_tmplate,";
                    }
                    
                    
                    if(trim($create[$freq_s][2]) === ''){
                        $_o = substr(md5(sprintf("%s%s", $create[$freq_s][0], date("Ymd", time()))),0,6);
                        $create[$freq_s][2] = hexdec("0x" . $_o);
                    }
                    
                    
                    $lines = "";
                    while(($line = fgets($fpr))){
                        $line = str_replace("@ENTITY_DATA", $entitiy_value, $line);
                        $line = str_replace("@ID", $create[$freq_s][0], $line);
                        $line = str_replace("@UNIQUE_ID", $create[$freq_s][0], $line);
                        $line = str_replace("@DATE", date("Y-m-d H:i:s", time()), $line);
                        $line = str_replace("@ORDER", trim($create[$freq_s][2]), $line);
                        if(CAT_ORDER_RNK == 1){
                            if($create[$freq_s][5]!=''){
                                    $line = str_replace("@CAT_ORDER",trim($create[$freq_s][5]), $line);
                            }
                            else{
                                    $line = str_replace("@CAT_ORDER", rand(1000000,1999999), $line);
                            }
                        }
                        else{
                            $line = str_replace("@CAT_ORDER", rand(1000000,4999999), $line);
                        }
                        
                        if(isset($rnk_all[$create[$freq_s][0]]['trend']) && !preg_match("/^3/" , $create[$freq_s][0])){
                            $line = str_replace("@RNK_TREND", $rnk_all[$create[$freq_s][0]]['trend'], $line);
                        } elseif(preg_match("/^3/" , $create[$freq_s][0])){
                            $line = str_replace("@RNK_TREND", $rnk_low - 100, $line);
                        } else {
                            $line = str_replace("@RNK_TREND", $rnk_low - 10, $line);
                        }
                        if(isset($rnk_all[$create[$freq_s][0]]['point']) && !preg_match("/^3/" , $create[$freq_s][0])){
                            $line = str_replace("@RNK_POINT", $rnk_all[$create[$freq_s][0]]['point'], $line);
                        } else {
                            $line = str_replace("@RNK_POINT", '0', $line);
                        }
                        if(isset($rnk_all[$create[$freq_s][0]]['ppref'])){
                            $line = str_replace("@RNK_PPREF", $rnk_all[$create[$freq_s][0]]['ppref'], $line);
                        } else {
                            $line = str_replace("@RNK_PPREF", '0.00', $line);
                        }

                        $line = str_replace("@ENTITY_WORD", $word_value, $line);
                        
                        $lines .= $line;
                    }
                    
                    //if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml", "w")){
                    //  $fwite_error_gid_buffer[$create[$freq_s][0]] .= "fileOpen_rs_search,";
                    //}
                    
                    $ret = make_file(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml",$lines,"rs_search","create");
                    if($ret){
                        $fwite_error_gid_buffer[$create[$freq_s][0]] .= $ret;
                    }
                    
                    if($chmod == 1){
                        system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml");
                    }

                    
                    //flock($fpw, LOCK_EX);
                    //if(!fwrite($fpw, $lines)){
                    //  $fwite_error_gid_buffer[$create[$freq_s][0]] .= "create_rs_search,";
                    //}
                    //flock($fpw, LOCK_UN);
                    
                    
                    fclose($fpr);
                    //fclose($fpw);
                    
                } else {
                    
                    //エラー文
                    fputs(STDERR,"SHOP_WORD RECORDS NOT FOUND ID:" . $create[$freq_s][0] . 
                            " MODE:CREATE" . 
                            " LINE:" . $create[$freq_s][0] . "," . $create[$freq_s][1] . "," . $create[$freq_s][2] . "\n");
                    
                }
            }
        }
        
    unset($tree);
    unset($tree2);
    unset($tree3);
    unset($tree4);
    unset($tree5);
    unset($tree6);
    //$db->disconnect();
    //unset($db);
    //fputs(STDERR,"FREQ:".$freq."\n");
    }
}

//更新
if(!empty($update)){

    //SQL
    $db = new DbConnection();
    $db_err = $db->getErrorFlag();
    if($db_err){
        $body = "DB接続エラー:Make_rs_search_xml.php\n下記の店舗がXMLを更新する際、DBに接続できず作成できませんでした\n＜対象店舗＞\n\n";
        $body .= "/////ここから//////\n";
        $body .= $error_gid_buffer;
        $body .= "\n/////ここまで//////" . PHP_EOL;
        fputs(STDERR,$body);
        send_mail(MAIL_TO, MAIL_SUBJECT_DB_CONNECTION_FAILD, $body);
        exit;
    }
    $row = openCsvFile(SQL_DIR . "/" . SQL_CSV_FILE);
    $row2 = openCsvFile(SQL_DIR . "/" . "sql_rest2.csv");
    $row3 = openCsvFile(SQL_DIR . "/" . "sql_rest3.csv");
    $row4 = openCsvFile(SQL_DIR . "/" . "sql_rest4.csv");
    $row5 = openCsvFile(SQL_DIR . "/" . "sql_rest5.csv");
    $row6 = openCsvFile(SQL_DIR . "/" . "sql_rest6.csv");
    
    //配列名を連想配列名にする
    for($i = 0; $i < count($row); $i++){
        $row_name[trim($row[$i][0])] = $row[$i];
    }
    for($i = 0; $i < count($row2); $i++){
        $row_name2[trim($row2[$i][0])] = $row2[$i];
    }
    for($i = 0; $i < count($row3); $i++){
        $row_name3[trim($row3[$i][0])] = $row3[$i];
    }
    for($i = 0; $i < count($row4); $i++){
        $row_name4[trim($row4[$i][0])] = $row4[$i];
    }
    for($i = 0; $i < count($row5); $i++){
        $row_name5[trim($row5[$i][0])] = $row5[$i];
    }
    for($i = 0; $i < count($row6); $i++){
        $row_name6[trim($row6[$i][0])] = $row6[$i];
    }
    
    for($freq = 0; $freq < count($update) / FREQ_EXE; $freq++){
        
        
        //SqlTreeクラス作成
        $tree = new SqlTree($db, $row_name, 'root');
        $tree2 = new SqlTree($db, $row_name2, 'root');
        $tree3 = new SqlTree($db, $row_name3, 'root');
        $tree4 = new SqlTree($db, $row_name4, 'root');
        $tree5 = new SqlTree($db, $row_name5, 'root');
        $tree6 = new SqlTree($db, $row_name6, 'root');
        $i = 0;
        $res = array();
        $database = array();
        $database2 = array();
        $database3 = array();
        $database4 = array();
        $database5 = array();
        $database6 = array();
        $special = array();
        $sqltree_error = true;
        //クエリエラー時のエラー文
        $body = "DB問い合わせエラー:Make_rs_search_xml.php\n下記の店舗はXMLを更新する際SQLクエリ実行でエラーとなり\n";
        $body .= "XMLが作成できませんでした\n＜対象店舗＞\n\n";
        $body .= "/////ここから//////\n";
        $body .= $error_gid_buffer;
        $body .= "\n/////ここまで//////" . PHP_EOL;
        
        
        for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
            $res['key'][$i]['root'] = $update[$freq_s][0];
            
            $i++;
        }
        
        $sqltree_error = $tree -> exeAllQuery($res);
        if($sqltree_error === false){
            fputs(STDERR,$body);
            send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
            exit;
        } else {
            $database = $tree -> getRes();
        }
        
        $ensen_res = '';
        
        if(!empty($database['word_all'])){
            foreach($database['word_all'] as $key => $value){
                
                unset($shop_word_tmp);
                
                for($i = 0; $i < count($value); $i++){
                    if( preg_match("/TOKYUSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/HIROSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/SEIBUSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/MEISTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/KINSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/KEIOSTA(\d*)/", $value[$i]['WID']) ||
                        preg_match("/OSAKAKANJYOSTA(\d*)/", $value[$i]['WID']) ){
                        $ensen_res[$key][(isset($ensen_res[$key][0]) ? count($ensen_res[$key]) : 0 )] = $value[$i];
                    }
                    
                    //不必要、削除対象は除外
                    if($value[$i]['WID'] != 'SVF001' && $value[$i]['WID'] != 'SVF002'){
                        $shop_word_tmp[(empty($shop_word_tmp) ? 0 : count($shop_word_tmp))] = $value[$i];
                    }
                }
                
                $database['word_all'][$key] = $shop_word_tmp;
                
            }
            
            $sqltree_error = $tree3 -> exeAllQuery($ensen_res);
            if($sqltree_error === false){
                fputs(STDERR,$body);
                send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
                exit;
            } else {
                $database3 = $tree3 -> getRes();
            }
            
            $database['ensen_word'] = $database3['ensen_word'];
            $database['ensen_word_name'] = $database3['ensen_word_name'];
        }
        
        for($i = 0 ; $i < count($res['key']) ; $i++){
            if(!empty($res['key'][$i]['root'])){
                getLogicWord($database, $res['key'][$i]['root']);
                 searchNaviWord($database, $res['key'][$i]['root']);
            }
        }
        if(!empty($database['special_word'])){
            $sqltree_error = $tree6 -> exeAllQuery($database['special_word']);
            if($sqltree_error === false){
                fputs(STDERR,$body);
                send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
                exit;
            } else {
                $special = $tree6 -> getRes();
            }
            $database['special_word_name'] = $special['special_word_name'];
        }
        
        $sqltree_error = $tree4 -> exeAllQuery($database['word_all']);
        if($sqltree_error === false){
            fputs(STDERR,$body);
            send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
            exit;
        } else {
            $database4 = $tree4 -> getRes();
        }
        
        $sqltree_error = $tree2 -> exeAllQuery($database4['ag_word_all']);
        if($sqltree_error === false){
            fputs(STDERR,$body);
            send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
            exit;
        } else {
            $database2 = $tree2 -> getRes();
        }
        
        $sqltree_error = $tree5 -> exeAllQuery($database2['aggregation_all']);
        if($sqltree_error === false){
            fputs(STDERR,$body);
            send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
            exit;
        } else {
            $database6 = $tree5 -> getRes();
        }

        $database['aggregation_cat_d'] = $database2['aggregation_1'];
        $database['aggregation_cat_c'] = $database2['aggregation_2'];
        $database['aggregation_cat_b'] = $database2['aggregation_3'];
        $database['aggregation_cat_a'] = $database2['aggregation_4'];
        $database['aggregation_all'] = $database6['status_a_word'];
        $database['aggregation_all_name'] = $database6['status_a_word_name'];
        
        $tag_search_value[0] = 'rest.orders.rs_priority';
        $tag_search_value[1] = 'rest.orders.gs_priority';
        
        for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
            
            $match = array();

            //fputs(STDERR,$update[$freq_s][0]."(U)\n");
            
            if(isset($update[$freq_s][0])){
                if($update[$freq_s][3] == '' || $update[$freq_s][4] == ''){
                    
                    $hash2 = substr(md5($update[$freq_s][0]), 0, 2);
                    
                    $match = xmlGetValue(OUTPUT_DIR . "/" . PARTS_DIR . "/rest/" . $hash2 . "/" . $update[$freq_s][0] . ".xml", $tag_search_value);
                    
                    if($update[$freq_s][3] == ''){
                        if($match[0] == ''){
                            $update[$freq_s][3] = '0';
                        } else {
                            $update[$freq_s][3] = $match[0];
                        }
                    }
                    if($update[$freq_s][4] == ''){
                        if($match[1] == ''){
                            $update[$freq_s][4] = '0';
                        } else {
                            $update[$freq_s][4] = $match[1];
                        }
                    }
                    
                }
            
                $database['shop'][$update[$freq_s][0]][0]['PRIORITY_RS'] = $update[$freq_s][3];
                $database['shop'][$update[$freq_s][0]][0]['PRIORITY_GS'] = $update[$freq_s][4];
                $database['shop_tmp'][$update[$freq_s][0]][0]['PRIORITY_RS'] = $update[$freq_s][3];
                $database['shop_tmp'][$update[$freq_s][0]][0]['PRIORITY_GS'] = $update[$freq_s][4];
                
                //掲出フラグ
                $RESTAURANT = 'N';          //CLT017
                $PREMIUM = 'N';             //SVF131
                $PREMIUM_AMEX = 'N';        //SVF172
                $TRUEREST = 'N';            //CLT001
                $SOKUHAN = 'N';             //CLT013, CLT014
                $CUSTOM = 'N';              //SVF066
                $NOMENU = 'N';              //SVF136
                
                $KUTIKOMI = 'N';
                $OTOKU = 'N';
                
                $UPPERPR = 'N';
                
                $SUICA = 'N';
                
                $SENIOR = 'N';
                
                $SECRETARY = 'N';
                
                //SHOP_WORDにIDが有るか無いか判別
                $if_false = 0;
                
                //タスクを入れる配列
                $xml_name = array();
                $xml_file = array();
                $xml_remove = array();
                
                //単にエンティティに追加するだけ
                $xml_add_entity = array();
                $xml_add_entity['rest_review'] = 0;
                $xml_add_entity['rest_otoku'] = 0;
                
                $shop_word = $database['shop_word'][$update[$freq_s][0]];
                
                if(!empty($shop_word)){
                    
                    for($i = 0; $i < count($shop_word); $i++){
                        
                        //CLT017
                        if($shop_word[$i]['WID'] == 'CLT017' && $shop_word[$i]['STATE'] == 'A'){
                            $RESTAURANT = 'A';
                        }
                        
                        //SVF131
                        if($shop_word[$i]['WID'] == 'SVF131' && $shop_word[$i]['STATE'] == 'A'){
                            $PREMIUM = 'A';
                        }
                        //SVF172
                        if($shop_word[$i]['WID'] == 'SVF172' && $shop_word[$i]['STATE'] == 'A'){
                            $PREMIUM_AMEX = 'A';
                        }
                        
                        //CLT001
                        if($shop_word[$i]['WID'] == 'CLT001' && $shop_word[$i]['STATE'] == 'A'){
                            $TRUEREST = 'A';
                        }
                        
                        //CLT013, CLT014
                        if(($shop_word[$i]['WID'] == 'CLT013' && $shop_word[$i]['STATE'] == 'A') || 
                           ($shop_word[$i]['WID'] == 'CLT014' && $shop_word[$i]['STATE'] == 'A') ){
                            $SOKUHAN = 'A';
                        }
                        
                        //SVF066
                        if($shop_word[$i]['WID'] == 'SVF066' && $shop_word[$i]['STATE'] == 'A'){
                            $CUSTOM = 'A';
                        }
                        
                        //SVF072口コミ
                        if($shop_word[$i]['WID'] == 'SVF072' && $shop_word[$i]['STATE'] == 'A'){
                            $KUTIKOMI = 'A';
                        }
                        //SVF006お得掲示板
                        if($shop_word[$i]['WID'] == 'SVF006' && $shop_word[$i]['STATE'] == 'A'){
                            $OTOKU = 'A';
                        }
                        
                        //SVF060ぐるなびシニア
                        if($shop_word[$i]['WID'] == 'SVF060' && $shop_word[$i]['STATE'] == 'A'){
                            $SENIOR = 'A';
                        }
                        //SVF136
                        if($shop_word[$i]['WID'] == 'SVF136' && $shop_word[$i]['STATE'] == 'A'){
                            $NOMENU = 'A';
                        }
                        //秘書室
                        if(($shop_word[$i]['WID'] == 'SVF036' && $shop_word[$i]['STATE'] == 'A') || 
                           ($shop_word[$i]['WID'] == 'SVF03603' && $shop_word[$i]['STATE'] == 'A') ){
                            $SECRETARY = 'A';
                        }

                    }
                    
                    if($PREMIUM == 'N'){
                        $shop_word_pre = $database['rest_word_use'][$update[$freq_s][0]];
                        if(!empty($shop_word_pre)){
                            for($i = 0; $i < count($shop_word_pre); $i++){
                                if($shop_word_pre[$i]['WID'] == 'SVF131' && ($shop_word_pre[$i]['STATE'] == 'E' || $shop_word_pre[$i]['STATE'] == 'X')){
                                    $PREMIUM = 'X';
                                }
                            }
                        }
                    }
                    if($SECRETARY == 'N'){
                        $shop_word_pre = $database['rest_word_use'][$create[$freq_s][0]];
                        if(!empty($shop_word_pre)){
                            for($i = 0; $i < count($shop_word_pre); $i++){
                                if($shop_word_pre[$i]['WID'] == 'SVF036' && ($shop_word_pre[$i]['STATE'] == 'E' || $shop_word_pre[$i]['STATE'] == 'X')){
                                    $SECRETARY = 'X';
                                }
                            }
                        }
                    }

                    for($i = 0; $i < count($shop_word); $i++){
                        if($shop_word[$i]['WID'] == 'CLT007' && $shop_word[$i]['STATE'] == 'A'){
                            $RESTAURANT = 'N';
                        }
                        if($shop_word[$i]['WID'] == 'CLT005' && $shop_word[$i]['STATE'] == 'A'){
                            $RESTAURANT = 'N';
                        }
                        if($shop_word[$i]['WID'] == 'CLT019' && $shop_word[$i]['STATE'] == 'A'){
                            $RESTAURANT = 'N';
                        }
                    }
                    
                    if((!empty($database['pr_banner_0'][$update[$freq_s][0]][0]['ID']) || !empty($database['pr_banner_1'][$update[$freq_s][0]][0]['ID'])) && $RESTAURANT == 'A'){
                        $UPPERPR = 'A';
                    }
                    
                    
					//if(!empty($database['suica'][$update[$freq_s][0]][0]['gid'])){
					//	$SUICA = 'A';
					//}
                    
                    //更新グループ
                    $len = strlen($update[$freq_s][1]);
                    $rest_xml_f = 0;
                    $upper_xml_f = 1;   //ぐるんがーがrs_searchのupper_prを見てしまっているので、Defultでフラグを立てる
                    $suica_xml_f = 0;
                    $create_type_xml = '';
                    $non_type = 0;
                    if($len != 1){
                        for($i = 1; $i < $len; $i++){
                            $key = substr($update[$freq_s][1], $i , 1);
                            if($key == 'A' || $key == 'B' || $key == 'D' || $key == 'F' || $key == 'G' || $key == 'J' || $key == 'K'){
                                $rest_xml_f = 1;
                            }
                            if($key == 'E'){
                                $upper_xml_f = 1;
                            }
                            if($key == 'H'){
                                $suica_xml_f = 1;
                            }
                            if($key == 'C'){
                                $rest_menu_f = 1;
                            }
                        }
                    } else {
                        
                        $non_type = 1;
                        
                    }

                    //SEARCHが無い場合は作るのでフラグを立てておく
                    $search_xml_path = OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml";
                    if(!file_exists($search_xml_path)){
                        $rest_xml_f = 1;
                        $rest_menu_f = 1;
                    }
        

                    if($rest_xml_f == 1){
                        $create_type_xml .= 'ABDFGIJK';
                    }
                    if($upper_xml_f == 1){
                        $create_type_xml .= 'E';
                    }
                    if($suica_xml_f == 1){
                        $create_type_xml .= 'H';
                    }
                    if($rest_menu_f == 1){
                        $create_type_xml .= 'C';
                    }
                    
                    //作成する時のXML名
                    $xml_name_tmp['A'] = 'rest';
                    $xml_name_tmp['B'] = 'rest_word';
                    //$xml_name_tmp['C'] = 'rest_menu';
                    $xml_name_tmp['D'] = 'rest_dd';
                    $xml_name_tmp['E'] = 'rest_upperpr';
                    $xml_name_tmp['F'] = 'rest_premium';
                    $xml_name_tmp['G'] = 'rest_custom';
					$xml_name_tmp['H'] = 'rest_suica';
					$xml_name_tmp['I'] = 'rest_senior';
                    $xml_name_tmp['J'] = 'rest_coupon';
                    $xml_name_tmp['K'] = 'rest_seo';
                    
                    $len = strlen($create_type_xml);
                    for($i = 0 ;$i < $len; $i++){
                            $key = substr($create_type_xml, $i , 1);
                            
                            $xml_name[$key] = $xml_name_tmp[$key];
                            
                    }
                    
                    //作成する時のXML名
                    $xml_file['A'] = 'rest';
                    $xml_file['B'] = 'rest_word';
                    //$xml_file['C'] = 'rest_menu';
                    $xml_file['D'] = 'rest_dd';
                    $xml_file['E'] = 'rest_upperpr';
                    $xml_file['F'] = 'rest_premium';
                    $xml_file['G'] = 'rest_custom';
					$xml_file['H'] = 'rest_suica';
					$xml_file['I'] = 'rest_senior';
                    $xml_file['J'] = 'rest_coupon';
                    $xml_file['K'] = 'rest_seo';
                    
                    if($RESTAURANT == 'N' && $PREMIUM == 'A'){
                        $xml_file['A'] = 'rest_tmp';
                    }
                    if($RESTAURANT == 'N' && $PREMIUM_AMEX == 'A'){
                        $xml_file['A'] = 'rest_tmp';
                    }
                    if($RESTAURANT == 'N' && $SECRETARY == 'A'){
                        $xml_file['A'] = 'rest_tmp';
                    }
                    if($NOMENU == 'A'){
                        $database['menutab'][$update[$freq_s][0]] = '';
                    }
                
                } else {
                    
                    //SHOP_WORDに無い
                    $if_false = 1;
                    
                }
                
                if($if_false == 0 && $non_type == 0){
                    $hash2 = substr(md5($update[$freq_s][0]), 0, 2);
                    $entitiy_value = "";
                    $word_value = "";
                    
                    $len = strlen($create_type_xml);
                    
                    $non_rs_search_f = 0;
                    
                    $fpo = @fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml", "r") 
                        or $non_rs_search_f = 1;

                    if($non_rs_search_f == 0){
                        while(($line = fgets($fpo))){
                            if(preg_match("/ENTITY (\w*) SYSTEM/", $line)){
                                $check = preg_match("/ENTITY (\w*) SYSTEM/", $line, $match_res);
                                $entitiy_value[$match_res[1]] = $line;
                            }
                            
                            if(preg_match("/&(\w*)/", $line)){
                                $check = preg_match("/&(\w*)/", $line, $match_res);
                                $word_value[$match_res[1]] = $line;
                            }
                            
                            if(preg_match("/<basic_order>(\d*)<\/basic_order>/", $line)){
                                $check = preg_match("/<basic_order>(\d*)<\/basic_order>/", $line, $match_res);
                                $number = $match_res[1];
                            }
                            if(preg_match("/<cat_order>(\d*)<\/cat_order>/", $line)){
                                $check = preg_match("/<cat_order>(\d*)<\/cat_order>/", $line, $match_res);
                                $number2 = $match_res[1];
                            }   
                        }
                            fclose($fpo);
                    }else{
                        //update処理で新規にSEARCHを作る際はbasic_order, cat_order は空
                        $number2= '';
                        $_o = substr(md5(sprintf("%s%s", $update[$freq_s][0], date("Ymd", time()))),0,6);
                        $number = hexdec("0x" . $_o);
                    }

                    
                    for($i = 0 ;$i < $len; $i++){
                    
                        $key = substr($create_type_xml, $i , 1);
                        
                        if(!empty($xml_file[$key])){
                            $value = $xml_name[$key];
                            
                            if(!empty($value)){
                                
                                $xml_control[$update[$freq_s][0]][$value] = 1;
                                
                                $xmltree[$xml_file[$key]] -> getDBConnection($database);
                                $source['ID'] = $update[$freq_s][0];
                                
                                if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value)){
                                    mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                                    system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                                }
                                
                                if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2)){
                                    mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                                    system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                                }
                                
                                $parts_data = $xmltree[$xml_file[$key]] -> getXml($source);
                                
                                //if(!$fp = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml", "w")){
                                //  $fwite_error_gid_buffer[$source['ID']] .= "fileOpen_" . $xml_file[$key] . ",";
                                //}
                                //flock($fp, LOCK_EX);
                                //if(!fwrite($fp, $parts_data)){
                                //  $fwite_error_gid_buffer[$source['ID']] .= "update_" . $xml_file[$key] . ",";
                                //}
                                //flock($fp, LOCK_UN);
                                //fclose($fp);
                                
                                // ファイル書込み方法変更
                                $ret = make_file(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml",$parts_data,$xml_file[$key],"update");
                                if($ret){
                                    $fwite_error_gid_buffer[$source['ID']] .= $ret;
                                }
                            }
                            
                        }
                    }
                    
                    $xml_entity_tmp = array();
                    
                    if($RESTAURANT == 'N' && $PREMIUM == 'X'){
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['F'] = 'rest_premium';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'N' && $PREMIUM == 'A'){
                        //REST_TMP＋プレミアム有り
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['F'] = 'rest_premium';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'A' && ($PREMIUM == 'N' || $PREMIUM == 'X') && $TRUEREST == 'N'){
                        //プレミアム無し＋カスタム無し
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'A' && ($PREMIUM == 'N' || $PREMIUM == 'X') && $TRUEREST == 'A' && $SOKUHAN == 'N'){
                        //プレミアム無し＋カスタム有り
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['G'] = 'rest_custom';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'A' && ($PREMIUM == 'N' || $PREMIUM == 'X') && $TRUEREST == 'A' && $SOKUHAN == 'A' && $CUSTOM == 'N'){
                        //プレミアム無し＋カスタム無し
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'A' && ($PREMIUM == 'N' || $PREMIUM == 'X') && $TRUEREST == 'A' && $SOKUHAN == 'A' && $CUSTOM == 'A'){
                        //プレミアム無し＋カスタム有り
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['G'] = 'rest_custom';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'A' && $PREMIUM == 'A' && $TRUEREST == 'N'){
                        //プレミアム有り＋カスタム無し
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['F'] = 'rest_premium';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'A' && $PREMIUM == 'A' && $TRUEREST == 'A' && $SOKUHAN == 'N'){
                        //プレミアム有り＋カスタム有り
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['F'] = 'rest_premium';
                        $xml_entity_tmp['G'] = 'rest_custom';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'A' && $PREMIUM == 'A' && $TRUEREST == 'A' && $SOKUHAN == 'A' && $CUSTOM == 'N'){
                        //プレミアム有り＋カスタム無し
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['F'] = 'rest_premium';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } elseif($RESTAURANT == 'A' && $PREMIUM == 'A' && $TRUEREST == 'A' && $SOKUHAN == 'A' && $CUSTOM == 'A'){
                        //プレミアム有り＋カスタム有り
                        
                        //作成する時のXML名
                        $xml_entity_tmp['A'] = 'rest';
                        $xml_entity_tmp['B'] = 'rest_word';
                        //$xml_entity_tmp['C'] = 'rest_menu';
                        $xml_entity_tmp['D'] = 'rest_dd';
                        $xml_entity_tmp['F'] = 'rest_premium';
                        $xml_entity_tmp['G'] = 'rest_custom';
                        $xml_entity_tmp['J'] = 'rest_coupon';
                        $xml_entity_tmp['K'] = 'rest_seo';
                        
                    } else{
                            //秘書室契約のみ
                            if($RESTAURANT == 'N' && $SECRETARY == 'A'){
                                $xml_entity_tmp['A'] = 'rest';
                                $xml_entity_tmp['B'] = 'rest_word';
                            }
                        
                    }
                    
                    //上位PRグループ
                    if($UPPERPR == 'A'){
                        $xml_entity_tmp['E'] = 'rest_upperpr';
                    }
                    
                    //スイカグループ
					if($SUICA == 'A'){
						$xml_entity_tmp['H'] = 'rest_suica';
					}
                    
                    //スイカグループ
					if($SENIOR == 'A'){
						$xml_entity_tmp['I'] = 'rest_senior';
					}
                    
                    
                    /**
                     *  restのエンティティを組まない場合はSEARCHは作る必要が無い
                     */                 
                    //restを追加する予定があるか調べる
                    $rest_entity = 0;
                    for($i=0;$i<strlen($create_type_xml);$i++){
                        if( $xml_entity_tmp[substr($create_type_xml,$i,1)] == 'rest'){
                            $rest_entity = 1;
                        }
                    }
                    //SEARCHから取得したエンティティ、追加予定のエンティティに"rest"が無い
                    if( $rest_entity == 0  &&  array_key_exists('rest',$entitiy_value) === false ){
                        //$search_xml_path = OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml";
                        //既に存在している場合はSEARCHを消す
                        if(file_exists($search_xml_path)){
                            //@unlink($search_xml_path);
                        }
                        continue;
                    }

                    $len = strlen($create_type_xml);
                    for($i = 0 ;$i < $len; $i++){
                        $key = substr($create_type_xml, $i , 1);
                        $value = $xml_entity_tmp[$key];
                        $xml_name_tmp_value = $xml_name_tmp[$key];
                        //echo $xml_name_tmp_value . "\n";
                        //echo $value . "\n";
                        
                        if(!empty($value)){
                            //エンティティに入る
                            $entitiy_value[$value] = "    <!ENTITY " . $value . " SYSTEM \"../../../" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml\">\n";
                            $word_value[$value] = "    &" . $value . ";\n";
                            
                        } else if(!empty($entitiy_value[$xml_name_tmp_value])){
                            //エンティティを消す
                            $entitiy_value[$xml_name_tmp_value] = "";
                            $word_value[$xml_name_tmp_value] = "";
                        }
                        
                    }
                    
                    //口コミ
                    if($KUTIKOMI == 'A'){
                        $value = "rest_review";
                        if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value)){
                            mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                            system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                        }
                        if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2)){
                            mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                            system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                        }
                        
                        if(!file_exists(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml")){
                            touch(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml");
                        }
                        $entitiy_value[$value] = "    <!ENTITY " . $value . " SYSTEM \"../../../" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml\">\n";
                        $word_value[$value] = "    &" . $value . ";\n";
                    } else {
                        //エンティティを消す
                        $value = "rest_review";
                        $entitiy_value[$value] = "";
                        $word_value[$value] = "";
                    }
                    
                    //お得掲示板
                    if($OTOKU == 'A'){
                        $value = "rest_otoku";
                        if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value)){
                            mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                            system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                        }
                        if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2)){
                            mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                            system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                        }
                        
                        if(!file_exists(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml")){
                            touch(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml");
                        }
                        $entitiy_value[$value] = "    <!ENTITY " . $value . " SYSTEM \"../../../" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml\">\n";
                        $word_value[$value] = "    &" . $value . ";\n";
                    } else {
                        //エンティティを消す
                        $value = "rest_otoku";
                        $entitiy_value[$value] = "";
                        $word_value[$value] = "";
                    }
                    
					//不要XMLのエンティティを消す
                    $entitiy_value["rest_menu"] = "";
                    $word_value["rest_menu"] = "";
					//$entitiy_value["rest_suica"] = "";
					//$word_value["rest_suica"] = "";
					//$entitiy_value["rest_senior"] = "";
					//$word_value["rest_senior"] = "";
                    
                    $entitiy_line = "";
                    
                    if(!empty($entitiy_value)){
                        foreach($entitiy_value as $key => $value){
                            if(!empty($value)){
                                $entitiy_line .= (!empty($entitiy_line)) ? "\n" : "" ;
                                $entitiy_line .= "    " . trim($value);
                            }
                        }
                    }
                    
                    $word_line = "";
                    
                    if(!empty($word_value)){
                        foreach($word_value as $key => $value){
                            if(!empty($value)){
                                $word_line .= (!empty($word_line)) ? "\n" : "" ;
                                $word_line .= "    " . trim($value);
                            }
                        }
                    }
                    
                    if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR)){
                        mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR);
                        system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR);
                    }
                    
                    if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2)){
                        mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2);
                        system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2);
                    }
                    
                    if(!$fpr = fopen(XML_DIR . "/" . RS_SEARCH, "r")){
                        $fwite_error_gid_buffer[$update[$freq_s][0]] .= "fileOpen_rs_search_template,";
                    }
                    
                    
                    $lines = "";
                    while(($line = fgets($fpr))){
                        $line = str_replace("@ENTITY_DATA", $entitiy_line, $line);
                        $line = str_replace("@UNIQUE_ID", $update[$freq_s][0], $line);
                        $line = str_replace("@ID", $update[$freq_s][0], $line);
                        $line = str_replace("@DATE", date("Y-m-d H:i:s", time()), $line);
                        if($update[$freq_s][2] != ''){
                            $line = str_replace("@ORDER", trim($update[$freq_s][2]), $line);
                        } else {
                            $line = str_replace("@ORDER", trim($number), $line);
                        }
                        if($update[$freq_s][5] != ''){
                            $line = str_replace("@CAT_ORDER", trim($update[$freq_s][5]), $line);
                        } else {
                            $line = str_replace("@CAT_ORDER", trim($number2), $line);
                        }
                        
                        if(isset($rnk_all[$update[$freq_s][0]]['trend']) && !preg_match("/^3/" , $update[$freq_s][0])){
                            $line = str_replace("@RNK_TREND", $rnk_all[$update[$freq_s][0]]['trend'], $line);
                        } elseif(preg_match("/^3/" , $update[$freq_s][0])){
                            $line = str_replace("@RNK_TREND", $rnk_low - 100, $line);
                        } else {
                            $line = str_replace("@RNK_TREND", $rnk_low - 10, $line);
                        }
                        if(isset($rnk_all[$update[$freq_s][0]]['point']) && !preg_match("/^3/" , $update[$freq_s][0])){
                            $line = str_replace("@RNK_POINT", $rnk_all[$update[$freq_s][0]]['point'], $line);
                        } else {
                            $line = str_replace("@RNK_POINT", '0', $line);
                        }
                        
                        if(isset($rnk_all[$update[$freq_s][0]]['ppref'])){
                            $line = str_replace("@RNK_PPREF", $rnk_all[$update[$freq_s][0]]['ppref'], $line);
                        } else {
                            $line = str_replace("@RNK_PPREF", '0.00', $line);
                        }
                        
                    $line = str_replace("@ENTITY_WORD", $word_line, $line);
                    
                    $lines .= $line;
                }
                
                //if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml", "w")){
                //  $fwite_error_gid_buffer[$update[$freq_s][0]] .= "fileOpen_rs_search,";
                //}

                $ret = make_file(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml",$lines,'rs_search',"update");
                if($ret){
                    $fwite_error_gid_buffer[$update[$freq_s][0]] .= $ret;
                }
                //flock($fpw, LOCK_EX);
                //if(!fwrite($fpw, $lines)){
                //  $fwite_error_gid_buffer[$update[$freq_s][0]] .= "update_rs_search,";
                //}
                //flock($fpw, LOCK_UN);
                
                fclose($fpr);
                //fclose($fpw);
                
                //SEARCHが新しく作られる場合もあるので権限をかえる
                system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml");

                
//無ければ作るのでエラー処理不要                 
//              else {
//                  fputs(STDERR,"RS_SEARCH XML NOT FOUND ID:" . $update[$freq_s][0] . 
//                      " MODE:UPDATE" . 
//                      " LINE:" . $update[$freq_s][0] . "," . $update[$freq_s][1] . "," . $update[$freq_s][2] . "\n");
//              }
                
            } else if ($non_type == 1){
                
                //エラー文
                fputs(STDERR,"NON SELECT UPDATE TYPE ID:" . $update[$freq_s][0] . 
                    " MODE:UPDATE" . 
                    " LINE:" . $update[$freq_s][0] . "," . $update[$freq_s][1] . "," . $update[$freq_s][2] . "\n");
                
            } else {
        
            //エラー文
            fputs(STDERR,"SHOP_WORD RECORDS NOT FOUND ID:" . $update[$freq_s][0] . 
                " MODE:UPDATE" . 
                " LINE:" . $update[$freq_s][0] . "," . $update[$freq_s][1] . "," . $update[$freq_s][2] . "\n");
            }
        }
    }
    
}

//$db->disconnect();;
//$tree -> db ->  disconnect();
//$tree2 -> db ->  disconnect();
//$tree3 -> db ->  disconnect();
//$tree4 -> db ->  disconnect();
//$tree5 -> db ->  disconnect();
//$tree6 -> db ->  disconnect();

}


//削除（ＸＭＬの中だけ削除）
if(!empty($delete)){

$xml_name['A'] = 'rest';
$xml_name['B'] = 'rest_word';
$xml_name['C'] = 'rest_menu';
$xml_name['D'] = 'rest_dd';
$xml_name['E'] = 'rest_upperpr';
$xml_name['F'] = 'rest_premium';
$xml_name['G'] = 'rest_custom';
$xml_name['H'] = 'rest_suica';
$xml_name['J'] = 'rest_coupon';
$xml_name['K'] = 'rest_seo';

$xml_file['A'] = 'rest_delete';
$xml_file['B'] = 'rest_word_delete';
$xml_file['C'] = 'rest_menu_delete';
$xml_file['D'] = 'rest_dd_delete';
$xml_file['E'] = 'rest_upperpr_delete';
$xml_file['F'] = 'rest_premium_delete';
$xml_file['G'] = 'rest_custom_delete';
$xml_file['H'] = 'rest_suica_delete';
$xml_file['J'] = 'rest_coupon_delete';
$xml_file['K'] = 'rest_seo_delete';

for($freq = 0; $freq < count($delete) / FREQ_EXE; $freq++){
    
    $i = 0;
    for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
        $res['key'][$i]['root'] = $delete[$freq_s][0];
        $i++;
    }
    
    $database = array();
    
    
    for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
        
        $if_false = 0;
        
        if(isset($delete[$freq_s][0])){
            $hash2 = substr(md5($delete[$freq_s][0]), 0, 2);
            $entitiy_value = "";
            $word_value = "";
            
            $len = strlen($delete[$freq_s][1]);
            
            $fpo = @fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $delete[$freq_s][0] . ".xml", "r")
                or $if_false = 1;
            
            if($if_false == 0){
            
                while(($line = fgets($fpo))){
                    
                    if(preg_match("/ENTITY (\w*) SYSTEM/", $line)){
                        $check = preg_match("/ENTITY (\w*) SYSTEM/", $line, $match_res);
                        $entitiy_value[$match_res[1]] = $line;
                    }
                    
                    if(preg_match("/&(\w*)/", $line)){
                        $check = preg_match("/&(\w*)/", $line, $match_res);
                        $word_value[$match_res[1]] = $line;
                    }
                    
                    if(preg_match("/<basic_order>(\d*)<\/basic_order>/", $line)){
                    $check = preg_match("/<basic_order>(\d*)<\/basic_order>/", $line, $match_res);
                        $number = $match_res[1];
                    }
                    if(preg_match("/<cat_order>(\d*)<\/cat_order>/", $line)){
                        $check = preg_match("/<cat_order>(\d*)<\/cat_order>/", $line, $match_res);
                            $number2 = $match_res[1];
                        }
                        
                    }
                    fclose($fpo);
                    
                    for($i = 1 ;$i < $len; $i++){
                    
                        $key = substr($delete[$freq_s][1], $i , 1);
                        $value = $xml_name[$key];
                        
                        $xml_control[$delete[$freq_s][0]][$value] = 1;
                        
                        $xmltree[$xml_file[$key]] -> getDBConnection($database);
                        $source['ID'] = $delete[$freq_s][0];
                        
                        if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value)){
                            mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                        }
                        
                        if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2)){
                            mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                        }
                        
                        //if(!$fp = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $delete[$freq_s][0] . ".xml", "w")){
                        //  $fwite_error_gid_buffer[$source['ID']] .= "fileOpen_" . $xml_file[$key] . ",";
                        //}
                        //flock($fp, LOCK_EX);
                        //if(!fwrite($fp, $xmltree[$xml_file[$key]] -> getXml($source))){
                        //  $fwite_error_gid_buffer[$source['ID']] .= "delete_" . $xml_file[$key] . ",";
                        //}
                        //flock($fp, LOCK_UN);
                        //fclose($fp);
                        $ret = make_file(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $delete[$freq_s][0] . ".xml",$xmltree[$xml_file[$key]]->getXml($source),$xml_file[$key],"delete");
                        if($ret){
                            $fwite_error_gid_buffer[$source['ID']] .= $ret;
                        }
                        
                        if(!empty($entitiy_value)){
                            $entitiy_value[$value] .= "\n";
                        }
                        if(!empty($word_value)){
                            $word_value[$value] .= "\n";
                        }
                        
                        $entitiy_value[$value] = "    <!ENTITY " . $value . " SYSTEM \"../../../" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $delete[$freq_s][0] . ".xml\">";
                        $word_value[$value] = "    &" . $value . ";";
                        
                    }
                    
                    
                    
                    $entitiy_line = "";
                    foreach($entitiy_value as $key => $value){
                        
                        $entitiy_line .= (!empty($entitiy_line)) ? "\n" : "" ;
                        $entitiy_line .= "    " . trim($value);
                        
                    }
                    
                    $word_line = "";
                    foreach($word_value as $key => $value){
                        
                        $word_line .= (!empty($word_line)) ? "\n" : "" ;
                        $word_line .= "    " . trim($value);
                        
                    }
                    
                    
                    
                    if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR)){
                        mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR);
                    }
                    
                    if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2)){
                        mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2);
                    }
                    
                    if(!$fpr = fopen(XML_DIR . "/" . RS_SEARCH, "r")){
                        $fwite_error_gid_buffer[$delete[$freq_s][0]] .= "fileOpen_rs_search_template,";
                    }
                    
                    //if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $delete[$freq_s][0] . ".xml", "w")){
                    //  $fwite_error_gid_buffer[$delete[$freq_s][0]] .= "fileOpen_rs_search,";
                    //}
                    
                    $lines = "";
                    while(($line = fgets($fpr))){
                        $line = str_replace("@ENTITY_DATA", $entitiy_line, $line);
                        $line = str_replace("@ID", $delete[$freq_s][0], $line);
                        $line = str_replace("@UNIQUE_ID", $delete[$freq_s][0], $line);
                        $line = str_replace("@DATE", date("Y-m-d H:i:s", time()), $line);
                        if($delete[$freq_s][2] != ''){
                            $line = str_replace("@ORDER", trim($delete[$freq_s][2]), $line);
                        } else {
                            $line = str_replace("@ORDER", trim($number), $line);
                        }
                        if($delete[$freq_s][5] != ''){
                            $line = str_replace("@CAT_ORDER", trim($delete[$freq_s][5]), $line);
                        } else {
                            $line = str_replace("@CAT_ORDER", trim($number2), $line);
                        }

                        $line = str_replace("@ENTITY_WORD", $word_line, $line);
                        
                        $lines .= $line;
                    }
                    
                    //flock($fpw, LOCK_EX);
                    //if(!fwrite($fpw, $lines)){
                    //  $fwite_error_gid_buffer[$delete[$freq_s][0]] .= "delete_rs_search,";
                    //}
                    //flock($fpw, LOCK_UN);
                    $ret = make_file(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $delete[$freq_s][0] . ".xml",$lines,'rs_search',"delete");
                    if($ret){
                        $fwite_error_gid_buffer[$delete[$freq_s][0]] .= $ret;
                    }
                    
                    fclose($fpr);
                    //fclose($fpw);
                    
                } else {
                    
                    //エラー文
                    fputs(STDERR,"RS_SEARCH XML NOT FOUND ID:" . $delete[$freq_s][0] . 
                            " MODE:DELETE" . 
                            " LINE:" . $delete[$freq_s][0] . "," . $delete[$freq_s][1] . "," . $delete[$freq_s][2] . "\n");
                    
                }
            }
        }
        
    }
}



//削除（ファイルごと）
if(!empty($remove)){
    
    $xml_name['A'] = 'rest';
    $xml_name['B'] = 'rest_word';
    $xml_name['C'] = 'rest_menu';
    $xml_name['D'] = 'rest_dd';
    $xml_name['E'] = 'rest_upperpr';
    $xml_name['F'] = 'rest_premium';
    $xml_name['G'] = 'rest_custom';
    $xml_name['H'] = 'rest_suica';
    $xml_name['J'] = 'rest_coupon';
    $xml_name['K'] = 'rest_seo';
    
    for($freq = 0; $freq < count($remove) / FREQ_EXE; $freq++){
        
        $i = 0;
        for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
            $res['key'][$i]['root'] = $remove[$freq_s][0];
            $i++;
        }
        
        for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
            
            $if_false = 0;
            
            if(isset($remove[$freq_s][0])){
                $hash2 = substr(md5($remove[$freq_s][0]), 0, 2);
                $entitiy_value = "";
                $word_value = "";
                
                $len = strlen($remove[$freq_s][1]);
                
                $fpo = @fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $remove[$freq_s][0] . ".xml", "r")
                    or $if_false = 1;
                
                if($if_false == 0){
                    while(($line = fgets($fpo))){
                        
                        if(preg_match("/ENTITY (\w*) SYSTEM/", $line)){
                            $check = preg_match("/ENTITY (\w*) SYSTEM/", $line, $match_res);
                            $entitiy_value[$match_res[1]] = $line;
                        }
                        
                        if(preg_match("/&(\w*)/", $line)){
                            $check = preg_match("/&(\w*)/", $line, $match_res);
                            $word_value[$match_res[1]] = $line;
                        }
                        
                        if(preg_match("/<basic_order>(\d*)<\/basic_order>/", $line)){
                            $check = preg_match("/<basic_order>(\d*)<\/basic_order>/", $line, $match_res);
                            $number = $match_res[1];
                        }
                        if(preg_match("/<cat_order>(\d*)<\/cat_order>/", $line)){
                            $check = preg_match("/<cat_order>(\d*)<\/cat_order>/", $line, $match_res);
                            $number2 = $match_res[1];
                        }
                        
                    }
                    fclose($fpo);
                    
                    for($i = 1 ;$i < $len; $i++){
                    
                        $key = substr($remove[$freq_s][1], $i , 1);
                        $value = $xml_name[$key];
                        
                        $xml_control[$remove[$freq_s][0]][$value] = 1;
                        
                        if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value)){
                            mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value);
                        }
                        
                        if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2)){
                            mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2);
                        }
                        
                        @unlink(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $remove[$freq_s][0] . ".xml");
                        
                        if(!empty($entitiy_value)){
                            $entitiy_value[$value] = "";
                        }
                        if(!empty($word_value)){
                            $word_value[$value] = "";
                        }
                        
                    }
                    
                    
                    
                    $entitiy_line = "";
                    foreach($entitiy_value as $key => $value){
                        
                        if(!empty($value)){
                            $entitiy_line .= (!empty($entitiy_line)) ? "\n" : "" ;
                            $entitiy_line .= "    " . trim($value);
                        }
                    }
                    
                    $word_line = "";
                    foreach($word_value as $key => $value){
                        
                        if(!empty($value)){
                            $word_line .= (!empty($word_line)) ? "\n" : "" ;
                            $word_line .= "    &" . trim($value) . ";";
                        }
                    }
                    
                    
                    
                    if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR)){
                        mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR);
                    }
                    
                    if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2)){
                        mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2);
                    }
                    
                    if(!$fpr = fopen(XML_DIR . "/" . RS_SEARCH, "r")){
                        $fwite_error_gid_buffer[$remove[$freq_s][0]] .= "fileOpen_rs_search_template,";
                    }
                    
                    //if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $remove[$freq_s][0] . ".xml", "w")){
                    //  $fwite_error_gid_buffer[$remove[$freq_s][0]] .= "fileOpen_rs_search,";
                    //}
                    
                    $lines = "";
                    while(($line = fgets($fpr))){
                        $line = str_replace("@ENTITY_DATA", $entitiy_line, $line);
                        $line = str_replace("@ID", $remove[$freq_s][0], $line);
                        $line = str_replace("@UNIQUE_ID", $remove[$freq_s][0], $line);
                        $line = str_replace("@DATE", date("Y-m-d H:i:s", time()), $line);
                        if($remove[$freq_s][2] != ''){
                            $line = str_replace("@ORDER", trim($remove[$freq_s][2]), $line);
                        } else {
                            $line = str_replace("@ORDER", trim($number), $line);
                        }
                        if($remove[$freq_s][5] != ''){
                            $line = str_replace("@CAT_ORDER", trim($remove[$freq_s][5]), $line);
                        } else {
                            $line = str_replace("@CAT_ORDER", trim($number2), $line);
                        }
                        $line = str_replace("@ENTITY_WORD", $word_line, $line);
                        
                        $lines .= $line;
                    }
                    
                    //flock($fpw, LOCK_EX);
                    //if(!fwrite($fpw, $lines)){
                    //  $fwite_error_gid_buffer[$remove[$freq_s][0]] .= "remove";
                    //}
                    //flock($fpw, LOCK_UN);
                    $ret = make_file(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $remove[$freq_s][0] . ".xml",$lines,'rs_search',"remove");
                    if($ret){
                        $fwite_error_gid_buffer[$remove[$freq_s][0]] .= $ret;
                    }
                    
                    fclose($fpr);
                    //fclose($fpw);
                    
                } else {
                
                    //エラー文
                    fputs(STDERR,"RS_SEARCH XML NOT FOUND ID:" . $remove[$freq_s][0] . 
                            " MODE:REMOVE" . 
                            " LINE:" . $remove[$freq_s][0] . "," . $remove[$freq_s][1] . "," . $remove[$freq_s][2] . "\n");
                
                }
            }
        }
        
    }
}


//検索データファイル表示順序更新
if(!empty($order_change)){
    
    
    for($freq = 0; $freq < count($order_change) / FREQ_EXE; $freq++){
        
        for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
            
            if(isset($order_change[$freq_s][0])){
                
                $hash2 = substr(md5($order_change[$freq_s][0]), 0, 2);
                $entitiy_value = "";
                $word_value = "";
                        
                $non_rs_search_f = 0;
                
                $fpo = @fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml", "r")
                        or $non_rs_search_f = 1;

                if($non_rs_search_f == 0){
                    while(($line = fgets($fpo))){
                        
                        if(preg_match("/ENTITY (\w*) SYSTEM/", $line)){
                            $check = preg_match("/ENTITY (\w*) SYSTEM/", $line, $match_res);
                            $entitiy_value[$match_res[1]] = $line;
                        }
                        
                        if(preg_match("/&(\w*)/", $line)){
                            $check = preg_match("/&(\w*)/", $line, $match_res);
                            $word_value[$match_res[1]] = $line;
                        }
                        
                        if(preg_match("/<basic_order>(\d*)<\/basic_order>/", $line)){
                            $check = preg_match("/<basic_order>(\d*)<\/basic_order>/", $line, $match_res);
                            $number = $match_res[1];
                        }

                        if(preg_match("/<cat_order>(\d*)<\/cat_order>/", $line)){
                            $check = preg_match("/<cat_order>(\d*)<\/cat_order>/", $line, $match_res);
                            $number2 = $match_res[1];
                        }
                    }
                    fclose($fpo);
                    if($order_change[$freq_s][2] != ''){
                        $number = $order_change[$freq_s][2];
                    }
                    
                    $entitiy_line = "";
                    
                    if($entitiy_value != ''){
                        foreach($entitiy_value as $key => $value){
                            
                            $entitiy_line .= (!empty($entitiy_line)) ? "\n" : "" ;
                            $entitiy_line .= "    " . trim($value);
                        }
                    }
                    
                    $word_line = "";
                    
                    if($word_value != ''){
                        foreach($word_value as $key => $value){
                            
                            $word_line .= (!empty($word_line)) ? "\n" : "" ;
                            $word_line .= "    " . trim($value);
                            
                        }
                    }
                    
                    $tag_search_value[0] = 'rest.orders.rs_priority';
                    $match = array();
                    $match = @xmlGetValue(OUTPUT_DIR . "/" . PARTS_DIR . "/rest/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml", $tag_search_value);
                    
                    if(!$fpr = fopen(XML_DIR . "/" . RS_SEARCH, "r")){
                        $fwite_error_gid_buffer[$order_change[$freq_s][0]] .= "fileOpen_rs_search_template,";
                    }
                    
                    //if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml", "w")){
                    //  $fwite_error_gid_buffer[$order_change[$freq_s][0]] .= "fileOpen_rs_search,";
                    //}
                    
                    $lines = "";
                    while(($line = fgets($fpr))){
                        $line = str_replace("@ENTITY_DATA", $entitiy_line, $line);
                        $line = str_replace("@UNIQUE_ID", $order_change[$freq_s][0], $line);
                        $line = str_replace("@ID", $order_change[$freq_s][0], $line);
                        $line = str_replace("@DATE", date("Y-m-d H:i:s", time()), $line);
                        if($order_change[$freq_s][2] != ''){
                            $line = str_replace("@ORDER", trim($order_change[$freq_s][2]), $line);
                        } else {
                            $line = str_replace("@ORDER", trim($number), $line);
                        }

                        if($order_change[$freq_s][5] != ''){

                            $line = str_replace("@CAT_ORDER", trim($order_change[$freq_s][5]), $line);
                        } else {
                            if(CAT_ORDER_RNK == 1){
                                $line = str_replace("@CAT_ORDER", trim($number2), $line);
                            }
                            else{
                                $line = str_replace("@CAT_ORDER", rand(1000000,4999999), $line);
                            }
                        }
                        $line = str_replace("@ENTITY_WORD", $word_line, $line);
                        
                        if(isset($rnk_all[$order_change[$freq_s][0]]['trend']) && !preg_match("/^3/" , $order_change[$freq_s][0])){
                            $line = str_replace("@RNK_TREND", $rnk_all[$order_change[$freq_s][0]]['trend'], $line);
                        } elseif(preg_match("/^3/" , $order_change[$freq_s][0])){
                            $line = str_replace("@RNK_TREND", $rnk_low - 100, $line);
                        } else {
                            $line = str_replace("@RNK_TREND", $rnk_low - 10, $line);
                        }
                        if(isset($rnk_all[$order_change[$freq_s][0]]['point']) && !preg_match("/^3/" , $order_change[$freq_s][0])){
                            $line = str_replace("@RNK_POINT", $rnk_all[$order_change[$freq_s][0]]['point'], $line);
                        } else {
                            $line = str_replace("@RNK_POINT", '0', $line);
                        }
                        if(isset($rnk_all[$order_change[$freq_s][0]]['ppref'])){
                            $line = str_replace("@RNK_PPREF", $rnk_all[$order_change[$freq_s][0]]['ppref'], $line);
                        } else {
                            $line = str_replace("@RNK_PPREF", '0.00', $line);
                        }
                        
                        $lines .= $line;
                    }
                    
                    //flock($fpw, LOCK_EX);
                    //if(!fwrite($fpw, $lines)){
                    //  $fwite_error_gid_buffer[$order_change[$freq_s][0]] .= "order_change,";
                    //}
                    //flock($fpw, LOCK_UN);
                    $ret = make_file(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml",$lines,'rs_search',"order_change");
                    if($ret){
                        $fwite_error_gid_buffer[$order_change[$freq_s][0]] .= $ret;
                    }
                    
                    fclose($fpr);
                    //fclose($fpw);
                    
                    if($order_change[$freq_s][3] != '' && !($match[0] == '0' && $order_change[$freq_s][3] == '0') && $match[0] >= 0){
                        $fpo_rest = @fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/rest/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml", "r")
                            or $non_rs_search_f = 1;
                        if($non_rs_search_f == 0){
                            $row_count = 0;
                            $rest_lines = '';
                            while(($line = fgets($fpo_rest))){
                                
                                if($row_count < 20 &&  preg_match("/<update_date>([a-zA-Z0-9\/\:\- ]*)<\/update_date>/", $line)){
                                    $rest_lines .= preg_replace("/<update_date>([a-zA-Z0-9\/\:\- ]*)<\/update_date>/","<update_date>" . date("Y-m-d H:i:s", time()) . "</update_date>", $line);
                                } else if(preg_match("/<rs_priority>([\w]*)<\/rs_priority>/", $line) || preg_match("/<rs_priority\/>/", $line) ){
                                    $rest_lines .= "        <rs_priority>" . $order_change[$freq_s][3] . "</rs_priority>\n";
                                } else {
                                    $rest_lines .= $line;
                                }
                                
                                $row_count++;
                            }
                            //if(!$fpw_rest = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/rest/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml", "w")){
                            //  $fwite_error_gid_buffer[$order_change[$freq_s][0]] .= "fileOpen_rest";
                            //}
                            
                            //flock($fpw_rest, LOCK_EX);
                            //if(!fwrite($fpw_rest, $rest_lines)){
                            //  $fwite_error_gid_buffer[$order_change[$freq_s][0]] .= " order_change_rest";
                            //}
                            //flock($fpw_rest, LOCK_UN);
                            
                            //fclose($fpw_rest);
                            $ret = make_file(OUTPUT_DIR . "/" . PARTS_DIR . "/rest/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml",$rest_lines,'rest',"order_change");
                            if($ret){
                                $fwite_error_gid_buffer[$order_change[$freq_s][0]] .= $ret;
                            }
                            
                            fclose($fpo_rest);
                        }
                    }
                }
            }
        }
        
    }
    
}

if(!empty($fwite_error_gid_buffer)){
    $body = "ファイル生成エラー:Make_rs_search_xml.php\n下記の店舗はXMLを作成する際、ファイルに書き込めませんでした\n＜対象店舗＞\n\n";
    $body .= "/////ここから//////\n";
    foreach($fwite_error_gid_buffer as $key => $value){
        $body .= $key . "," . $value . "\n";
    }
    $body .= "\n/////ここまで//////\n";
    fputs(STDERR,$body);
    send_mail(MAIL_TO, MAIL_SUBJECT_FILEWRITE_FAILD, $body);
}

if(empty($premium_line)){
    
    if(!empty($xml_control)){
        
        foreach($xml_control as $key => $value){
            echo $key . ",";
            echo ((isset($value['rest'])) ? $value['rest'] : 0) . ",";
            echo ((isset($value['rest_word'])) ? $value['rest_word'] : 0) . ",";
            echo ((isset($value['rest_menu'])) ? $value['rest_menu'] : 0) . ",";
            echo ((isset($value['rest_dd'])) ? $value['rest_dd'] : 0) . ",";
            echo ((isset($value['rest_upperpr'])) ? $value['rest_upperpr'] : 0) . ",";
            echo ((isset($value['rest_premium'])) ? $value['rest_premium'] : 0) . ",";
            echo ((isset($value['rest_custom'])) ? $value['rest_custom'] : 0) . ",";
            echo ((isset($value['rest_suica'])) ? $value['rest_suica'] : 0) . ",";
            echo ((isset($value['rest_bom'])) ? $value['rest_bom'] : 0) . ",";
            echo ((isset($value['rest_otoku'])) ? $value['rest_otoku'] : 0) . ",";
            echo ((isset($value['rest_senior'])) ? $value['rest_senior'] : 0) . ",";
            echo ((isset($value['rest_coupon'])) ? $value['rest_coupon'] : 0) . ",";
            echo ((isset($value['rest_seo'])) ? $value['rest_seo'] : 0) . "\n";

        }
        
    }
    
} else {
    
    if(!empty($xml_control)){
        
        foreach($xml_control as $key => $value){
            
            $xml_control[$key]['rest'] = ((isset($value['rest'])) ? $value['rest'] : 0);
            $xml_control[$key]['rest_word'] = ((isset($value['rest_word'])) ? $value['rest_word'] : 0);
            $xml_control[$key]['rest_menu'] = ((isset($value['rest_menu'])) ? $value['rest_menu'] : 0);
            $xml_control[$key]['rest_dd'] = ((isset($value['rest_dd'])) ? $value['rest_dd'] : 0);
            $xml_control[$key]['rest_upperpr'] = ((isset($value['rest_upperpr'])) ? $value['rest_upperpr'] : 0);
            $xml_control[$key]['rest_premium'] = ((isset($value['rest_premium'])) ? $value['rest_premium'] : 0);
            $xml_control[$key]['rest_custom'] = ((isset($value['rest_custom'])) ? $value['rest_custom'] : 0);
            $xml_control[$key]['rest_suica'] = ((isset($value['rest_suica'])) ? $value['rest_suica'] : 0);
            $xml_control[$key]['rest_bom'] = ((isset($value['rest_bom'])) ? $value['rest_bom'] : 0);
            $xml_control[$key]['rest_otoku'] = ((isset($value['rest_otoku'])) ? $value['rest_otoku'] : 0);
            $xml_control[$key]['rest_senior'] = ((isset($value['rest_senior'])) ? $value['rest_senior'] : 0);
            $xml_control[$key]['rest_coupon'] = ((isset($value['rest_coupon'])) ? $value['rest_coupon'] : 0);
            $xml_control[$key]['rest_seo'] = ((isset($value['rest_seo'])) ? $value['rest_seo'] : 0);

        }
        
    }
    
}

fputs(STDERR, __FILE__ . " memory_get_usage            :" . memory_get_usage() . "\n");
fputs(STDERR, __FILE__ . " memory_get_peak_usage       :" . memory_get_peak_usage() . "\n");
fputs(STDERR, __FILE__ . " memory_get_peak_usage(REAL) :" . memory_get_peak_usage(true) . "\n");


function get_xml_setting($row){
    
    for($i = 0; $i < count($row); $i++){
        //値
        if(empty($row[$i][4]) && empty($row[$i][6]) && empty($row[$i][13])){
            if(!isset($values[$row[$i][8]])){
                $values[$row[$i][8]][0]['key'] = $row[$i][7];
                $values[$row[$i][8]][0]['id'] = $row[$i][8];
                $values[$row[$i][8]][0]['getdb'] = $row[$i][9];
                $values[$row[$i][8]][0]['getdbkey'] = $row[$i][10];
                $values[$row[$i][8]][0]['sql'] = $row[$i][11];
                $values[$row[$i][8]][0]['refer'] = $row[$i][12];
                $values[$row[$i][8]][0]['preg_match'] = $row[$i][14];
                $values[$row[$i][8]][0]['order_value'] = $row[$i][16];
                $values[$row[$i][8]][0]['now_date'] = $row[$i][17];
                $values[$row[$i][8]][0]['sp_logic'] = $row[$i][18];
                $values[$row[$i][8]][0]['char_trans'] = $row[$i][19];
            }else{
                $j = count($values[$row[$i][8]]);
                $values[$row[$i][8]][$j]['key'] = $row[$i][7];
                $values[$row[$i][8]][$j]['id'] = $row[$i][8];
                $values[$row[$i][8]][$j]['getdb'] = $row[$i][9];
                $values[$row[$i][8]][$j]['getdbkey'] = $row[$i][10];
                $values[$row[$i][8]][$j]['sql'] = $row[$i][11];
                $values[$row[$i][8]][$j]['refer'] = $row[$i][12];
                $values[$row[$i][8]][$j]['preg_match'] = $row[$i][14];
                $values[$row[$i][8]][$j]['order_value'] = $row[$i][16];
                $values[$row[$i][8]][$j]['now_date'] = $row[$i][17];
                $values[$row[$i][8]][$j]['sp_logic'] = $row[$i][18];
                $values[$row[$i][8]][$j]['char_trans'] = $row[$i][19];
            }
        //複数回の値
        }else if(empty($row[$i][4]) && empty($row[$i][6]) && !empty($row[$i][13])){
            if(!isset($repeat_value[$row[$i][8]])){
                $repeat_value[$row[$i][8]][0]['key'] = $row[$i][7];
                $repeat_value[$row[$i][8]][0]['id'] = $row[$i][8];
                $repeat_value[$row[$i][8]][0]['getdb'] = $row[$i][9];
                $repeat_value[$row[$i][8]][0]['getdbkey'] = $row[$i][10];
                $repeat_value[$row[$i][8]][0]['sql'] = $row[$i][11];
                $repeat_value[$row[$i][8]][0]['refer'] = $row[$i][12];
                $repeat_value[$row[$i][8]][0]['preg_match'] = $row[$i][14];
                $repeat_value[$row[$i][8]][0]['sp_logic'] = $row[$i][18];
                $repeat_value[$row[$i][8]][0]['char_trans'] = $row[$i][19];
            }else{
                $j = count($repeat_value[$row[$i][8]]);
                $repeat_value[$row[$i][8]][$j]['key'] = $row[$i][7];
                $repeat_value[$row[$i][8]][$j]['id'] = $row[$i][8];
                $repeat_value[$row[$i][8]][$j]['getdb'] = $row[$i][9];
                $repeat_value[$row[$i][8]][$j]['getdbkey'] = $row[$i][10];
                $repeat_value[$row[$i][8]][$j]['sql'] = $row[$i][11];
                $repeat_value[$row[$i][8]][$j]['refer'] = $row[$i][12];
                $repeat_value[$row[$i][8]][$j]['preg_match'] = $row[$i][14];
                $repeat_value[$row[$i][8]][$j]['sp_logic'] = $row[$i][18];
                $repeat_value[$row[$i][8]][$j]['char_trans'] = $row[$i][19];
            }
        //複数回
        }else if(empty($row[$i][4]) && !empty($row[$i][6])){
            $repeat[$row[$i][8]]['value'] = $row[$i][6];
            $repeat[$row[$i][8]]['key'] = $row[$i][7];
            $repeat[$row[$i][8]]['getdb'] = $row[$i][9];
            $repeat[$row[$i][8]]['getdbkey'] = $row[$i][10];
            $repeat[$row[$i][8]]['refer'] = $row[$i][12];
        //タグ
        }else{
            $xml[$row[$i][7]]['tag'] = $row[$i][4];
            $xml[$row[$i][7]]['attribute'] = $row[$i][5];
            $xml[$row[$i][7]]['value'] = $row[$i][6];
            $xml[$row[$i][7]]['name'] = $row[$i][7];
            $xml[$row[$i][7]]['parent'] = $row[$i][8];
            $xml[$row[$i][7]]['getdb'] = $row[$i][9];
            $xml[$row[$i][7]]['getdbkey'] = $row[$i][10];
            $xml[$row[$i][7]]['refer'] = $row[$i][12];
            $xml[$row[$i][7]]['multi'] = $row[$i][13];
            $xml[$row[$i][7]]['children_check'] = $row[$i][15];
            $xml[$row[$i][7]]['tag_sp_replace'] = $row[$i][18];
            $xml[$row[$i][7]]['char_trans'] = $row[$i][19];
        }
    }
    if(is_array($values)){
        foreach($values as $key => $xmlvalue){
            if($key != ""){
                $xml[$key]['keyvalue'] = $xmlvalue;
            }
        }
    }
    if(is_array($repeat)){
        foreach($repeat as $key => $xmlvalue){
            if($key != ""){
                $xml[$key]['repeat'] = $xmlvalue;
            }
        }
    }
    if(is_array($repeat_value)){
        foreach($repeat_value as $key => $xmlvalue){
            if($key != ""){
                $xml[$key]['repeat_value'] = $xmlvalue;
            }
        }
    }
    return $xml;
    
}

//ファイル書込み用関数
// 引数：ファイル名、書込み内容、ファイルタイプ文字列、動作タイプ文字列
// $fname+".tmp."+プロセス番号を作成し、$fnameへリネームする。
// 返り値：エラー文字列
function make_file($fname, $parts_data, $ftype, $ctype){
    $tmp_dir = XML_TEMP_DIR.$ftype;
    if(!file_exists($tmp_dir)){
        if(!mkdir($tmp_dir)){
            return "MakeTempDir_" . $ftype . ",";
        }else{
            chmod($tmp_dir,0777);
        }
    }
    $tmp_fname = $tmp_dir."/".SV_NAME."_".P_ID."_".basename($fname);
    //fputs(STDERR,"INFO:(temp)".$tmp_fname."\n");
    //echo "INFO:(temp)".$tmp_fname."\n";
    
    //一時ファイル作成
    if(!$fp = fopen($tmp_fname, "w")){
        return "fileOpen_" . $ftype . ",";
    }
    
    //内容書込みのため、念の為ロック
    flock($fp, LOCK_EX);
    if(!fwrite($fp, $parts_data)){
        flock($fp, LOCK_UN);
        return $ctype . "_" .  $ftype . ",";
    }
    flock($fp, LOCK_UN);
    fclose($fp);
    
    //本ファイル置き換え
    if(!rename($tmp_fname,$fname)){
        return "fileReplace_" . $ftype . ",";
    }
    
    //一応権限変更
    chmod($fname,0666);
    
    return null;
}


function unknown_error($errno, $errmsg, $file, $line, $context){
    
    if($errno == E_ERROR){
        $body  = "原因不明エラー\n\n";
        $body .= "XMLを生成するMake_rs_search_xml.phpでエラーが起きました\n";
        $body .= "詳細は下記の通りです\n\n";
        $body .= "ErrorNumber : " . $errno . "\n";
        $body .= "ErrorMessage : " . $errmsg . "\n";
        $body .= "File : " . $file . "\n";
        $body .= "Line : " . $line . "\n";
        
        send_mail(MAIL_TO, MAIL_SUBJECT_UNKNOWN_ERROR, $body);
/*
    }elseif($errno == E_WARNING){
        $body  = "ErrorNumber : " . $errno . "\n";
        $body .= "ErrorMessage : " . $errmsg . "\n";
        $body .= "File : " . $file . "\n";
        $body .= "Line : " . $line . "\n";
        echo $body;
*/
    }
    restore_error_handler();
}

?>
