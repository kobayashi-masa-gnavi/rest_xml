<?php

require 'testRunner.php';
require 'init.php';


/**
 * <id url=xxx> のurlがrestaurant.shop_tmpのdirectoryの値であること
 * idがテストテンポ番号であること
 */
function test_MENU_id_url()
{
    init();

    $sql = "update restaurant.shop_tmp set directory = 'url_test' where id = 'i900507'";
    update('i900507,1,1,1,1',$sql);

    $ret=getXml('i900507','rest_menu',array("id","url"));
    compare('url_test',$ret);

    $ret=getXml('i900507','rest_menu',array("id","_content") );
    compare('i900507',$ret);
}

/**
 * <update_date>が現在の時間であることを確認
 */
function test_MENU_updatedate()
{
   update('i900507,1,1,1,1',$sql=null);
   $ret = getXml('i900507','rest_menu',array("update_date"));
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
 * <menu_tax>が空タグであること
 */
function test_MENU_menutax()
{
   update('i900507,1,1,1,1',$sql=null);
   $ret = getXml('i900507','rest_menu',array("menu_tax"));
   compare('',$ret);
}

/**
 * <menutab no=xx >のnoがbrandmenutab.TAB_NOから1を引いた値であること
 */
function test_MENU_menutab_no()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',8,1,'title',1,'','','','',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_menu',array("menutab"));
   compare('7',$ret['no']);
}

/**
 * <menutab order=xx >のorderがbrandmenutab.TAB_ORDERから1を引いた値であること
 */
function test_MENU_menutab_order()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',8,1,'title',1,'','','','',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_menu',array("menutab"));
   compare('0',$ret['order']);
}

/**
 * <menutab type=xx >のtypeがbrandmenutab.TAB_TYPE=0の時A  TAB_TYPE=1の時Bであること
 */
function test_MENU_menutab_type()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',8,1,'title',0,'','','','',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_menu',array("menutab"));
   compare('A',$ret['type']);

   $sql = "update brand.brandmenutab set tab_type=1 where brandid='2027'";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_menu',array("menutab"));
   compare('B',$ret['type']);
}

/**
 * <menutab>の<name>がbrandmenutab.TITLEの値であること
 */
function test_MENU_menutab_name()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title_test',1,'','','','',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_menu',array("menutab","name"));
   compare('title_test',$ret);
}

/**
 * <menutab>の<image url=xxx>  urlがbrandmenutab.CUSTOM_IMGで値が1固定であること
 */
function test_MENU_menutab_image()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img_test','','','',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_menu',array("menutab","image"));

   compare('custom_img_test',$ret['url']);
   compare('1',$ret['_content']);
}

/**
 * <menutab>の<pr>が空タグであること
 */
function test_MENU_menutab_pr()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'','','','',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_menu',array("menutab","pr"));
   compare('',$ret);
}


/**
 * <menutab>の<attention1～3>がbrandmenutab.ATTENTION1～3の値であること
 */
function test_MENU_menutab_attention()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'','attention1_test','attention2_test','attention3_test',sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);
   $ret = getXml('i900507','rest_menu',array("menutab","attention1"));
   compare('attention1_test',$ret);
   $ret = getXml('i900507','rest_menu',array("menutab","attention2"));
   compare('attention2_test',$ret);
   $ret = getXml('i900507','rest_menu',array("menutab","attention3"));
   compare('attention3_test',$ret);
}

/**
 * <menutab>の<menu order=xxx type=xxx>
 * orderがbrandmenu.MENU_ORDERから１を引いた値であること
 * typeがbrandmenu.MENU_TYPEの値であること
 */
function test_MENU_menutab_menu()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'',1,'','','','',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,30,3,'name','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);


   $ret = getXml('i900507','rest_menu',array("menutab","menu"));
   compare('29',$ret['order']);
   compare('3',$ret['type']);
}


/**
 * brandmenu.MENU_TYPE=1の場合<menu>の中に<menu>が出力される 
 */
function test_MENU_menutab_menu_type1()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu"));

   compare(true,is_array($ret['menu']));
}


/**
 * brandmenu.MENU_TYPE=1の場合
 * <menu>の中に<name>が存在し、brandmenu.NAMEの値であること
 */
function test_MENU_menutab_menu_type1_name()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name_test','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu"));

   compare(null,$ret['name']);
   compare(true,is_array($ret['menu']));
   compare('name_test',$ret['menu']['name']);
}

/**
 * brandmenu.MENU_TYPE=1の場合
 * <menu>の中に<desc>が存在し、brandmenu.MENU_COMMENTの値であること
 */
function test_MENU_menutab_menu_type1_desc()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name','photo','menu_comment_test',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu"));
   compare(null,$ret['desc']);
   compare(true,is_array($ret['menu']));
   compare('menu_comment_test',$ret['menu']['desc']);
}

