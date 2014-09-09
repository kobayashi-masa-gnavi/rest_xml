<?php

include_once("DB.php");
$db = DB::connect('oci8://crossnet09:' . rawurlencode('Y.S%cCsZ') . '@gnavi');

//$query = "select * from common.shop_word where rownum <= 3";
$query = "select * from common.word where wid like 'CARD%' and rownum <= 10";
$query = "select wid,name from common.word_names where wid like 'CARD%' and LANG ='JP'";
$query = "select * from restaurant.shop where rownum < 2";
$res = $db -> query($query);
while($row =& $res -> fetchRow(DB_FETCHMODE_ASSOC)){
	print_r($row);
}

$db -> disconnect();

?>
