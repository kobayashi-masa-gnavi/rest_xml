<?php

require 'testRunner.php';
require 'init.php';


/**
 * <id url=xxx> のurlがrestaurant.shop_tmpのdirectoryの値であること
 * idがテストテンポ番号であること
 */
function test_FAIR_id_url()
{
    init();

    $sql = "update restaurant.shop_tmp set directory = 'url_test' where id = 'i900507'";
    update('i900507,1,1,1,1',$sql);

    $ret=getXml('i900507','rest_fair',array("id","url"));
    compare('url_test',$ret);

    $ret=getXml('i900507','rest_fair',array("id","_content") );
    compare('i900507',$ret);
}

/**
 * <update_date>が現在の時間であることを確認
 */
function test_FAIR_updatedate()
{
   update('i900507,1,1,1,1',$sql=null);
   $ret = getXml('i900507','rest_fair',array("update_date"));
   $getvalue = strtotime($ret);
   $now = time();
   if(($now-$getvalue) < 10){
       compare('test pass','test pass');
   }
   else{
       compare('test fail',$ret);
   }
}


/**
 * <fairtab no=xx >のnoがbrandfair.FAIR_NOから1を引いた値であること
 */
function test_FAIR_fairtab_no()
{
   init();
   $sql = "insert into brand.brandfair values('2027',3,1,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_fair',array("fairtab"));
   compare('2',$ret['no']);
}


/**
 * <fairtab type=xx >のtypeがbrandfair.FAIR_TYPE=0の時A  FAIR_TYPE=1の時Bであること
 */
function test_FAIR_fairtab_type()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_fair',array("fairtab"));
   compare('A',$ret['type']);

   $sql = "update brand.brandfair set fair_type=1 where brandid='2027'";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_fair',array("fairtab"));
   compare('B',$ret['type']);
}

/**
 * <fairtab>の<title>がbrandfair.TITLEの値であること
 */
function test_FAIR_fairtab_title()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title_test',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_fair',array("fairtab","title"));
   compare('title_test',$ret);
}

/**
 * <image>がbrandfair.IMGの値であること
 * <image_b>がbrandfair.IMG_Bの値であること
 */
function test_FAIR_menutab_image()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img_test','img_b_test',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_fair',array("fairtab","images"));

   compare('img_test',$ret['image']);
   compare('img_b_test',$ret['image_b']);
}

/**
 * <main_pr>がbrandfair.MAINPRの値であること
 */
function test_FAIR_menutab_mainpr()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr_test','subpr','img','img_b',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_fair',array("fairtab","main_pr"));

   compare('mainpr_test',$ret);
}

/**
 * <fair_term>
 * <fair_start>がbrandfair.FAIR_STARTの値であること
 * <fair_end>がbrandfair.FAIR_ENDの値であること
 */
function test_FAIR_menutab_fair_term()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title','08-01-01 00:00:00','09-12-31 00:00:00','mainpr','subpr','img','img_b',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_fair',array("fairtab","fair_term"));

   compare('08-01-01 00:00:00.000000',$ret["fair_start"]);
   compare('09-12-31 00:00:00.000000',$ret["fair_end"]);
}

/**
 * <fair order=xxx type=xxx>
 * orderがbrandfair_menu.MENU_ORDERから１を引いた値であること
 * typeがbrandfair.MENU_TYPEの値であること
 */
function test_FAIR_menutab_menu()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr_test','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,30,3,'name','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);


   $ret = getXml('i900507','rest_fair',array("fairtab","fair"));
   compare('29',$ret['order']);
   compare('3',$ret['type']);
}


/**
 * brandfair_menu.MENU_TYPE=1の場合<fair>の中に<fair>が出力される 
 */
function test_FAIR_fairtab_fair_type1()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair"));
   compare(true,is_array($ret["fair"]));
}


/**
 * brandfair_menu.MENU_TYPE=1の場合
 * <fair>の中に<title>が存在し、brandfair_menu.NAMEの値であること
 */
function test_FAIR_fairtab_fair_type1_name()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name_test','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair"));
   compare(null,$ret['title']);
   compare('name_test',$ret['fair']['title']);
}

/**
 * brandfair_menu.MENU_TYPE=1の場合
 * <fair>の中に<desc>が存在し、brandfair_menu.MENU_COMMENTの値であること
 */
function test_FAIR_fairtab_fair_type1_desc()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name','photo','menu_comment_test',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair"));
   compare(null,$ret['desc']);
   compare('menu_comment_test',$ret['fair']['desc']);
}

