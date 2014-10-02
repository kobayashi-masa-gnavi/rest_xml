<?php

/**
 * DBアクセスCLASS
 *
 *
 */

require_once("DB.php");


class DbConnection{

	var $db;
	var $error_flag;
	var $error_msg;
	var $connect_error;
	
	/**
	 *	コンストラクタ
	 *	主にＤＢへのコネクションを張る
	 *	@param		$dsn		DSN(ＤＢデータソース)
	 */
	function DbConnection(){
		
		$this->connect_error = false;
		
		$error_flag = false;
		
		require_once( XML_PHP_BASE_DIR . "/config/dbconfig.php");
		
		foreach($DSN as $key => $value){
			
			$this -> db[$key] = DB::connect($value['DSN']);
			
			if(PEAR::isError($this->db[$key])){
				$this -> error_flag = true;
				fputs(STDERR,"DB CONNECTION ERROR : DB[" . $value['DSN'] . "] " . $this -> db[$key] -> getMessage() . "\n");
				if($value['exterr'] == 1){
				    $this->connect_error = true;
				}
			} else if(!empty($value['first_sql'])){
				$this -> db[$key] -> query($value['first_sql']);
			}
		}
	}
	
	/**
	 *	基本的なクエリ送信
	 *	@param		$sql		SQL文
	 *	@return		通常：カラムを連想配列にした結果 エラー：false
	 */
	function getFetchAssoc($sql, $dbname){
		
		$res_array = array();
		
		if(!PEAR::isError($this->db[$dbname])){
			
			$res =& $this -> db[$dbname] -> query($sql);
			
			if(PEAR::isError($res)){
				$this -> error_flag = true;
				//fputs(STDERR,"DB QUERY ERROR :" . $res -> getMessage() . "\n");
			}
			
			if($this -> error_flag == false){
				while($row =& $res -> fetchRow(DB_FETCHMODE_ASSOC)){
					$res_array[] = $row;
				}
				$this -> db[$dbname] -> freeResult($res);
				return $res_array;
			} else {
				return false;
			}
		}
	}
	
	
	/**
	 *	クエリの送信（前回のＤＢＫＥＹで格納したＫＥＹを継続した結果の配列を返す）
	 *	@param		$sql		SQL文
	 *	@param		$freqkey	格納分散ＫＥＹ（ここの場合はＧＥＴＫＥＹに対応するカラム名）
	 *	@param		$getkey		取得要素ＫＥＹ
	 *	@param		$res		前回の親の結果
	 *	@return		$data		前回のＤＢＫＥＹで格納した結果の配列 失敗：false
	 */
	function getFetchNoKeyAssoc($sql, $freqkey, $getkey, $res, $dbname){
		
		$res_array = array();
		$this -> error_flag = false;
		//$getres = array();
		
		//ＳＱＬの実行
		if(!PEAR::isError($this->db[$dbname])){
			
			for($i = 0; $i < $sql['cnt']; $i++){
				if($sql['cnt'] == 1){
					$getres =& $this -> db[$dbname] -> execute($sql['sql']['last'], $sql['data'][$i]);
				} else if($i != ($sql['cnt'] - 1)){
					$getres =& $this -> db[$dbname] -> execute($sql['sql']['reg'], $sql['data'][$i]);
				} else if($i == ($sql['cnt'] - 1)){
					$getres =& $this -> db[$dbname] -> execute($sql['sql']['last'], $sql['data'][$i]);
				}
				if(PEAR::isError($getres)){
					$this -> error_flag = true;
					if(!is_null($sql['data'][$i])){
						fputs(STDERR,"DB QUERY ERROR :" . $res -> getMessage() . "\n");
						return false;
					}
				}
				
				//DBの結果をFREQKEYを連想配列のＫＥＹにして格納
				if($this -> error_flag == false){
					while($row =& $getres -> fetchRow(DB_FETCHMODE_ASSOC)){
						
						$keyword = "";
						for($j = 0 ; $j < count($freqkey); $j++){
							$keyword .= $row[$freqkey[$j]];
							if($j != count($freqkey) - 1){
								$keyword .= "~";
							}
						}
						
						if(!isset($res_array[$keyword][0])){
							$res_array[$keyword][0] = $row;
						}else{
							$res_array[$keyword][count($res_array[$keyword])] = $row;
						}
					}
				}
			}
			
			
			if(!empty($sql['sql']['reg'])){
				$this -> db[$dbname] -> freePrepared($sql['sql']['reg']);
			}
			if(!empty($sql['sql']['last'])){
				$this -> db[$dbname] -> freePrepared($sql['sql']['last']);
			}
			
			if($this -> error_flag == false){
				
				//GETKEYの値をユニークにして取得
				foreach($res as $reskey => $resvalue){
					
					$uniquekey = array();
					
					for($i = 0; $i < count($resvalue); $i++){
						$keyword = "";
						
						for($j = 0; $j < count($getkey); $j++){
							$keyword .= $resvalue[$i][$getkey[$j]];
							if($j != count($getkey) - 1){
								$keyword .= "~";
							}
						}
						
						$uniquekey[$keyword] += 1;
					}
					foreach($uniquekey as $unique => $value){
						
						if(!isset($res_getkey_value[$reskey][0])){
							$res_getkey_value[$reskey][0] = $unique;
						}else{
							$res_getkey_value[$reskey][count($res_getkey_value[$reskey])] = $unique;
						}
					}
				}
				//前回の結果のＫＥＹと今回の結果の値の結び付け
				
				if(!is_array($res_getkey_value)){
					$res_getkey_value = array();
				}
				
				foreach($res_getkey_value as $keyvalue => $resvalue){
					for($i = 0; $i < count($resvalue); $i++){
						$iddata = $res_array[$resvalue[$i]];
						if(!empty($iddata)){
							for($j = 0; $j < count($iddata); $j++){
								if(!isset($data[$keyvalue][0])){
									$data[$keyvalue][0] = $iddata[$j];
									$data[$keyvalue][0]['PARENT_VALUE_KEY'] = $keyvalue;
								} else {
									$count = count($data[$keyvalue]);
									$data[$keyvalue][$count] = $iddata[$j];
									$data[$keyvalue][$count]['PARENT_VALUE_KEY'] = $keyvalue;
								}
							}
						}
					}
				}
				
				for($rescnt = 0; $rescnt < count($getres); $rescnt++){
					$this -> db[$dbname] -> freeResult($getres[$rescnt]);
				}
				
				return $data;
				
			} else {
				
				return true;
				
			}
			
		} else {
		
			return false;
		
		}
	}
	
	
	/**
	 *	クエリ送信(ＤＢのＫＥＹを連想配列にした配列を返す)
	 *	@param		$sql		SQL文
	 *	@param		$key		格納分散KEY
	 *	@return		通常：カラムを連想配列にした結果 エラー：false
	 */
	function getFetchKeyAssoc($sql, $key, $dbname){
		
		$res_array = array();
		$this -> error_flag = false;
		$res = array();
		
		if(!PEAR::isError($this->db[$dbname])){
			
			for($i = 0; $i < $sql['cnt']; $i++){
				if($sql['cnt'] == 1){
					$res =& $this -> db[$dbname] -> execute($sql['sql']['last'], $sql['data'][$i]);
				} else if($i != ($sql['cnt'] - 1)){
					$res =& $this -> db[$dbname] -> execute($sql['sql']['reg'], $sql['data'][$i]);
				} else if($i == ($sql['cnt'] - 1)){
					$res =& $this -> db[$dbname] -> execute($sql['sql']['last'], $sql['data'][$i]);
				}
				if(PEAR::isError($res)){
					$this -> error_flag = true;
					if(!is_null($sql['data'][$i])){
						fputs(STDERR,"DB QUERY ERROR : " . $res->getMessage() . "\n");
						return false;
					}
				}
				
				if($this -> error_flag == false){
					while($row =& $res -> fetchRow(DB_FETCHMODE_ASSOC)){
						
						$keyword = "";
						
						for($j = 0; $j < count($key); $j++){
							$keyword .= $row[$key[$j]];
							if($j != count($key) - 1){
								$keyword .= "~";
							}
						}
						if(!isset($res_array[$keyword][0])){
							$res_array[$keyword][0] = $row;
						}else{
							$res_array[$keyword][count($res_array[$keyword])] = $row;
						}
					}
				} else {
					if(!empty($sql['sql']['reg'])){
						$this -> db[$dbname] -> freePrepared($sql['sql']['reg']);
					}
					if(!empty($sql['sql']['last'])){
						$this -> db[$dbname] -> freePrepared($sql['sql']['last']);
					}
					return true;
				}
			}
			
			if(!empty($sql['sql']['reg'])){
				$this -> db[$dbname] -> freePrepared($sql['sql']['reg']);
			}
			if(!empty($sql['sql']['last'])){
				$this -> db[$dbname] -> freePrepared($sql['sql']['last']);
			}
			
			return $res_array;
			
		} else {
			return $res_array;
		}
	}
	
