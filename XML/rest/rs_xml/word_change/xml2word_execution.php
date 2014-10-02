<?php

error_reporting(E_ERROR | E_WARNING | E_PARSE);

define('STDERR', fopen('php://stderr', 'w'));

//define('HOME_BASE', '/home/www/batch/bin/XML/rest/rs_xml/word_change');
//define('XML_HOME', '/home/www/XML/parts/rest');
//define('RS_SEARCH_HOME', '/home/www/XML/search/rs_search');
define('OUTPUTDIR', '/home/www/rs/word');

define('HOME_BASE', '/home/www/batch/bin/XML/rest/rs_xml/word_change');
define('XML_HOME', '/home/www/XML/parts/rest');
define('RS_SEARCH_HOME', '/home/www/XML/search/rs_search');
//define('OUTPUTDIR', '/home/crossnet09/words');

define('STDIN', fopen("php://stdin", "r"));

ini_set('default_mimetype','text/plain');

set_time_limit(0);

$rest_seed[0] = 'rest';
$rest_seed[1] = 'rest_dd';
$rest_seed[2] = 'rest_menu';
$rest_seed[3] = 'rest_word';

//XMLparser名   word名                        XML名
$_TAG = array(	'category'					=>'CATEGORY',
				'keywords'					=>'KEYWORDS',
				'brandid'					=>'BRAND_ID',
				'note'						=>'NOTE',
				'www'						=>'OFFICIAL_SITE',
				'textbanner_pr50'			=>'PC',
				'textbanner_mobile_pr50'	=>'MOBILE',
				'email'						=>'MAIL_ADDRESS',
				'address'					=>'ADDRESS_ALL',
				'title'						=>'NAME',
				'kana'						=>'NAME_KANA',
				'store_hours'				=>'BUSINESS_HOURS',
				'holiday'					=>'HOLIDAY',
				'id'						=>'ID',
				'link'						=>'ID',
				'parking'					=>'PARKING',
				'parking_type'				=>'PARKING',
				'parking_note'				=>'PARKING_NOTE',
				'tel'						=>'TEL',
				'fax'						=>'FAX',
				'tel_note'					=>'TEL_NOTE',
				'fax_note'					=>'FAX_NOTE',
				'pr50'						=>'PR1',
				'pr200'						=>'PR2',
				'start_date'				=>'START_DATE',
				'upadate_date'				=>'UPDATE_DATE',
				'delete_date'				=>'DELETE_DATE',
				'siteupdate_date'			=>'SITE_UPDATE_DATE',
				'seat_num'					=>'SEAT_NUM',
				'capacity'					=>'CAPACITY_PARTY',
				'capacity_standup'			=>'CAPACITY_STANDUP',
				'station'					=>'LINE',
				'station_gate'				=>'EXIT',
				'station_name'				=>'STATION',
				'station_note'				=>'NOTE',
				'walk'						=>'WALK',
				'access'					=>'ACCESS_ALL',
				'budget1'					=>'AVERAGE',
				'budget2'					=>'PARTY',
				'budget3'					=>'NOON',
				'budget4'					=>'NIGHT',
				'budget5'					=>'LUNCH',
				'service_fee'				=>'SERVICE_FEE',
				'charge'					=>'CHARGE',
				'credit_card'				=>'CARDS',
				'menu'						=>'MENUTEXT',
				'menu1'						=>'MENUTEXT_TAB1',
				'menu2'						=>'MENUTEXT_TAB2',
				'menu3'						=>'MENUTEXT_TAB3',
				'menu4'						=>'MENUTEXT_TAB4',
				'menu5'						=>'MENUTEXT_TAB5',
				'menu6'						=>'MENUTEXT_TAB6',
				'menu7'						=>'MENUTEXT_TAB7',
				'menu8'						=>'MENUTEXT_TAB8',
				'menu_tax'					=>'MENU_TAX',
				'lat_ms'					=>'LATITUDE',
				'lon_ms'					=>'LONGITUDE',
				'district'					=>'DISTRICT',
				'state'						=>'PREF',
				'cwtav'						=>'TOWN',
				'i_area'					=>'IAREA',
//謎			'couponlimitstatus'			=>'?????',
				'couponautoreload'			=>'AUTORELOAD',
				'coupon_end'				=>'END_DATE',
				'coupon_start'				=>'START_DATE',
				'coupon_weekend'			=>'COUPON_WEEKEND',
				'coupon_caution'			=>'CAUTION',
				'lunch_coupon_caution'		=>'CAUTION',
				'lunch_coupon_end'			=>'END_DATE',
				'lunch_coupon_start'		=>'START_DATE',
				'lunch_couponautoreload'	=>'AUTORELOAD',
//謎			'lunch_couponlimitstatus'	=>'?????',
				'lunch_keywords'			=>'KEYWORD',
				'lunch_pr50'				=>'PR1',
				'lunch_menu_tax'			=>'MENU_TAX',
				'lunch_image_l'				=>'LOGO',
				'lunch_image_v'				=>'VIEW',
				'lunchmenu'					=>'MENUTEXT',
				'railway_line'				=>'LINE',
				'railway_station'			=>'STATION',
				'image_l'					=>'LOGO',
				'image_t'					=>'THUMBNAIL',
				'image_v'					=>'VIEW',
				'image_x'					=>'DEFAULT',
				'lunch_f'					=>'LUNCH_F',
				'lunch_admin_status'		=>'LUNCH_F',
				'lunchtime_f'				=>'LUNCHTIME_F',
				'lunch_coupon_f'			=>'LUNCH_COUPON_F',
				'lunch_bbs_f'				=>'LUNCH_FAXBBS_F',
				'CLT001'					=>'MEMBER_F',
				'coupon_f'					=>'COUPON_F',
				'i_coupon_f'				=>'MOBILE_COUPON_F',
				'sp_coupon'					=>'MOBILE_SP_COUPON_F',
				'post_f'					=>'POST_F',
				'bbs_f'						=>'FAXBBS_F',
				'SVF015'					=>'SHINCHAKU_F',
				'SVF045'					=>'VALUEPLAN_F',
				'SVF050'					=>'BOUSHIN_F',
				'SVF051'					=>'SPECIAL_F',
				'SVF052'					=>'KANSOU_F',
				'SVF016'					=>'UPPER_PR_F',
				'SVF053'					=>'MOBILE_UPPER_PR_F',
				'new'						=>'NEW_F',
				'renew'						=>'RENEW_F',
				'SVF072'					=>'REPUTATION_F',
				'CLT013'					=>'MEMBERA_F',
				'CLT014'					=>'MEMBERAA_F',
				'astel_f'					=>'MOBILE_F',
				'reservation_f'				=>'RESERVE_F',
//謎			'reservestatusnow'			=>'?????????',
				'coupon'					=>'CONTENT',
				'lunch_coupon'				=>'CONTENT',
				'lunch_image_ps'			=>'SHOP',
				'image_ps'					=>'SHOP',
				'image_pm'					=>'MENUTAB',
				'thumbnail_f'				=>'THUMBNAIL_F',
				'gold_f'					=>'BEST_F',
				'new_mark'					=>'START_DATE',
				'delete_date'				=>'DELETE_DATE',
				'store_hours'				=>'BUSINESS_HOURS_ALL',
				'specialty'					=>'CATEGORY',
				'topmenutab'				=>'TOPMENUTAB',
				'textbanner'				=>'UPPER_PR_F',
				'textbanner_mobile'			=>'MOBILE_UPPER_PR_F',
				'image_w'					=>'WIDE',
				'ctg_l'						=>'CATEGORY_L',
				'ctg'						=>'CATEGORY',
				'edb_l'						=>'DISH_L',
				'edb'						=>'DISH',
				'uri_keywords'				=>'URI_KEYWORDS',
				'eco_f'						=>'ECO_F'
				
				);