/**
 * brandmenu.MENU_TYPE=1の場合
 * <caution>がbrandmenu.CAUTIONの値であること
 */
function test_MENU_menutab_menu_type1_caution()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name','photo','menu_comment_test',
		'caution_test',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu"));
   compare('caution_test',$ret['menu']['caution']);
}
/**
 * brandmenu.MENU_TYPE=1の場合
 * <image url=xxx> urlがbrandmenu.PHOTOの値で 値は1であること
 */
function test_MENU_menutab_menu_type1_image()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name','image_url_test','menu_comment_test',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu","menu","image"));
   compare('image_url_test',$ret['url']);
   compare('1',$ret['_content']);
}

/**
 * brandmenu.MENU_TYPE=1の場合
 * <price order=0> 下記の値が入ること
 * <menu_item>  brandmenu.MENU1_ITEM
 * <menu_price1> brandmenu.MENU1_PRICE1
 * <menu_price2> brandmenu.MENU1_PRICE2
 * <menu_between> brandmenu.MENU1_FROM
 * <menu_price3> brandmenu.MENU1_CAUTION
 */
function test_MENU_menutab_menu_type1_price_order1()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name','image_url_test','menu_comment_test',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu","menu","price","0"));

   compare('0',$ret['order']);
   compare('m1_item',$ret['menu_item']);
   compare('11',$ret['menu_price1']);
   compare('12',$ret['menu_price2']);
   compare('1',$ret['menu_between']);
   compare('m1_caution',$ret['menu_price3']);
}

/**
 * brandmenu.MENU_TYPE=1の場合
 * <price order=1> 下記の値が入ること
 * <menu_item>  brandmenu.MENU2_ITEM
 * <menu_price1> brandmenu.MENU2_PRICE1
 * <menu_price2> brandmenu.MENU2_PRICE2
 * <menu_between> brandmenu.MENU2_FROM
 * <menu_price3> brandmenu.MENU2_CAUTION
 */
function test_MENU_menutab_menu_type1_price_order2()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name','image_url_test','menu_comment_test',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu","menu","price","1"));

   compare('1',$ret['order']);
   compare('m2_item',$ret['menu_item']);
   compare('21',$ret['menu_price1']);
   compare('22',$ret['menu_price2']);
   compare('2',$ret['menu_between']);
   compare('m2_caution',$ret['menu_price3']);
}

/**
 * brandmenu.MENU_TYPE=1の場合
 * <price order=2> 下記の値が入ること
 * <menu_item>  brandmenu.MENU3_ITEM
 * <menu_price1> brandmenu.MENU3_PRICE1
 * <menu_price2> brandmenu.MENU3_PRICE2
 * <menu_between> brandmenu.MENU3_FROM
 * <menu_price3> brandmenu.MENU3_CAUTION
 */
function test_MENU_menutab_menu_type1_price_order3()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name','image_url_test','menu_comment_test',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu","menu","price","2"));

   compare('2',$ret['order']);
   compare('m3_item',$ret['menu_item']);
   compare('31',$ret['menu_price1']);
   compare('32',$ret['menu_price2']);
   compare('3',$ret['menu_between']);
   compare('m3_caution',$ret['menu_price3']);
}


/**
 * brandmenu.MENU_TYPE=1の場合
 * <calorie>がbrandmenu.CALORIEの値であること
 */
function test_MENU_menutab_menu_type1_calorie()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,1,'name','photo','menu_comment_test',
		'caution_test',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu"));
   compare('234',$ret['menu']['calorie']);
}


/**
 * brandmenu.MENU_TYPE=2の場合
 * <menu>の中に<title>のみが出力されること
 * <title>がbrandmenu.NAMEの値であること 
 */
function test_MENU_menutab_menu_type2()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,2,'name_test','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu"));
   unset($ret['order']);
   unset($ret['type']);
   compare(1,sizeof($ret));
   compare('name_test',$ret['title'] );
}

/**
 * brandmenu.MENU_TYPE=3の場合
 * <menu>の中に<desc>のみが出力されること
 * <title>がbrandmenu.NAMEの値であること 
 */
function test_MENU_menutab_menu_type3()
{
   init();
   $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img','attention1','attention2','attention3',sysdate,sysdate)";
   update(null,$sql);
   $sql = "insert into brand.BRANDMENU values('2027',1,1,1,3,'name_test','photo','menu_comment',
		'caution',11,12,1,'m1_caution','m1_item',21,22,2,'m2_caution','m2_item',
		31,32,3,'m3_caution','m3_item',234,11,22,1,sysdate,sysdate)";
   update('i900507,1,1,1,1',$sql);

   $ret = getXml('i900507','rest_menu',array("menutab","menu"));
   unset($ret['order']);
   unset($ret['type']);
   compare(1,sizeof($ret));
   compare('name_test',$ret['desc'] );
}

