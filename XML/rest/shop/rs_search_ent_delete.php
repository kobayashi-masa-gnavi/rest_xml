<?php

error_reporting(E_ERROR | E_WARNING | E_PARSE);

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop');

require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");

set_time_limit(0);

define('STDIN', fopen("php://stdin", "r"));
define('STDERR', fopen('php://stderr', 'w'));

while(($lines_stdin = fgets(STDIN))){
	
	$line[] = trim($lines_stdin);
	
}

for($i = 0; $i < count($line); $i++){
	
	
	$hash2 = substr(md5($line[$i]), 0, 2);
	$entitiy_value = "";
	$word_value = "";
	//$IDS = $line[$i];
	$IDS = '';
	$non_rs_search_f = 0;
	
	$fpo = @fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $line[$i] . ".xml", "r")
		or $non_rs_search_f = 1;
	
	if($non_rs_search_f == 0){
	
		$number = '';
		while(($line_rs = fgets($fpo))){
			
			if(preg_match("/\/([a-z0-9]+).xml/", $line_rs)){
				$check = preg_match("/\/([a-z0-9]+).xml/", $line_rs, $match_res);
				$IDS = trim($match_res[1]);
			}
			
			if(preg_match("/<basic_order>(\d*)<\/basic_order>/", $line_rs)){
				$check = preg_match("/<basic_order>(\d*)<\/basic_order>/", $line_rs, $match_res);
				$number = $match_res[1];
			}
			
		}
		
		
		fclose($fpo);
		
		//echo $IDS . "\n";
		
		
		if($IDS != $line[$i] && $IDS != ''){
		
		
			if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR)){
				mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR);
				system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR);
			}
			
			if(!is_dir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2)){
				mkdir(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2);
				system("chmod " . CHMOD_VALUE . " " . OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2);
			}
							
			$fpr = fopen(XML_DIR . "/" . RS_SEARCH, "r");
			
			$fpw = fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $line[$i] . ".xml", "w");
			
			
			$lines = "";
			$entitiy_line = '';
			$word_line = '';
			while(($line_dl = fgets($fpr))){
				$line_dl = str_replace("@ENTITY_DATA", $entitiy_line, $line_dl);
				$line_dl = str_replace("@UNIQUE_ID", $line[$i], $line_dl);
				$line_dl = str_replace("@ID", $line[$i], $line_dl);
				$line_dl = str_replace("@DATE", date("Y-m-d H:i:s", time()), $line_dl);
				$line_dl = str_replace("@ORDER", trim($number), $line_dl);
				
				$line_dl = str_replace("@ENTITY_WORD", $word_line, $line_dl);
				
				$lines .= $line_dl;
			}
			
			flock($fpw, LOCK_EX);
			fwrite($fpw, $lines);
			flock($fpw, LOCK_UN);
			
			fclose($fpr);
			fclose($fpw);
		}
	}
}


?>