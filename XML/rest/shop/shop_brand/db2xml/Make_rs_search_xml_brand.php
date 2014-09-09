<?php
error_reporting(E_ERROR | E_WARNING | E_PARSE);

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop/shop_brand/db2xml');
define('STDIN', fopen("php://stdin", "r"));
define('STDERR', fopen('php://stderr', 'w'));

define('MAIL_TO', 'seki-a@gnavi.co.jp');
define('MAIL_SUBJECT_SQL_FAILD', 'DB問い合わせエラー');
define('MAIL_SUBJECT_DB_CONNECTION_FAILD', 'DB接続エラー');
define('MAIL_SUBJECT_FILEWRITE_FAILD', 'ファイル生成エラー');
define('MAIL_SUBJECT_UNKNOWN_ERROR', '原因不明エラー');

ini_set('default_mimetype','text/plain');

set_time_limit(0);

set_include_path(XML_PHP_BASE_DIR . '/database');

require_once( XML_PHP_BASE_DIR . "/utils/fileUtil.php");
require_once( XML_PHP_BASE_DIR . "/utils/xmlUtil.php");
require_once( XML_PHP_BASE_DIR . "/utils/mailUtil.php");
require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");
require_once( XML_PHP_BASE_DIR . "/classes/DbConnection.class.php");
require_once( XML_PHP_BASE_DIR . "/classes/SqlTree.class.php");
require_once( XML_PHP_BASE_DIR . "/classes/XmlTree.class.php");
require_once( XML_PHP_BASE_DIR . "/getLogicWord.php");

set_error_handler('unknown_error');

$error_gid_buffer = '';
$fwite_error_gid_buffer = array();

