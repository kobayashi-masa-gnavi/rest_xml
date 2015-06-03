<?php
//##########################################################
//
//	title	:Make_pr_search_xml.php
//	
//	機能	:掲出中データＣＳＶダウンロード
//
//
//---------------------------------------------------------
//	Note
//	07-06-13 : Seki New Release
//
//##########################################################

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop');

error_reporting(E_ERROR | E_WARNING | E_PARSE);
set_time_limit(0);
define('STDIN', fopen("php://stdin", "r"));
define('STDERR', fopen('php://stderr', 'w'));

define('MAIL_TO', 'itohara@gnavi.co.jp,develop-search@gnavi.co.jp');
//define('MAIL_TO', 'itohara@gnavi.co.jp,tomiyama-d@gnavi.co.jp');

define('PRE_MAIL_SUBJECT','【本番環境】');
define('MAIL_SUBJECT_SQL_FAILD', PRE_MAIL_SUBJECT.'DB問い合わせエラー');
define('MAIL_SUBJECT_DB_CONNECTION_FAILD', PRE_MAIL_SUBJECT.'DB接続エラー');
define('MAIL_SUBJECT_FILEWRITE_FAILD', PRE_MAIL_SUBJECT.'ファイル生成エラー');
define('MAIL_SUBJECT_UNKNOWN_ERROR', PRE_MAIL_SUBJECT.'原因不明エラー');

set_include_path(XML_PHP_BASE_DIR . '/database');

require_once( XML_PHP_BASE_DIR . "/utils/fileUtil.php");
require_once( XML_PHP_BASE_DIR . "/utils/xmlUtil.php");
require_once( XML_PHP_BASE_DIR . "/utils/mailUtil.php");
require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");
require_once( XML_PHP_BASE_DIR . "/classes/DbConnection.class.php");
require_once( XML_PHP_BASE_DIR . "/classes/SqlTree.class.php");
require_once( XML_PHP_BASE_DIR . "/classes/XmlTree.class.php");

set_error_handler('unknown_error');

$error_gid_buffer = '';
$fwite_error_gid_buffer = array();

if(!empty($argv[1])){
	
	for($i = 1; $i < $argc; $i++){
		
		$error_gid_buffer .= $argv[$i];
		$line = trim($argv[$i]);
		
		$request = explode(',', $line);
		//店舗IDの体系変更 20071126
		//if(preg_match("/[a-z0-9][0-9]{6}/",$request[0]) && preg_match("/[AB]+/",$request[1])){
		if(preg_match("/[a-z0-9]{4}[0-9]{3}/",$request[0]) && preg_match("/[AB]+/",$request[1])){
			if(preg_match("/B/",$request[1])){
				// QUERY 'B'を含まない物は処理しない
				$shop_count = (empty($shop) ? 0 : count($shop));
				$shop[$shop_count]['ID'] = $request[0];
				$shop[$shop_count]['QUERY'] = $request[1];
			}
		} else {
			//エラー文
			//店舗IDの体系変更 20071126
			//fputs(STDERR,"ARG FORMAT ERROR. FORMAT IS [a-z0-9][0-9]{6},(A|B|AB). LINE : " . $line . "\n");
			fputs(STDERR,"ARG FORMAT ERROR. FORMAT IS [a-z0-9]{4}[0-9]{3},(A|B|AB). LINE : " . $line . "\n");
					
		}
	}
	
//引数が無い場合はCATなどで渡された値を使用する
} else {
	
	while(($line = fgets(STDIN))){
		
		$error_gid_buffer .= $line;
		$line = trim($line);
		
		$request = explode(',', $line);
		
		//店舗IDの体系変更 20071126
		//if(preg_match("/[a-z0-9][0-9]{6}/",$request[0]) && preg_match("/[AB]+/",$request[1])){
		if(preg_match("/[a-z0-9]{4}[0-9]{3}/",$request[0]) && preg_match("/[AB]+/",$request[1])){
			if(preg_match("/B/",$request[1])){
				// QUERY 'B'を含まない物は処理しない
				$shop_count = (empty($shop) ? 0 : count($shop));
				$shop[$shop_count]['ID'] = $request[0];
				$shop[$shop_count]['QUERY'] = $request[1];
			}
		} else {
			//店舗IDの体系変更 20071126
			//fputs(STDERR,"ARG FORMAT ERROR. FORMAT IS [a-z0-9][0-9]{6},(A|B|AB). LINE : " . $line . "\n");
			fputs(STDERR,"ARG FORMAT ERROR. FORMAT IS [a-z0-9]{4}[0-9]{3},(A|B|AB). LINE : " . $line . "\n");
		}
	}
}