//XMLレベル     word名                        レベル
$_LEVEL = array('category'					=> 2,
				'keywords'					=> 2,
				'brandid'					=> 2,
				'note'						=> 2,
				'www'						=> 2,
				'textbanner_pr50'			=> 3,
				'textbanner_mobile_pr50'	=> 3,
				'email'						=> 3,
				'address'					=> 3,
				'title'						=> 3,
				'kana'						=> 3,
				'store_hours'				=> 3,
				'holiday'					=> 3,
				'id'						=> 2,
				'link'						=> 2,
				'parking'					=> 3,
				'parking_type'				=> 3,
				'parking_note'				=> 3,
				'tel'						=> 3,
				'fax'						=> 3,
				'tel_note'					=> 3,
				'fax_note'					=> 3,
				'pr50'						=> 3,
				'pr200'						=> 3,
				'start_date'				=> 3,
				'upadate_date'				=> 3,
				'delete_date'				=> 3,
				'siteupdate_date'			=> 3,
				'seat_num'					=> 3,
				'capacity'					=> 3,
				'capacity_standup'			=> 3,
				'station'					=> 4,
				'station_gate'				=> 4,
				'station_name'				=> 4,
				'station_note'				=> 4,
				'walk'						=> 4,
				'access'					=> 3,
				'budget1'					=> 3,
				'budget2'					=> 3,
				'budget3'					=> 3,
				'budget4'					=> 3,
				'budget5'					=> 3,
				'service_fee'				=> 3,
				'charge'					=> 3,
				'credit_card'				=> 3,
				'menu'						=> 2,
				'menu1'						=> 2,
				'menu2'						=> 2,
				'menu3'						=> 2,
				'menu4'						=> 2,
				'menu5'						=> 2,
				'menu6'						=> 2,
				'menu7'						=> 2,
				'menu8'						=> 2,
				'menu_tax'					=> 2,
				'lat_ms'					=> 3,
				'lon_ms'					=> 3,
				'district'					=> 4,
				'state'						=> 4,
				'cwtav'						=> 4,
				'i_area'					=> 4,
//謎			'couponlimitstatus'			=>'?????',
				'couponautoreload'			=> 3,
				'coupon_end'				=> 3,
				'coupon_start'				=> 3,
				'coupon_weekend'			=> 3,
				'coupon_caution'			=> 3,
				'lunch_coupon_caution'		=> 4,
				'lunch_coupon_end'			=> 4,
				'lunch_coupon_start'		=> 4,
				'lunch_couponautoreload'	=> 4,
//謎			'lunch_couponlimitstatus'	=>'?????',
				'lunch_keywords'			=> 3,
				'lunch_pr50'				=> 3,
				'lunch_menu_tax'			=> 3,
				'lunch_image_l'				=> 4,
				'lunch_image_v'				=> 4,
				'lunchmenu'					=> 3,
				'railway_line'				=> 3,
				'railway_station'			=> 3,
				'image_l'					=> 3,
				'image_t'					=> 3,
				'image_v'					=> 3,
				'image_x'					=> 3,
				'lunch_f'					=> 3,
				'lunch_admin_status'		=>'3',
				'lunchtime_f'				=> 3,
				'lunch_coupon_f'			=> 3,
				'lunch_bbs_f'				=> 3,
				'CLT001'					=> 3,
				'coupon_f'					=> 3,
				'i_coupon_f'				=> 3,
				'sp_coupon'					=> 3,
				'post_f'					=> 3,
				'bbs_f'						=> 3,
				'SVF015'					=> 3,
				'SVF045'					=> 3,
				'SVF050'					=> 3,
				'SVF051'					=> 3,
				'SVF052'					=> 3,
				'SVF016'					=> 3,
				'SVF053'					=> 3,
				'new'						=> 3,
				'renew'						=> 3,
				'SVF072'					=> 3,
				'CLT013'					=> 3,
				'CLT014'					=> 3,
				'astel_f'					=> 3,
				'reservation_f'				=> 3,
//謎			'reservestatusnow'			=>'?????????',
				'coupon'					=>'3',
				'lunch_coupon'				=>'4',
				'lunch_image_ps'			=>'4',
				'image_ps'					=>'3',
				'image_pm'					=>'3',
				'thumbnail_f'				=>'3',
				'gold_f'					=>'3',
				'new_mark'					=>'3',
				'delete_date'				=>'3',
				'store_hours'				=>'3',
				'specialty'					=>'3',
				'topmenutab'				=>'3',
				'textbanner'				=>'3',
				'textbanner_mobile'			=>'3',
				'image_w'					=>'3',
				'ctg_l'						=>'3',
				'ctg'						=>'3',
				'edb_l'						=>'3',
				'edb'						=>'3',
				'uri_keywords'				=>'3',
				'eco_f'						=> 3
				
				);

//XMLロジックナンバ                           ロジックナンバ
$_LOGIC = array('category'					=> 'category_non_c',
				'keywords'					=> 'keywords_non_c',
				'brandid'					=> 'value',
				'note'						=> 'value_haihun',
				'www'						=> 'attribute_haihun',
				'textbanner_pr50'			=> 'non_c_value',
				'textbanner_mobile_pr50'	=> 'non_c_value',
				'email'						=> 'value_haihun',
				'address'					=> 'address',
				'title'						=> 'value',
				'kana'						=> 'value',
				'store_hours'				=> 'value',
				'holiday'					=> 'holiday_all',
				'id'						=> 'value',
				'link'						=> 'attribute',
				'parking'					=> 'value',
				'parking_type'				=> 'parking_type',
				'parking_note'				=> 'value',
				'tel'						=> 'tel',
				'fax'						=> 'fax',
				'tel_note'					=> 'value',
				'fax_note'					=> 'value',
				'pr50'						=> 'sales_points',
				'pr200'						=> 'value',
				'start_date'				=> 'date',
				'upadate_date'				=> 'date',
				'delete_date'				=> 'date',
				'siteupdate_date'			=> 'date',
				'seat_num'					=> 'value',
				'capacity'					=> 'value',
				'capacity_standup'			=> 'value',
				'station'					=> 'access_non_c',
				'station_gate'				=> 'access',
				'station_name'				=> 'access_non_c',
				'station_note'				=> 'access',
				'walk'						=> 'walk',
				'access'					=> 'non_c_value',
				'budget1'					=> 'value',
				'budget2'					=> 'value',
				'budget3'					=> 'value',
				'budget4'					=> 'value',
				'budget5'					=> 'value',
				'service_fee'				=> 'value_haihun',
				'charge'					=> 'value_haihun',
				'credit_card'				=> 'value_haihun',
				'menu'						=> 'value',
				'menu1'						=> 'value',
				'menu2'						=> 'value',
				'menu3'						=> 'value',
				'menu4'						=> 'value',
				'menu5'						=> 'value',
				'menu6'						=> 'value',
				'menu7'						=> 'value',
				'menu8'						=> 'value',
				'menu_tax'					=> 'value',
				'lat_ms'					=> 'lat',
				'lon_ms'					=> 'lon',
				'district'					=> 'district',
				'state'						=> 'state',
				'cwtav'						=> 'cwtav',
				'i_area'					=> 'i_area',
//謎			'couponlimitstatus'			=>' ?????',
				'couponautoreload'			=> 'coupon',
				'coupon_end'				=> 'coupon',
				'coupon_start'				=> 'coupon',
				'coupon_weekend'			=> 'coupon',
				'coupon_caution'			=> 'coupon_caution',
				'lunch_coupon_caution'		=> 'lunch_coupon_caution',
				'lunch_coupon_end'			=> 'value',
				'lunch_coupon_start'		=> 'value',
				'lunch_couponautoreload'	=> 'value',
//謎			'lunch_couponlimitstatus'	=> '?????',
				'lunch_keywords'			=> 'non_c_value',
				'lunch_pr50'				=> 'lunch',
				'lunch_menu_tax'			=> 'value',
				'lunch_image_l'				=> 'attribute',
				'lunch_image_v'				=> 'attribute',
				'lunchmenu'					=> 'value',
				'railway_line'				=> 'railway',
				'railway_station'			=> 'railway',
				'image_l'					=> 'attribute',
				'image_t'					=> 'attribute',
				'image_v'					=> 'attribute',
				'image_x'					=> 'attribute',
				'lunch_f'					=> 'flag',
				'lunch_admin_status'		=> 'flag',
				'lunchtime_f'				=> 'flag',
				'lunch_coupon_f'			=> 'flag',
				'lunch_bbs_f'				=> 'flag',
				'CLT001'					=> 'flag',
				'coupon_f'					=> 'flag',
				'i_coupon_f'				=> 'flag',
				'sp_coupon'					=> 'flag',
				'post_f'					=> 'flag',
				'bbs_f'						=> 'flag',
				'SVF015'					=> 'flag',
				'SVF045'					=> 'flag',
				'SVF050'					=> 'flag',
				'SVF051'					=> 'flag',
				'SVF052'					=> 'flag',
				'SVF016'					=> 'flag',
				'SVF053'					=> 'flag',
				'new'						=> 'flag',
				'renew'						=> 'flag',
				'SVF072'					=> 'flag',
				'CLT013'					=> 'flag',
				'CLT014'					=> 'flag',
				'astel_f'					=> 'flag',
				'reservation_f'				=> 'flag',
//謎			'reservestatusnow'			=> '?????????',
				'coupon'					=> 'coupon_content',
				'lunch_coupon'				=> 'lunch_coupon_content',
				'lunch_image_ps'			=> 'lunch_image_ps',
				'image_ps'					=> 'image_ps',
				'image_pm'					=> 'image_pm',
				'thumbnail_f'				=> 'thumbnail_f',
				'gold_f'					=> 'gold_f',
				'new_mark'					=> 'mark',
				'delete_date'				=> 'delete_date',
				'store_hours'				=> 'store_hours',
				'specialty'					=> 'specialty',
				'topmenutab'				=> 'value',
				'textbanner'				=> 'flag',
				'textbanner_mobile'			=> 'flag',
				'image_w'					=> 'image_w',
				'ctg_l'						=> 'category_l_p',
				'ctg'						=> 'category_p',
				'edb_l'						=> 'dish_l_p',
				'edb'						=> 'dish_p',
				'uri_keywords'				=> 'uri_key',
				'eco_f'						=> 'flag'
				
				);

