<?php
//**
//*		XMLタグの要素を取得する
//*	
//**

function xmlGetValue($pass, $tag_array, $error_alarm = 0){
	
	$error_flag = 0;
	$res = array();
	$xml_line = "";
	
	for($i = 0; $i < count($tag_array); $i++){
		if(empty($tag_array[$i])){
			$error_flag = 1;
		}
	}
	
	
	if($error_flag == 0){
		if($error_alarm == 0){
			$fpo = @fopen($pass, "r") or $error_flag = 1;
		} else {
			$fpo = fopen($pass, "r") or $error_flag = 1;
		}
		if($error_flag == 0){
			
			while(($line = fgets($fpo))){
				$xml_line .= $line;
			}
			
			fclose($fpo);
			
			for($i = 0; $i < count($tag_array); $i++){
				
				$top = '';
				$foot = '';
				
				$cut_tag = explode('.', $tag_array[$i]);
				
				for($j = 0; $j < count($cut_tag); $j++){
					
					if($j == (count($cut_tag) - 1)){
						$top .=  '<' . $cut_tag[$j] . '>';
						$foot = '<\/' . $cut_tag[$j] . '>' . $foot;
					} else {
						$top .=  '<' . $cut_tag[$j] . '>[\w\W]*';
						$foot = '[\w\W]*<\/' . $cut_tag[$j] . '>' . $foot;
					}
					
				}
				
				$regex = '/' . $top . '[\n]*([^<>]*)[\n]*' . $foot . '/';
				
				$match = array();
				//$regex = '/<' . $tag_array[$i] . '>[\n]*([^<>]*)[\n]*<\/' . $tag_array[$i] . '>/';
				$back = preg_match($regex, $xml_line, $match);
				$res[$i] = $match[1];
				
			}
		} else {
			fputs(STDERR,"xmlGetValue():error! file access faild(" . $pass . ")\n");
		}
	} else {
		fputs(STDERR,"xmlGetValue():error! no select tag name(" . $pass . ")\n");
	}
	
	return $res;
	
}




?>