/**
 * brandfair_menu.MENU_TYPE=1の場合
 * <coution>が、brandfair_menu.CAUTIONの値であること
 */
function test_FAIR_fairtab_fair_type1_caution()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name','photo','menu_comment_test',
		'caution_test',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair"));
   compare('caution_test',$ret['fair']['caution']);
}


/**
 * brandfairmenu.MENU_TYPE=1の場合
 * <image url=xxx> urlがbrandifairmenu.PHOTOの値で 値は1であること
 */
function test_FAIR_fairtab_fair_type1_image()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name','image_url_test','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair","fair","image"));
   compare('image_url_test',$ret['url']);
   compare('1',$ret['_content']);
}

/**
 * brandfairmenu.MENU_TYPE=1の場合
 * <price order=0> 下記の値が入ること
 * <fair_item>  brandfair_menu.MENU1_ITEM
 * <fair_price1> brandfair_menu.MENU1_PRICE1
 * <fair_price2> brandfair_menu.MENU1_PRICE2
 * <fair_between> brandfair_menu.MENU1_FROM
 * <fair_caution> brandfair_menu.MENU1_CAUTION
 */
function test_FAIR_fairtab_fair_type1_price_order1()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name','image_url_test','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair","fair","price","0"));

   compare('0',$ret['order']);
   compare('m1_item',$ret['fair_item']);
   compare('11',$ret['fair_price1']);
   compare('12',$ret['fair_price2']);
   compare('1',$ret['fair_between']);
   compare('m1_caution',$ret['fair_caution']);
}

/**
 * brandfairmenu.MENU_TYPE=2の場合
 * <price order=1> 下記の値が入ること
 * <fair_item>  brandfair_menu.MENU2_ITEM
 * <fair_price1> brandfair_menu.MENU2_PRICE1
 * <fair_price2> brandfair_menu.MENU2_PRICE2
 * <fair_between> brandfair_menu.MENU2_FROM
 * <fair_caution> brandfair_menu.MENU2_CAUTION
 */
function test_FAIR_fairtab_fair_type1_price_order2()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name','image_url_test','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair","fair","price","1"));

   compare('1',$ret['order']);
   compare('m2_item',$ret['fair_item']);
   compare('21',$ret['fair_price1']);
   compare('22',$ret['fair_price2']);
   compare('2',$ret['fair_between']);
   compare('m2_caution',$ret['fair_caution']);
}

/**
 * brandfairmenu.MENU_TYPE=3の場合
 * <price order=1> 下記の値が入ること
 * <fair_item>  brandfair_menu.MENU3_ITEM
 * <fair_price1> brandfair_menu.MENU3_PRICE1
 * <fair_price2> brandfair_menu.MENU3_PRICE2
 * <fair_between> brandfair_menu.MENU3_FROM
 * <fair_caution> brandfair_menu.MENU3_CAUTION
 */
function test_FAIR_faurtab_fair_type1_price_order3()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name','image_url','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair","fair","price","2"));

   compare('2',$ret['order']);
   compare('m3_item',$ret['fair_item']);
   compare('31',$ret['fair_price1']);
   compare('32',$ret['fair_price2']);
   compare('3',$ret['fair_between']);
   compare('m3_caution',$ret['fair_caution']);
}

/**
 * brandfair_menu.MENU_TYPE=1の場合
 * <calorie>がbrandmenu.CALORIEの値であること
 */
function test_FAIR_fairtab_fair_type1_calorie()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,1,'name','photo','menu_commene',
		'caution_test',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair"));
   compare('234',$ret['fair']['calorie']);
}


/**
 * brandfair_menu.MENU_TYPE=2の場合
 * <menu>の中に<title>のみが出力されること
 * <title>がbrandfair_menu.NAMEの値であること 
 */
function test_FAIR_fairtab_fair_type2()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,2,'name_test','photo','menu_commene',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair"));
   unset($ret['order']);
   unset($ret['type']);
   compare(1,sizeof($ret));
   compare('name_test',$ret['title'] );

}

/**
 * brandfair_menu.MENU_TYPE=3の場合
 * <menu>の中に<desc>のみが出力されること
 * <desc>がbrandfair_menu.NAMEの値であること 
 */
function test_FAIR_fairtab_fair_type3()
{
   init();
   $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,1,1,3,'name_test','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_fair',array("fairtab","fair"));
   unset($ret['order']);
   unset($ret['type']);
   compare(1,sizeof($ret));
   compare('name_test',$ret['desc'] );

}

/**
 *  <fairtab>のnoが0から2の場合にfairtabが複数出力されること
 *
 */