//XML種類                                     XML名
$_XML   = array('category'					=> 'rest',
				'keywords'					=> 'rest',
				'brandid'					=> 'rest',
				'note'						=> 'rest',
				'www'						=> 'rest',
				'textbanner_pr50'			=> 'rest',
				'textbanner_mobile_pr50'	=> 'rest',
				'email'						=> 'rest',
				'address'					=> 'rest',
				'title'						=> 'rest',
				'kana'						=> 'rest',
				'store_hours'				=> 'rest',
				'holiday'					=> 'rest',
				'id'						=> 'rest',
				'link'						=> 'rest',
				'parking'					=> 'rest',
				'parking_type'				=> 'rest',
				'parking_note'				=> 'rest',
				'tel'						=> 'rest',
				'fax'						=> 'rest',
				'tel_note'					=> 'rest',
				'fax_note'					=> 'rest',
				'pr50'						=> 'rest',
				'pr200'						=> 'rest',
				'start_date'				=> 'rest',
				'upadate_date'				=> 'rest',
				'delete_date'				=> 'rest',
				'siteupdate_date'			=> 'rest',
				'seat_num'					=> 'rest',
				'capacity'					=> 'rest',
				'capacity_standup'			=> 'rest',
				'station'					=> 'rest',
				'station_gate'				=> 'rest',
				'station_name'				=> 'rest',
				'station_note'				=> 'rest',
				'walk'						=> 'rest',
				'access'					=> 'rest',
				'budget1'					=> 'rest',
				'budget2'					=> 'rest',
				'budget3'					=> 'rest',
				'budget4'					=> 'rest',
				'budget5'					=> 'rest',
				'service_fee'				=> 'rest',
				'charge'					=> 'rest',
				'credit_card'				=> 'rest',
				'menu'						=> 'rest_menu',
				'menu1'						=> 'rest_menu',
				'menu2'						=> 'rest_menu',
				'menu3'						=> 'rest_menu',
				'menu4'						=> 'rest_menu',
				'menu5'						=> 'rest_menu',
				'menu6'						=> 'rest_menu',
				'menu7'						=> 'rest_menu',
				'menu8'						=> 'rest_menu',
				'menu_tax'					=> 'rest_menu',
				'lat_ms'					=> 'rest',
				'lon_ms'					=> 'rest',
				'district'					=> 'rest',
				'state'						=> 'rest',
				'cwtav'						=> 'rest',
				'i_area'					=> 'rest',
//謎			'couponlimitstatus'			=> '?????',
				'couponautoreload'			=> 'rest',
				'coupon_end'				=> 'rest',
				'coupon_start'				=> 'rest',
				'coupon_weekend'			=> 'rest',
				'coupon_caution'			=> 'rest',
				'lunch_coupon_caution'		=> 'rest',
				'lunch_coupon_end'			=> 'rest',
				'lunch_coupon_start'		=> 'rest',
				'lunch_couponautoreload'	=> 'rest',
//謎			'lunch_couponlimitstatus'	=> '?????',
				'lunch_keywords'			=> 'rest',
				'lunch_pr50'				=> 'rest',
				'lunch_menu_tax'			=> 'rest_menu',
				'lunch_image_l'				=> 'rest',
				'lunch_image_v'				=> 'rest',
				'lunchmenu'					=> 'rest_menu',
				'railway_line'				=> 'rest',
				'railway_station'			=> 'rest',
				'image_l'					=> 'rest',
				'image_t'					=> 'rest',
				'image_v'					=> 'rest',
				'image_x'					=> 'rest',
				'lunch_f'					=> 'rest',
				'lunch_admin_status'		=> 'rest',
				'lunchtime_f'				=> 'rest',
				'lunch_coupon_f'			=> 'rest',
				'lunch_bbs_f'				=> 'rest',
				'CLT001'					=> 'rest',
				'coupon_f'					=> 'rest',
				'i_coupon_f'				=> 'rest',
				'sp_coupon'					=> 'rest',
				'post_f'					=> 'rest',
				'bbs_f'						=> 'rest',
				'SVF015'					=> 'rest',
				'SVF045'					=> 'rest',
				'SVF050'					=> 'rest',
				'SVF051'					=> 'rest',
				'SVF052'					=> 'rest',
				'SVF016'					=> 'rest',
				'SVF053'					=> 'rest',
				'new'						=> 'rest',
				'renew'						=> 'rest',
				'SVF072'					=> 'rest',
				'CLT013'					=> 'rest',
				'CLT014'					=> 'rest',
				'astel_f'					=> 'rest',
				'reservation_f'				=> 'rest',
//謎			'reservestatusnow'			=> '?????????',
				'coupon'					=> 'rest',
				'lunch_coupon'				=> 'rest',
				'lunch_image_ps'			=> 'rest',
				'image_ps'					=> 'rest',
				'image_pm'					=> 'rest',
				'thumbnail_f'				=> 'rest',
				'gold_f'					=> 'rest',
				'new_mark'					=> 'rest',
				'delete_date'				=> 'rest',
				'store_hours'				=> 'rest',
				'specialty'					=> 'rest',
				'topmenutab'				=> 'rest',
				'textbanner'				=> 'rest',
				'textbanner_mobile'			=> 'rest',
				'image_w'					=> 'rest',
				'ctg_l'						=> 'rest',
				'ctg'						=> 'rest',
				'edb_l'						=> 'rest',
				'edb'						=> 'rest',
				'uri_keywords'				=> 'rest',
				'eco_f'						=> 'rest'
				
				);


