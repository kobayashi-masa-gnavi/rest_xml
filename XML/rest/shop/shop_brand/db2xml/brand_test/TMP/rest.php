<?php

require 'testRunner.php';
require 'init.php';

/**
 * <brand>の<brand_id>がbrand.BRANDIDの値であること
 */
function test_REST_brand_id()
{
    init();
    $sql = "insert into brand.brand values('2027','','','','','directory',0,'',sysdate,sysdate)";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand"));
    compare('2027',$ret["brand_id"]);
}


/**
 * <brand>の<brand_name>がbrand.NAMEの値であること
 */
function test_REST_brand_name()
{
    init();
    $sql = "insert into brand.brand values('2027','name_test','','','','directory',0,'',sysdate,sysdate)";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand"));
    compare('name_test',$ret["brand_name"]);
}

/**
 * <brand>の<brand_kana>がbrand.KANAの値であること
 */
function test_REST_brand_kana()
{
    init();
    $sql = "insert into brand.brand values('2027','','カナテスト','','','directory',0,'',sysdate,sysdate)";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand"));
    compare('カナテスト',$ret["brand_kana"]);
}


/**
 * <brand_flag>の<menu_f>がbrand_info.MENU_STATUSの値であること
 */
function test_REST_brand_menu_f()
{
    init();
    $sql = "insert into brand.brand_info
              values('2027','',0,0,'','',0,'','','','','',0,'',0,'',0,'',0,'',1,'',0,'',0,'',sysdate,sysdate)   ";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand_flag"));
    compare('1',$ret["menu_f"]);
}


/**
 * <brand_flag>の<fair_f>は下記条件で0であること
 * brand_info.FAIR1_STASUS:0
 * brand_info.FAIR2_STASUS:0
 * brand_info.FAIR3_STASUS:0
 */
function test_REST_brand_fair_f_all0()
{
    init();
    $sql = "insert into brand.brand_info
              values('2027','',0,0,'','',0,'','','','','',0,'',0,'',0,'',0,'',0,'',0,'',0,'',sysdate,sysdate)   ";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand_flag"));
    compare('0',$ret["fair_f"]);
}

/**
 * <brand_flag>の<fair_f>は下記条件で1であること
 * brand_info.FAIR1_STASUS:1
 * brand_info.FAIR2_STASUS:0
 * brand_info.FAIR3_STASUS:0
 */
function test_REST_brand_fair_f_fair1_1()
{
    init();
    $sql = "insert into brand.brand_info
              values('2027','',0,0,'','',0,'','','','','',0,'',1,'',0,'',0,'',0,'',0,'',0,'',sysdate,sysdate)   ";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand_flag"));
    compare('1',$ret["fair_f"]);
}

/**
 * <brand_flag>の<fair_f>は下記条件で1であること
 * brand_info.FAIR1_STASUS:0
 * brand_info.FAIR2_STASUS:1
 * brand_info.FAIR3_STASUS:0
 */
function test_REST_brand_fair_f_fair2_1()
{
    init();
    $sql = "insert into brand.brand_info
              values('2027','',0,0,'','',0,'','','','','',0,'',0,'',1,'',0,'',0,'',0,'',0,'',sysdate,sysdate)   ";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand_flag"));
    compare('1',$ret["fair_f"]);
}

/**
 * <brand_flag>の<fair_f>は下記条件で1であること
 * brand_info.FAIR1_STASUS:0
 * brand_info.FAIR2_STASUS:0
 * brand_info.FAIR3_STASUS:1
 */
function test_REST_brand_fair_f_fair3_1()
{
    init();
    $sql = "insert into brand.brand_info
              values('2027','',0,0,'','',0,'','','','','',0,'',0,'',0,'',1,'',0,'',0,'',0,'',sysdate,sysdate)   ";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand_flag"));
    compare('1',$ret["fair_f"]);
}


/**
 * <brand_flag>の<coupon_f>はbrand_info.COUPON_STATUSの値であること
 */
function test_REST_brand_coupon_f()
{
    init();
    $sql = "insert into brand.brand_info
              values('2027','',0,0,'','',0,'','','','','',0,'',0,'',0,'',0,'',0,'',1,'',0,'',sysdate,sysdate)   ";
    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("brand_flag"));
    compare('1',$ret["coupon_f"]);
}

/**
 * <coupons>の<coupon no=xx>
 * no=xx はbrandcouponpage.COUPON_NOの値であること
 */
function test_REST_brand_coupons_couponno()
{
    init();
    $sql = "insert into brand.BRANDCOUPONPAGE 
             values('2027',2,1,'contents1','contents2','contents3','caution1','caution2','caution3',
            'caution4','caution5',0,sysdate,sysdate,0,'allshop_note','allshop_free',sysdate,sysdate)";

    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("coupons"));
    compare('2',$ret["coupon"]["no"]);
}

/**
 * <coupons>の<coupon>
 * <start_date> はbrandcouponpage.COUPON_STARTの値であること
 * <end_date>   はbrandcouponpage.COUPON_ENDの値であること
 */
