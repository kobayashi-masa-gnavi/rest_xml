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