	/**
	 *	SQLの@KEYを要素と入れ替える
	 *	@param		$sql		SQL文
	 *	@param		$key[$i]	入れ替える要素
	 *	@return		SQL文
	 */
	function keyPushSql($sql, $key){
		
		for($i = 0; $i < count($key); $i++){
			
			$sql = str_replace("@KEY" . $i, $key[$i], $sql);
			
		}
		
		return $sql;
	}
	
	/**
	 *	SQLの@WHEREを要素をwhere句の入った配列と$keyの要素で変換する
	 *	(出来上がったwhere句をorでつないでいきながら作る)
	 *	@param		$sql			SQL文
	 *	@param		$key[$i][$j]	要素群
	 *	@param		$where[$i]		Where句群
	 *	@return		SQL文
	 */
	function keyPushSqlOr($sql, $key, $where, $dbname){
		
		$where_sql = "";
		$uniqe_check = array();
		$data_set = array();
		$wherein = '';
		
		if(!PEAR::isError($this->db[$dbname])){
			
			for($i = 0; $i < count($key); $i++){
				
				for($j = 0; $j < count($key[$i]); $j++){
					
					if(!empty($key[$i][$j])){
						if(empty($uniqe_check[$where[$j]][$key[$i][$j]])){
							//$where_array[] = str_replace("@KEY", '?', $where[$j]);
							$where_array[] = '?';
							$data_set[] = $key[$i][$j];
							$uniqe_check[$where[$j]][$key[$i][$j]] = 1;
						}
						
						$wherein = $where[$j];
					}
					
				}
			}
			
			$data_set_freq = array();
			
			if(!empty($where_array)){
				
				$where_num_freq = count($where) * FREQ_SQL_OR;
				
				$where_sql = array();
				
				for($freq = 0; $freq < count($where_array) / $where_num_freq; $freq++){
					
					$freq_cnt = 0;
					
					for($freq_s = $freq * $where_num_freq ; $freq_s < ($freq * $where_num_freq) + $where_num_freq; $freq_s++){
						
						if(!empty($where_array[$freq_s])){
							$where_sql[$freq] .= $where_array[$freq_s];
							$data_set_freq[$freq][$freq_cnt] = $data_set[$freq_s];
							
							$where_sql[$freq] .= ",";
							
							
							if($freq_s == ((($freq * $where_num_freq) + $where_num_freq) - 1)){
								$where_sql[$freq] = preg_replace("/,([\s]*)$/", '' , $where_sql[$freq]);
							} else if((count($where_array) - 1) == $freq_s){
								$where_sql[$freq] = preg_replace("/,([\s]*)$/", '' , $where_sql[$freq]);
							}
							
						}
						$freq_cnt++;
					}
					
				}
				
			} else {
				$sql = "";
			}
			
			for($i = 0; $i < count($where_sql); $i++){
				if(count($where_sql) == 1){
					$where_sql[$i] = str_replace("@KEY", $where_sql[$i], $wherein);
					$stmt['last'] = $this -> db[$dbname] -> prepare(str_replace("@WHERE", $where_sql[$i] , $sql));
				} else if(($i != count($where_sql) - 1) && empty($stmt['reg'])){
					$where_sql[$i] = str_replace("@KEY", $where_sql[$i], $wherein);
					$stmt['reg'] = $this -> db[$dbname] -> prepare(str_replace("@WHERE", $where_sql[$i] , $sql));
				} else if($i == count($where_sql) - 1){
					$where_sql[$i] = str_replace("@KEY", $where_sql[$i], $wherein);
					$stmt['last'] = $this -> db[$dbname] -> prepare(str_replace("@WHERE", $where_sql[$i] , $sql));
				}
			}
			
			$sql_set['cnt'] = count($where_sql);
			$sql_set['sql'] = $stmt;
			$sql_set['data'] = $data_set_freq;
			
			return $sql_set;
		} else {
			return false;
		}
	}
	
	function disconnect(){
		
		foreach($this -> db as $key => $value){
			if(!PEAR::isError($this->db[$key])){
				$this -> db[$key] -> disconnect();
			}
		}
	}
	
	function getErrorFlag(){
		return $this->connect_error;
	}

}


?>