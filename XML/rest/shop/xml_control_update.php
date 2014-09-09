<?php

error_reporting(E_ERROR | E_WARNING | E_PARSE);

define('XML_PHP_BASE_DIR', '/home/www/batch/bin/XML/rest/shop');

define('STDIN', fopen("php://stdin", "r"));
define('STDERR', fopen('php://stderr', 'w'));

ini_set('default_mimetype','text/plain');

set_time_limit(0);

set_include_path(XML_PHP_BASE_DIR . '/database');

//include_once("DB.php");
require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");
$cmlf = 0;

//ˆø”“™‚ðŽæ“¾‚µ$xml_control‚É“ü‚ê‚é
if(empty($xml_control)){
	while(($line = fgets(STDIN))){
		
		$line = trim($line);
		if(preg_match("/([a-zA-Z0-9]*),([\d]{1}),([\d]{1}),([\d]{1}),([\d]{1}),([\d]{1}),([\d]{1}),([\d]{1})/", $line)){
			
			$request = explode(',', $line);
			
			//20070221C³“_
			if($request[1] == '0' && $request[2] == '0' && $request[3] == '0' && $request[4] == '0' && $request[5] == '0' && $request[6] == '0' && $request[7] == '0' && $request[8] == 0 && $request[9] == 0 && $request[10] == 0 && $request[11] == 0 && $request[12] == 0 && $request[13] == 0){
				
				echo "commit:" . $request[0] . "\n";
				$cmlf = 1;
				
			} else {
				
				$xml_control[$request[0]]['rest'] = $request[1];
				$xml_control[$request[0]]['rest_word'] = $request[2];
				$xml_control[$request[0]]['rest_menu'] = $request[3];
				$xml_control[$request[0]]['rest_dd'] = $request[4];
				$xml_control[$request[0]]['rest_upperpr'] = $request[5];
				$xml_control[$request[0]]['rest_premium'] = $request[6];
				$xml_control[$request[0]]['rest_custom'] = $request[7];
				$xml_control[$request[0]]['rest_suica'] = $request[8];
				$xml_control[$request[0]]['rest_bom'] = $request[9];
				$xml_control[$request[0]]['rest_otoku'] = $request[10];
				$xml_control[$request[0]]['rest_etc4'] = $request[11];
				$xml_control[$request[0]]['rest_etc2'] = $request[12];
				$xml_control[$request[0]]['rest_etc3'] = $request[13];
			}
		}
	}
}

//‚c‚aƒRƒlƒNƒVƒ‡ƒ“‚ðŒq‚°‚é
$params = array(
    'dsn'     => 'mysql:host=bdb01a;dbname=xml_control',
    'user'    => 'rs',
    'password'=> 'G=S~xBiw',
    'options' => array(),
);

