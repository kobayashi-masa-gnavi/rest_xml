<?php

require_once( XML_PHP_BASE_DIR . "/config/constconfig.php");
require_once( XML_PHP_BASE_DIR . "/classes/DbConnection.class.php");

/**
 *	ＸＭＬツリークラス
 *	
 *	
 */
class XmlTree{
	
	var $database;				//DBコネクション
	
	var $name;					//XML名
	var $tag;					//XMLタグ
	var $attribute;				//XML属性群
	var $value;					//XMLの値
	var $getdb;					//DBポジション入れ替え時のDB名
	var $getdbkey;				//DBポジション入れ替え時のDB配列KEY
	var $refer;					//何のカラムのデータが在れば書くか
	var $multi;					//複数あるか無いか
	var $keyvalue;				//DBの値群
	var $repeat;				//複数回
	var $repeat_value;			//複数回の要素
	var $children_check;		//タグの中身の必須チェック
	
	var $tag_sp_replace;		//タグ自体の独自実装
	
	var $tag_logic_include;		//タグ独自実装のファイルインクルードフラグ
	var $value_logic_include;	//値の独自実装のファイルインクルードフラグ
	
	var $counter;				//このクラスのカウンタ
	
	var $children;				//子クラス
	
	
	/**
	 *	コンストラクタ
	 *	@param		&$DbConnection.class		DBコネクション
	 *	@param		$row[配列名][カラム]		ＳＱＬプロパティ
	 *	@param		$name						ＳＱＬ名
	 **/
	function XmlTree($row, $name){
		
		//$this -> database = &$database;
		
		$this -> children = array();
		
		if($name == 'root'){
			$this -> name = 'root';
		} else {
			$this -> name = $row[$name]['name'];
			$this -> tag = $row[$name]['tag'];
			$this -> attribute = $row[$name]['attribute'];
			$this -> value = $row[$name]['value'];
			$this -> getdb = $row[$name]['getdb'];
			$this -> getdbkey = $row[$name]['getdbkey'];
			$this -> refer = $row[$name]['refer'];
			$this -> multi = $row[$name]['multi'];
			$this -> keyvalue = $row[$name]['keyvalue'];
			$this -> repeat = $row[$name]['repeat'];
			$this -> repeat_value = $row[$name]['repeat_value'];
			$this -> children_check = $row[$name]['children_check'];
			$this -> tag_sp_replace = $row[$name]['tag_sp_replace'];
			$this -> counter = 0;
		}
		
		foreach($row as $key => $value){
			if($name == $row[$key]['parent']){
				$object = new XmlTree($row, $key);
				$this -> children[] = $object;
			}
		}
	}
	
	function getDBConnection(&$database){
		
		for($i = 0; $i < count($this -> children); $i++){
			
			$this -> counter = $this -> children[$i] -> getDBConnection($database);
			
		}
		
		$this -> database = &$database;
		
		return 0;
		
	}
	
	
	/**
	 *	再起処理の最初の入り口
	 *	@param		$source[key]		最初に使うカラム配列のデータ
	 *	@return		$xml				ＸＭＬのstring変数
	 */
	function getXml($source){
		
		$xml = '<?xml version="1.0" encoding="UTF-8" ?>' . "\n";
		$level = -1;
		
		for($i = 0; $i < count($this -> children); $i++){
			
			$xml .= $this -> children[$i] -> recursive($source, $level);
			
		}
		
		return $xml;
	}
	
