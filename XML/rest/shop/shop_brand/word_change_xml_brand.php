<?php
//////////////////////////////////////////////////////////
//
//    title    :word_change_xml_brand.php
//    
//    機能    :XMLファイルの更新対象店舗のピックアップ
//
//
//---------------------------------------------------------
//    Note
//    08-02-12 : imayou New Release
//
///////////////////////////////////////////////////////////

// ---------------------------------------------------------
// SET ERROR
// ---------------------------------------------------------

error_reporting(E_ERROR | E_WARNING | E_PARSE);

// ---------------------------------------------------------
// SET DEFINE
// ---------------------------------------------------------

define('STDERR', fopen('php://stderr', 'w'));
define('PNAME' , "word_change_xml");

// ---------------------------------------------------------
// SET INI
// ---------------------------------------------------------

set_time_limit(0);

// ---------------------------------------------------
// INCLUDE
// ---------------------------------------------------
require_once("DB.php");

// ---------------------------------------------------------
// MAIN 
// ---------------------------------------------------------

fputs(STDERR,PNAME.":start"."\n");

//oracleDB接続
$ora = DB::connect('oci8://crossnet09:' . rawurlencode('Y.S%cCsZ') . '@gnavi');
if(PEAR::isError($ora)){
    exit();
}
$date = getTime($ora);

$shop = array();
$shopOrder = array();
$shopResult = array();
$n = 0;

// 各テーブルのデータ変更をチェック
$shop = checkShopWord($ora,$date);
$shop = checkShop($ora, $date, $shop);
$shop = checkShopInfo($ora, $date, $shop);
$shop = checkMenu($ora, $date, $shop);
$shop = checkMenuTab($ora, $date, $shop);
$shop = checkLunch($ora, $date, $shop);
$shop = checkLunchKey($ora, $date, $shop);
$shop = checkLunchMenu($ora, $date, $shop);
$shop = checkLunchSearch($ora, $date, $shop);
$shop = checkLunchSpecial($ora, $date, $shop);
$shop = checkCoupon($ora, $date, $shop);
$shop = checkMode($ora, $date, $shop);

$shop = checkBrandInfo($ora,$date,$shop);
$shop = checkBrandCoupon($ora,$date,$shop);
$shop = checkBrandFair($ora,$date,$shop);
$shop = checkBrandFairMenu($ora,$date,$shop);
$shop = checkBrandMenuTab($ora,$date,$shop);
$shop = checkBrandMenu($ora,$date,$shop);
$n = outputWord($ora,$date,$shop);
//更新時間の更新
updateWord($ora,$date,$n);
$premium_real->disconnect;
$ora->disconnect;
fputs(STDERR,PNAME.":end (total ". $n . "shops)\n");
/**
 *
 * METHOD_NAME : getTime
 *
 * PARAM1: DB接続
 * RETURN: 時間のハッシュリファレンス
 * 機能    : 現在時刻等プログラムで必要な時刻の取得
 *
 **/
function getTime($con)
{
    //時間用変数
    $date1 = "";                         //前回更新日時を取得
    $date2 = datetime(time());           //現在時刻を取得
    $date0 = datetime(time() -4 * 3600); //4時間マイナス
    //時刻一時的保存用変数
    $buff_date = "";
 
    //前回更新時間を取得(夜間の基幹から書き込むタイミングで変化検出できない可能性があるので2分マイナス。)　sys014
    $query ="select to_char(updatedate - 1/1440,'yyyy-mm-dd hh24:mi:ss') from common.word where wid = 'SYS014'";
    $res = $con -> query($query);
    if($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $date1 = current($row);
    }

    if(!$date1){
        //24時間前を代入
        $buff_date = time() - 24 * 3600;
        $date1 = datetime($buf_date);
    }
    //ハッシュに詰める
    $date = array();
    $date['date0'] = $date0;
    $date['date1'] = $date1;
    $date['date2'] = $date2;

    fputs(STDERR, PNAME . " date1 " . $date1 . "\n");
    fputs(STDERR, PNAME . " date2 " . $date2 . "\n");

    return $date;
}

/*****************************************
 *
 * METHOD_NAME : checkBrandInfo
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : brand.brand_infoから
 *           更新対象のお店IDの取得
 ******************************************/