try{
    $db = new PDO(
        $params['dsn'],
        $params['user'],
        $params['password'],
        $params['options']
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
}catch (PDOException $e) {
    fputs(STDERR,"DB CONNECTION ERROR : " . $e->getMessage() . "\n");
    throw new Exception('Connection failed : '.$e->getMessage());
}

//$db = DB::connect('mysql://rs:' . rawurlencode('NE-7YUSY') . '@test-db6/xml_control');
////$db = DB::connect('mysql://rs:' . rawurlencode('G=S~xBiw') . '@miscdb3a/xml_control');

unset($sql);
unset($sql_search);
$commit_date = "";

if(!is_array($xml_control) && $cmlf == 0){
	//nothing
	fputs(STDERR,"NO SYSTEM ARGC VALUE\n");
} else {

//$xml_control‚Ì’†g‚ðŽg—p‚µA‚f”Ô‚¸‚Â‚r‚p‚k‚ðì¬‚µ‚Ä‚¢‚­
	if(!empty($xml_control)){
		foreach($xml_control as $key => $value){
			
            $stmt = $db->prepare("select count(*) as count from xml_update_part_rest where gid = '" . $key . "'");
            $stmt->execute();
            
			//$res =& $db -> query("select count(*) as count from xml_update_part_rest where gid = '" . $key . "'");
			
			//$row =& $res -> fetchRow(DB_FETCHMODE_ASSOC);
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
			if($row['count'] > 0){
			
				$sql[$key] = "UPDATE xml_update_part_rest SET ";
				foreach($value as $key_2 => $value_2){
					if($value_2 == 1){
						$sql[$key] .= $key_2 . " = '" . date("Y-m-d H:i:s") . "',";
					}
				}
				$sql[$key] = preg_replace("/,$/", " ", $sql[$key]);
				
				$sql[$key] .= "WHERE gid = '" . $key . "'";
			} else {
				
				$sql[$key] = "INSERT INTO xml_update_part_rest (gid,";
				
				foreach($value as $key_2 => $value_2){
					if($value_2 == 1){
						$sql[$key] .= $key_2 . ",";
					}
				}
				$sql[$key] = preg_replace("/,$/", " ", $sql[$key]);
				
				$sql[$key] .= ") VALUES('" . $key . "',";
				
				foreach($value as $key_2 => $value_2){
					if($value_2 == 1){
						$sql[$key] .= "'" . date("Y-m-d H:i:s") . "',";
					}
				}
				
				$sql[$key] = preg_replace("/,$/", " ", $sql[$key]);
				$sql[$key] .= ")";
				
			}
			
			//$res_s =& $db -> query("select count(*) as count from xml_update_search_rest where gid = '" . $key . "'");
			
			//$row_s =& $res_s -> fetchRow(DB_FETCHMODE_ASSOC);
			
            $stmt_s = $db->prepare("select count(*) as count from xml_update_search_rest where gid = '" . $key . "'");
            $stmt_s->execute();
			$row_s = $stmt_s->fetch(PDO::FETCH_ASSOC);
			
			if($row_s['count'] > 0){
			
				$sql_search[$key] = "UPDATE xml_update_search_rest SET rs_search = '" . date("Y-m-d H:i:s") . "', any = '" . date("Y-m-d H:i:s") . "'";
				$sql_search[$key] .= "WHERE gid = '" . $key . "'";
				
			} else {
				
				$sql_search[$key] = "INSERT INTO xml_update_search_rest (gid, any, rs_search) VALUES('" . $key . "','" . date("Y-m-d H:i:s") . "','" . date("Y-m-d H:i:s") . "')";
				
			}
			
			
		}
	}
	
	//print_r($sql);
	



//‚r‚p‚k•¶‚ðquery‚ÅŽg—p‚µƒGƒ‰[ˆ—‚ðŠš‚Ü‚·
	if(!empty($sql)){
		foreach($sql as $key => $value){
			
			//$res = $db -> query($value);

            $err = false;
            $db->beginTransaction();
            try{
                $stmt = $db->prepare($value);
                $stmt->execute();
            }catch (PDOException $e) {
                $this -> error_flag = true;
                fputs(STDERR,"DB QUERY ERROR(".__LINE__.") :" . $e->getMessage() . "\n");
                $err = true;
            }

			
			if($err){
				//ƒGƒ‰[ˆ—
				$db->rollBack();
				fputs(STDERR,"XML_CONTROL COMMIT ERROR ID : " . $key . "\n");
				//echo "Error    !! ID : " . $key . "\n";
			} else {
				
				//echo $sql_search[$key];
				
				//$res = $db -> query($sql_search[$key]);
                try{
                    $stmt = $db->prepare($sql_search[$key]);
                    $stmt->execute();
                }catch (PDOException $e) {
                    $err = true;
                    fputs(STDERR,"DB QUERY ERROR(".__LINE__.") :" . $e->getMessage() . "\n");
                }
				if($err){
					
					fputs(STDERR,"XML_CONTROL SEARCH COMMIT ERROR ID : " . $key . "\n");
				    $db->rollBack();
					
				} else {
					//ƒRƒ~ƒbƒg
					$db->commit();
					$commit_date .= "commit:" . $key . "\n";
					
				}
			}
		}
	}
	echo $commit_date;
}




?>