	/**
	 * 再起処理でＸＭＬタグを返す
	 * @param		$source			データ
	 * @param		$level			階層数
	 * @return		ＸＭＬタグ
	 */
	function recursive($source,$level){
		
		$nextdata_flag = 0;
		$xml_tag = "";
		$main_freq = 0;
		$this -> counter = 0;
		
		$level++;
		$tab = "";
		$dbkey = "";
		
		//階層レベルにおいての空白の個数
		for($i = 0; $i < $level;$i++){
			$tab .= "    ";
		}
		
		//DBポジション変え、行えばnextdata_flagに１
		if(!empty($this -> getdb) && !empty($this -> getdbkey)){
			$getdbkey_freq = explode("~", $this -> getdbkey);
			for($i = 0; $i < count($getdbkey_freq); $i++){
				if($i != 0){
					$dbkey .= "~";
				}
				$dbkey .= $source[$getdbkey_freq[$i]];
			}
			$next_source = $this -> database[$this -> getdb][$dbkey];
			$nextdata_flag = 1;
		}
		
		//タグの回数決め
		if(!empty($this -> multi) && !empty($next_source) && $nextdata_flag == 1){
			$main_freq = count($next_source);
		} else {
			$main_freq = 1;
		}
		
		
		//メインループ
		for($freq = 0; $freq < $main_freq; $freq++){
			
			$tag_complate = true;
			
			if($nextdata_flag == 1){
				$use_source = $next_source[$freq];
			} else {
				$use_source = $source;
			}
			
			//子があれば子のrecursive関数を開始し、ＸＭＬを得る
			$xml = "";
			if(!empty($this -> children)){
				for($i = 0; $i < count($this -> children); $i++){
					$xml .= $this -> children[$i] -> recursive($use_source, $level);
				} 
			}
			
			//複数回連続しているデータ要素
			if(!empty($this -> repeat['value']) && !empty($this -> repeat['key']) && !empty($this -> repeat_value)){
				
				
				$repeat_comp_flag = false;
				$rc = true;
				
				//データベースソースは何を使うか
				if($nextdata_flag == 1 && (empty($this -> repeat['getdb']) || empty($this -> repeat['getdbkey']))){
					$repeat_source = $next_source;
				} else if(!empty($this -> repeat['getdb']) && !empty($this -> repeat['getdbkey'])){
					
					//データベースソースを取得する
					$getdbkey_freq = explode("~", $this -> repeat['getdbkey']);
					for($i = 0; $i < count($getdbkey_freq); $i++){
						if($i != 0){
							$dbkey .= "~";
						}
						$dbkey .= $use_source[$getdbkey_freq[$i]];
					}
					$repeat_source = $this -> database[$this -> repeat['getdb']][$dbkey];
				} else {
					$rc = false;
				}
				
				if($rc == true){
					for($i = 0; $i < count($repeat_source); $i++){
						$plus_flag = true;
						for($j = 0; $j < count($this -> repeat_value); $j++){
							if(!empty($this -> repeat_value[$j]['getdb']) && !empty($this -> repeat_value[$j]['getdbkey'])){
								//データベースソースを取得する
								$dbkey = "";
								$getdbkey_freq = explode("~", $this -> repeat_value[$j]['getdbkey']);
								for($k = 0; $k < count($getdbkey_freq); $k++){
									if($k != 0){
										$dbkey .= "~";
									}
									$dbkey .= $repeat_source[$i][$getdbkey_freq[$k]];
								}
								$repeat_data[$i][$j] = $this -> database[$this -> repeat_value[$j]['getdb']][$dbkey][0][$this -> repeat_value[$j]['sql']];
							} else {
								$repeat_data[$i][$j] = $repeat_source[$i][$this -> repeat_value[$j]['sql']];
							}
							//リピート要素に関してのＤＢ変更を作成する場合ここに作成する
							$repeat_data[$i][$j] = $this -> sp_replace_repeat($repeat_data[$i][$j], $j);
							//必須項目でデータが無ければ
							if(!($repeat_data[$i][$j] === 0)){
								if(!empty($this -> repeat_value[$j]['refer']) && $repeat_data[$i][$j] == ""){
									$plus_flag = false;
								}
							}
						}
						
						//必須チェックに通ったものノミ
						if($plus_flag == true){
							if(!isset($repeat_plus[0])){
								for($j = 0; $j < count($this -> repeat_value); $j++){
									$repeat_plus[0][$j] = $repeat_data[$i][$j];
								}
							} else {
								$count = count($repeat_plus);
								for($j = 0; $j < count($this -> repeat_value); $j++){
									$repeat_plus[$count][$j] = $repeat_data[$i][$j];
								}
							}
						}
					}
					
					//$all_stringへ全ての値を入れる
					$all_string = "";
					for($i = 0; $i < count($repeat_plus); $i++){
						$string = $this -> repeat['value'];
						for($j = 0; $j < count($repeat_plus[$i]); $j++){
							$string = str_replace($this -> repeat_value[$j]['key'], $repeat_plus[$i][$j], $string);
						}
						$all_string .= $string;
					}
					
					$repeat_comp_flag = true;
				}
			}
			
			//タグ内の要素
			if(!empty($this -> keyvalue)){
				for($i = 0; $i < count($this -> keyvalue); $i++){
					if(!empty($this -> keyvalue[$i]['getdb']) && !empty($this -> keyvalue[$i]['getdbkey'])){
						//データベースソースを取得する
						$dbkey = "";
						$getdbkey_freq = explode("~", $this -> keyvalue[$i]['getdbkey']);
						for($j = 0; $j < count($getdbkey_freq); $j++){
							if($j != 0){
								$dbkey .= "~";
							}
							$dbkey .= $use_source[$getdbkey_freq[$j]];
						}
						$keyvalue[$i] = $this -> database[$this -> keyvalue[$i]['getdb']][$dbkey][0][$this -> keyvalue[$i]['sql']];
					} else {
						$keyvalue[$i] = $use_source[$this -> keyvalue[$i]['sql']];
					}
					//DBポジション変更を作成する場合ここに追加
					$keyvalue[$i] = $this -> sp_replace($keyvalue[$i], $i);
					
				}
			}
			
			//タグの必須チェック
			if($repeat_comp_flag == true && $all_string == "" && !empty($this -> repeat['refer'])){
				$tag_complate = false;
			}
			if(!empty($keyvalue)){
				for($i = 0 ; $i < count($keyvalue); $i++){
					if(!($keyvalue[$i] === 0)){
						if($keyvalue[$i] == "" && !empty($this -> keyvalue[$i]['refer'])){
							$tag_complate = false;
						}
					}
				}
			}
			
			$tag = $this -> tag;
			$tag_attribute = $this -> attribute;
			$tag_value = $this -> value;
			
			//要素をリプレース
			if($repeat_comp_flag == true){
				$tag = str_replace($this -> repeat['key'], $all_string, $tag);
				$tag_attribute = str_replace($this -> repeat['key'], $all_string, $tag_attribute);
				$tag_value = str_replace($this -> repeat['key'], $all_string, $tag_value);
			}
			
			if(!empty($keyvalue)){
				for($i = 0 ; $i < count($this -> keyvalue); $i++){
					$tag = str_replace($this -> keyvalue[$i]['key'], $keyvalue[$i], $tag);
					$tag_attribute = str_replace($this -> keyvalue[$i]['key'], $keyvalue[$i], $tag_attribute);
					$tag_value = str_replace($this -> keyvalue[$i]['key'], $keyvalue[$i], $tag_value);
				}
			}
			
			//タグを書き込む
			if(!empty($this -> tag_sp_replace)){
				
				$xml_tag .= $this -> tag_sp_logic($use_source, $this -> tag_sp_replace, $tab);
				
			}else if(empty($this -> tag_sp_replace) && $tag_complate == true){
				if(empty($this -> children)){
					$xml_tag .= $tab . "<" . $tag . ((!empty($tag_attribute)) ? " " : "") . $tag_attribute . ((($tag_value == "") && !($tag_value === 0)) ? "/>" : ">" . $tag_value . "</" . $tag . ">") . "\n";
					
				}else if(!empty($xml)){
					$xml_tag .= $tab . "<" . $tag . ((!empty($tag_attribute)) ? " " : "") . $tag_attribute . ">\n";
					$xml_tag .= $xml;
					$xml_tag .= $tab . "</" . $tag . ">\n";
				}
				
			}
			
		}
		
		//タグが必須の場合の処理
		if($xml_tag == "" && !empty($this -> refer)){
			if(empty($this -> children)){
				$xml_tag .= $tab . "<" . $this -> tag . "/>" . "\n";
				
			}else{
				$xml = "";
				$xml_tag .= $this -> refer_tag_output($xml, ($level - 1));
				//$xml_tag .= $tab . "<" . $this -> tag . ">\n";
				//$xml_tag .= $xml;
				//$xml_tag .= $tab . "</" . $tag . ">\n";
			}
			
		}
		
		//タグの子のチェック（子が無ければ書き込んだＸＭＬを消す）
		if(!empty($this -> children_check) && $xml == ""){
			$xml_tag = "";
		}
		
		
		return $xml_tag;
		
	}
	
