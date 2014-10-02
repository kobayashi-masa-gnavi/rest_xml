<?php

/**
 * ファイルに関する標準関数
 * 
 */


/**
 *	CSVファイル読み込み関数
 *	@param		$url			ファイルパス
 *	@param		$header_flag	ヘッダーがあるか無いか
 *	@return		CSVの配列
 */

function openCsvFile($url, $header_flag = 1){
	
	$fp = fopen($url, "r");
	
	if($header_flag == 1){
		$row = fgetcsv($fp, 1024, ",");
	}
	
	$i = 0;
	while($row = fgetcsv($fp, 1024, ",")){
		
		$csv[$i] = $row;
		
		$i++;
	}
	
	
	fclose($fp);
	
	return $csv;
}




?>