//WORD                                    XML名
$_WORD  = array('SVF063'					=> 'nomalflag',
				'SVF06302'					=> 'nomalflag',
				'SVF027'					=> 'nomalflag',
				'SVF028'					=> 'nomalflag',
				'SVF029'					=> 'nomalflag',
				'SVF049'					=> 'nomalflag',
				'EQP1600'					=> 'nomalflag',
				'EQP1601'					=> 'nomalflag',
				'EQP1602'					=> 'nomalflag',
				'EQP1603'					=> 'nomalflag',
				'CLT003'					=> 'nomalflag',
				'CLT004'					=> 'nomalflag',
				'CLT'						=> 'cltflag',
				'CTG'						=> 'ctgflag',
				'EDB'						=> 'edbflag',
				'EQP'						=> 'eqpflag',
				'EQD'						=> 'eqdflag',
				'LCT'						=> 'lctflag',
				'LED'						=> 'ledflag',
				'LEQ'						=> 'leqflag',
				'TEDB'						=> 'tedbflag',
				'BDT'						=> 'bdtflag',
				'SLP'						=> 'slpflag',
				'AREAS'						=> 'areasflag',
				'RF'						=> 'rfcode',
				'STA014'					=> 'shopstatusnow',
				'STA016'					=> 'boardstatusnow',
				'STA025'					=> 'kansoustatus',
				'STA019'					=> 'reservestatusnow',
				'STA017'					=> 'couponstatusnow',
				'CLT005'					=> 'stop_f',
				'SVF011'					=> 'hotel_f',
				'SVF009'					=> 'board_f',
				'SVF012'					=> 'ekipara',
				'SVF013'					=> 'yosimoto',
				'STA022'					=> 'couponlimitstatus',
				'STA029'					=> 'boardstatus',
				'OCTG'						=> 'category_code'
				
				
				);


//XMLアトリビュート名
$_ATTRIBUTE['www'][0] = 'URL';
$_ATTRIBUTE['link'][0] = 'URL';
$_ATTRIBUTE['parking_type'][0] = 'TYPE';
$_ATTRIBUTE['district'][0] = 'CODE';
$_ATTRIBUTE['state'][0] = 'CODE';
$_ATTRIBUTE['cwtav'][0] = 'CODE';
$_ATTRIBUTE['i_area'][0] = 'CODE';
$_ATTRIBUTE['lunch_image_l'][0] = 'URL';
$_ATTRIBUTE['lunch_image_v'][0] = 'URL';
$_ATTRIBUTE['railway_line'][0] = 'TYPE';
$_ATTRIBUTE['railway_station'][0] = 'TYPE';
$_ATTRIBUTE['image_l'][0] = 'URL';
$_ATTRIBUTE['image_t'][0] = 'URL';
$_ATTRIBUTE['image_v'][0] = 'URL';
$_ATTRIBUTE['image_x'][0] = 'URL';
$_ATTRIBUTE['coupon'][0] = 'ORDER';
$_ATTRIBUTE['lunch_coupon'][0] = 'ORDER';
$_ATTRIBUTE['lunch_image_ps'][0] = 'ORDER';
$_ATTRIBUTE['lunch_image_ps'][1] = 'URL';
$_ATTRIBUTE['image_ps'][0] = 'ORDER';
$_ATTRIBUTE['image_ps'][1] = 'URL';
$_ATTRIBUTE['image_ps'][2] = 'CAPTION';
$_ATTRIBUTE['image_pm'][0] = 'NO';
$_ATTRIBUTE['image_pm'][1] = 'TYPE';
$_ATTRIBUTE['image_pm'][2] = 'URL';
$_ATTRIBUTE['image_pm'][3] = 'CAPTION';
$_ATTRIBUTE['image_w'][0] = 'ENABLE';
$_ATTRIBUTE['image_w'][1] = 'URL';
$_ATTRIBUTE['ctg_l'][0] = 'ORDER';
$_ATTRIBUTE['ctg_l'][1] = 'CODE';
$_ATTRIBUTE['ctg'][0] = 'ORDER';
$_ATTRIBUTE['ctg'][1] = 'CODE';
$_ATTRIBUTE['edb_l'][0] = 'ORDER';
$_ATTRIBUTE['edb_l'][1] = 'CODE';
$_ATTRIBUTE['edb'][0] = 'ORDER';
$_ATTRIBUTE['edb'][1] = 'CODE';


$gid = '';
$echo2html = '';

//引数があれば、その値を使用する
if(!empty($argv[1])){
	
	for($i = 1; $i < $argc; $i++){
		
		$gid[0] = trim($argv[$i]);
	}
	
//引数が無い場合はCATなどで渡された値を使用する
} else {

	while(($line = fgets(STDIN))){
		if(preg_match("/^([a-zA-Z0-9]+)/", $line, $match)){
			$gid[] = trim($match[1]);
		}
	}
}