//XMLツリークラスを最初に全て作成する
for($i = 0; $i < count($const_xml_name); $i++){
	if($const_xml_name[$i] == 'rest' || $const_xml_name[$i] == 'rest_menu' || $const_xml_name[$i] == 'rest_fair'){
		$xmltree[$const_xml_name[$i]] = new XmlTree(get_xml_setting(openCsvFile( BRAND_XML_DIR . "/" . $const_xml_name[$i] . ".csv")), 'root');
	} else {
		$xmltree[$const_xml_name[$i]] = new XmlTree(get_xml_setting(openCsvFile( XML_DIR . "/" . $const_xml_name[$i] . ".csv")), 'root');
	}
}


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
		if(preg_match("/[a-z0-9]{4}[0-9]{3}/", $request[0])){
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
		if(preg_match("/[a-z0-9]{4}[0-9]{3}/", $request[0])){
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
			}
		}
	}
}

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
		$row_name[$row[$i][0]] = $row[$i];
	}
	for($i = 0; $i < count($row2); $i++){
		$row_name2[$row2[$i][0]] = $row2[$i];
	}
	for($i = 0; $i < count($row3); $i++){
		$row_name3[$row3[$i][0]] = $row3[$i];
	}
	for($i = 0; $i < count($row4); $i++){
		$row_name4[$row4[$i][0]] = $row4[$i];
	}
	for($i = 0; $i < count($row5); $i++){
		$row_name5[$row5[$i][0]] = $row5[$i];
	}
	for($i = 0; $i < count($row6); $i++){
		$row_name6[$row6[$i][0]] = $row6[$i];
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
		$bday_id = array();
		$database = array();
		$database2 = array();
		$database3 = array();
		$database4 = array();
		$database5 = array();
		$database6 = array();
		$sqltree_error = true;
		//クエリエラー時のエラー文
		$body = "DB問い合わせエラー:Make_rs_search_xml.php\n下記の店舗はXMLを新規作成する際SQLクエリ実行でエラーとなり\n";
		$body .= "XMLが作成できませんでした\n＜対象店舗＞\n\n";
		$body .= "/////ここから//////\n";
		$body .= $error_gid_buffer;
		$body .= "\n/////ここまで//////" . PHP_EOL;
		
		for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
			$res['key'][$i]['root'] = $create[$freq_s][0];
			
			$bday_id[$i] = $create[$freq_s][0];
			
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
						preg_match("/KEIOSTA(\d*)/", $value[$i]['WID']) ){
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
		
		$bday_codes = array();
		
		if(!empty($bday_id[0])){
			for($i = 0; $i < count($bday_id); $i++){
				$bday_line = '';
				$BD_CODE = '';
				$bday_file_not = 0;
				$fob = @fopen(SHOP_BDAY_FILE . "/" . substr(md5($bday_id[$i]), 0, 2) . "/" . $bday_id[$i], "r") or $bday_file_not = 1;
				if($bday_file_not == 0){
					while(($line = fgets($fob))){
						$bday_line .= $line;
					}
					fclose($fob);
					$BD_CODE = explode(" ", $bday_line);
					for($j = 0; $j < count($BD_CODE); $j++){
						$bday_codes[($bday_id[$i])][(isset($bday_codes[($bday_id[$i])][0]) ? count($bday_codes[($bday_id[$i])]) : 0 )]['WID'] = $BD_CODE[$j];
					}
				}
			}
			$sqltree_error = $tree5 -> exeAllQuery($bday_codes);
			if($sqltree_error === false){
				fputs(STDERR,$body);
				send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
				exit;
			} else {
				$database5 = $tree5 -> getRes();
			}
			if(is_array($database5['status_a_word'])){
				foreach($database5['status_a_word'] as $key => $value){
					for($i = 0; $i < count($value); $i++){
						$database['word_all'][$key][count($database['word_all'][$key])] = $value[$i];
					}
				}
			}
		}
		
		for($i = 0 ; $i < count($res['key']) ; $i++){
			if(!empty($res['key'][$i]['root'])){
				getLogicWord($database, $res['key'][$i]['root']);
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
		$database['aggregation_all'] = $database6['status_a_word'];
		$database['aggregation_all_name'] = $database6['status_a_word_name'];
		
		//print_r($database['brandmenutab']);
		//print_r($database['brandmenu']);
		
		for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
			
			$database['shop'][$create[$freq_s][0]][0]['PRIORITY_RS'] = (empty($create[$freq_s][3]) ? 0 : $create[$freq_s][3]);
			$database['shop'][$create[$freq_s][0]][0]['PRIORITY_GS'] = (empty($create[$freq_s][4]) ? 0 : $create[$freq_s][4]);
			$database['shop_tmp'][$create[$freq_s][0]][0]['PRIORITY_RS'] = (empty($create[$freq_s][3]) ? 0 : $create[$freq_s][3]);
			$database['shop_tmp'][$create[$freq_s][0]][0]['PRIORITY_GS'] = (empty($create[$freq_s][4]) ? 0 : $create[$freq_s][4]);
			
			if(isset($create[$freq_s][0])){
				
				//掲出フラグ
				$KUTIKOMI = 'N';
				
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
						
						//SVF072口コミ
						if($shop_word[$i]['WID'] == 'SVF072' && $shop_word[$i]['STATE'] == 'A'){
							$KUTIKOMI = 'A';
						}
						
					}
					
					//xml_controlへの書き込みフラグ
					$xml_control[$create[$freq_s][0]]['rest'] = 1;
					$xml_control[$create[$freq_s][0]]['rest_word'] = 1;
					$xml_control[$create[$freq_s][0]]['rest_menu'] = 1;
					$xml_control[$create[$freq_s][0]]['rest_dd'] = 1;
					$xml_control[$create[$freq_s][0]]['rest_fair'] = 1;
					
					//作成する時のXML名
					$xml_name['A'] = 'rest';
					$xml_name['B'] = 'rest_word';
					$xml_name['C'] = 'rest_menu';
					$xml_name['D'] = 'rest_dd';
					$xml_name['I'] = 'rest_fair';
						
					//作成する時のXML名
					$xml_file['A'] = 'rest';
					$xml_file['B'] = 'rest_word';
					$xml_file['C'] = 'rest_menu';
					$xml_file['D'] = 'rest_dd';
					$xml_file['I'] = 'rest_fair';
					
					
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
							
							if(!$fp = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml", "w")){
								$fwite_error_gid_buffer[$source['ID']] .= "fileOpen_" . $xml_file[$key] . ",";
							}
							
							if($chmod == 1){
								system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml");
							}
							
							
							//echo "start fwrite (" . $value . " : " . $create[$freq_s][0] . ") " . microtime() . "\n";
							
							flock($fp, LOCK_EX);
							if(!fwrite($fp, $xmltree[$xml_file[$key]] -> getXml($source))){
								$fwite_error_gid_buffer[$source['ID']] .= "create_" . $xml_file[$key] . ",";
							}
							flock($fp, LOCK_UN);
							fclose($fp);
							
							//echo "end fwrite (" . $value . " : " . $create[$freq_s][0] . ") " . microtime() . "\n";
							
						}
						
						$xml_entity = array();
						
						//作成する時のXML名
						$xml_entity['A'] = 'rest';
						$xml_entity['B'] = 'rest_word';
						$xml_entity['C'] = 'rest_menu';
						$xml_entity['D'] = 'rest_dd';
						$xml_entity['I'] = 'rest_fair';
						
						//口コミ
						if($KUTIKOMI == 'A'){
							$xml_entity['ADD1'] = 'rest_review';
						}
						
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
					if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml", "w")){
						$fwite_error_gid_buffer[$create[$freq_s][0]] .= "fileOpen_rs_search,";
					}
					
					if($chmod == 1){
						system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $create[$freq_s][0] . ".xml");
					}
					
					
					$lines = "";
					while(($line = fgets($fpr))){
						$line = str_replace("@ENTITY_DATA", $entitiy_value, $line);
						$line = str_replace("@ID", $create[$freq_s][0], $line);
						$line = str_replace("@UNIQUE_ID", $create[$freq_s][0], $line);
						$line = str_replace("@DATE", date("Y-m-d H:i:s", time()), $line);
						$line = str_replace("@ORDER", trim($create[$freq_s][2]), $line);
						$line = str_replace("@ENTITY_WORD", $word_value, $line);
						
						$lines .= $line;
					}
					
					flock($fpw, LOCK_EX);
					if(!fwrite($fpw, $lines)){
						$fwite_error_gid_buffer[$create[$freq_s][0]] .= "create_rs_search,";
					}
					flock($fpw, LOCK_UN);
					
					fclose($fpr);
					fclose($fpw);
					
				} else {
					
					//エラー文
					fputs(STDERR,"SHOP_WORD RECORDS NOT FOUND ID:" . $create[$freq_s][0] . 
							" MODE:CREATE" . 
							" LINE:" . $create[$freq_s][0] . "," . $create[$freq_s][1] . "," . $create[$freq_s][2] . "\n");
					
				}
			}
		}
		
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
		$row_name[$row[$i][0]] = $row[$i];
	}
	for($i = 0; $i < count($row2); $i++){
		$row_name2[$row2[$i][0]] = $row2[$i];
	}
	for($i = 0; $i < count($row3); $i++){
		$row_name3[$row3[$i][0]] = $row3[$i];
	}
	for($i = 0; $i < count($row4); $i++){
		$row_name4[$row4[$i][0]] = $row4[$i];
	}
	for($i = 0; $i < count($row5); $i++){
		$row_name5[$row5[$i][0]] = $row5[$i];
	}
	for($i = 0; $i < count($row6); $i++){
		$row_name6[$row6[$i][0]] = $row6[$i];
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
		$bday_id = array();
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
			
			$bday_id[$i] = $update[$freq_s][0];
			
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
						preg_match("/KEIOSTA(\d*)/", $value[$i]['WID']) ){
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
		
		$bday_codes = array();
		
		if(!empty($bday_id[0])){
			for($i = 0; $i < count($bday_id); $i++){
				$bday_line = '';
				$BD_CODE = '';
				$bday_file_not = 0;
				$fob = @fopen(SHOP_BDAY_FILE . "/" . substr(md5($bday_id[$i]), 0, 2) . "/" . $bday_id[$i], "r") or $bday_file_not = 1;
				
				if($bday_file_not == 0){
					while(($line = fgets($fob))){
						$bday_line .= $line;
					}
					fclose($fob);
					$BD_CODE = explode(" ", $bday_line);
					for($j = 0; $j < count($BD_CODE); $j++){
						$bday_codes[($bday_id[$i])][(isset($bday_codes[($bday_id[$i])][0]) ? count($bday_codes[($bday_id[$i])]) : 0 )]['WID'] = $BD_CODE[$j];
					}
				}
			}
			
			$sqltree_error = $tree5 -> exeAllQuery($bday_codes);
			if($sqltree_error === false){
				fputs(STDERR,$body);
				send_mail(MAIL_TO, MAIL_SUBJECT_SQL_FAILD, $body);
				exit;
			} else {
			    $database5 = $tree5 -> getRes();
			}
			
			if(!empty($database5['status_a_word'])){
				foreach($database5['status_a_word'] as $key => $value){
					for($i = 0; $i < count($value); $i++){
						$database['word_all'][$key][count($database['word_all'][$key])] = $value[$i];
					}
				}
			}
		}
		
		for($i = 0 ; $i < count($res['key']) ; $i++){
			if(!empty($res['key'][$i]['root'])){
				getLogicWord($database, $res['key'][$i]['root']);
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
		
		$database['aggregation_all'] = $database6['status_a_word'];
		$database['aggregation_all_name'] = $database6['status_a_word_name'];
		
		$tag_search_value[0] = 'rest.orders.rs_priority';
		$tag_search_value[1] = 'rest.orders.gs_priority';
		
		for($freq_s = $freq * FREQ_EXE ; $freq_s < ($freq * FREQ_EXE) + FREQ_EXE; $freq_s++){
			
			$match = array();
			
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
				$KUTIKOMI = 'N';
				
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
						
						//SVF072口コミ
						if($shop_word[$i]['WID'] == 'SVF072' && $shop_word[$i]['STATE'] == 'A'){
							$KUTIKOMI = 'A';
						}
						
					}
					
					//更新グループ
					$len = strlen($update[$freq_s][1]);
					$rest_xml_f = 0;
					$upper_xml_f = 0;
					$suica_xml_f = 0;
					$create_type_xml = '';
					$non_type = 0;
					if($len != 1){
						for($i = 1; $i < $len; $i++){
							$key = substr($update[$freq_s][1], $i , 1);
							if($key == 'A' || $key == 'B' || $key == 'D' || $key == 'I'){
								$rest_xml_f = 1;
							}
							if($key == 'C'){
								$rest_menu_f = 1;
							}
						}
					} else {
						
						$non_type = 1;
						
					}
					
					if($rest_xml_f == 1){
						$create_type_xml .= 'ABDI';
					}
					if($rest_menu_f == 1){
						$create_type_xml .= 'C';
					}
					
					
					//作成する時のXML名
					$xml_name_tmp['A'] = 'rest';
					$xml_name_tmp['B'] = 'rest_word';
					$xml_name_tmp['C'] = 'rest_menu';
					$xml_name_tmp['D'] = 'rest_dd';
					$xml_name_tmp['I'] = 'rest_fair';
					
					$len = strlen($create_type_xml);
					for($i = 0 ;$i < $len; $i++){
							$key = substr($create_type_xml, $i , 1);
							
							$xml_name[$key] = $xml_name_tmp[$key];
							
					}
					
					//作成する時のXML名
					$xml_file['A'] = 'rest';
					$xml_file['B'] = 'rest_word';
					$xml_file['C'] = 'rest_menu';
					$xml_file['D'] = 'rest_dd';
					$xml_file['I'] = 'rest_fair';
				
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
							
						}
						fclose($fpo);
						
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
									
									if(!$fp = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml", "w")){
										$fwite_error_gid_buffer[$source['ID']] .= "fileOpen_" . $xml_file[$key] . ",";
									}
									flock($fp, LOCK_EX);
									if(!fwrite($fp, $xmltree[$xml_file[$key]] -> getXml($source))){
										$fwite_error_gid_buffer[$source['ID']] .= "update_" . $xml_file[$key] . ",";
									}
									flock($fp, LOCK_UN);
									fclose($fp);
									
								}
								
							}
						}
						
						$xml_entity_tmp = array();
						
						//作成する時のXML名
						$xml_entity_tmp['A'] = 'rest';
						$xml_entity_tmp['B'] = 'rest_word';
						$xml_entity_tmp['C'] = 'rest_menu';
						$xml_entity_tmp['D'] = 'rest_dd';
						$xml_entity_tmp['I'] = 'rest_fair';
						
						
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
						
						if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $update[$freq_s][0] . ".xml", "w")){
							$fwite_error_gid_buffer[$update[$freq_s][0]] .= "fileOpen_rs_search,";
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
							$line = str_replace("@ENTITY_WORD", $word_line, $line);
							
							$lines .= $line;
						}
						
						flock($fpw, LOCK_EX);
						if(!fwrite($fpw, $lines)){
							$fwite_error_gid_buffer[$update[$freq_s][0]] .= "update_rs_search,";
						}
						flock($fpw, LOCK_UN);
						
						fclose($fpr);
						fclose($fpw);
						
					} else {
						fputs(STDERR,"RS_SEARCH XML NOT FOUND ID:" . $update[$freq_s][0] . 
							" MODE:UPDATE" . 
							" LINE:" . $update[$freq_s][0] . "," . $update[$freq_s][1] . "," . $update[$freq_s][2] . "\n");
					}
					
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
	
	$tree -> db ->  disconnect();
	
}


