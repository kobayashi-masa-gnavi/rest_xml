<?php


function searchNaviWord(&$database, $ID){
	unset($words);
	
	$shop_word = $database['word_all'][$ID];
	if(!empty($shop_word)){
		for($i = 0; $i < count($shop_word); $i++){

			//複数のワードで判定する場合があるのでフラグを立てて保持しておく
			if($shop_word[$i]['WID'] == 'SLP00023'){
				$SLP00023=1;
			}
			if($shop_word[$i]['WID'] == 'LNC01001'){
				$LNC01001=1;
			}
			if($shop_word[$i]['WID'] == 'LNC01002'){
				$LNC01002=1;
			}
			if($shop_word[$i]['WID'] == 'STA001'){
				$STA001=1;
			}
			if($shop_word[$i]['WID'] == 'STA002'){
				$STA002=1;
			}
			if($shop_word[$i]['WID'] == 'EQP10001'){
				$EQP10001=1;
			}

// 2015/10/01 CATK032廃止に伴い、判定用ワード取得廃止
//			if($shop_word[$i]['WID'] == 'SVF005'){
//				$SVF005 = 1;
//			}
//			if($shop_word[$i]['WID'] == 'STA003'){
//				$STA003 = 1;
//			}
//			if($shop_word[$i]['WID'] == 'STA022'){
//				$STA022 = 1;
//			}
//			if($shop_word[$i]['WID'] == 'STA010'){
//				$STA010 = 1;
//			}
//			if($shop_word[$i]['WID'] == 'DHF001'){
//				$DHF001 = 1;
//			}


			//if($LNC01001 == 1 && $database['lunch'][$ID][0]['LUNCH_ADMIN_STATUS']=='1'){
			//	$words['CATK001'] = 1;
			//}
			//if($LNC01002 == 1 && $STA001 == 1 && $STA002 == 1){
			//	$words['CATK001'] = 1;
			//}
			//2013/06/17 リニューアル
			//if($shop_word[$i]['WID'] == 'SVF16401'){
			//	$words['CATK001'] = 1;
			//}
			if($shop_word[$i]['WID'] == 'SVF16402'){
				$words['CATK001'] = 1;
			}
			if($shop_word[$i]['WID'] == 'SVF16403'){
				$words['CATK001'] = 1;
			}
			if($shop_word[$i]['WID'] == 'SVF16404'){
				$words['CATK001'] = 1;
			}
			if($shop_word[$i]['WID'] == 'SVF16405'){
				$words['CATK001'] = 1;
			}
			if($shop_word[$i]['WID'] == 'SVF16406'){
				$words['CATK001'] = 1;
			}
			
			if($shop_word[$i]['WID'] == 'LEQ01004'){
				$words['CATK002'] = 1;	
			}

			if($shop_word[$i]['WID'] == 'EQP10001'){
				$words['CATK003'] = 1;	
			}

			if($shop_word[$i]['WID'] == 'EQP10006'){
				$words['CATK004'] = 1;	
			}

			if($shop_word[$i]['WID'] == 'KODS00125'){
				$words['CATK005'] = 1;	
			}

			//2013/06/17 リニューアルにて廃止
			//if($SLP00023=='1' && $LNC01001=='1' && 
			//	$database['lunch'][$ID][0]['LUNCH_ADMIN_STATUS']== '1'){
			//		$words['CATK006'] = 1;	
			//	
			//}

			//2013/06/17 リニューアルにて廃止
			//if($SLP00023=='1' && $EQP10001=='1'){
			//	$words['CATK007']= 1;	
			//}

			if($shop_word[$i]['WID'] == 'EQP10003'){
				$words['CATK008']= 1;	
			}

			if($shop_word[$i]['WID'] == 'EQP10002'){
				$words['CATK009']= 1;	
			}

			if($shop_word[$i]['WID'] == 'KODS00146'){
				$words['CATK010']= 1;	
			}

			if($shop_word[$i]['WID'] == 'KODS00145'){
				$words['CATK011']= 1;	
			}

			if($shop_word[$i]['WID'] == 'EQP1600'){
				$words['CATK012']= 1;	
			}

			if($shop_word[$i]['WID'] == 'EQP05002'){
				$words['CATK013']= 1;	
			}

			if($shop_word[$i]['WID'] == 'KODS00117'){
				$words['CATK014']= 1;	
			}
			if($shop_word[$i]['WID'] == 'STA003'){
				$words['CATK015']= 1;	
			}
			
			//2013/06/17 リニューアルにて廃止
			//if($shop_word[$i]['WID'] == 'EQP1600' && $LNC01001=='1' &&
			//	$database['lunch'][$ID][0]['LUNCH_ADMIN_STATUS']=='1'){
			//	$words['CATK016']= 1;	
			//}
		
			if($shop_word[$i]['WID'] == 'EQP06001'){
				$words['CATK017']= 1;	
			}
			if($shop_word[$i]['WID'] == 'EQP06002'){
				$words['CATK018']= 1;	
			}
			if($shop_word[$i]['WID'] == 'EQP01001'){
				$words['CATK019']= 1;	
			}
			if($shop_word[$i]['WID'] == 'EQP01002'){
				$words['CATK020']= 1;	
			}
			if($shop_word[$i]['WID'] == 'EQP08005'){
				$words['CATK021']= 1;	
			}
			
			//2013/06/17 リニューアルにて廃止
			//if($shop_word[$i]['WID'] == 'LEQ04002'){
			//	$words['CATK022']= 1;	
			//}
			
			if($shop_word[$i]['WID'] == 'KODS00085'){
				$words['CATK023']= 1;	
			}

			if($shop_word[$i]['WID'] == 'KODS00002'){
				$words['CATK024']= 1;	
			}
			
			if($shop_word[$i]['WID'] == 'EQP08001'){
				$words['CATK025']= 1;	
			}
			
			if($shop_word[$i]['WID'] == 'KODS00143'){
				$words['CATK026']= 1;	
			}

			if($shop_word[$i]['WID'] == 'EQP05001'){
				$words['CATK027']= 1;	
			}

			if($shop_word[$i]['WID'] == 'KODS00114'){
				$words['CATK028']= 1;	
			}
			
			if($shop_word[$i]['WID'] == 'KODS00015'){
				$words['CATK029']= 1;	
			}
			if($shop_word[$i]['WID'] == 'KODS00017'){
				$words['CATK030']= 1;	
			}
			if($shop_word[$i]['WID'] == 'KODS00019'){
				$words['CATK031']= 1;	
			}
		}
	}


// 2015/10/01 CATK032廃止
//	// --- mobile_coupon_fと同等のチェック
//	$use_shop = "";
//
//	if(true == XmlTree::is_shop_tmp_use($shop_word)){
//		$use_shop = "shop_tmp";
//	} else {
//		$use_shop = "shop";
//	}
//
//	$coupon_start_date = array();
//	$coupon_end_date   = array();
//	$display_date_f    = array();
//	$autoreload_f      = array();
//	$coupon_active     = array();
//	$coupon_enabled    = array();
//
//	if($DHF001 == 1){
//		$coupon_start_date[0] = $database[$use_shop][$ID][0]['COUPONSTART'];
//		$coupon_end_date[0] = $database[$use_shop][$ID][0]['COUPONEND'];
//		$display_date_f[0] = $STA022;
//		$autoreload_f[0] = $STA010;
//		if($SVF005==1 && $STA003==1){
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
//		$words['CATK032']= 1;	
//	}
//	// --- mobile_coupon_fと同等のチェック ここまで

	
	if(isset($words)){
		foreach($words as $key => $value){
			$database['word_all'][$ID][count($database['word_all'][$ID])]['WID'] = $key;
			$database['special_word'][$ID][(empty($database['special_word'][$ID]) ? 0 : count($database['special_word'][$ID]))]['WID'] = $key;
		}
	}
}
?>
