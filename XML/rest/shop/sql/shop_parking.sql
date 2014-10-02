SELECT
 SHOP_ID,
 PARKING_FLAG,
 PARKING_TYPE,
 PARKING_FEE_FLAG,
 PARKING_NUM,
 PARKING_NOTE,
 to_char(REG_DATETIME,'yyyy-mm-dd hh24:mi:ss') as REG_DATETIME,
 to_char(UP_DATETIME,'yyyy-mm-dd hh24:mi:ss') as UP_DATETIME,
 REG_USER,
 UP_USER
 FROM restaurant.shop_parking
 WHERE (@WHERE) and del_flg = 0