function checkBrandInfo($con,$date,$shop){
    $n = 0;    
    //メソッドに必要な時間を取り出す
    $date1 = $date['date1']; 
    $date2 = $date['date2']; 
    $sql = "
        select 
            id 
        from 
            restaurant.shop_info
        where 
            brand_id in (select 
                       brandid 
                   from 
                       brand.brand_info
                   where     
                      updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   and
                      updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))
          ";

    $st = $con->prepare($sql);    
    $res = $con->execute($st, array($date1,$date2) );
    if(PEAR::isError($res)){
        echo $res->getMessage();
    }
    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['brand_info']=1;
        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.brand_info" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}


/*****************************************
 *
 * METHOD_NAME : checkBrandCoupon
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : brand.brandcouponから
 *           更新対象のお店IDの取得
 ******************************************/
function checkBrandCoupon($con,$date,$shop){
    $n = 0;    
    //メソッドに必要な時間を取り出す
    $date1 = $date['date1']; 
    $date2 = $date['date2']; 
    $sql = "
        select 
            id 
        from 
            restaurant.shop_info
        where 
            brand_id in (select 
                       brandid 
                   from 
                       brand.brandcoupon
                   where     
                      updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   and
                      updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))
          ";

    $st = $con->prepare($sql);    
    $res = $con->execute($st, array($date1,$date2) );
    if(PEAR::isError($res)){
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['brandcoupon']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.brandcoupon" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}

/*****************************************
 *
 * METHOD_NAME : checkBrandFair
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : brand.brandfairから
 *           更新対象のお店IDの取得
 ******************************************/
function checkBrandFair($con,$date,$shop){
    $n = 0;    
    //メソッドに必要な時間を取り出す
    $date1 = $date['date1']; 
    $date2 = $date['date2']; 
    $sql = "
        select 
            id 
        from 
            restaurant.shop_info
        where 
            brand_id in (select 
                       brandid 
                   from 
                       brand.brandfair
                   where     
                      updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   and
                      updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))
          ";

    $st = $con->prepare($sql);    
    $res = $con->execute($st, array($date1,$date2));
    if(PEAR::isError($res)){
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['brandfair']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.brandfair" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}


/*****************************************
 *
 * METHOD_NAME : checkBrandFairMenu
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : brand.brandfair_menuから
 *           更新対象のお店IDの取得
 ******************************************/
function checkBrandFairMenu($con,$date,$shop){
    $n = 0;    
    //メソッドに必要な時間を取り出す
    $date1 = $date['date1']; 
    $date2 = $date['date2']; 
    $sql = "
        select 
            distinct id 
        from 
            restaurant.shop_info
        where 
            brand_id in (select 
                       brandid 
                   from 
                       brand.brandfair_menu
                   where     
                      updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   and
                      updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))
          ";

    $st = $con->prepare($sql);    
    $res = $con->execute($st, array($date1,$date2));
    if(PEAR::isError($res)){
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['brandfairmenu']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.brandfair_menu" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}

/*****************************************
 *
 * METHOD_NAME : checkBrandMenuTab
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : brand.brandmenutabから
 *           更新対象のお店IDの取得
 ******************************************/
function checkBrandMenuTab($con,$date,$shop){
    $n = 0;    
    //メソッドに必要な時間を取り出す
    $date1 = $date['date1']; 
    $date2 = $date['date2']; 
    $sql = "
        select 
            id 
        from 
            restaurant.shop_info
        where 
            brand_id in (select 
                       brandid 
                   from 
                       brand.brandmenutab
                   where     
                      updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   and
                      updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))
          ";

    $st = $con->prepare($sql);    
    $res = $con->execute($st, array($date1,$date2));
    if(PEAR::isError($res)){
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['brandmenutab']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.brandmenutab" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}


/*****************************************
 *
 * METHOD_NAME : checkBrandMenu
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : brand.brandmenuから
 *           更新対象のお店IDの取得
 ******************************************/
function checkBrandMenu($con,$date,$shop){
    $n = 0;    
    //メソッドに必要な時間を取り出す
    $date1 = $date['date1']; 
    $date2 = $date['date2']; 
    $sql = "
        select 
            id 
        from 
            restaurant.shop_info
        where 
            brand_id in (select 
                       brandid 
                   from 
                       brand.brandmenu
                   where     
                      updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   and
                      updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))
          ";

    $st = $con->prepare($sql);    
    $res = $con->execute($st, array($date1,$date2));
    if(PEAR::isError($res)){
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['brandmenu']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.brandmenu" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}




/*****************************************
 *
 * METHOD_NAME : checkShopWord
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : common.shop_wordから
 *          更新対象のお店IDの取得
 *
 ******************************************/
function checkShopWord($con,$date){

    $n = 0;

    $shop = array();

    //メソッドに必要な時間を取り出す
    $date1 = $date['date1'];
    $date2 = $date['date2'];
    //DBが前回更新日以降に更新されたもの
    $sql = "
        select 
            sid 
        from 
            common.shop_word 
        where 
            updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
            and updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss')
            and wid not like 'PVSTA%'
          ";

    $st = $con->prepare($sql);
    $res = $con->execute($st, array($date1,$date2));
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['SID'];
        $shop[$sid]['shop_word']=1;
        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.common.shop_word" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}
/*****************************************
 *
 * METHOD_NAME : checkShop
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : restaurant.shopから
 *           更新対象のお店IDの取得
 ******************************************/
function checkShop($con, $date, $shop){
    
    $n = 0;
    //メソッドに必要な時間を取り出す
    $date1 = $date['date1'];
    $date2 = $date['date2'];
    
    //shopテーブルの更新が前回更新日以降かつ
    $sql = "
        select 
            id
        from 
            restaurant.shop_tmp 
        where 
            updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
            and updatedate <= to_date(?,'yyyy-mm-dd hh24:mi:ss')
        ";

    $st = $con->prepare($sql);
    $res = $con->execute($st, array($date1,$date2));
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['shop']=1;
        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.restaurant.shop_tmp" . "(" . $n . "shops" . ")" . "\n" );
    return $shop;
}

/*****************************************
 *
 * METHOD_NAME : checkShopInfo
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : restaurant.shop_infoから
 *           更新対象のお店IDの取得
 ******************************************/
function checkShopInfo($con, $date, $shop){


    $n = 0;

    //メソッドに必要な時間を取り出す
    $date1 = $date['date1'];

    // shopテーブルの更新が前回更新日以降かつ
    // 掲載中ワードの日付の関係が正しいもの
    $sql = "
        select 
            id 
        from 
            restaurant.shop_info
        where 
            updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')
          ";

    $st = $con->prepare($sql);
    $res = $con->execute($st, $date1);
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['shop_info']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.restaurant.shop_info" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}


/*****************************************
 *
 * METHOD_NAME : checkMenu
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : restaurant.menuから
 *           更新対象のお店IDの取得
 ******************************************/
function checkMenu($con,$date,$shop){

    $n = 0;

    //メソッドに必要な時間を取り出す
    $date1 = $date['date1'];
    $sql = "select distinct id from restaurant.menu where updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')";

    $st = $con->prepare($sql);
    $res = $con->execute($st, $date1);
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['menu']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.restaurant.menu" . "(" . $n . "shops" . ")" . "\n" );

    return $shop;
}

/*****************************************
 *
 * METHOD_NAME : checkMenuTab
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : restaurant.menutabから
 *           更新対象のお店IDの取得
 ******************************************/
function checkMenuTab($con, $date, $shop){

    $n = 0;

    //メソッドに必要な時間を取り出す
    $date1 = $date['date1'];

    $sql = "select 
                distinct id 
            from 
                restaurant.menutab 
            where 
                menutab_show = 1 and 
                menutab_updatetime >= to_date(?,'yyyy-mm-dd hh24:mi:ss')";

    $st = $con->prepare($sql);
    $res = $con->execute($st, $date1);
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['menutab']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.restaurant.menutab" . "(" . $n . "shops" . ")" . "\n" );

    return $shop;
}
/*****************************************
 *
 * METHOD_NAME : checkMenuTab
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : restaurant.menutabから
 *           更新対象のお店IDの取得
 ******************************************/
function  checkLunch($con, $date, $shop){

    $n = 0;
    
    //メソッドに必要な時間を取り出す
    $date1 = $date['date1'];

    $sql = "select distinct id from restaurant.lunch where lunch_updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')";    
    $st = $con->prepare($sql);
    $res = $con->execute($st,$date1);
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['lunch']=1;

        $n++;
    }
    fputs(STDERR, PNAME . ":oracle.restaurant.lunch" . "(" . $n . "shops" . ")" . "\n" );

    return $shop;
}

/*****************************************
 *
 * METHOD_NAME : checkLunchKey
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : lunchkeyから
 *           更新対象のお店IDの取得
 ******************************************/
function checkLunchKey($con, $date, $shop){
 
        $n = 0;
        //メソッドに必要な時間を取り出す        
        $date1 = $date['date1']; 

        $sql = "select id from restaurant.lunchkey where updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')";
        
        $st = $con->prepare($sql);
        $res = $con->execute($st,$date1);
        if(PEAR::isError($res)){
            //die($res->getMessage());
            echo $res->getMessage();
        }       

        while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
            $sid=$row['ID'];
            $shop[$sid]['lunchkey']=1;

            $n++;   
        }       
    fputs(STDERR, PNAME . ":oracle.restaurant.lunchkey" . "(" . $n . "shops" . ")" . "\n" ); 

    return $shop;
}

/*****************************************
 *
 * METHOD_NAME : checkLunchMenu
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : lunchmenuから
 *           更新対象のお店IDの取得
 ******************************************/
function  checkLunchMenu($con, $date, $shop){  

    $n = 0;              
    //メソッドに必要な時間を取り出す        
    $date1 = $date['date1'];
        
    $sql = "select distinct id from restaurant.lunchmenu where updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')";
    
    $st = $con->prepare($sql);
    $res = $con->execute($st,$date1);
    if(PEAR::isError($res)){
        echo $res->getMessage();
        //die($res->getMessage());
    }       

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['lunchmenu']=1;

        $n++;   
    }       
    
    fputs(STDERR, PNAME . ":oracle.restaurant.lunchmenu" . "(" . $n . "shops" . ")" . "\n" ); 

    return $shop;
}


/*****************************************
 *
 * METHOD_NAME : checkLunchMenu
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : lunchmenuから
 *           更新対象のお店IDの取得
 ******************************************/
function  checkLunchSearch($con, $date, $shop){ 

    $n = 0;         
    //メソッドに必要な時間を取り出す        
    $date1 = $date['date1'];
       
    $sql = "select id from restaurant.lunchsearch where updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')";
    $st = $con->prepare($sql);
    $res = $con->execute($st,$date1);
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }

    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){
        $sid=$row['ID'];
        $shop[$sid]['lunchsearch']=1;

        $n++;
    }
    
    fputs(STDERR, PNAME . ":oracle.restaurant.lunchsearch" . "(" . $n . "shops" . ")" . "\n" );

    return $shop;
}

/*****************************************
 *
 * METHOD_NAME : checkLunchSpecial
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : lunchspecialから
 *           更新対象のお店IDの取得
 ******************************************/
function  checkLunchSpecial($con, $date, $shop){  
    
    $n = 0;         
    //メソッドに必要な時間を取り出す   
    $date1 = $date['date1'];

    $sql = "select distinct id from restaurant.lunchspecial where updatedate >= to_date(?,'yyyy-mm-dd hh24:mi:ss')";
   
    $st = $con->prepare($sql);
    $res = $con->execute($st,$date1);
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }
    
    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){ 
        $sid=$row['ID'];
        $shop[$sid]['lunchspecial']=1; 
 
        $n++;
    }
 
    fputs(STDERR, PNAME . ":oracle.restaurant.lunchspecial" . "(" . $n . "shops" . ")" . "\n" );  
    
    return $shop;
}


