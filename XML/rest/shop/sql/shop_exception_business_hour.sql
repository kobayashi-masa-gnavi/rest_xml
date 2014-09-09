SELECT
 SHOP_ID,
 EX_BH_ID,
 EX_BH_TYPE,
 EX_BH_DATE,
 EX_BH_OPEN1,
 EX_BH_CLOSE1,
 EX_BH_OVER_FLG1,
 EX_BH_OPEN2,
 EX_BH_CLOSE2,
 EX_BH_OVER_FLG2,
 EX_BH_OPEN3,
 EX_BH_CLOSE3,
 EX_BH_OVER_FLG3,
 EX_BH_OPEN4,
 EX_BH_CLOSE4,
 EX_BH_OVER_FLG4,
 DEL_FLG,
 to_char(REG_DATETIME,'yyyy-mm-dd hh24:mi:ss') as REG_DATETIME,
 to_char(UP_DATETIME,'yyyy-mm-dd hh24:mi:ss') as UP_DATETIME,
 REG_USER,
 UP_USER
 FROM restaurant.shop_exception_business_hour
 WHERE (@WHERE) and del_flg = 0
 ORDER BY EX_BH_TYPE,EX_BH_DATE