	/**
	 * 必須タグのみ出力させる
	 * @param		$value		XML
	 * @return		XML
	 */
	function refer_tag_output($xml, $level){
		
		$level++;
		
		for($i = 0; $i < $level;$i++){
			$tab .= "    ";
		}
		
		if(empty($this -> children)){
			$xml .= $tab . "<" . $this -> tag . "/>" . "\n";
		} else {
			$xml .= $tab . "<" . $this -> tag . ">\n";
			for($i = 0; $i < count($this -> children); $i++){
				if(!empty($this -> children[$i] -> refer)){
					$xml = $this -> children[$i] -> refer_tag_output($xml, $level);
				}
			}
			$xml .= $tab . "</" . $this -> tag . ">\n";
		}
		return $xml;
		
	}
	
	
	
	/**
	 * 特殊置換処理 通常の値
	 * @param		$value		置換する値
	 * @param		$i			どのkeyvalueか
	 * @return		変換された値
	 */
	function sp_replace($value, $i){
		
		if(preg_match("/[<>\"]/", $value) || preg_match("/&/", $value)){
			$value = html_entity_decode($value);
			$value = htmlspecialchars($value);
		}
		
		//正規表現チェック
		if(!empty($this -> keyvalue[$i]['preg_match'])){
			if(!preg_match($this -> keyvalue[$i]['preg_match'], $value)){
				$value = "";
			}
		}
		if(!empty($this -> keyvalue[$i]['order_value'])){
			if($value != ""){
				$value -= 1;
			}
		}
		if(!empty($this -> keyvalue[$i]['now_date'])){
			$value = date("Y-m-d H:i:s", time());
		}
		
		//独自実装
		//ロジック名でインクルードするので./logic/valueのディレクトリに置くロジックは
		//$this -> keyvalue[$i]['sp_logic']と同じでなければならない
		if(!empty($this -> keyvalue[$i]['sp_logic'])){
			
			include(LOGIC_VALUE . "/" . $this -> keyvalue[$i]['sp_logic']);

//フォルダの中にあるロジックを全てインクルードする
//（遅い）
//			$handle = opendir(LOGIC_VALUE);
//			while(($entry = readdir($handle))){
//				
//				if(is_file(LOGIC_VALUE . "/" . $entry)){
//					include(LOGIC_VALUE . "/" . $entry);
//				}
//				
//				
//			}
//			closedir($handle);
			
		}
		
		if(mb_ereg('[\x00]', $value) || preg_match('/[\x01-\x09]/', $value) || preg_match('/[\x0b-\x1f]/', $value) || preg_match('/[\x7f]/', $value)){
			$value = preg_replace('/[\x01-\x09]/', chr(0x20), $value);
			$value = preg_replace('/[\x0b-\x1f]/', chr(0x20), $value);
			$value = preg_replace('/[\x7f]/', chr(0x20), $value);
			$value = mb_ereg_replace('[\x00]', chr(0x20), $value);
		}
		
		return $value;
		
	}
	
