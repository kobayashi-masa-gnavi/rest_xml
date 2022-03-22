SELECT
 SHOP_ID,
 RC_WEEK_NO,
 RC_DAY,
 DATE_FORMAT(REG_DATETIME,'%Y-%m-%d %T') as REG_DATETIME,
 DATE_FORMAT(UP_DATETIME,'%Y-%m-%d %T') as UP_DATETIME,
 REG_USER,
 UP_USER
 FROM restaurant.shop_regular_closed
 WHERE (@WHERE) and del_flg = 0