/**
 *  <menutab>のnoが0から8の場合にmenutabが複数出力されること
 *
 */
function test_MENU_menutab_many()
{
    init();
   
   for($tab_no=1;$tab_no<=8;$tab_no++){

       $sql = "insert into brand.brandmenutab values('2027',$tab_no,1,'title$tab_no',1,'custom_img$tab_no',
                  'attention1-$tab_no','attention2-$tab_no','attention3-$tab_no',sysdate,sysdate)";
       update(null,$sql);
   }
   update('i900507,1,1,1,1',$sql=null);


   for($i=0;$i<=7;$i++){
	$n=$i+1;
        $ret = getXml('i900507','rest_menu',array("menutab",$i));
        compare("$i",$ret["no"]);
        compare("title$n",$ret["name"]);
        compare("custom_img$n",$ret["image"]["url"]);
        compare("1",$ret["image"]["_content"]);
        compare("" ,$ret["pr"]);
        compare("attention1-$n",$ret["attention1"]);
        compare("attention2-$n",$ret["attention2"]);
        compare("attention3-$n",$ret["attention3"]);
   }
}

/**
 *  <menu>のorderが0から29の場合にmenuが複数出力されること
 *
 */
function test_MENU_menu_many()
{
    init();
       $sql = "insert into brand.brandmenutab values('2027',1,1,'title',1,'custom_img',
                  'attention1','attention2','attention3',sysdate,sysdate)";
       update(null,$sql);

       for($order=1;$order<=30;$order++){
          $i=$order;
          $sql = "insert into brand.BRANDMENU values('2027',1,$i,$order,1,'name$i','photo$i','menu_comment$i',
		'caution$i',$i+10,$i+100,$i+1,'m1_caution$i','m1_item$i',$i+20,$i+200,$i+2,'m2_caution$i','m2_item$i',
		$i+30,$i+300,$i+3,'m3_caution$i','m3_item$i',$i+1000,$i+111,$i+222,$i+333,sysdate,sysdate)";
                update(null,$sql);
       }

       update('i900507,1,1,1,1',$sql=null);
       $ret = getXml('i900507','rest_menu',array("menutab","menu"));

       for($i=0;$i<=29;$i++){
           $n=$i+1;

           compare("$i",$ret[$i]["order"]);
           if($i==0 || $i==29 || true){
           compare("name$n",$ret[$i]["menu"]["name"]);
           compare("menu_comment$n",$ret[$i]["menu"]["desc"]);
           compare("caution$n",$ret[$i]["menu"]["caution"]);
           compare("photo$n",$ret[$i]["menu"]["image"]["url"]);
           compare("1",$ret[$i]["menu"]["image"]["_content"]);
           for($j=0;$j<3;$j++){
               compare("$j",$ret[$i]["menu"]["price"][$j]["order"]);
               if($j==0){
                   $p1=$n+10;
                   $p2=$n+100;
                   $p3="m1_caution$n";
                   compare("m1_item$n",$ret[$i]["menu"]["price"][$j]["menu_item"]);
                   compare("$p1",$ret[$i]["menu"]["price"][$j]["menu_price1"]);
                   compare("$p2",$ret[$i]["menu"]["price"][$j]["menu_price2"]);
                   compare("$p3",$ret[$i]["menu"]["price"][$j]["menu_price3"]);
               }
               if($j==1){
                   $p1=$n+20;
                   $p2=$n+200;
                   $p3="m2_caution$n";
                   compare("m2_item$n",$ret[$i]["menu"]["price"][$j]["menu_item"]);
                   compare("$p1",$ret[$i]["menu"]["price"][$j]["menu_price1"]);
                   compare("$p2",$ret[$i]["menu"]["price"][$j]["menu_price2"]);
                   compare("$p3",$ret[$i]["menu"]["price"][$j]["menu_price3"]);
               }
               if($j==2){
                   $p1=$n+30;
                   $p2=$n+300;
                   $p3="m3_caution$n";
                   compare("m3_item$n",$ret[$i]["menu"]["price"][$j]["menu_item"]);
                   compare("$p1",$ret[$i]["menu"]["price"][$j]["menu_price1"]);
                   compare("$p2",$ret[$i]["menu"]["price"][$j]["menu_price2"]);
                   compare("$p3",$ret[$i]["menu"]["price"][$j]["menu_price3"]);
               }
           } 
           $cal=$n+1000;
           compare("$cal",$ret[$i]["menu"]["calorie"]);
           
           }//0 or 29
       }

       
}

?>
