<?php

error_reporting(E_ERROR | E_WARNING | E_PARSE);

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop/gnavi_api');
ini_set('default_mimetype','text/plain');
define('STDERR', fopen('php://stderr', 'w'));

set_time_limit(0);

set_include_path(XML_PHP_BASE_DIR . '/database');
require_once("DB.php");
require_once( XML_PHP_BASE_DIR . "/utils/fileUtil.php");
require_once( XML_PHP_BASE_DIR . "/utils/xmlUtil.php");
require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");
require_once( XML_PHP_BASE_DIR . "/classes/XmlTree.class.php");

//XMLツリークラスを最初に全て作成する
//$xmltree['area'] = new XmlTree(get_xml_setting(openCsvFile( XML_DIR . "/area.csv")), 'root');
$xmltree['card'] = new XmlTree(get_xml_setting(openCsvFile( XML_DIR . "/card.csv")), 'root');

$db = DB::connect('oci8://restaurant_batch:' . rawurlencode('M^TEPlb%') . '@gnavidb.gnavi.co.jp/gnavidb.gnavi.co.jp');

if(PEAR::isError($db)){
	fputs(STDERR,"DB CONNECTION ERROR\n");
} else {
/*	
	$query = "select w.wid, n.name 
	 from 
	 common.word w, 
	 common.word_names n 
	 where 
	 substr(w.wid ,  1,  4) = 'AREA' and 
	 w.state = 'A' and w.wid = n.wid and 
	 n.lang = 'JP'
	 order by w.wid";
*/
//$query = "select w.wid, n.name from common.word w,common.word_names n where w.wid = n.wid and w.wid like 'CARD%'";

	//$query = "select wid from common.word where wid like 'CARD%'";	
	$query = "select wid,name from common.word_names where wid like 'CARD%' and LANG='JP'";
	$res = $db -> query($query);
	if(PEAR::isError($res)){
		fputs(STDERR,"DB QUERY ERROR\n");
	} else {
		$i = 0;
		while($row =& $res -> fetchRow(DB_FETCHMODE_ASSOC)){
			
//			if(preg_match("/^AREA[0-9]+$/", $row['WID']) && !preg_match("/^AREA000$/", $row['WID'])){
			//	$database['area_data']['ID'][$i] = $row;
				$database['card_data']['ID'][$i] = $row;
				$i++;
//			}
		}
print_r($database);
		$db ->  disconnect();
		$source['ID'] = 'ID';
		//$xmltree['area'] -> getDBConnection($database);
		$xmltree['card'] -> getDBConnection($database);
		
		$open_failed = 0;
		//$fp = fopen(XML_OUTPUT . "/area.xml", "w") or $open_failed = 1;
		$fp = fopen(XML_OUTPUT . "/card.xml", "w") or $open_failed = 1;
		if($open_failed == 0){
			flock($fp, LOCK_EX);
			//fwrite($fp, $xmltree['area'] -> getXml($source));
			fwrite($fp, $xmltree['card'] -> getXml($source));
			flock($fp, LOCK_UN);
			fclose($fp);
		} else {
			fputs(STDERR,"FILE OPEN FAILD ERROR\n");
		}
		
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


?>
