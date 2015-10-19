<?php


function getLogicWord(&$database, $ID){
	
	unset($words);
	$source['ID'] = $ID;
	$use_shop = "";
	$svf063_f = 0;
	$svf06301_f = 0;
	$clt006_f = 0;
	$clt017_f = 0;
	$clt007_f = 0;
	$svf064_count = 0;
	$clt005 = 0;
	$sta014 = 0;
	$sta010 = 0;
	$svf005 = 0;
	$sta003 = 0;
	$sta022 = 0;
	$dhf001 = 0;
	$LNC01001 = 0;
	$LNC01002 = 0;
	$SVF16402 = 0;
	$SVF16406 = 0;
	$SVF019 = 0;
	$CTG65X = 0;

	$shop_word = $database['shop_word'][$ID];
	if(!empty($shop_word)){
		for($i = 0; $i < count($shop_word); $i++){
			
			if($shop_word[$i]['WID'] == 'SVF063' && $shop_word[$i]['STATE'] == 'A'){
				$svf063_f = 1;
			}
			if($shop_word[$i]['WID'] == 'SVF06301' && $shop_word[$i]['STATE'] == 'A'){
				$svf06301_f = 1;
			}
			if($shop_word[$i]['WID'] == 'CLT017' && $shop_word[$i]['STATE'] == 'A'){
				$clt017_f = 1;
			}	
			if($shop_word[$i]['WID'] == 'CLT006' && $shop_word[$i]['STATE'] == 'A'){
				$clt006_f = 1;
			}
			if($shop_word[$i]['WID'] == 'CLT007' && $shop_word[$i]['STATE'] == 'A'){
				$clt007_f = 1;
			}
			if($shop_word[$i]['WID'] == 'CLT005' && $shop_word[$i]['STATE'] == 'A'){
				$clt005 = 1;
			}
			if($shop_word[$i]['WID'] == 'STA014' && $shop_word[$i]['STATE'] == 'A'){
				$sta014 = 1;
			}
			if($shop_word[$i]['WID'] == 'STA003' && $shop_word[$i]['STATE'] == 'A'){
				$sta003 = 1;
			}

// 2015/10/01 SVF00501廃止に伴い、判定用ワード取得廃止
//			if($shop_word[$i]['WID'] == 'STA010' && $shop_word[$i]['STATE'] == 'A'){
//				$sta010 = 1;
//			}
//			if($shop_word[$i]['WID'] == 'SVF005' && $shop_word[$i]['STATE'] == 'A'){
//				$svf005 = 1;
//			}
//			if($shop_word[$i]['WID'] == 'STA022' && $shop_word[$i]['STATE'] == 'A'){
//				$sta022 = 1;
//			}
//			if($shop_word[$i]['WID'] == 'DHF001' && $shop_word[$i]['STATE'] == 'A'){
//				$dhf001 = 1;
//			}

			if($shop_word[$i]['WID'] == 'CARD0004' && $shop_word[$i]['STATE'] == 'A'){
				$words['SVF027'] = 1;
			}
			if($shop_word[$i]['WID'] == 'CARD0001' && $shop_word[$i]['STATE'] == 'A'){
				$words['SVF028'] = 1;
			}
			if($shop_word[$i]['WID'] == 'CARD0002' && $shop_word[$i]['STATE'] == 'A'){
				$words['SVF029'] = 1;
			}
			if($shop_word[$i]['WID'] == 'CARD0010' && $shop_word[$i]['STATE'] == 'A'){
				$words['SVF049'] = 1;
			}
			//廃止
			//if($shop_word[$i]['WID'] == 'SVF02601' && $shop_word[$i]['STATE'] == 'A'){
			//	$words['SVF005'] = 1;
			//}
			if($shop_word[$i]['WID'] == 'LNC01001' && $shop_word[$i]['STATE'] == 'A'){
				$LNC01001 = 1;
			}
			if($shop_word[$i]['WID'] == 'LNC01002' && $shop_word[$i]['STATE'] == 'A'){
				$LNC01002 = 1;
			}
			if($shop_word[$i]['WID'] == 'SVF16402' && $shop_word[$i]['STATE'] == 'A'){
				$SVF16402 = 1;
			}
			if($shop_word[$i]['WID'] == 'SVF16406' && $shop_word[$i]['STATE'] == 'A'){
				$SVF16406 = 1;
			}
			if(preg_match("/^CTG(\d+)$/", $shop_word[$i]['WID']) && preg_match("/^[a-zA-Z]/", $ID) && $shop_word[$i]['STATE'] == 'A'){
				$svf064_count++;
			}
//20070424 コメントアウト
//20070425 コメントアウト解除
			if(preg_match("/^CTG65[0-9]+$/", $shop_word[$i]['WID']) && $shop_word[$i]['PRIORITY'] == 1 && $shop_word[$i]['STATE'] == 'A'){
//				$words['SVF01901'] = 1;
				$CTG65X = 1;
			}
//20070425 バー関係追加
			if($shop_word[$i]['WID'] == 'SVF019' && $shop_word[$i]['STATE'] == 'A'){
				$SVF019 = 1;
			}

			
		}
	}
//20070425 バー関係追加
	if($SVF019 == 1 && $CTG65X == 1){
		$words['SVF01901'] = 1;
	}
	
	/* 2013/05/17メンテ対応 LNC01003はレストラン側でSHOP_WORDテーブルに設定。
	if($LNC01001 == 1 && $database['lunch'][$ID][0]['LUNCH_COUPON_STATUS'] == 1){
		if(!empty($database['lunch'][$ID][0]['LUNCH_COUPON_CONTENTS1']) || 
		   !empty($database['lunch'][$ID][0]['LUNCH_COUPON_CONTENTS2']) || 
		   !empty($database['lunch'][$ID][0]['LUNCH_COUPON_CONTENTS3'])){
		   	
		   	$words['LNC01003'] = 1;
		   	
		   }
	}
	*/
	
	if($sta003 == 1){
		$words['SVF004'] = 1;
	}
	
	if($svf064_count == 1){
		$words['SVF064'] = 1;
	}
	
	
	//2011.11 判定条件が変わったのを機に関数化
	if(true == XmlTree::is_shop_tmp_use($shop_word)){
		$use_shop = "shop_tmp";
	} else {
		$use_shop = "shop";
	}
	
	if($database[$use_shop][$ID][0]['PARTY_CAPACITY'] >= 50){
		$words['EQP1700'] = 1;
	}
	
	if($database['shop_parking'][$ID][0]['PARKING_FLAG'] == 1){
		$words['SVF014'] = 1;
	}

// 2015/10/01 SVF00501廃止
//	// --- mobile_coupon_fと同等のチェック
//	$coupon_start_date = array();
//	$coupon_end_date   = array();
//	$display_date_f    = array();
//	$autoreload_f      = array();
//	$coupon_active     = array();
//	$coupon_enabled    = array();
//
//	if($dhf001 == 1){
//		$coupon_start_date[0] = $database[$use_shop][$ID][0]['COUPONSTART'];
//		$coupon_end_date[0] = $database[$use_shop][$ID][0]['COUPONEND'];
//		$display_date_f[0] = $sta022;
//		$autoreload_f[0] = $sta010;
//		if($svf005==1 && $sta003==1){
//			$coupon_active[0] = 1;
//		}else{
//			$coupon_active[0] = 0;
//		}
//	}else{
//		$i=0;
//		foreach((array)$database['coupon_new'][$ID] as $cp){
//			if($cp['COUPON_TYPE'] == 0){
//				$coupon_start_date[$i] = $cp['START_DATE'];
//				$coupon_end_date[$i] = $cp['END_DATE'];
//				$display_date_f[$i] = $cp['DISPLAY_DATE_F'];
//				$autoreload_f[$i] = $cp['AUTORELOAD_F'];
//				if($cp['COUPON_STATUS']==2 && $cp['ACTIVE_F']==1){
//					$coupon_active[$i] = "1";
//				}else{
//					$coupon_active[$i] = "0";
//				}
//				$i++;
//			}
//		}
//	}
//	
//	for($i=0;$i<count($coupon_start_date);$i++){
//		if(!empty($coupon_end_date[$i])){
//			
//			if(!empty($coupon_start_date[$i])){
//				$start_year = substr($coupon_start_date[$i], 0, 4);
//				$start_month = substr($coupon_start_date[$i], 5, 2);
//				$start_day  = substr($coupon_start_date[$i], 8, 2);
//				$start_date = $start_year . $start_month . $start_day;
//			} else {
//				
//				$start_date = 0;
//			}
//			
//			$end_year = substr($coupon_end_date[$i], 0, 4);
//			$end_month = substr($coupon_end_date[$i], 5, 2);
//			$end_day  = substr($coupon_end_date[$i], 8, 2);
//			$end_date = $end_year . $end_month . $end_day;
//			
//			
//			if(($start_date <= date("Ymd", time())) && ($end_date >= date("Ymd", time()))){
//				$coupon_enabled[$i] = 1;
//			}
//			
//		}
//	}
//	$coupon_show = 0;
//	for($i=0;$i<count($display_date_f);$i++){
//		if($coupon_active[$i] == 1 && ((($autoreload_f[$i] == 1 || $coupon_enabled[$i] == 1) && $display_date_f[$i] == 1) || $display_date_f[$i] == 0)){
//			$coupon_show = 1;
//		}
//	}
//	
//	if($coupon_show == 1){
//		$words['SVF00501'] = 1;
//	}
//	// --- mobile_coupon_fと同等のチェック ここまで
	
	$new_mark_date = $database[$use_shop][$ID][0]['NEW_MARK_LIMIT'];
	$new_mark_date_string = '';
	
	if(!empty($new_mark_date)){
		
		$date_year = substr($new_mark_date, 0, 4);
		$date_month = substr($new_mark_date, 5, 2);
		$date_day  = substr($new_mark_date, 8, 2);
		$date_hour = substr($new_mark_date, 11, 2);
		$date_minute = substr($new_mark_date, 14, 2);
		$date_second = substr($new_mark_date, 17, 2);
		
		$new_mark_date_string = $date_year . $date_month . $date_day . $date_hour . $date_minute . $date_second;
		
		if($new_mark_date_string >= date("YmdHis", time())){
			$words['SVF001'] = 1;
		}
	
	}
	
	$delete_date = $database['shop_tmp'][$ID][0]['DELETEDATE'];
	$delete_date_string = '';
	
	if(!empty($delete_date)){
		
		$date_year = substr($delete_date, 0, 4);
		$date_month = substr($delete_date, 5, 2);
		$date_day  = substr($delete_date, 8, 2);
		$date_hour = substr($delete_date, 11, 2);
		$date_minute = substr($delete_date, 14, 2);
		$date_second = substr($delete_date, 17, 2);
		
		$delete_date_string = $date_year . $date_month . $date_day . $date_hour . $date_minute . $date_second;
	
	}
	
	$renew_updatedate = $database[$use_shop][$ID][0]['UPDATEDATE'];
	
	if(!empty($renew_updatedate)){
		
		$renew_year = substr($renew_updatedate, 0, 4);
		$renew_month = substr($renew_updatedate, 5, 2);
		$renew_day  = substr($renew_updatedate, 8, 2);
		$renew_hour = substr($renew_updatedate, 11, 2);
		$renew_minute = substr($renew_updatedate, 14, 2);
		$renew_second = substr($renew_updatedate, 17, 2);
		
		$renewtimes = mktime($renew_hour, $renew_minute, $renew_second, $renew_month, $renew_day, $renew_year);
		
		$cmp14day = strtotime("+14 day", $renewtimes);
		
		if((date("YmdHis", $cmp14day) >= date("YmdHis", time())) && empty($words['SVF001'])){
			$words['SVF002'] = 1;
		}
		
	}
	
//	if ($new_mark_date_string < date("YmdHis", time()) && 
//	    ($delete_date_string > date("YmdHis", time()) || $delete_date_string == '' ) && $clt005 == 0) {
//		
//		$words['CLT006'] = 1;
//	} else if($delete_date_string < date("YmdHis", time()) || $clt005 == 1 || $sta014 == 0){
//		
//		$words['CLT007'] = 1;
//	}
	
	
	
	if(!($database['shop_info'][$source['ID']][0]['BRAND_ID'] == "")){
		$brand = ($database['shop_info'][$source['ID']][0]['BRAND_ID'] > 9999) ? '9999' : $database['shop_info'][$source['ID']][0]['BRAND_ID'];
		$words['BRN' . str_pad($brand ,4,'0',STR_PAD_LEFT)] = 1;
	}
//			if(!($database[$use_shop][$source['ID']][0]['CATEGORY'] == "")){
//				$words['OCTG' . str_pad($database[$use_shop][$source['ID']][0]['CATEGORY'],4,'0',STR_PAD_LEFT)] = 1;
//			}
	
	$avec = $database[$use_shop][$source['ID']][0]['BUDGET_AVERAGE'];
	$ave = $database[$use_shop][$source['ID']][0]['BUDGET_AVERAGE'];
	if(!($avec == '')){
		if(intval($ave) <= 2000){
			$words['BDT02001'] = 1;
		} else if (intval($ave) > 2000 && intval($ave) <= 3000){
			$words['BDT02002'] = 1;
		} else if (intval($ave) > 3000 && intval($ave) <= 5000){
			$words['BDT02003'] = 1;
		} else if (intval($ave) > 5000 && intval($ave) <= 7000){
			$words['BDT02004'] = 1;
		} else if (intval($ave) > 7000 && intval($ave) <= 10000){
			$words['BDT02005'] = 1;
		} else if (intval($ave) > 10000 && intval($ave) <= 20000){
			$words['BDT02006'] = 1;
		} else if (intval($ave) > 20000 && intval($ave) <= 30000){
			$words['BDT02007'] = 1;
		} else if (intval($ave) > 30000){
			$words['BDT02008'] = 1;
		}
		
		$words['BUD' . str_pad((intval($ave) > 99999) ? '99999' : (intval($ave)) ,5,'0',STR_PAD_LEFT)] = 1;
		$words['BUDD' . str_pad((((intval($ave - 1) / 10) + 1) > 9999) ? '9999' : (intval((($ave - 1) / 10) + 1)) ,4,'0',STR_PAD_LEFT)] = 1;
		$words['BUDH' . str_pad((((intval($ave - 1) / 100) + 1)> 999) ? '999' : (intval((($ave - 1) / 100) + 1)) ,3,'0',STR_PAD_LEFT)] = 1;
	}
	
	$partyc = $database[$use_shop][$source['ID']][0]['BUDGET_PARTY'];
	$party = $database[$use_shop][$source['ID']][0]['BUDGET_PARTY'];
	if(!($partyc == '')){
		if(intval($party) <= 3000){
			$words['BDT01001'] = 1;
		} else if (intval($party) > 3000 && intval($party) <= 5000){
			$words['BDT01002'] = 1;
		} else if (intval($party) > 5000 && intval($party) <= 7000){
			$words['BDT01003'] = 1;
		} else if (intval($party) > 7000 && intval($party) <= 10000){
			$words['BDT01004'] = 1;
		} else if (intval($party) > 10000 && intval($party) <= 20000){
			$words['BDT01005'] = 1;
		} else if (intval($party) > 20000 && intval($party) <= 30000){
			$words['BDT01006'] = 1;
		} else if (intval($party) > 30000){
			$words['BDT01007'] = 1;
		}
	}
	
	$noonc = $database[$use_shop][$source['ID']][0]['BUDGET_NOON'];
	$noon = $database[$use_shop][$source['ID']][0]['BUDGET_NOON'];
	if(!($noonc == '')){
		if(intval($noon) <= 1500){
			$words['BDT04001'] = 1;
		} else if (intval($noon) > 1500 && intval($noon) <= 2000){
			$words['BDT04001'] = 1;
		} else if (intval($noon) > 2000 && intval($noon) <= 3000){
			$words['BDT04002'] = 1;
		} else if (intval($noon) > 3000 && intval($noon) <= 5000){
			$words['BDT04003'] = 1;
		} else if (intval($noon) > 5000 && intval($noon) <= 7000){
			$words['BDT04004'] = 1;
		} else if (intval($noon) > 7000 && intval($noon) <= 10000){
			$words['BDT04005'] = 1;
		} else if (intval($noon) > 10000){
			$words['BDT04006'] = 1;
		}
	}
	
	$nightc = $database[$use_shop][$source['ID']][0]['BUDGET_NIGHT'];
	$night = $database[$use_shop][$source['ID']][0]['BUDGET_NIGHT'];
	if(!($nightc == '')){
		if(intval($night) <= 4000){
			$words['BDT03001'] = 1;
		} else if (intval($night) > 4000 && intval($night) <= 5000){
			$words['BDT03001'] = 1;
		} else if (intval($night) > 5000 && intval($night) <= 7000){
			$words['BDT03002'] = 1;
		} else if (intval($night) > 7000 && intval($night) <= 10000){
			$words['BDT03003'] = 1;
		} else if (intval($night) > 10000 && intval($night) <= 20000){
			$words['BDT03004'] = 1;
		} else if (intval($night) > 20000 && intval($night) <= 30000){
			$words['BDT03005'] = 1;
		} else if (intval($night) > 30000){
			$words['BDT03006'] = 1;
		}
	}
	
	$lunchc = $database[$use_shop][$source['ID']][0]['BUDGET_LUNCH'];
	$lunch = $database[$use_shop][$source['ID']][0]['BUDGET_LUNCH'];
	if(!($lunchc == '')){
		if(intval($lunch) <= 800){
			$words['BDT05001'] = 1;
		} else if (intval($lunch) > 800 && intval($lunch) <= 1000){
			$words['BDT05002'] = 1;
		} else if (intval($lunch) > 1000 && intval($lunch) <= 1500){
			$words['BDT05003'] = 1;
		} else if (intval($lunch) > 1500 && intval($lunch) <= 2000){
			$words['BDT05004'] = 1;
		} else if (intval($lunch) > 2000){
			$words['BDT05005'] = 1;
		}
	}
	
	$capc = $database[$use_shop][$source['ID']][0]['PARTY_CAPACITY'];
	$cap = $database[$use_shop][$source['ID']][0]['PARTY_CAPACITY'];
	if(!($capc == '')){
		if(intval($cap) <= 10){
			$words['ECAPA1000'] = 1;
		} else if (intval($cap) > 10 && intval($cap) <= 20){
			$words['ECAPA1001'] = 1;
		} else if (intval($cap) > 20 && intval($cap) <= 30){
			$words['ECAPA1002'] = 1;
		} else if (intval($cap) > 30 && intval($cap) <= 40){
			$words['ECAPA1003'] = 1;
		} else if (intval($cap) > 40 && intval($cap) <= 50){
			$words['ECAPA1004'] = 1;
		} else if (intval($cap) > 50){
			$words['ECAPA1005'] = 1;
		}
		
		$words['CAP' . str_pad((intval($cap) > 9999) ? '9999' : intval($cap) ,4,'0',STR_PAD_LEFT)] = 1;
		$words['CAPD' . str_pad((((intval($cap - 1) / 10) + 1 ) > 999) ? '999' : ((intval(($cap - 1) / 10)) + 1) ,3,'0',STR_PAD_LEFT)] = 1;
		
	}
	
	if(!($database[$use_shop][$source['ID']][0]['SEAT_NUM'] == "")){
		$seat = ($database[$use_shop][$source['ID']][0]['SEAT_NUM'] > 9999) ? '9999' : $database[$use_shop][$source['ID']][0]['SEAT_NUM'];
		$words['SEAT' . str_pad($seat ,4,'0',STR_PAD_LEFT)] = 1;
	}
	
	if(!($database[$use_shop][$source['ID']][0]['SEAT_NUM'] == "")){
		$seatd = (((($database[$use_shop][$source['ID']][0]['SEAT_NUM'] - 1) / 10) + 1) > 999) ? '999' : ((($database[$use_shop][$source['ID']][0]['SEAT_NUM'] - 1) / 10) + 1);
		$words['SEATD' . str_pad(intval($seatd) ,3,'0',STR_PAD_LEFT)] = 1;
	}
	
	for($i = 0; $i < count($database['shop_room'][$ID]); $i++){
		
		$room_source = $database['shop_room'][$ID][$i];
		
		//個室 ROOM_TYPE_NO判定停止 2013/06/18
		if($room_source['ROOM'] > 0){
			$words['EQP1600'] = 1;
			if(($room_source['SEAT_MIN'] < 3 && $room_source['SEAT_MAX'] > 1  &&  ($room_source['SEAT_MIN'] <= $room_source['SEAT_MAX']) )||$room_source['SEAT_NUM'] == 2){
				$words['EQP1601'] = 1;
			}
		}
		
		if($room_source['ROOM'] > 0 && $room_source['ROOM_TYPE_NO'] == 1){
			//$words['EQP1600'] = 1;
			$words['EQP1602'] = 1;
			//if(($room_source['SEAT_MIN'] < 3 && $room_source['SEAT_MAX'] > 1  &&  ($room_source['SEAT_MIN'] <= $room_source['SEAT_MAX']) )||$room_source['SEAT_NUM'] == 2){
			//	$words['EQP1601'] = 1;
			//}

		} else if($room_source['ROOM'] > 0 && ($room_source['ROOM_TYPE_NO'] == 2 || $room_source['ROOM_TYPE_NO'] == 3)){
			//$words['EQP1600'] = 1;
			$words['EQP1603'] = 1;
			//if(($room_source['SEAT_MIN'] < 3  && $room_source['SEAT_MAX'] > 1)||$room_source['SEAT_NUM'] == 2){
			//	$words['EQP1601'] = 1;
			//}
		}
	
	}

	if($database[$use_shop][$source['ID']][0]['CHARTER_MIN'] + $database[$use_shop][$source['ID']][0]['CHARTER_MAX'] > 0){
		$words['EQP18000'] = 1;
	}
			
	for($i = 0; $i < count($database['word_all'][$ID]); $i++){
		if( preg_match("/TOKYUSTA(\d*)/", $database['word_all'][$ID][$i]['WID']) ||
			preg_match("/HIROSTA(\d*)/", $database['word_all'][$ID][$i]['WID']) ||
			preg_match("/SEIBUSTA(\d*)/", $database['word_all'][$ID][$i]['WID']) ||
			preg_match("/MEISTA(\d*)/", $database['word_all'][$ID][$i]['WID']) ||
			preg_match("/KINSTA(\d*)/", $database['word_all'][$ID][$i]['WID']) ||
			preg_match("/KEIOSTA(\d*)/", $database['word_all'][$ID][$i]['WID']) ||
			preg_match("/OSAKAKANJYOSTA(\d*)/", $database['word_all'][$ID][$i]['WID']) ){
			$words[($database['ensen_word'][($database['word_all'][$ID][$i]['PARAM1'])][0]['PID'])] = 1; 
		}
	}
	
	$lon = $database[$use_shop][$source['ID']][0]['LONGITUDE'];
	$lat = $database[$use_shop][$source['ID']][0]['LATITUDE'];
	
	if($lon != "" && $lat != ""){
		
		$lon = str_pad(intval($lon) ,9,'0',STR_PAD_LEFT);
		$lon_d = substr($lon, 0, 3);
		$lon_m = substr($lon, 3, 2);
		$lon_s = substr($lon, 5, 4) / 100;
		$lon = intval((($lon_d * 60 + $lon_m) * 60 + $lon_s) * 1000);
		$lat = str_pad(intval($lat) ,9,'0',STR_PAD_LEFT);
		$lat_d = substr($lat, 0, 3);
		$lat_m = substr($lat, 3, 2);
		$lat_s = substr($lat, 5, 4) / 100;
		$lat = intval((($lat_d * 60 + $lat_m) * 60 + $lat_s) * 1000);
		
		$DX = 0.02512;
		$DY = 0.03085;
		
		$words['GA' . intval($lon * $DX / 70) . 'X' . intval($lat * $DY / 70)] = 1;
		$words['GB' . intval($lon * $DX / 210) . 'X' . intval($lat * $DY / 210)] = 1;
		$words['GC' . intval($lon * $DX / 350) . 'X' . intval($lat * $DY / 350)] = 1;
		$words['GD' . intval($lon * $DX / 525) . 'X' . intval($lat * $DY / 525)] = 1;
		$words['GE' . intval($lon * $DX / 700) . 'X' . intval($lat * $DY / 700)] = 1;
		$words['GF' . intval($lon * $DX / 1400) . 'X' . intval($lat * $DY / 1400)] = 1;
		$words['GG' . intval($lon * $DX / 2100) . 'X' . intval($lat * $DY / 2100)] = 1;
		$words['GH' . intval($lon * $DX / 3500) . 'X' . intval($lat * $DY / 3500)] = 1;
		$words['GI' . intval($lon * $DX / 7000) . 'X' . intval($lat * $DY / 7000)] = 1;
	
	}
	
	//lunch rest.dd lnspc
	if(!empty($database['lunchspecial'][$source['ID']][0]['THEME'])){
		$words[($database['lunchspecial'][$source['ID']][0]['THEME'])] = 1;
	}
	if(!empty($database['lunchspecial'][$source['ID']][1]['THEME'])){
		$words[($database['lunchspecial'][$source['ID']][1]['THEME'])] = 1;
	}
	if(!empty($database['lunchspecial'][$source['ID']][2]['THEME'])){
		$words[($database['lunchspecial'][$source['ID']][2]['THEME'])] = 1;
	}
	if(!empty($database['lunchspecial'][$source['ID']][3]['THEME'])){
		$words[($database['lunchspecial'][$source['ID']][3]['THEME'])] = 1;
	}
	if(!empty($database['lunchspecial'][$source['ID']][4]['THEME'])){
		$words[($database['lunchspecial'][$source['ID']][4]['THEME'])] = 1;
	}
	
	$lnc_min = $database['lunchsearch'][$source['ID']][0]['MIN'];
	$lnc_max = $database['lunchsearch'][$source['ID']][0]['MAX'];
	
	//lunch rest.dd lncrange
	//2013/06/17 リニューアルにて廃止
//	if($LNC01001 == 1 && $LNC01002 == 1 && ($lnc_min != '' || $lnc_max != '')){
//		
//		$lnc_min = (empty($database['lunchsearch'][$source['ID']][0]['MIN']) ? 0 : $lnc_min);
//		$lnc_max = (($database['lunchsearch'][$source['ID']][0]['MAX'] == '') ? 999999 : $lnc_max);
//		
//		if($lnc_min <= 1000){
//			$words['LBD100'] = 1;
//		}
//		if($lnc_min <= 2000 && 1001 <= $lnc_max){
//			$words['LBD200'] = 1;
//		}
//		if($lnc_min <= 5000 && 2001 <= $lnc_max){
//			$words['LBD300'] = 1;
//		}
//		if($lnc_min <= 10000 && 5001 <= $lnc_max){
//			$words['LBD400'] = 1;
//		}
//		if(10001 <= $lnc_max){
//			$words['LBD500'] = 1;
//		}
//	} else if($database[$use_shop][$source['ID']][0]['BUDGET_LUNCH'] != ''){
//		$lunchc = $database[$use_shop][$source['ID']][0]['BUDGET_LUNCH'];
//		$lunch = $database[$use_shop][$source['ID']][0]['BUDGET_LUNCH'];
//		if(!($lunchc == '')){
//			if(intval($lunch) <= 1000){
//				$words['LBD100'] = 1;
//			} else if (intval($lunch) > 1000 && intval($lunch) <= 2000){
//				$words['LBD200'] = 1;
//			} else if (intval($lunch) > 2000 && intval($lunch) <= 5000){
//				$words['LBD300'] = 1;
//			} else if (intval($lunch) > 5000 && intval($lunch) <= 10000){
//				$words['LBD400'] = 1;
//			} else if (intval($lunch) > 10000){
//				$words['LBD500'] = 1;
//			}
//		}
//	}
	
	//lncsv LNF100フラグ追加
	if(!empty($database[$use_shop][$source['ID']][0]['BUDGET_NOON'])){
		$words['LNF100'] = 1;
	}
	
	if(isset($words)){
		foreach($words as $key => $value){
			$database['word_all'][$ID][count($database['word_all'][$ID])]['WID'] = $key;
			$database['special_word'][$ID][(empty($database['special_word'][$ID]) ? 0 : count($database['special_word'][$ID]))]['WID'] = $key;
		}
	}
}

?>