if($gid != ''){
	for($freq = 0; $freq < count($gid); $freq++){
		
		unset($word);
		unset($tmp);
		unset($delete);
		$no_data = 1;
		$rs_search_flag = 'delete';
		$IDS = '';
		
		$fpo = @fopen(RS_SEARCH_HOME . "/" . substr(md5($gid[$freq]), 0, 2) . "/" . $gid[$freq] . ".xml", "r");
		if(!file_exists(XML_HOME . "/rest/" . substr(md5($gid[$freq]), 0, 2) . "/" . $gid[$freq] . ".xml")){
		    $no_data = 0;
		}
		if($no_data == 1){
			
			while(($line_rs = @fgets($fpo))){
				
				if(preg_match("/(ENTITY rest SYSTEM)/", $line_rs)){
					$check = preg_match("/(ENTITY rest SYSTEM)/", $line_rs, $match_res_rs);
					$IDS = trim($match_res_rs[1]);
				}
				
			}
			if($IDS != ''){
				$rs_search_flag = 'update';
			}
			@fclose($fpo);
		}
		
		for($i = 0; $i < count($rest_seed); $i++){
			
			$xml[$i] = @file_get_contents( XML_HOME . "/" . $rest_seed[$i] . "/" . substr(md5($gid[$freq]), 0, 2) . "/" . $gid[$freq] . ".xml") or $no_data = 0;
			
			if($no_data == 1){
				$vals = "";
				$index = "";
				$TEMPO_ID = $gid[$freq];
				$START_DATE_NUM = '';
				$DELETE_DATE_NUM = '';
				$category_num = 0;
				$tmp['non_thumb_f'] = 1;
				
				$parser = xml_parser_create();
				xml_parse_into_struct($parser, $xml[$i], $vals, $index);
				xml_parser_free($parser);
				
				$datas[$rest_seed[$i]]['index'] = $index;
				$datas[$rest_seed[$i]]['vals'] = $vals;
			}
		}
		
		if($no_data == 1){
			
			$datas['words'] = explode(" ", trim($datas['rest_word']['vals'][($datas['rest_word']['index']['WORD'][0])]['value']));
		
		
			foreach($_TAG as $key => $value){
				for($i = 0; $i < count($datas[($_XML[$key])]['index'][$value]); $i++){
					
					//ロジックナンバ（バリュー値を取るだけ）
					if($_LOGIC[$key] == 'value'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							$word .= $key . "\t" . e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']) . "\n";
							if($key == 'title'){
								$delete[$key] = e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']);
							}
						}
					}
					//ロジックナンバ（アトリビュート値を１つ取るだけ）
					if($_LOGIC[$key] == 'attribute'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key]){
							$word .= $key . "\t" . e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])]) . "\n";
							if($key == 'link'){
								$delete[$key] = e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])]);
							}
						}
					}
					//ロジックナンバ（NULLなら'--'）
					if($_LOGIC[$key] == 'value_haihun'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key]){
							
							if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
								$tmp[$key] = e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']);
							} else {
								$tmp[$key] = '--';
							}
						}
					}
					//ロジックナンバ（バリュー値を取ってカンマを消す）
					if($_LOGIC[$key] == 'non_c_value'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							$word .= $key . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（store_hours）
					if($_LOGIC[$key] == 'store_hours'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							$word .= $key . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（address）
					if($_LOGIC[$key] == 'address'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							$word .= $key . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（category）
					if($_LOGIC[$key] == 'category_non_c'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							$word .= $key . "\t" . e(preg_replace("/,|，/", " ", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（keywords）
					if($_LOGIC[$key] == 'keywords_non_c'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							$word .= $key . "\t" . e(preg_replace("/,|，/", " ", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（アトリビュートの値がNULLなら'--'）
					if($_LOGIC[$key] == 'attribute_haihun'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key]){
							if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] != ""){
								$tmp[$key] = e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])]);
							} else {
								$tmp[$key] = '--';
							}
							
						}
					}
					//ロジックナンバ（TELデータ）
					if($_LOGIC[$key] == 'tel'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							if(!isset($tmp[$key])){
								$tmp[$key] = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'];
							}
						}
					}
					//ロジックナンバ（FAXデータ）
					if($_LOGIC[$key] == 'fax'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key]){
							if(!isset($tmp[$key])){
								$tmp[$key] = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'];
							}
						}
					}
					//ロジックナンバ（HOLIDAYデータ）
					if($_LOGIC[$key] == 'holiday_all'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							
							$tmp[$key] .= (empty($tmp[$key]) ? "" : " ") . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']));
						}
					}
					//ロジックナンバ（パーキング）
					if($_LOGIC[$key] == 'parking_type'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] != ""){
							if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] == 1){
								$word .= $key . "\tC\n";
							} else {
								$word .= $key . "\tO\n";
							}
						}
					}
					//ロジックナンバ（LUNCHデータ）
					if($_LOGIC[$key] == 'lunch'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'LUNCH'){
							$word .= $key . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（SALES POINTSデータ）
					if($_LOGIC[$key] == 'sales_points'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'SALES_POINTS'){
							$word .= $key . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（DATEデータ）
					if($_LOGIC[$key] == 'date'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'DATE'){
							$word .= $key . "\t" . e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']) . "\n";
						}
					}
					//ロジックナンバ（ACCESSデータ）
					if($_LOGIC[$key] == 'access_non_c'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'ACCESS'){
							if(!isset($tmp[$key])){
								$tmp[$key] = e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']));
							}
							//$word .= $key . "\t" . e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']) . "\n";
						}
					}
					//ロジックナンバ（ACCESSデータ）
					if($_LOGIC[$key] == 'access'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'ACCESS'){
							if(!isset($tmp[$key])){
								$tmp[$key] = e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']);
							}
							//$word .= $key . "\t" . e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']) . "\n";
						}
					}
					//ロジックナンバ（WALKデータ）
					if($_LOGIC[$key] == 'walk'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'ACCESS'){
							if(!isset($tmp[$key])){
								$tmp[$key] = e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']));
								//$word .= $key . "\t" . e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']) . "\n";
								$walknum = e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']);
								if(preg_match("/([.0-9]+)時間([.0-9]+)分?$/", $walknum, $match_res)){
									$tmp['walk_min'] = ($match_res[1] * 60) + $match_res[2];
									$tmp['walk_type'] = preg_replace("/([.0-9]+)時間([.0-9]+)分?$/", '', $walknum);
								} else if(preg_match("/([.0-9]+)分?$/", $walknum, $match_res)){
									$tmp['walk_min'] = $match_res[1];
									$tmp['walk_type'] = preg_replace("/([.0-9]+)分?$/", '', $walknum);
								} else {
									$tmp['walk_min'] = preg_replace("/[^.0-9]/", '', $walknum);
									$tmp['walk_type'] = preg_replace("/[.0-9]/", '', $walknum);
								}
							}
						}
					}
					//ロジックナンバ（DISTRICTデータ）
					if($_LOGIC[$key] == 'district'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key]){
							$check = preg_match("/AREA(\d*)/", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])], $match);
							$word .= $key . "\t" . e($match[1]) . "\n";
							$delete[$key] = e($match[1]);
						}
					}
					//ロジックナンバ（STATEデータ）
					if($_LOGIC[$key] == 'state'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key]){
							$check = preg_match("/PREF(\d*)/", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])], $match);
							$word .= $key . "\t" . intval(e($match[1])) . "\n";
						}
					}
					//ロジックナンバ（CWTAVデータ）
					if($_LOGIC[$key] == 'cwtav'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key]){
							$check = preg_match("/CWTAV(\d*)/", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])], $match);
							$word .= $key . "\t" . e($match[1]) . "\n";
						}
					}
					//ロジックナンバ（IAREAデータ）
					if($_LOGIC[$key] == 'i_area'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key]){
							$check = preg_match("/IAREA(\d*)/", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])], $match);
							$word .= $key . "\t" . intval($match[1]) . "\n";
						}
					}
					//ロジックナンバ（COUPONデータ）
					if($_LOGIC[$key] == 'coupon'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'COUPON'){
							$word .= $key . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（COUPON CAUTIONデータ）
					if($_LOGIC[$key] == 'coupon_caution'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'COUPON'){
							$tmp['coupon_caution'] .= (!empty($tmp['coupon_caution']) ? "," : "") . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']));
						}
					}
					//ロジックナンバ（LUNCH_COUPON CAUTIONデータ）
					if($_LOGIC[$key] == 'lunch_coupon_caution'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'COUPON'){
							$tmp['lunch_coupon_caution'] .= (!empty($tmp['lunch_coupon_caution']) ? "," : "") . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value']));
						}
					}
					//ロジックナンバ（RAILWAY_TRACKSデータ）
					if($_LOGIC[$key] == 'railway'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'RAILWAY_TRACKS'){
							$type = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])];
							if($type == 'SVF017'){
								$name = "ensen";
							} else if ($type == 'SVF033'){
								$name = "hankyu";
							} else if ($type == 'SVF032'){
								$name = "hanshin";
							} else if ($type == 'SVF059'){
								$name = "meitetsu";
							} else if ($type == 'SVF031'){
								$name = "nankai";
							} else if ($type == 'SVF056'){
								$name = "tokyu";
							} else if ($type == 'SVF070'){
								$name = "seibu";
							} else if ($type == 'SVF071'){
								$name = "kintetsu";
							} else if ($type == 'SVF078'){
								$name = "keio";
							} else if ($type == 'SVF062'){
								$name = "hiroden";
							}
							
							$word .= $name . "_" . str_replace("railway_", "", $key) . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
							//20070319 NOTEのSVF033の問題で無し
							//$tmp[$datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])]] = 1;
							
						}
					}
					//ロジックナンバ（FLAGSデータ）
					if($_LOGIC[$key] == 'flag'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'FLAGS'){
							if($key == 'coupon_f'){
								$word .= $key . "\t1\n";
								$tmp['SVF004'] = 1;
							} else {
								$word .= $key . "\t1\n";
							}
						}
					}
					//ロジックナンバ（COUPON CONTENTデータ）
					if($_LOGIC[$key] == 'coupon_content'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'COUPON'){
							$order = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] + 1;
							$word .= $key . $order . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（LUNCH COUPON CONTENTデータ）
					if($_LOGIC[$key] == 'lunch_coupon_content'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'COUPON'){
							$order = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] + 1;
							$word .= $key . $order . "\t" . e(preg_replace("/,|，/", "", $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'])) . "\n";
						}
					}
					//ロジックナンバ（LUNCH IMAGE SHOPデータ）
					if($_LOGIC[$key] == 'lunch_image_ps'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'IMAGE'){
							$order = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] + 1;
							$word .= $key . $order . "\t" . oc($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][1])]) . "\n";
						}
					}
					//ロジックナンバ（IMAGE SHOPデータ）
					if($_LOGIC[$key] == 'image_ps'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'IMAGES'){
							$order = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] + 1;
							$word .= $key . $order . "\t" . e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][1])]) . "\n";
							if(!empty($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][2])])){
								$word .= "ps_caption" . $order . "\t" . oc($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][2])]) . "\n";
							}
						}
					}
					//ロジックナンバ（IMAGE SHOPデータ）
					if($_LOGIC[$key] == 'image_pm'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'IMAGES'){
							$no    = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] + 1;
							$type  = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][1])];
							$type = (($type == 0) ? 'a' : 'b');
							if(!empty($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][2])])){
								$word .= $key . $no . "_" . $type . "\t" . oc($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][2])]) . "\n";
							}
							if(!empty($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][3])])){
								$word .= "pm_caption" . $no . "_" . $type . "\t" . oc($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][3])]) . "\n";
							}
						}
					}
					//ロジックナンバ（サムネイル画像無しデータ）
					if($_LOGIC[$key] == 'thumbnail_f'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'FLAGS' &&
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['tag'] == 'THUMBNAIL_F'){
						   $tmp['non_thumb_f'] = 0;
						}
					}
					//ロジックナンバ（ベストセレクトフラグデータ）
					if($_LOGIC[$key] == 'gold_f'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'FLAGS' &&
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['tag'] == 'BEST_F'){
							$tmp['gold_f'] = 1;
						}
					}
					//ロジックナンバ（NEW_MARK_DATEデータ）
					if($_LOGIC[$key] == 'mark'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'DATE' &&
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['tag'] == 'START_DATE'){
							
							$new_mark_date = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'];
							
							$date_year = substr($new_mark_date, 0, 4);
							$date_month = substr($new_mark_date, 5, 2);
							$date_day  = substr($new_mark_date, 8, 2);
							$date_hour = substr($new_mark_date, 11, 2);
							$date_minute = substr($new_mark_date, 14, 2);
							$date_second = substr($new_mark_date, 17, 2);
							
							$nowtimes = mktime($date_hour, $date_minute, $date_second, $date_month, $date_day, $date_year);
							
							$tmp['new_date'] = date("Y-m-d", strtotime("-28 day", $nowtimes));
							
							$START_DATE_NUM = date("YmdHis", strtotime("-29 day", $nowtimes));
							
							$cmp1day = strtotime("-21 day", $nowtimes);
							if(date("YmdHis", $cmp1day) > date("YmdHis", time())){
								$timestamp_new_mark = $cmp1day;
							} else {
								$timestamp_new_mark = time();
							}
							
							if(substr($TEMPO_ID, 0, 1) == 2){
								$timestamp_new_mark = strtotime("-5 year", $timestamp_new_mark);
								$tmp['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
								$delete['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
							} else if(substr($TEMPO_ID, 0, 1) == 3){
								$timestamp_new_mark = strtotime("-10 year", $timestamp_new_mark);
								$tmp['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
								$delete['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
							} else {
								$tmp['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
								$delete['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
							}
						}
					}
					//ロジックナンバ（DELETE_DATEデータ）
					if($_LOGIC[$key] == 'delete_date'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'DATE' &&
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['tag'] == 'DELETE_DATE'){
							
							$new_mark_date = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'];
							
							$date_year = substr($new_mark_date, 0, 4);
							$date_month = substr($new_mark_date, 5, 2);
							$date_day  = substr($new_mark_date, 8, 2);
							$date_hour = substr($new_mark_date, 11, 2);
							$date_minute = substr($new_mark_date, 14, 2);
							$date_second = substr($new_mark_date, 17, 2);
							
							$nowtimes = mktime($date_hour, $date_minute, $date_second, $date_month, $date_day, $date_year);
							
							$DELETE_DATE_NUM = date("YmdHis", $nowtimes);
							
						}
					}
					//ロジックナンバ（latitudeデータ）
					if($_LOGIC[$key] == 'lat'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							
							$tmp['lat_ms'] = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'];
							
							//$g = str_pad($tmp['lat'], 9, '0', STR_PAD_LEFT);
							//$d = substr($g, 0, 3);
							//$m = substr($g, 3, 2);
							//$s = substr($g, 5, 4) / 100;
							//$tmp['lat_ms'] = intval((($d * 60 + $m) * 60 + $s) * 1000);
							
							$ms = $tmp['lat_ms'];
							
							$d = (int)($ms / 3600000);
							$m = (int)($ms % 3600000 / 60000);
							$s = (int)($ms % 60000 / 10);
							$tmp['lat'] = sprintf("%d%02d%04d", $d, $m, $s);
							
							//$g = $tmp['lat_ms'] / 1000;
							//$s_s = $g - intval($g);
							//$s = $g % 60 + $s_s;
							//$m = ($g / 60) % 60;
							//$d = ($g / 60) / 60;
							
							//$s = str_pad(intval($s * 100), 4, '0', STR_PAD_LEFT);
							//$m = str_pad(intval($m), 2, '0', STR_PAD_LEFT);
							//$d = str_pad(intval($d), 3, '0', STR_PAD_LEFT);
							
							//$tmp['lat'] = $d . $m . $s;
							//$tmp['lat'] = intval($tmp['lat']);
							
						}
					}
					//ロジックナンバ（longitudeデータ）
					if($_LOGIC[$key] == 'lon'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != ""){
							
							$tmp['lon_ms'] = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'];
							
							//$g = str_pad($tmp['lon'], 9, '0', STR_PAD_LEFT);
							//$d = substr($g, 0, 3);
							//$m = substr($g, 3, 2);
							//$s = substr($g, 5, 4) / 100;
							//$tmp['lon_ms'] = intval((($d * 60 + $m) * 60 + $s) * 1000);
							
							$ms = $tmp['lon_ms'];
							
							$d = (int)($ms / 3600000);
							$m = (int)($ms % 3600000 / 60000);
							$s = (int)($ms % 60000 / 10);
							$tmp['lon'] = sprintf("%d%02d%04d", $d, $m, $s);
							
							//$g = $tmp['lon_ms'] / 1000;
							//$s_s = $g - intval($g);
							//$s = $g % 60 + $s_s;
							//$m = ($g / 60) % 60;
							//$d = ($g / 60) / 60;
							
							//$s = str_pad(intval($s * 100), 4, '0', STR_PAD_LEFT);
							//$m = str_pad(intval($m), 2, '0', STR_PAD_LEFT);
							//$d = str_pad(intval($d), 3, '0', STR_PAD_LEFT);
							
							//$tmp['lon'] = $d . $m . $s;
							//$tmp['lon'] = intval($tmp['lon']);
							
						}
					}
					//ロジックナンバ（specialtyデータ）
					if($_LOGIC[$key] == 'specialty'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'CATEGORIES'){
							$category_num += 1;
						}
					}
					//ロジックナンバ（image_wデータ）
					if($_LOGIC[$key] == 'image_w'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])] != 0 &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'IMAGES'){
							$word .= $key . "\t" . e($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][1])]) . "\n";
							$tmp['use_wide'] = 1;
						}
					}
					//ロジックナンバ（category_lデータ）
					if($_LOGIC[$key] == 'category_l_p'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'CATEGORIES'){
							$code_tmp = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][1])];
							$order_tmp = (intval($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])]) + 1);
							$word .= $code_tmp . "\t" . $order_tmp . "\n";
						}
					}
					//ロジックナンバ（categoryデータ）
					if($_LOGIC[$key] == 'category_p'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'CATEGORIES'){
							$code_tmp = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][1])];
							$order_tmp = (intval($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])]) + 1);
							$word .= $code_tmp . "\t" . $order_tmp . "\n";
						}
					}
					//ロジックナンバ（dishデータ）
					if($_LOGIC[$key] == 'dish_l_p'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'DISHES'){
							$code_tmp = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][1])];
							$order_tmp = (intval($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])]) + 1);
							$word .= $code_tmp . "\t" . $order_tmp . "\n";
						}
					}
					//ロジックナンバ（dishデータ）
					if($_LOGIC[$key] == 'dish_p'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'DISHES'){
							$code_tmp = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][1])];
							$order_tmp = (intval($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['attributes'][($_ATTRIBUTE[$key][0])]) + 1);
							$word .= $code_tmp . "\t" . $order_tmp . "\n";
						}
					}
					//ロジックナンバ（uri_keywordsデータ）
					if($_LOGIC[$key] == 'uri_key'){
						if($datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['level'] == $_LEVEL[$key] && 
						   $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'] != "" &&
						   $datas[($_XML[$key])]['vals'][(($datas[($_XML[$key])]['index'][$value][$i]) - 1)]['tag'] == 'SALES_POINTS'){
							$uri_keyword = '';
							$uris = '';
							$uri_keyword = $datas[($_XML[$key])]['vals'][($datas[($_XML[$key])]['index'][$value][$i])]['value'];
							$uris = explode(',', $uri_keyword);
							if(!empty($uris)){
								for($k = 0; $k < 3; $k++){
									if($uris[$k] === ''){
										$tmp['uri_keyword' . ($k + 1)] = ''; 
									} else {
										$tmp['uri_keyword' . ($k + 1)] = trim($uris[$k]); 
									}
								}
							}
						}
					}
				}
			}

			foreach($_WORD as $key => $value){
				if($value == 'nomalflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$key] = 1;
						}
					}
				}