	/**
	 * 特殊置換処理 複数回の値
	 * @param		$value		置換する値
	 * @param		$i			どのkeyvalueか
	 * @return		変換された値
	 */
	function sp_replace_repeat($value, $i){
		
		if(preg_match("/[<>]/", $value) || preg_match("/&/", $value)){
			$value = html_entity_decode($value);
			$value = htmlspecialchars($value);
		}
		
		//正規表現のチェック
		if(!empty($this -> repeat_value[$i]['preg_match'])){
			if(!preg_match($this -> repeat_value[$i]['preg_match'], $value)){
				$value = "";
			}
		}
		
		if($this -> repeat_value[$i]['sp_logic'] == 'EUC_ENCODE'){
			$value = mb_convert_encoding($value , 'UTF-8', 'EUC-JP');
		}
		
		return $value;
	}
	
	
	/**
	 * タグそのものの独自実装
	 * @param		$source		現在のタグポジションのデータ
	 * @param		$logic_name	ロジック名（./logic/tagのディレクトリに入っているファイル名)
	 * @param		$tag		現在のタグクラスのタブスペース
	 * @return		ＸＭＬタグ
	 */
	function tag_sp_logic($source, $logic_name, $tab){
		
		$value = "";
		
		if(!empty($logic_name)){
			
			include(LOGIC_TAG . "/" . $logic_name);
			
//フォルダの中にあるロジックを全てインクルードする
//（遅い）
//			$handle = opendir(LOGIC_TAG);
//			while(($entry = readdir($handle))){
//				
//				if(is_file(LOGIC_TAG . "/" . $entry)){
//					include(LOGIC_TAG . "/" . $entry);
//				}
//				
//			}
//			closedir($handle);
		}
		
		if(mb_ereg('[\x00]', $value) || preg_match('/[\x01-\x09]/', $value) || preg_match('/[\x0b-\x1f]/', $value) || preg_match('/[\x7f]/', $value)){
			$value = preg_replace('/[\x00-\x09]/', chr(0x20), $value);
			$value = preg_replace('/[\x0b-\x1f]/', chr(0x20), $value);
			$value = preg_replace('/[\x7f]/', chr(0x20), $value);
			$value = mb_ereg_replace('[\x00]', chr(0x20), $value);
		}
		
		return $value;
		
		
	}
	