if(!empty($shop)){
	
	//DBコネクション作成
	$db = new DbConnection();
	$db_err = $db->getErrorFlag();
	if($db_err){
		$body = "DB接続エラー:Make_pr_search_xml.php\n下記の店舗がXMLを新規作成する際、DBに接続できず作成できませんでした\n＜対象店舗＞\n\n";
		$body .= "/////ここから//////\n";
		$body .= $error_gid_buffer;
		$body .= "\n/////ここまで//////" . PHP_EOL;
		fputs(STDERR,$body);
		send_mail(MAIL_TO, MAIL_SUBJECT_DB_CONNECTION_FAILD, $body);
		exit;
	}
	$row = openCsvFile(SQL_DIR . "/" . "pr_sql.csv");
	//配列名を連想配列名にする
	for($i = 0; $i < count($row); $i++){
		$row_name[$row[$i][0]] = $row[$i];
	}
	
	//XMLクラスを作成する
	$xmltree['rest_upperpr'] = new XmlTree(get_xml_setting(openCsvFile( XML_DIR . "/rest_upperpr.csv")), 'root');
	
	for($freq = 0; $freq < count($shop) / FREQ_EXE; $freq++){
		
		//各変数初期化
		$database = array();
		$res = array();
		$i = 0;
		
		//クエリエラー時のエラー文
		$sqltree_error = true;
		$body = "DB問い合わせエラー:Make_pr_search_xml.php\n下記の店舗はXMLを新規作成する際SQLクエリ実行でエラーとなり\n";
		$body .= "XMLが作成できませんでした\n＜対象店舗＞\n\n";
		$body .= "/////ここから//////\n";
		$body .= $error_gid_buffer;
		$body .= "\n/////ここまで//////" . PHP_EOL;
		
		//SqlTreeクラス作成
		$tree = new SqlTree($db, $row_name, 'root');
		
		//SqlTreeで使用するＩＤ配列変数を作成
		for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
			$res['key'][$i]['root'] = $shop[$freq_s]['ID'];
			$i++;
		}
		
		//Dbにレコードを問い合わせ、$databaseに格納
		$sqltree_error = $tree -> exeAllQuery($res);
		if($sqltree_error === false){
			fputs(STDERR,$body);
			send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
			exit;
		} else {
		    $database = $tree -> getRes();
		}
		
		for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
			
			if(isset($shop[$freq_s]['ID'])){
				
				$hash2 = substr(md5($shop[$freq_s]['ID']), 0, 2);
				$RESTAURANT = 'N';
				$UPPERPR    = 'N';
				$NON_RESTAURANT = 'N';
				
				$shop_word = $database['shop_word'][$shop[$freq_s]['ID']];
				
				if(!empty($shop_word)){
					
					//各店舗のフラグ
					for($i = 0; $i < count($shop_word); $i++){
						
						//CLT017
						if($shop_word[$i]['WID'] == 'CLT017' && $shop_word[$i]['STATE'] == 'A'){
							$RESTAURANT = 'A';
						}
						if($shop_word[$i]['WID'] == 'CLT007' && $shop_word[$i]['STATE'] == 'A'){
							$NON_RESTAURANT = 'A';
						}
						if($shop_word[$i]['WID'] == 'CLT005' && $shop_word[$i]['STATE'] == 'A'){
							$NON_RESTAURANT = 'A';
						}
						if($shop_word[$i]['WID'] == 'CLT019' && $shop_word[$i]['STATE'] == 'A'){
							$NON_RESTAURANT = 'A';
						}
						
					}
					
					if($NON_RESTAURANT == 'A'){
						$RESTAURANT = 'N';
					}
					
					
					if(!empty($database['pr_banner_0'][$shop[$freq_s]['ID']][0]['ID']) || !empty($database['pr_banner_1'][$shop[$freq_s]['ID']][0]['ID'])){
						$UPPERPR = 'A';
					}
					
					//rest_upperpr.xmlを生成する
					if($UPPERPR == 'A' && preg_match("/B/",$shop[$freq_s]['QUERY'])){
						$source['ID'] = $shop[$freq_s]['ID'];
						$xmltree['rest_upperpr'] -> getDBConnection($database);
						
						if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr")){
							mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr");
							system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr");
						}
						if(!is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr" . "/" . $hash2)){
							mkdir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr" . "/" . $hash2);
							system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr" . "/" . $hash2);
						}
						
						//if(!$fp = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr" . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml", "w")){
						//	$fwite_error_gid_buffer[$source['ID']] .= "fileOpen_rest_upperpr,";
						//} else {
						//	chmod(OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr" . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml", 0777);
						//}
						//flock($fp, LOCK_EX);
						//if(!fwrite($fp, $xmltree['rest_upperpr'] -> getXml($source))){
						//	$fwite_error_gid_buffer[$source['ID']] .= "create_rest_upperpr,";
						//}
						//flock($fp, LOCK_UN);
						//fclose($fp);
                        // ファイル書込み方法変更
                        $ret = make_file(OUTPUT_DIR . "/" . PARTS_DIR . "/" . "rest_upperpr" . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml",$xmltree['rest_upperpr'] -> getXml($source),'rest_upperpr',"create");
                        if($ret){
                            $fwite_error_gid_buffer[$source['ID']] .= $ret;
                        }
						
						
						echo "complete create XML ID : " . $shop[$freq_s]['ID'] . " QUERY : " . $shop[$freq_s]['QUERY'] . "\n";
					}else{
						echo "complete process XML ID : " . $shop[$freq_s]['ID'] . " QUERY : " . $shop[$freq_s]['QUERY'] . "\n";
					}
					
/* ---pr_searchの作成停止 2012-05-11---
					//pr_searchを生成する
					//現在あるpr_searchを取得
					$non_pr_search_f = 0;
					$entitiy_value = '';
					$word_value = '';
					
					$fpo = @fopen(OUTPUT_DIR . "/" . PR_SEARCH_DIR . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml", "r")
							or $non_pr_search_f = 1;
					
					if($non_pr_search_f == 0){
						while(($line = fgets($fpo))){
							
							if(preg_match("/ENTITY (\w*) SYSTEM/", $line)){
								$check = preg_match("/ENTITY (\w*) SYSTEM/", $line, $match_res);
								$entitiy_value[$match_res[1]] = $line;
							}
							
							if(preg_match("/&(\w*)/", $line)){
								$check = preg_match("/&(\w*)/", $line, $match_res);
								$word_value[$match_res[1]] = $line;
							}
							
						}
						fclose($fpo);
					}
					
					if($RESTAURANT == 'A'){
						$entitiy_value['rest'] = "    <!ENTITY " . "rest" . " SYSTEM \"../../../" . PARTS_DIR . "/" . "rest" . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml\">";
						$word_value['rest'] = "    &" . "rest" . ";";
						$entitiy_value['rest_word'] = "    <!ENTITY " . "rest_word" . " SYSTEM \"../../../" . PARTS_DIR . "/" . "rest_word" . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml\">";
						$word_value['rest_word'] = "    &" . "rest_word" . ";";
					} else {
						$entitiy_value['rest'] = '';
						$word_value['rest'] = '';
						$entitiy_value['rest_word'] = '';
						$word_value['rest_word'] = '';
					}
					
					if($RESTAURANT == 'A' && $UPPERPR == 'A' && preg_match("/B/",$shop[$freq_s]['QUERY'])){
						$entitiy_value['rest_upperpr'] = "    <!ENTITY " . "rest_upperpr" . " SYSTEM \"../../../" . PARTS_DIR . "/" . "rest_upperpr" . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml\">";
						$word_value['rest_upperpr'] = "    &" . "rest_upperpr" . ";";
					} else if($UPPERPR == 'N'){
						$entitiy_value['rest_upperpr'] = '';
						$word_value['rest_upperpr'] = '';
					}
					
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
					
					if(!is_dir(OUTPUT_DIR . "/" . PR_SEARCH_DIR)){
						mkdir(OUTPUT_DIR . "/" . PR_SEARCH_DIR);
							system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PR_SEARCH_DIR);
					}
					
					if(!is_dir(OUTPUT_DIR . "/" . PR_SEARCH_DIR . "/" . $hash2)){
						mkdir(OUTPUT_DIR . "/" . PR_SEARCH_DIR . "/" . $hash2);
						system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PR_SEARCH_DIR . "/" . $hash2);
					}
					
					if($RESTAURANT == 'A'){
						
						if(!$fpr = fopen(XML_DIR . "/" . PR_SEARCH, "r")){
							$fwite_error_gid_buffer[$shop[$freq_s]['ID']] .= "fileOpen_pr_search_template,";
						}
						
						if(!$fpw = fopen(OUTPUT_DIR . "/" . PR_SEARCH_DIR . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml", "w")){
							$fwite_error_gid_buffer[$shop[$freq_s]['ID']] .= "fileOpen_pr_search,";
						} else {
							chmod(OUTPUT_DIR . "/" . PR_SEARCH_DIR . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml", 0777);
						}
						
						$lines = "";
						while(($line = fgets($fpr))){
							$line = str_replace("@ENTITY_DATA", $entitiy_line, $line);
							$line = str_replace("@UNIQUE_ID", $shop[$freq_s]['ID'], $line);
							$line = str_replace("@ID", $shop[$freq_s]['ID'], $line);
							$line = str_replace("@DATE", date("Y-m-d H:i:s", time()), $line);
							$line = str_replace("@ENTITY_WORD", $word_line, $line);
							
							$lines .= $line;
						}
						
						flock($fpw, LOCK_EX);
						if(!fwrite($fpw, $lines)){
							$fwite_error_gid_buffer[$shop[$freq_s]['ID']] .= "create_pr_search,";
						}
						flock($fpw, LOCK_UN);
						
						fclose($fpr);
						fclose($fpw);
						
						echo "complete create XML ID : " . $shop[$freq_s]['ID'] . " QUERY : " . $shop[$freq_s]['QUERY'] . "\n";
						
					} else {
						
						if(file_exists(OUTPUT_DIR . "/" . PR_SEARCH_DIR . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml")){
							unlink(OUTPUT_DIR . "/" . PR_SEARCH_DIR . "/" . $hash2 . "/" . $shop[$freq_s]['ID'] . ".xml");
							
							echo "complete delete pr_search XML ID : " . $shop[$freq_s]['ID'] . " QUERY : " . $shop[$freq_s]['QUERY'] . "\n";
						} else {
							
							echo "complete process XML ID : " . $shop[$freq_s]['ID'] . " QUERY : " . $shop[$freq_s]['QUERY'] . "\n";
							
						}
					}
*/
				} else {
					
					//エラー文
					fputs(STDERR,"SHOP_WORD RECORDS NOT FOUND ID:" . $shop[$freq_s]['ID'] . 
							" MODE:CREATE" . 
							" LINE:" . $shop[$freq_s]['ID'] . "," . $shop[$freq_s]['QUERY'] . "\n");
					
				}
				
			}
		}
	}
}

if(!empty($fwite_error_gid_buffer)){
	$body = "ファイル生成エラー:Make_pr_search_xml.php\n下記の店舗はXMLを作成する際、ファイルに書き込めませんでした\n＜対象店舗＞\n\n";
	$body .= "/////ここから//////\n";
	foreach($fwite_error_gid_buffer as $key => $value){
		$body .= $key . "," . $value . "\n";
	}
	$body .= "\n/////ここまで//////\n";
	fputs(STDERR,$body);
	send_mail(MAIL_TO, MAIL_SUBJECT_FILEWRITE_FAILD, $body);
}

//XMLクラス用データ配列を作成する関数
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
		$body .= "XMLを生成するMake_pr_search_xml.phpでエラーが起きました\n";
		$body .= "詳細は下記の通りです\n\n";
		$body .= "ErrorNumber : " . $errno . "\n";
		$body .= "ErrorMessage : " . $errmsg . "\n";
		$body .= "File : " . $file . "\n";
		$body .= "Line : " . $line . "\n";
		
		send_mail(MAIL_TO, MAIL_SUBJECT_UNKNOWN_ERROR, $body);
	}
	restore_error_handler();
}


?>
