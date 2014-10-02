<?php

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop');
require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");

define('STDIN', fopen("php://stdin", "r"));
define('STDERR', fopen('php://stderr', 'w'));

$line = '';

//引数があれば、その値を使用する
if(!empty($argv[1])){
	
	$line[0] = trim($argv[1]);
	
//引数が無い場合はCATなどで渡された値を使用する
} else {

	while(($lines = fgets(STDIN))){
		
		$line[(empty($line) ? 0 : count($line))] = trim($lines);
		
	}
}



if(!empty($line)){

	for($i = 0; $i < count($line); $i++){
		
		$hash2 = substr(md5($line[$i]), 0, 2);
		
		$fpo = @fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $line[$i] . ".xml", "r")
							or $non_rs_search_f = 1;	
		
		if($non_rs_search_f != 1){
			
			//もとのrs_searchからデータを取得する
			while(($rs_line = fgets($fpo))){
				
				if(preg_match("/ENTITY (\w*) SYSTEM/", $rs_line)){
					$check = preg_match("/ENTITY (\w*) SYSTEM/", $rs_line, $match_res);
					$entitiy_value[$match_res[1]] = $rs_line;
				}
				
				if(preg_match("/&(\w*)/", $rs_line)){
					$check = preg_match("/&(\w*)/", $rs_line, $match_res);
					$word_value[$match_res[1]] = $rs_line;
				}
				
				if(preg_match("/<basic_order>(\d*)<\/basic_order>/", $rs_line)){
					$check = preg_match("/<basic_order>(\d*)<\/basic_order>/", $rs_line, $match_res);
					$number = $match_res[1];
				}
				
			}
			fclose($fpo);
			
			//ディレクトリがあればファイルをしらべ、あればパスを含める
			$handle = opendir(OUTPUT_DIR . "/" . PARTS_DIR);
			while(($entry = readdir($handle))){
				if(is_dir(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $entry) && $entry != '.' && $entry != '..'){
					
					if(file_exists(OUTPUT_DIR . "/" . PARTS_DIR . "/" . $entry . "/" . $hash2 . "/" . $line[$i] . ".xml")){
						$entitiy_value[$entry] = "    <!ENTITY " . $entry . " SYSTEM \"../../../" . PARTS_DIR . "/" . $entry . "/" . $hash2 . "/" . $line[$i] . ".xml\">";
						$word_value[$entry] = "    &" . $entry . ";";
					}
				}
			}
			closedir($handle);
			
			//文字列の整形
			$entitiy_line = "";
			
			if(!empty($entitiy_value)){
				foreach($entitiy_value as $key => $value){
					
				$entitiy_line .= (!empty($entitiy_line)) ? "\n" : "" ;
					$entitiy_line .= "    " . trim($value);
					
				}
			}
			
			$word_line = "";
			
			if(!empty($word_value)){
				foreach($word_value as $key => $value){
				
					$word_line .= (!empty($word_line)) ? "\n" : "" ;
					$word_line .= "    " . trim($value);
					
				}
			}
			
			$fpr = fopen(XML_DIR . "/" . RS_SEARCH, "r");
			$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $line[$i] . ".xml", "w");
			
			$rs_search_lines = "";
			while(($fpw_line = fgets($fpr))){
				$fpw_line = str_replace("@ENTITY_DATA", $entitiy_line, $fpw_line);
				$fpw_line = str_replace("@UNIQUE_ID", $line[$i], $fpw_line);
				$fpw_line = str_replace("@ID", $line[$i], $fpw_line);
				$fpw_line = str_replace("@DATE", date("Y-m-d H:i:s", time()), $fpw_line);
				$fpw_line = str_replace("@ORDER", trim($number), $fpw_line);
				$fpw_line = str_replace("@ENTITY_WORD", $word_line, $fpw_line);
				
				$rs_search_lines .= $fpw_line;
			}
			
			flock($fpw, LOCK_EX);
			fwrite($fpw, $rs_search_lines);
			flock($fpw, LOCK_UN);
						
			fclose($fpr);
			fclose($fpw);
			
		} else {
			
			fputs(STDERR,"rs_search_update.php : RS_SEARCH NOT FOUND\n");
			
		}
		
	}
} else {
	
	fputs(STDERR,"rs_search_update.php : NOTHING ARGV\n");
	
}










?>