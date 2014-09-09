SELECT
 UNIFIED_CD,
 CUSTCD,
 UNJOINCD,
 WID,
 STATE,
 REGIST_DATE,
 UPDATE_DATE,
 NOTE
 FROM gbase.ex_promotion_word 
 WHERE (@WHERE) and (STATE = 'A')
