SELECT
 WID,
 PID,
 RID,
 LAT,
 LON,
 DORDER,
 STATE,
 REGISTDATE,
 UPDATEDATE,
 REGIST_USER,
 UPDATE_USER,
 NOTE,
 PARAM1,
 PARAM2,
 PARAM3,
 PARAM4,
 PARAM5,
 PARAM6,
 PARAM7,
 PARAM8
 FROM common.word
 WHERE (@WHERE)
  and (SUBSTR(WID,  1,  3) = 'CTG' or
       SUBSTR(WID,  1,  3) = 'EDB' or
       SUBSTR(WID,  1,  3) = 'EQP' or
       SUBSTR(WID,  1,  3) = 'SLP' or
       SUBSTR(WID,  1,  3) = 'EQD' or
       SUBSTR(WID,  1,  3) = 'BDG' or
       SUBSTR(WID,  1,  3) = 'LDG' or
       SUBSTR(WID,  1,  4) = 'TEDB' or
       SUBSTR(WID,  1,  3) = 'CLT' or
       SUBSTR(WID,  1,  3) = 'LED' or
       SUBSTR(WID,  1,  3) = 'LCT' or
       SUBSTR(WID,  1,  3) = 'RWC' or
       SUBSTR(WID,  1,  5) = 'ENSEN' or
       SUBSTR(WID,  1,  3) = 'LIN' or
       SUBSTR(WID,  1,  3) = 'STA' or
       SUBSTR(WID,  1,  4) = 'AREA') and STATE = 'A'
