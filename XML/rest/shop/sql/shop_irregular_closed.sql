SELECT
 SHOP_ID,
 IC_ID,
 PUBLIC_FLG,
 IC_CATEGORY,
 START_DATE,
 END_DATE,
 BETWEEN_FLG,
 DEL_FLG,
 to_char(REG_DATETIME,'yyyy-mm-dd hh24:mi:ss') as REG_DATETIME,
 to_char(UP_DATETIME,'yyyy-mm-dd hh24:mi:ss') as UP_DATETIME,
 REG_USER,
 UP_USER
 FROM restaurant.shop_irregular_closed
 WHERE (@WHERE) and del_flg = 0
 ORDER BY START_DATE, IC_CATEGORY
