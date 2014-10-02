<?php

error_reporting(E_ERROR | E_WARNING | E_PARSE);

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop');

require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");

define('OLD_DIR', OUTPUT_DIR . "/" . RS_SEARCH_DIR);

require_once( XML_PHP_BASE_DIR . "/utils/xmlUtil.php");

set_time_limit(0);


define('STDIN', fopen("php://stdin", "r"));
define('STDERR', fopen('php://stderr', 'w'));

$handle = opendir(OLD_DIR);
while(($entry = readdir($handle))){
	
	if(is_dir(OLD_DIR . "/" . $entry) && $entry != '.' && $entry != '..'){
		
		
		$handle2 = opendir(OLD_DIR . "/" . $entry);
		
		
		while(($entry2 = readdir($handle2))){
			
			
			if(is_file(OLD_DIR . "/" . $entry . "/" . $entry2)){
				
				$g_ban = preg_replace("/.xml/", "", $entry2);
				
				$hash2 = substr(md5($g_ban), 0, 2);
				$entitiy_value = "";
				$word_value = "";
				$IDS = '';
				$ENT = '';
				$non_rs_search_f = 0;
				
				$fpo = @fopen(OUTPUT_DIR . "/" . RS_SEARCH_DIR . "/" . $hash2 . "/" . $entry2, "r")
					or $non_rs_search_f = 1;
				
				if($non_rs_search_f == 0){
				
					$number = '';
					while(($line_rs = fgets($fpo))){
						
						if(preg_match("/(ENTITY rest SYSTEM)/", $line_rs)){
							$check = preg_match("/(ENTITY rest SYSTEM)/", $line_rs, $match_res_rs);
							$IDS = trim($match_res_rs[1]);
						}
						
					}
					$match = array();
					
					if($IDS != ''){
						$no_file = 0;
						$fpr = @fopen(OUTPUT_DIR . "/" . PARTS_DIR . "/rest/" . $hash2 . "/" . $entry2, "r") or $no_file = 1;
						if($no_file == 0){
							while(($line = fgets($fpr))){
								if(preg_match("/^ders>$/", $line)){
									echo preg_replace("/.xml/", "\n", $entry2);
								}
							}
							fclose($fpr);
						}
					}
					
					fclose($fpo);
				}
			}
		}
		
		closedir($handle2);
	}
}
closedir($handle);

?>