//削除（ＸＭＬの中だけ削除）
if(!empty($delete)){
	
	$xml_name['A'] = 'rest';
	$xml_name['B'] = 'rest_word';
	$xml_name['C'] = 'rest_menu';
	$xml_name['D'] = 'rest_dd';
	$xml_name['I'] = 'rest_fair';
	
	$xml_file['A'] = 'rest_delete';
	$xml_file['B'] = 'rest_word_delete';
	$xml_file['C'] = 'rest_menu_delete';
	$xml_file['D'] = 'rest_dd_delete';
	$xml_file['I'] = 'rest_fair_delete';
	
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
						
						if(!$fp = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $value . "/" . $hash2 . "/" . $delete[$freq_s][0] . ".xml", "w")){
							$fwite_error_gid_buffer[$source['ID']] .= "fileOpen_" . $xml_file[$key] . ",";
						}
						flock($fp, LOCK_EX);
						if(!fwrite($fp, $xmltree[$xml_file[$key]] -> getXml($source))){
							$fwite_error_gid_buffer[$source['ID']] .= "delete_" . $xml_file[$key] . ",";
						}
						flock($fp, LOCK_UN);
						fclose($fp);
						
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
					
					if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $delete[$freq_s][0] . ".xml", "w")){
						$fwite_error_gid_buffer[$delete[$freq_s][0]] .= "fileOpen_rs_search,";
					}
					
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
						$line = str_replace("@ENTITY_WORD", $word_line, $line);
						
						$lines .= $line;
					}
					
					flock($fpw, LOCK_EX);
					if(!fwrite($fpw, $lines)){
						$fwite_error_gid_buffer[$delete[$freq_s][0]] .= "delete_rs_search,";
					}
					flock($fpw, LOCK_UN);
					
					fclose($fpr);
					fclose($fpw);
					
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
					
					if(!$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml", "w")){
						$fwite_error_gid_buffer[$order_change[$freq_s][0]] .= "fileOpen_rs_search,";
					}
					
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
						$line = str_replace("@ENTITY_WORD", $word_line, $line);
						
						$lines .= $line;
					}
					
					flock($fpw, LOCK_EX);
					if(!fwrite($fpw, $lines)){
						$fwite_error_gid_buffer[$order_change[$freq_s][0]] .= "order_change,";
					}
					flock($fpw, LOCK_UN);
					
					fclose($fpr);
					fclose($fpw);
					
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
							if(!$fpw_rest = fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/rest/" . $hash2 . "/" . $order_change[$freq_s][0] . ".xml", "w")){
								$fwite_error_gid_buffer[$order_change[$freq_s][0]] .= "fileOpen_rest";
							}
							
							flock($fpw_rest, LOCK_EX);
							if(!fwrite($fpw_rest, $rest_lines)){
								$fwite_error_gid_buffer[$order_change[$freq_s][0]] .= " order_change_rest";
							}
							flock($fpw_rest, LOCK_UN);
							
							fclose($fpw_rest);
							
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

	if(!empty($xml_control)){
		
		foreach($xml_control as $key => $value){
			echo $key . ",";
			echo ((isset($value['rest'])) ? $value['rest'] : 0) . ",";
			echo ((isset($value['rest_word'])) ? $value['rest_word'] : 0) . ",";
			echo ((isset($value['rest_menu'])) ? $value['rest_menu'] : 0) . ",";
			echo ((isset($value['rest_dd'])) ? $value['rest_dd'] : 0) . ",";
			echo "0,0,0,0\n";
		}
		
	}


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
	}
	restore_error_handler();
}

?>