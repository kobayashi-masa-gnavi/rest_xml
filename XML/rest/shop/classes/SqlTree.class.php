<?php

/**
 *	ＳＱＬツリークラス
 *	
 *	
 */
class SqlTree{
	
	var $db;			//DBコネクション
	
	var $name;			//配列名
	var $fileName;		//SQLファイル名
	var $freqKey;		//格納分散KEY
	var $getKey;		//取得要素KEY
	var $where;			//親配列名
	var $repeat;		//格納分散KEY継続
	var $children;		//子クラス
	
	var $sql;			//ＳＱＬ文
	
	var $res;			//レスポンス
	
	var $sql_set;
	
	
	/**
	 *	コンストラクタ
	 *	@param		&$DbConnection.class		DBコネクション
	 *	@param		$row[配列名][カラム]		ＳＱＬプロパティ
	 *	@param		$name						ＳＱＬ名
	 **/
	function SqlTree(&$connect, $row, $name){
		
		$this -> db = &$connect;
		$this -> children = array();
		
		if($name == 'root'){
			$this -> name = 'root';
		} else {
			
 			$this -> name = trim($row[$name][0]);
			$this -> fileName = $row[$name][1];
			$this -> freqKey = $row[$name][2];
			$this -> getKey = $row[$name][3];
			$this -> where = $row[$name][5];
			$this -> repeat = $row[$name][6];
			$this -> marge = $row[$name][7];
			$this -> usedb = $row[$name][8];
			
			$fp = fopen( SQL_DIR . "/" . $this -> fileName , "r");
			while(($line = fgets($fp))){
				$this -> sql .= $line;
			}
			fclose($fp);
			
		}
		
		foreach($row as $key => $value){
			if($name == $row[$key][4]){
				$object = new SqlTree($connect, $row, $key);
				$this -> children[] = $object;
			}
		}
	}
	
	/**
	 *	すべてのＳＱＬ実行
	 *	@param		$res[ID名][数]		ＳＱＬが参照するデータ
	 */
	function exeAllQuery($res){
		
		$error = true;
		
		if($this -> name == 'root'){
			$this -> res = $res;
			if(!empty($this -> children)){
				for($i = 0; $i < count($this -> children) ; $i++){
					$error = $this -> children[$i] -> exeAllQuery($res);
					if($error === false){
						return false;
					}
				}
			}
		} else {
			
			$key = array();
			
			$getKey = explode("~", $this -> getKey);
			$freqKey = explode("~", $this -> freqKey);
			$where = explode("~", $this -> where);
			
			$k = 0;
			if(!is_array($res)){
				$res = array();
			
			}
			
			foreach($res as $reskey => $resvalue){
				for($i = 0; $i < count($resvalue); $i++){
					for($j = 0; $j < count($getKey); $j++){
						$key[$k][$j] = $resvalue[$i][$getKey[$j]];
					}
					$k++;
				}
			}
			
			$this -> sql_set = $this -> db -> keyPushSqlOr($this -> sql, $key, $where, $this -> usedb);
			
			//echo $this -> sql . "\n";
			
			if(!empty($this -> repeat)){
				$error = $this -> res = $this -> db -> getFetchNoKeyAssoc($this -> sql_set, $freqKey, $getKey, $res, $this -> usedb);
			} else {
				$error = $this -> res = $this -> db -> getFetchKeyAssoc($this -> sql_set, $freqKey, $this -> usedb);
			}
			if($error === false){
				return false;
			}
			
			if(!empty($this -> children)){
				for($i = 0; $i < count($this -> children); $i++){
					
					$error = $this -> children[$i] -> exeAllQuery($this -> res);
					
					if($error === false){
						return false;
					}
					
				}
			}
		}
		return true;
	}
	
	function getRes(){
		
		$res = array();
		
		for($i = 0; $i < count($this -> children); $i++){
			$this -> children[$i] -> getResRecursive($res);
		}
		
		return $res;
		
	}
	
	function getResRecursive(&$res){
		$res[$this -> name] = $this -> res;
		
		if(!is_array($this -> res)){
			$this -> res = array();
		}
		
		if(!empty($this -> marge)){
			foreach($this -> res as $key => $value){
				for($i = 0; $i < count($value); $i++){
					if(!isset($res[$this -> marge][$key][0])){
						$res[$this -> marge][$key][0] = $value[$i];
					} else {
						$res[$this -> marge][$key][count($res[$this -> marge][$key])] = $value[$i];
					}
				}
			}
		}
		
		
		for($i = 0; $i < count($this -> children); $i++){
			$this -> children[$i] -> getResRecursive($res);
		}
	}
	
	
}


?>