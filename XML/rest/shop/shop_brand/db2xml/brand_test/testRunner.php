<?php
require_once 'DB.php';
require_once("XML/Unserializer.php");
require_once("XML/Serializer.php");
define('RS_SEARCH_BASE','/home/www/XML/search/');
define('REST_BASE','/home/www/XML/parts/rest/');
define('MAKE_RS_SEARCH','php /home/www/batch/bin/XML/rest/shop/shop_brand/db2xml/Make_rs_search_xml_brand.php ');
//define('MAKE_RS_SEARCH','php /home/www/batch/bin/XML/rest/shop/Make_rs_search_xml_testora2.php ');

error_reporting(E_ALL & ~E_NOTICE);

//テストを行う関数名,テスト結果などが入る
$test = array();

//カレントディレクトリの*.phpをrequireする
$dir = (dir('.'));
while(($ent = $dir->read()) !== FALSE  ){
    if(is_file($ent) && preg_match('/.*\.php/',$ent) && substr($ent,0,1)!='.'){    
        require_once($ent);
    }
}

//コマンドラインからテスト用の関数名が渡された場合、その１件を実行
if(!empty($argv[1])){
    if(substr($argv[1],0,4) == 'test'){ 
        $code = $argv[1]."();";
        eval($code);
        exit;
    }
}

//コマンドラインの引数がNGの場合は前回結果がNGの関数名を取得する
if(strtoupper($argv[1]) == 'NG'){
    $fp=fopen('NG_list','r');
    $i=0;
    while($line=fgets($fp)){
       $fnc['user'][$i++] = $line;
    }
    fclose($fp);
}

//定義されている関数を取得する
else{
    $fnc=get_defined_functions();
}

//テスト対象の関数名と実行コードを格納する
$num=0;
for($i=0;$i<count($fnc['user']);$i++){
    if(substr($fnc['user'][$i],0,4) == 'test'){ 
        $test[$num]['name']=$fnc['user'][$i];
        $test[$num]['code']=$fnc['user'][$i]."();";
        $num++;
    }
}
//テストプログラムのコメントを取得する
if($argv[1]=='c'){
    $ret = file('testCase.php');
    $cNum=0;
    for($num=0;$num<sizeof($test);$num++){ 
        for($i=0;$i<sizeof($ret);$i++){
          if(strstr($ret[$i],'/**')){
              $com=array();
              $i++;
              $cLine=0;
              while(!strstr($ret[$i],'*/')){
                  if($cLine>100){
                      exit;
                  }
                  if(strstr($ret[$i],'@') || strstr($ret[$i],'function test')){
                      $cLine++;
                      $i++;
                      continue;
                  }
                  $com[]=trim($ret[$i],' *');
                  $cLine++;
                  $i++;
              }
              if(strstr(strtolower($ret[$i+1]),trim($test[$num]['code'],';')) ){
                  $test[$num]['comment']=$com;
                  $cNum++;
              }
          }
        }
    }
    if(sizeof($test)!=$cNum){
        echo "comment mismuch\n";
    }else{
        $comment=true;
    }

}
printf("\n=======  TEST START  (%s tests)  =======",$num);
//テスト実行
for($i=0;$i<$num;$i++){
    $test['now']=$i;
    echo "\n\n\n".$test[$i]['code'] . ($i+1) . "/" . $num    ."\n";
    //コメントを取得していれば表示
    if($comment==true){
        for($j=0;$j<sizeof($test[$i]['comment']);$j++){
            echo "  ".$test[$i]['comment'][$j];
        }
    }
    eval($test[$i]['code']);
    
}

//テストがNGとなった関数はファイルに書き込む
$okCount=0;
$ngCount=0;
$fp = fopen('NG_list','w');
for($i=0;$i<count($test);$i++){
    if($test[$i]["result"]=='OK'){
        $okCount+=1;
    }
    else if($test[$i]["result"]=='NG'){
        $ngCount+=1;
        fwrite($fp,$test[$i]["name"]."\n");
    }
}
fclose($fp);
printf("\n=======  TEST END  (OK:%s NG:%s)  =======\n",$okCount,$ngCount);

exit;


/**
 * ２つの引数を比較し同じならテストOK
 * 異なればNGとする
 *
 * $expected 期待する値
 * $value    Xmlから取得した値
 */
function compare($expected,$value)
{
global $test;
    if(!isset($test[$test['now']]['result']) ){
        $test[$test['now']]['result']='';
    }

    echo "   [expected]:".$expected."  [value]:". $value . "    ";
    if($expected === $value){
        echo "OK\n";
        if($test[$test['now']]['result'] != 'NG' )  {
            $test[$test['now']]['result']='OK';
        }
    }
    else{
        echo "NG\n";
        $test[$test['now']]['result']='NG';
    }
}


/**
 * sqlとmake_rs_searchを実行する
 *
 * $sql    sql文
 * $param  make_rs_searchを実行する際のパラメータ(例:i900507,1,1,1,1)
 */
function update($param,$sql,$premium=null)
{

    $ora = dbconnect($premium);

    $ora->autoCommit(false);
    if(isset($sql)){
        $res = $ora->query($sql);
        if(PEAR::isError($res)){
            echo $res->getMessage();
            $ora->rollback();
        }
        else{
            $ora->commit();
        }
    }
    if(isset($param)){
    $code = MAKE_RS_SEARCH . $param;
    system($code);
    }
}

function dbconnect($premium=null)
{
    if(isset($premium)){
        $ora = DB::connect('oci8://premium_batch:' . rawurlencode('MLTqGE0I') . '@gnavi');
    }else{
        $ora = DB::connect('oci8://crossnet09:' . rawurlencode('Y.S%cCsZ') . '@gnavi');
    }
    if(PEAR::isError($ora)){
        echo $ora->getMessage();
        exit;
    }
    return $ora;
}


/**
 * xmlファイルより指定された要素の値を取得する
 *
 * $gid   店舗番号
 * $path  xmlのディレクトリ名
 * $value 取得するタグ（省略すると全て）
 */
function getXml($gid,$path,$value=null)
{
    //xmlのファイルパスを編集
    $md5 = substr(md5($gid),0,2);

    if($path == 'rest' || $path == 'rest_dd' || $path == 'rest_menu' ||
       $path == 'rest_review' || $path == 'rest_word' || $path == 'rest_premium' || $path == 'rest_fair'){

       $path = REST_BASE . $path . "/" . $md5 . "/" . $gid . ".xml";
    }
    else if($path == 'rs_search'){
       $path = RS_SEARCH_BASE . $path . "/" . $md5 . "/" . $gid . ".xml";
    }
    else{
        return false;
    }
    
    //xmlを一括取得
    $xml = file_get_contents($path);

    //属性値を取得できるようにオプションを設定
    $options = array(  XML_UNSERIALIZER_OPTION_ATTRIBUTES_PARSE => 'parseAttributes',);
    $options = array(  'parseAttributes'=>true);

    //xmlを連想配列として取得
    $unserializer = new XML_Unserializer($options);
    $unserializer->unserialize($xml);
    $result = $unserializer->getUnserializedData();

    $code='return $result';
    
    //valueの指定があれば指定された階層までを返却する
    if($value){
        for($i=0;$i<count($value);$i++){
            $code .= "['".$value[$i]."']";
        }
    }
    $code.=';';

    return eval($code);
}





