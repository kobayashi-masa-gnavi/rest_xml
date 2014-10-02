<?php
//////////////////////////////////////////////////////////
//
//	title	:bom_word_change_xml.php
//	
//	機能	:BOM XMLファイルの更新対象店舗のピックアップ
//
//
//---------------------------------------------------------
//	Note
//	07-07-11 : Einuma New Release
//
///////////////////////////////////////////////////////////

// ---------------------------------------------------
// INCLUDE
// ---------------------------------------------------
require_once('/home/www/batch/bin/rest/bom_xml/bom_word_change.ini');

error_reporting(E_ERROR | E_WARNING | E_PARSE);

define('STDERR', fopen('php://stderr', 'w'));

set_time_limit(0);

require_once("DB.php");
//現在時刻の取得
$timestamp = time();
$now = date('Y-m-d H:i:s',$timestamp);

//oracleDB接続
$db = DB::connect('oci8://crossnet09:' . rawurlencode('Y.S%cCsZ') . '@gnavi');
//$db = DB::connect('oci8://crossnet13:' . rawurlencode('Y.S%cCsZ') . '@gnavi');

if(PEAR::isError($db)){
	$body = ORACLE_BODY;
	$body .="\nDate:  ".$now;
	if(sendmail(DB_ERROR_TO,SUBJECT,$body,DB_ERROR_FROM)){
		fputs(STDERR,"DB CONNECTION ERROR\n");
	}else{
		fputs(STDERR,"SENDMAIL ERROR\n");
		fputs(STDERR,"DB CONNECTION ERROR\n");
	}		
	exit();
} else {

	//前回更新日時を取得
	$sql = "select to_char(updatedate - 2/1440,'yyyy-mm-dd hh24:mi:ss') from common.word where wid = 'SYS009'";
	 
	$res = $db -> query($sql);
	if(PEAR::isError($res)){
		$db ->  disconnect();
		fputs(STDERR,"DB QUERY ERROR\n");
		exit();
	} else {
		$date =& $res -> fetchRow(DB_FETCHMODE_ASSOC);
		if($date){
			foreach($date as $updatedate){
				//レシピ用ＤＢ接続（テスト）
				$pgdb = DB::connect('pgsql://recipe:' . rawurlencode('rcp20828') . '@test-ora2/rest');
//				$pgdb = DB::connect('pgsql://recipei:' . rawurlencode('rcp20828') . '@test-ora2/rest');

				if(PEAR::isError($pgdb)){
					$body = POSTGRE_BODY;
					$body .="\nDate:  ".$now;
					if(sendmail(DB_ERROR_TO,SUBJECT,$body,DB_ERROR_FROM)){
						fputs(STDERR,"DB CONNECTION ERROR\n");
					}else{
						fputs(STDERR,"SENDMAIL ERROR\n");
						fputs(STDERR,"DB CONNECTION ERROR\n");
					}		
					$db ->  disconnect();
					exit();
				} else {	
					//prize_infoのG番取得
					$sql = "select b.g_no 
					from prize_info as p,
					bm_recipe_info as b 
					where b.g_no is not null 
					and p.recipe_no = b.recipe_no 
					and '$updatedate' <= p.update_date";
				}
				$res = $pgdb -> query($sql);
				
				if(PEAR::isError($res)){
					$db ->  disconnect();
					$pgdb ->  disconnect();
					fputs(STDERR,"PGSQL DB QUERY ERROR\n");
					exit();
				} else {
					while($row =& $res -> fetchRow(DB_FETCHMODE_ASSOC)){
						
						$id[$row['g_no']] = 1;
					}
				}
				//bm_recipe_infoのG番取得
				$sql = "select g_no 
				from bm_recipe_info  
				where '$updatedate' <= update_date";

				$res = $pgdb -> query($sql);
				if(PEAR::isError($res)){
					$db ->  disconnect();
					$pgdb ->  disconnect();
					fputs(STDERR,"PGSQL DB QUERY ERROR\n");
					exit();
				} else {
					while($row =& $res -> fetchRow(DB_FETCHMODE_ASSOC)){
						$id[$row['g_no']] = 1;
 					}
				}

				//SYS009更新日時をUPDATE
				$sql = "update common.word set updatedate = '$now' where wid = 'SYS009'" ;
				$res = $db -> query($sql);	
				if(PEAR::isError($res)){
					$db ->  disconnect();
					$pgdb ->  disconnect();
					fputs(STDERR,"DB QUERY ERROR2\n");
					exit();
				}
				$db -> commit();
				$db ->  disconnect();
				$pgdb ->  disconnect();
				if($id){
					foreach($id as $key =>$val){
						echo trim($key) . ",2I,,,\n"; 	
					}
				}	
			}
		}
	}
}
function sendmail($mail_to,$subject,$body,$mail_from){
	mb_language("ja");
	mb_internal_encoding("UTF-8");
	mb_send_mail($mail_to, $subject, $body , $mail_from);
}
?>