SELECT
 SHOP_ID,
 BH_NO,
 BH_TYPE_NO,
 BH_DAY_TYPE,
 BH_WEEK_NO,
 BH_DAY,
 BH_OPEN,
 BH_CLOSE,
 BH_OVER_FLG,
 BH_LO,
 BH_DRINK_LO,
 BH_NOTE,
 DELETE_FLG,
 to_char(REGISTDATE,'yyyy-mm-dd hh24:mi:ss') as REGISTDATE,
 to_char(UPDATEDATE,'yyyy-mm-dd hh24:mi:ss') as UPDATEDATE,
 REGIST_USER,
 UPDATE_USER
 FROM restaurant.shop_business_hour
 WHERE (@WHERE) and DELETE_FLG = 0
 ORDER BY BH_NO