function test_REST_brand_coupons_startend_date()
{
    init();
    $sql = "insert into brand.BRANDCOUPONPAGE 
             values('2027',2,1,'contents1','contents2','contents3','caution1','caution2','caution3',
            'caution4','caution5',0,'08-01-01 00:00:00','08-12-31 00:00:00',0,'allshop_note','allshop_free',sysdate,sysdate)";

    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("coupons"));
    compare('08-01-01 00:00:00.000000',$ret["coupon"]["start_date"]);
    compare('08-12-31 00:00:00.000000',$ret["coupon"]["end_date"]);
}

/**
 * <coupons>の<coupon>
 * <content order="0"> はbrandcouponpage.CONTENTS1の値であること
 * <content order="1"> はbrandcouponpage.CONTENTS2の値であること
 * <content order="2"> はbrandcouponpage.CONTENTS3の値であること
 */
function test_REST_brand_coupons_content()
{
    init();
    $sql = "insert into brand.BRANDCOUPONPAGE 
             values('2027',2,1,'contents1','contents2','contents3','caution1','caution2','caution3',
            'caution4','caution5',0,'08-01-01 00:00:00','08-12-31 00:00:00',0,'allshop_note','allshop_free',sysdate,sysdate)";

    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("coupons","coupon","content"));

    compare('0',$ret[0]["order"]);
    compare('contents1',$ret[0]["_content"]);
    compare('1',$ret[1]["order"]);
    compare('contents2',$ret[1]["_content"]);
    compare('2',$ret[2]["order"]);
    compare('contents3',$ret[2]["_content"]);
}


/**
 * <coupons>の<coupon>
 * <caution order="0"> はbrandcouponpage.CAUTION1の値であること
 * <caution order="1"> はbrandcouponpage.CAUTION2の値であること
 * <caution order="2"> はbrandcouponpage.CAUTION3の値であること
 * <caution order="3"> はbrandcouponpage.CAUTION4の値であること
 * <caution order="4"> はbrandcouponpage.CAUTION5の値であること
 */
function test_REST_brand_coupons_caution()
{
    init();
    $sql = "insert into brand.BRANDCOUPONPAGE 
             values('2027',2,1,'contents1','contents2','contents3','caution1','caution2','caution3',
            'caution4','caution5',0,'08-01-01 00:00:00','08-12-31 00:00:00',0,'allshop_note','allshop_free',sysdate,sysdate)";

    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("coupons","coupon","caution"));

    compare('0',$ret[0]["order"]);
    compare('caution1',$ret[0]["_content"]);
    compare('1',$ret[1]["order"]);
    compare('caution2',$ret[1]["_content"]);
    compare('2',$ret[2]["order"]);
    compare('caution3',$ret[2]["_content"]);
    compare('3',$ret[3]["order"]);
    compare('caution4',$ret[3]["_content"]);
    compare('4',$ret[4]["order"]);
    compare('caution5',$ret[4]["_content"]);
}

/**
 * <coupons>の<coupon>
 * <coupontext> はbrandcouponpage.CONTENT1～3をスペース区切りにした値であること
 */
function test_REST_brand_coupons_coupontext()
{
    init();
    $sql = "insert into brand.BRANDCOUPONPAGE 
             values('2027',2,1,'contents1','contents2','contents3','caution1','caution2','caution3',
            'caution4','caution5',3,'08-01-01 00:00:00','08-12-31 00:00:00',0,'allshop_note','allshop_free',sysdate,sysdate)";

    update('i900507,1,1,1,1',$sql);
    $ret=getXml('i900507','rest',array("coupons","coupon","coupontext"));
    
    compare('contents1 contents2 contents3',$ret);   
}

/**
 * <coupons>の<coupon>が複数ある場合
 * 該当するCOUPON_NOのレコードがそれぞれのタグの値であること
 */
function test_REST_brand_coupons_many_coupon()
{
    init();
    for($i=1; $i<=3; $i++){
        $sql = "insert into brand.BRANDCOUPONPAGE 
                 values('2027',$i,1,'contents1-$i','contents2-$i','contents3-$i','caution1-$i','caution2-$i','caution3-$i',
                'caution4-$i','caution5-$i',$i,'08-01-$i 00:00:00','08-12-$i 00:00:00',$i,'allshop_note','allshop_free',sysdate,sysdate)";
        update(null,$sql);
    }
    update('i900507,1,1,1,1',$sql=null);

    $ret=getXml('i900507','rest',array("coupons","coupon"));
   
    for($j=0;$j<3;$j++){
        $i=$j+1;
        compare("$i", $ret[$j]["no"]);
        compare("08-01-0$i 00:00:00.000000",$ret[$j]["start_date"]);
        compare("08-12-0$i 00:00:00.000000",$ret[$j]["end_date"]);

        for($con=0; $con<=2; $con++){
	$num = $con+1;
                compare("$con",$ret[$j]["content"][$con]["order"] );
                compare("contents$num-$i",$ret[$j]["content"][$con]["_content"] );
        }

        for($cau=0;$cau<=4;$cau++){
        $num = $cau+1;
                compare("$cau",$ret[$j]["caution"][$cau]["order"] );
                compare("caution$num-$i",$ret[$j]["caution"][$cau]["_content"] );
        }
        compare("$i",$ret[$j]["autoreload"] );
        compare("contents1-$i contents2-$i contents3-$i",$ret[$j]["coupontext"] );

    }
}
?>
