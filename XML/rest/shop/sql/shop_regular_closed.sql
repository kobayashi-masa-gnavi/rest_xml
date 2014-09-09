SELECT
 SHOP_ID,
 RC_WEEK_NO,
 RC_DAY,
 to_char(REG_DATETIME,'yyyy-mm-dd hh24:mi:ss') as REG_DATETIME,
 to_char(UP_DATETIME,'yyyy-mm-dd hh24:mi:ss') as UP_DATETIME,
 REG_USER,
 UP_USER
 FROM restaurant.shop_regular_closed
 WHERE (@WHERE) and del_flg = 0