//				if($value == 'ctgflag'){
//					for($i = 0; $i < count($datas['words']); $i++){
//						if(preg_match("/^CTG[0-9]{3}$/", $datas['words'][$i])){
//							$tmp[($datas['words'][$i])] = 1;
//						}
//					}
//				}
				if($value == 'cltflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^CLT[0-9]{3}$/", $datas['words'][$i])){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
//				if($value == 'edbflag'){
//					for($i = 0; $i < count($datas['words']); $i++){
//						if(preg_match("/^EDB[0-9]{4}$/", $datas['words'][$i]) && $datas['words'][$i] != 'EDB0000'){
//							$tmp[($datas['words'][$i])] = 1;
//						}
//					}
//				}
				if($value == 'eqpflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^EQP[0-9]{1,}$/", $datas['words'][$i]) && $datas['words'][$i] != 'EQP00000' &&
							$tag != 'EQP1600' &&
							$tag != 'EQP1601' &&
							$tag != 'EQP1602' &&
							$tag != 'EQP1603'){
							
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'eqdflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^EQD[0-9]{1,}$/", $datas['words'][$i]) && $datas['words'][$i] != 'EQD00000'){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'lctflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^LCT[0-9]{1,}$/", $datas['words'][$i]) && $datas['words'][$i] != 'LCT0000'){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'ledflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^LED[0-9]{1,}$/", $datas['words'][$i]) && $datas['words'][$i] != 'LED0000'){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'leqflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^LEQ[0-9]{1,}$/", $datas['words'][$i]) && $datas['words'][$i] != 'LEQ00000'){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'tedbflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^TEDB[0-9]{1,}$/", $datas['words'][$i]) && $datas['words'][$i] != 'TEDB0000'){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'bdtflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^BDT[0-9]{5}$/", $datas['words'][$i])){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'slpflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^SLP[0-9]{1,}$/", $datas['words'][$i]) && $datas['words'][$i] != 'SLP00000'){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'areasflag'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^AREAS[0-9]{4}$/", $datas['words'][$i])){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'rfcode'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^[A-Z][A-Z0-9]{1,15}$/", $datas['words'][$i]) && 
						   !preg_match("/^CTG[0-9]+$/", $datas['words'][$i]) && 
						   !(preg_match("/^EDB[0-9]+$/", $datas['words'][$i]) && 
						    !preg_match("/^EDB0000$/", $datas['words'][$i]))){
							$tmp[($datas['words'][$i])] = 1;
						}
					}
				}
				if($value == 'shopstatusnow'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'boardstatusnow'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'kansoustatus'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'reservestatusnow'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'couponstatusnow'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'stop_f'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'hotel_f'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'board_f'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'ekipara'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'yosimoto'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'couponlimitstatus'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'boardstatus'){
					for($i = 0; $i < count($datas['words']); $i++){
						if($datas['words'][$i] == $key){
							$tmp[$value] = 1;
						}
					}
				}
				if($value == 'category_code'){
					for($i = 0; $i < count($datas['words']); $i++){
						if(preg_match("/^OCTG([0-9]+)$/", $datas['words'][$i]) && !preg_match("/^OCTG([0-9]+)00$/", $datas['words'][$i])){
							$s = preg_match("/^OCTG([0-9]+)$/", $datas['words'][$i], $match);
							$tmp[$value] = intval($match[1]);
						}
					}
				}
			}
			
			if(empty($tmp['email'])){
				$tmp['email'] = '--';
			}
			if(empty($tmp['fax'])){
				$tmp['fax'] = '--';
			}
			if(empty($tmp['credit_card'])){
				$tmp['credit_card'] = '--';
			}
			
			if($category_num == 1){
				$tmp['specialty'] = 1;
			}
			if($DELETE_DATE_NUM == ''){
				$DELETE_DATE_NUM = '99999999999999';
			}
			
			if(preg_match("/^i([a-zA-Z0-9]*)$/", $TEMPO_ID)){
				$tmp['subject'] = 'delete';
				$delete['subject'] = 'delete';
			} else if($START_DATE_NUM <= date("YmdHis", time()) && $DELETE_DATE_NUM > date("YmdHis", time()) && $tmp['stop_f'] != 1 ){
				$tmp['subject'] = 'update';
				$tmp['change'] = 1;
			} else if($DELETE_DATE_NUM < date("YmdHis", time()) || $tmp['stop_f'] == 1 ){
				$tmp['subject'] = 'delete';
				$delete['subject'] = 'delete';
			}
			
			
			//echo $START_DATE_NUM . ":" . date("YmdHis", time()) . "\n";
			//echo $DELETE_DATE_NUM . ":" . date("YmdHis", time()) . "\n";
			//echo $tmp['stop_f'] . ":stop?\n\n";
			//
			//echo $tmp['shopstatusnow'] . ":shopstatesu\n";
			
			$tmp['station'] = $tmp['station'] . $tmp['station_name'];
			
			if(preg_match("/^3/", $TEMPO_ID)){
				$tmp['access'] = $tmp['station'];
				$tmp['station'] = $tmp['station_name'];
			}
			
			unset($tmp['SVF015']);
			unset($tmp['SVF045']);
			unset($tmp['SVF050']);
			unset($tmp['SVF051']);
			unset($tmp['SVF052']);
			unset($tmp['SVF016']);
			unset($tmp['SVF053']);
			unset($tmp['SVF072']);
			unset($tmp['CLT013']);
			unset($tmp['CLT014']);
			unset($tmp['CLT015']);
			unset($tmp['CLT001']);
			
			if(!isset($tmp['date'])){
				if(substr($TEMPO_ID, 0, 1) == 2){
					$timestamp_new_mark = strtotime("-5 year", time());
					$tmp['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
					$delete['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
				} else if(substr($TEMPO_ID, 0, 1) == 3){
					$timestamp_new_mark = strtotime("-10 year", time());
					$tmp['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
					$delete['date'] = date("Y-m-d", $timestamp_new_mark) . 'T' . date("H:i:s+09:00", $timestamp_new_mark);
				} else {
					$tmp['date'] = date("Y-m-d", time()) . 'T' . date("H:i:s+09:00", time());
					$delete['date'] = date("Y-m-d", time()) . 'T' . date("H:i:s+09:00", time());
				}
			}
			
			
			
			if(!is_dir(OUTPUTDIR . "/" . substr(md5($gid[$freq]), 0, 2))){
				mkdir(OUTPUTDIR . "/" . substr(md5($gid[$freq]), 0, 2));
			}
			
			if($rs_search_flag == 'delete'){
				$tmp['subject'] = 'delete';
				$delete['subject'] = 'delete';
			}
			
			if($tmp['subject'] == 'delete'){
				
				$fp = fopen(OUTPUTDIR . "/" . substr(md5($gid[$freq]), 0, 2) . "/" . $gid[$freq] , "w");
				flock($fp, LOCK_EX);
				
				$echo2html .= substr(md5($gid[$freq]), 0, 2) . "/" . $gid[$freq] . "/delete\n";
				
				if(isset($delete)){
					foreach($delete as $key => $value){
						if(!empty($value)){
							$value = mb_ereg_replace(chr(0x0a), chr(0x0c), $value);
							$value = html_entity_decode($value);
							fwrite($fp, $key . "\t" . $value . "\n");
						}
					}
				}
				if(isset($tmp)){
					foreach($tmp as $key => $value){
						if(!empty($value) && preg_match("/^CLT([0-9]+)$/", $key)){
							$value = mb_ereg_replace(chr(0x0a), chr(0x0c), $value);
							$value = html_entity_decode($value);
							fwrite($fp, $key . "\t" . $value . "\n");
						}
					}
				}
				
				flock($fp, LOCK_UN);
				fclose($fp);
				
				
			} else {
				
				if($tmp['CLT006'] == 1 && $tmp['subject'] == 'update' && $tmp['date'] != '' && !empty($tmp['lat_ms']) && !empty($tmp['lon_ms'])){
					
					$fp = fopen(OUTPUTDIR . "/" . substr(md5($gid[$freq]), 0, 2) . "/" . $gid[$freq] , "w");
					flock($fp, LOCK_EX);
					
					$echo2html .= substr(md5($gid[$freq]), 0, 2) . "/" . $gid[$freq] . "/update\n";
					fwrite($fp, $word);
					if(isset($tmp)){
						foreach($tmp as $key => $value){
							if(!empty($value)){
								$value = mb_ereg_replace(chr(0x0a), chr(0x0c), $value);
								$value = html_entity_decode($value);
								fwrite($fp, $key . "\t" . $value . "\n");
							}
						}
					}
					flock($fp, LOCK_UN);
					fclose($fp);
				} else {
					fputs(STDERR,"[xml2word.php]NON subject value:" . $gid[$freq] . "\n");
				}
				
			}
			
			
		} else {
			fputs(STDERR,"[xml2word.php]ERROR! NO FILE DATA ID : " . $gid[$freq] . "\n");
		}
	}
	echo $echo2html;
}

