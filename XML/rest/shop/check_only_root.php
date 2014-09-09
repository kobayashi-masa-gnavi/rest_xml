<?php

error_reporting(E_ERROR | E_WARNING | E_PARSE);

set_time_limit(0);

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop');
define('OLD_DIR', '/home/www/XML/parts/rest/rest');

require_once( XML_PHP_BASE_DIR . "/utils/xmlUtil.php");

$tag_search_value[0] = 'rest.name.name';

$handle = opendir(OLD_DIR);
while(($entry = readdir($handle))){
	
	if(is_dir(OLD_DIR . "/" . $entry) && $entry != '.' && $entry != '..'){
		
		
		$handle2 = opendir(OLD_DIR . "/" . $entry);
		
		
		while(($entry2 = readdir($handle2))){
			
			
			if(is_file(OLD_DIR . "/" . $entry . "/" . $entry2)){
				
				$match = '';
				
				$match = xmlGetValue(OLD_DIR . "/" . $entry . "/" . $entry2, $tag_search_value);
				
				if(empty($match[0])){
					$entry2 = preg_replace("/.[a-z0-9]+$/", "" , $entry2);
					if(preg_match("/^[a-z]/", $entry2)){
						echo $entry2 . "\n";
					}
				}
			}
		}
		
		closedir($handle2);
	}
}
closedir($handle);






?>