	/**
	 * ＸＭＬの値の無力化と変換
	 * @param		$str			ＸＭＬの値
	 * @return		変換された値
	 */
	function e($str) {
		if(preg_match("/[<>]/", $str) || preg_match("/&/", $str)){
			$str = html_entity_decode($str);
			$str = htmlspecialchars($str);
		}
		$str = mb_ereg_replace("\n", chr(0x20), $str);
		$str = mb_ereg_replace("　", chr(0x20), $str);
	//	$str = mb_ereg_replace("&", "&amp;", $str);
	//  $str = mb_ereg_replace(chr(0x0c), '<br>', $str);
		$str = mb_ereg_replace(chr(0x0c), chr(0x0a), $str);
		$str = mb_ereg_replace("[\x00-\x09]", chr(0x20), $str);
		$str = mb_ereg_replace("[\x0b-\x1f]", chr(0x20), $str);
		$str = mb_ereg_replace(chr(0x7f), chr(0x20), $str);
	//	$str = mb_ereg_replace("<", "&lt;", $str);
	//	$str = mb_ereg_replace(">", "&gt;", $str);
		return $str;
	}
	
	/**
	 * restaurant.shop_tmpを利用するかを判定する
	 * (独自実装毎に処理が書かれていたので統一化するために作成)
	 *
	 * @param $shop_word 店舗が持つWID群
	 * @return true shop_tmpからデータを引くとみなす
	 */
	function is_shop_tmp_use($shop_word){
	
		$SVF131   = 0;  //プレミアムレストラン 
		$SVF036   = 0;  //こちら秘書室!
		$SVF03603 = 0;  //こちら秘書室掲載フラグ
		$CLT005   = 0;  //掲載ストップ
		$CLT006   = 0;  //掲載中
		$CLT007   = 0;  //掲載終了(退会)
		$CLT017   = 0;  //レストラン会員
		$CLT019   = 0;  //掲載ストップ（未収）

		
		if(!empty($shop_word)){
			$count = count($shop_word);
			for($i = 0; $i < $count; $i++){
				
				if($shop_word[$i]['WID'] == 'SVF131' && $shop_word[$i]['STATE'] == 'A'){
					$SVF131 = 1;
				}
				if($shop_word[$i]['WID'] == 'SVF172' && $shop_word[$i]['STATE'] == 'A'){
					$SVF172 = 1;
				}

				if($shop_word[$i]['WID'] == 'SVF036' && $shop_word[$i]['STATE'] == 'A'){
					$SVF036 = 1;
				}
				if($shop_word[$i]['WID'] == 'SVF03603' && $shop_word[$i]['STATE'] == 'A'){
					$SVF03603 = 1;
				}

				if($shop_word[$i]['WID'] == 'CLT005' && $shop_word[$i]['STATE'] == 'A'){
					$CLT005 = 1;
				}
				if($shop_word[$i]['WID'] == 'CLT006' && $shop_word[$i]['STATE'] == 'A'){
					$CLT006 = 1;
				}
				if($shop_word[$i]['WID'] == 'CLT007' && $shop_word[$i]['STATE'] == 'A'){
					$CLT007 = 1;
				}

				if($shop_word[$i]['WID'] == 'CLT017' && $shop_word[$i]['STATE'] == 'A'){
					$CLT017 = 1;
				}	

				if($shop_word[$i]['WID'] == 'CLT019' && $shop_word[$i]['STATE'] == 'A'){
					$CLT019 = 1;
				}	

			}
		}
		//レストラン会員でない (Make_rs_searchにあわせておく）
		if( !$CLT017 || ($CLT007 || $CLT005 || $CLT019 ) ){
			$NON_RESTAURANT = 1;
		}else{
			$NON_RESTAURANT = 0;
		}
		
		
		//レストラン契約が無い秘書室・プレミアムはshop_tmpからデータを引く
		if(($SVF131 == 1 || $SVF172 == 1 || $SVF036 == 1 || $SVF03603 == 1) && $NON_RESTAURANT){
			return true;
		} 
		
	}
}


?>