//	category               // 11文字業態名
//	keywords               // 店舗キーワード
//	brandid                // ブランドID
//	note                   // 基本情報備考
//	www                    // お店のWebページのURL
//	textbanner_pr50        // 検索結果上位PR専用のPR文
//	textbanner_mobile_pr50 // モバイル版 検索結果上位PR専用のPR文
//	email                  // お店のEメールアドレス
//	address                // 住所
//	title                  // 店名
//	kana                   // 店名読み[カタカナ]
//	store_hours            // 営業時間
//	holiday                // 定休日
//	id                     // g番号
//	link                   // リンク先URL
//	parking                // 駐車場台数 [台]
//	parking_type           // 駐車場タイプ
//	parking_note           // 駐車場備考
//	tel                    // 電話番号
//	fax                    // 電話番号 (ファクシミリ)
//	tel_note               // 電話番号備考
//	fax_note               // 電話番号備考 (ファクシミリ)
//	pr50                   // 50文字PR文
//	pr200                  // 200文字PR文
//	start_date             // [未] 掲出開始日
//	upadate_date           // [未] 店舗情報更新日
//	delete_date            // [未] 削除年月日
//	siteupdate_date        // [未] 店舗頁更新日
//	seat_num               // 総席数 [席]
//	capacity               // 宴会キャパシティ [人]
//	capacity_standup       // 宴会キャパシティ [人] (立食時)
//	line                   // 路線名(現在無し)
//	station                // 路線名と駅名
//	station_gate           // 駅出口
//	station_name           // 駅名
//	station_note           // 駅備考
//	walk                   // 徒歩によるアクセス方法
//	walk_min               // 徒歩時間 [分]
//	walk_type              // 徒歩タイプ [バス, タクシーなど]
//	access                 // アクセス (discontinue)
//	budget1                // 平均予算 [円]
//	budget2                // 平均予算 [円] (宴会)
//	budget3                // 平均予算 [円] (昼の接待)
//	budget4                // 平均予算 [円] (夜の接待)
//	budget5                // 平均予算 [円] (ランチ)
//	service_fee            // サービス料
//	charge                 // チャージ料
//	credit_card            // 使用可能なクレジットカード
//	SVF027
//	SVF028
//	SVF029
//	SVF049
//	EQP1600                // 
//	EQP1601                // 
//	EQP1602                // 
//	EQP1603                // 
//	lunch_f                // ランチページあり(=1)
//	lunchtime_f            // ランチ時間営業
//	CLT001                 // 正会員
//	lunch_coupon_f         // ランチクーポンあり(=1)
//	lunch_bbs_f            // ランチお得掲示板あり(=1)
//	coupon_f               // クーポンあり
//	i_coupon_f             // 携帯クーポンあり
//	sp_coupon              // 携帯特別クーポンあり
//	post_f                 // 感想メールあり
//	bbs_f                  // お得掲示板あり(=1)
//	SVF015                 // 新着情報掲出中
//	SVF045                 // バリュープラン掲出中
//	SVF050                 // 忘新年会契約中
//	SVF051                 // 通常特集契約中
//	SVF052                 // 歓送迎会契約中
//	SVF063                 // ぐるなびプレミアム契約中
//	SVF016                 // 上位PR
//	SVF053                 // 携帯上位PR
//	new                    // new mark有
//	renew                  // renew mark有
//	SVF072                 // 口コミ
//	CLT013                 // 販促A会員
//	CLT014                 // 販促A'会員
//	astel_f                // 携帯掲出中
//	reservation_f          // 予約契約有
//	reservestatusnow       // 予約機能使用中
//	menu                   // メニュー内容 (名称,項目1,項目2,項目3)
//	menu1                  // メニュータブ[1]内容
//	menu2                  // メニュータブ[2]内容
//	menu3                  // メニュータブ[3]内容
//	menu4                  // メニュータブ[4]内容
//	menu5                  // メニュータブ[5]内容
//	menu6                  // メニュータブ[6]内容
//	menu7                  // メニュータブ[7]内容
//	menu8                  // メニュータブ[8]内容
//	menu_tax               // メニュー価格は消費税込み(=1)
//	lat_ms                 // 北緯 [ミリ秒]
//	lon_ms                 // 東経 [ミリ秒]
//	district               // 地域コード [3桁]
//	state                  // 都道府県コード [1縲鰀47]
//	cwtav                  // 市区町村コード [7桁]
//	i_area                 // iエリアコード
//	couponautoreload       // クーポン自動更新あり(=1)
//	coupon_end             // クーポン終了日時
//	coupon_start           // クーポン開始日時
//	coupon_weekend         // 週末クーポン内容文
//	coupon_caution         // クーポン注意文 (文1,文2,文3,文4,文5)
//	lunch_coupon_caution   // ランチクーポン注意文 
//	lunch_coupon_end       // ランチクーポン終了日時
//	lunch_coupon_start     // ランチクーポン開始日時
//	lunch_couponautoreload // ランチクーポン自動更新あり(=1)
//	lunch_keywords         // ランチキーワード
//	lunch_pr50             // ランチの50文字PR文
//	lunch_menu_tax         // ランチメニュー価格は消費税込み(=1)
//	lunch_image_l          // ランチページロゴ画像のファイル名
//	lunch_image_v          // ランチページ店舗画像のファイル名
//	lunchmenu              // ランチメニュー内容 
//	SVF017
//	ensen_line             // 京急沿線 路線名
//	ensen_station          // 京急沿線 駅名
//	SVF033
//	hankyu_line            // 阪急沿線 路線名
//	hankyu_station         // 阪急沿線 駅名
//	SVF032
//	hanshin_line           // 阪神沿線 路線名
//	hanshin_station        // 阪神沿線 駅名
//	SVF0
//	kintetsu_line          // 近鉄沿線 路線名
//	kintetsu_station       // 近鉄沿線 駅名
//	SVF059
//	meitetsu_line          // 名鉄沿線 路線名
//	meitetsu_station       // 名鉄沿線 駅名
//	SVF031
//	nankai_line            // 南海沿線 路線名
//	nankai_station         // 南海沿線 駅名
//	SVF0
//	tobu_line              // 東武沿線 路線名
//	tobu_station           // 東武沿線 駅名
//	SVF056
//	tokyu_line             // 東急沿線 路線名
//	tokyu_station          // 東急沿線 駅名
//	CLT003
//	CLT004
//	image_l                // ロゴ画像のファイル名
//	image_t                // サムネイル画像のファイル名
//	image_v                // 店舗画像のファイル名
//	image_x                // 料理画像?
//

function e($str) {
	$str = html_entity_decode($str);
    $str = mb_ereg_replace(chr(0x0a), chr(0x0c), $str);
    return $str;
}

function oc($str) {
	$str = html_entity_decode($str);
	$str = preg_replace("/[\s]+/", chr(0x0c), $str);
    //$str = mb_ereg_replace(chr(0x0a), chr(0x0c), $str);
    return $str;
}


//echo $word;
//foreach($tmp as $key => $value){
//	$value = mb_ereg_replace(chr(0x0a), chr(0x0c), $value);
//	$value = html_entity_decode($value);
//	echo $key . "\t" . $value . "\n";
//}

?>