function test_FAIR_fairtab_many()
{
    init();
   
   for($fair_no=1;$fair_no<=3;$fair_no++){
       $n=$fair_no;
       $sql = "insert into brand.brandfair values('2027',$fair_no,0,'title$n','08-01-$n 00:00:00','09-12-$n 00:00:00','mainpr$n',
                       'subpr$n','img$n','img_b$n',sysdate,sysdate)";
       update(null,$sql);
   }
   update('i900507,1,1,1,1',$sql=null);
   for($i=0;$i<=2;$i++){
	$n=$i+1;
        $ret = getXml('i900507','rest_fair',array("fairtab",$i));
        compare("$i",$ret["no"]);
        compare("title$n",$ret["title"]);
        compare("img$n",$ret["images"]["image"]);
        compare("img_b$n",$ret["images"]["image_b"]);
        compare("mainpr$n",$ret["main_pr"]);
        compare("subpr$n",$ret["sub_pr"]);
        compare("08-01-0$n 00:00:00.000000",$ret["fair_term"]["fair_start"]);
        compare("09-12-0$n 00:00:00.000000",$ret["fair_term"]["fair_end"]);
   }
}

/**
 *  <fair>のorderが0から29の場合にfairが複数出力されること
 *
 */
function test_FAIR_fair_many()
{
    init();
       $sql = "insert into brand.brandfair values('2027',1,0,'title',sysdate,sysdate,'mainpr','subpr','img','img_b',sysdate,sysdate)";
       update(null,$sql);

       for($order=1;$order<=30;$order++){
          $i=$order;
          $sql = "insert into brand.BRANDFAIR_MENU values('2027',1,$i,$order,1,'name$i','photo$i','menu_comment$i',
		'caution$i',$i+10,$i+100,$i+1,'m1_caution$i','m1_item$i',$i+20,$i+200,$i+2,'m2_caution$i','m2_item$i',
		$i+30,$i+300,$i+3,'m3_caution$i','m3_item$i',$i+1000,$i+111,$i+222,$i+333,sysdate,sysdate)";
                update(null,$sql);
       }

       update('i900507,1,1,1,1',$sql=null);
       $ret = getXml('i900507','rest_fair',array("fairtab","fair"));

       for($i=0;$i<=29;$i++){
           $n=$i+1;

           compare("$i",$ret[$i]["order"]);
           if($i==0 || $i==29 || false){
           compare("name$n",$ret[$i]["fair"]["title"]);
           compare("menu_comment$n",$ret[$i]["fair"]["desc"]);
           compare("caution$n",$ret[$i]["fair"]["caution"]);
           compare("photo$n",$ret[$i]["fair"]["image"]["url"]);
           compare("1",$ret[$i]["fair"]["image"]["_content"]);
           for($j=0;$j<3;$j++){
               compare("$j",$ret[$i]["fair"]["price"][$j]["order"]);
               if($j==0){
                   $p1=$n+10;
                   $p2=$n+100;
                   $p3="m1_caution$n";
                   compare("m1_item$n",$ret[$i]["fair"]["price"][$j]["fair_item"]);
                   compare("$p1",$ret[$i]["fair"]["price"][$j]["fair_price1"]);
                   compare("$p2",$ret[$i]["fair"]["price"][$j]["fair_price2"]);
                   compare("$p3",$ret[$i]["fair"]["price"][$j]["fair_caution"]);
               }
               if($j==1){
                   $p1=$n+20;
                   $p2=$n+200;
                   $p3="m2_caution$n";
                   compare("m2_item$n",$ret[$i]["fair"]["price"][$j]["fair_item"]);
                   compare("$p1",$ret[$i]["fair"]["price"][$j]["fair_price1"]);
                   compare("$p2",$ret[$i]["fair"]["price"][$j]["fair_price2"]);
                   compare("$p3",$ret[$i]["fair"]["price"][$j]["fair_caution"]);
               }
               if($j==2){
                   $p1=$n+30;
                   $p2=$n+300;
                   $p3="m3_caution$n";
                   compare("m3_item$n",$ret[$i]["fair"]["price"][$j]["fair_item"]);
                   compare("$p1",$ret[$i]["fair"]["price"][$j]["fair_price1"]);
                   compare("$p2",$ret[$i]["fair"]["price"][$j]["fair_price2"]);
                   compare("$p3",$ret[$i]["fair"]["price"][$j]["fair_caution"]);
               }
           } 
           $cal=$n+1000;
           compare("$cal",$ret[$i]["fair"]["calorie"]);
           
           }//0 or 29
       }

       
}

?>