/*****************************************
 *
 * METHOD_NAME : checkCoupon
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : クーポンが始まるお店と終わるお店を取得
 * 
 ******************************************/
function  checkCoupon($con, $date, $shop){  
    
    $n = 0;         
    //メソッドに必要な時間を取り出す   
    $date1 = $date['date1'];
    $date2 = $date['date2'];

    $sql = "  select 
                  id 
              from 
                  restaurant.shop_tmp 
              where 
                  (couponstart > to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   and couponstart <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))
                    or
                  (couponend > to_date(?,'yyyy-mm-dd hh24:mi:ss')
                    and couponend <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))";

    $st = $con->prepare($sql);
    $res = $con->execute($st,array($date1,$date2,$date1,$date2));
    if(PEAR::isError($res)){
        //die($res->getMessage());
        echo $res->getMessage();
    }
    
    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){ 
        $sid=$row['ID'];
        $shop[$sid]['coupon']=1; 
            
        $n++;
    }
        
    fputs(STDERR, PNAME . ":oracle.restaurant.shop_tmp coupon" . "(" . $n . "shops" . ")" . "\n" );  
    return $shop;
}


/*****************************************
 *
 * METHOD_NAME : checkMode
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : 変化のあった店舗の
 *           createdateとdeletedateを調べて
 *           新規か更新かを判断する
 ******************************************/
