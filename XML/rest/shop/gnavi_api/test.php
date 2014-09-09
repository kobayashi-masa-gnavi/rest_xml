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
$xmlclass = new XmlTree(get_xml_setting(openCsvFile( XML_DIR . "/test.csv")), 'root');

$database['shop']['i900507'][0]['NAME'] = 'aiueo';
$database['shop']['i900507'][0]['NAME_KANA'] = 'アイウエオ';
$database['shop']['i900507'][0]['TEL'] = '198218291835';


$source['ID'] = 'i900507';
$xmlclass -> getDBConnection($database);
var_dump($xmlclass);
echo $xmlclass -> getXml($source);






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