function checkMode($con, $date, $shop){

    fputs(STDERR,PNAME . ": selectMode START"."\n");
    $n = 0;         
    //メソッドに必要な時間を取り出す   
    $date1 = $date['date1'];
    $date2 = $date['date2'];
    $sql = "select
               id
            from
               restaurant.shop_tmp
            where
                id in (select
                   id
                from 
                   restaurant.shop_info
                where
                   createdate > to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   and createdate <= to_date(?,'yyyy-mm-dd hh24:mi:ss'))
                   and (deletedate > to_date(?,'yyyy-mm-dd hh24:mi:ss')
                   or deletedate is null)";

    $st = $con->prepare($sql);
    $res = $con->execute($st,array($date1,$date2,$date2));
    if(PEAR::isError($res)){
       //die($res->getMessage());
        echo $res->getMessage();
    }
    
    while($row =& $res -> fetchrow(DB_FETCHMODE_ASSOC)){ 
        $sid=$row['ID'];
        $shop[$sid]['mode']=1; 
  
        $n++;
   }
   
    fputs(STDERR, PNAME . ":selectMode" . "(" . $n . "shops" . ")" . "\n" );
    
    return $shop;
}

/*****************************************
 *
 * METHOD_NAME : outputWord
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新店舗数
 * 機能    : 更新店舗を出力
 * 
 ******************************************/
function outputWord($con, $date, $shop){
    fputs(STDERR,PNAME . ": outputWord START"."\n");
    $n = 0; 
    //メソッドに必要な時間を取り出す
    $date2 = $date['date2'];

    if($shop){
    foreach($shop as $key=>$shop[$sid]){
        $print_val = '';
        
        if(preg_match("/^2[a-z0-9]{3}[0-9]{3}/", $key)){
            
            //モードがなければ更新にする(新規以外は2)
            if(!$shop[$sid]['mode']){
                $shop[$sid]['mode'] = "2";
            }
            if($shop[$sid]['mode'] == "2"){// 更新
                if($shop[$sid]['shop_word'] || $shop[$sid]['shop'] || $shop[$sid]['shop_info']
                    || $shop[$sid]['lunch'] || $shop[$sid]['lunchkey'] || $shop[$sid]['lunchsearch']
                    || $shop[$sid]['lunchspecial'] || $shop[$sid]['coupon'] || $shop[$sid]['brand_info']
                    || $shop[$sid]['brandcoupon'] || $shop[$sid]['brandfair'] ){
                    $print_val = "A";
                }
                
                // rest_word
                if($shop[$sid]['shop_word']){
                    $print_val .= "B";
                }
                
                // rest_menu
                if($shop[$sid]['menu'] || $shop[$sid]['menutab'] || $shop[$sid]['shop'] || $shop[$sid]['lunchmenu'] || $shop[$sid]['brandmenu'] || $shop[$sid]['brandmenutab']){
                    $print_val .= "C";
                }
                
                //rest_dd
                if($shop[$sid]['shop'] || $shop[$sid]['shop_word']){
                    $print_val .= "D";
                }
                
                if($shop[$sid]['brandfairmenu']){
                    $print_val .= "I";
                }

                print $key.",2".$print_val."\n";      
                
            }elseif($shop[$sid]['mode'] == "1"){
                print $key.",1"."\n";
                
            }
            
            $n++;
        }

    }
    }//end if($shop)
        fputs(STDERR,PNAME . ": outputWord END" ."\n");
    return $n;

}

/*****************************************
 *
 * METHOD_NAME : updateWord
 *
 * PARAM1: DB接続
 * PARAM2: 日付情報ハッシュ
 * PARAM3: ショップ情報ハッシュ
 * RETURN: 更新対象のIDを保存したハッシュ
 * 機能    : common.wordの前回更新時刻の更新
 * 
 ******************************************/
function  updateWord($con, $date, $n){    
    fputs(STDERR,PNAME. ": updateWord START\n");  
    //メソッドに必要な時間を取り出す   
    $date2 = $date['date2'];

    if($n > 0){
        $sql = "update common.word set updatedate = to_date(?,'yy-mm-dd hh24:mi:ss') where wid = 'SYS014'";
        $st = $con->prepare($sql);
        $res = $con->execute($st,$date2);
    }
    if(PEAR::isError($res)){
        fputs(STDERR, PNAME . ":can't updatedate =". $date2 . "\n");
    }
    
    fputs(STDERR, PNAME. ": updateWord END\n");

    return $n;
}
/**
 * yyyy-mm-dd hh24:mi:ssに整形
 */
function datetime($t)
{
    list($s,$mi,$h,$d,$m,$y) = localtime($t);
    $str = sprintf("%04d-%02d-%02d %02d:%02d:%02d", $y + 1900, $m + 1, $d, $h, $mi, $s);

    return $str;
}



?>
