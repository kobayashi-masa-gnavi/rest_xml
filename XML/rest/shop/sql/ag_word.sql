SELECT
 WID,
 PID
 FROM common.word
 WHERE (@WHERE) and (
 SUBSTR(WID,  1,  2) = 'RF' or
 SUBSTR(WID,  1,  4) = 'OEDB' or
 SUBSTR(WID,  1,  4) = 'VCTG' or
 SUBSTR(WID,  1,  3) = 'CAT' or
 SUBSTR(WID,  1,  5) = 'CFALS' or
 SUBSTR(WID,  1,  3) = 'ALS' or
 SUBSTR(WID,  1,  4) = 'OCTG'
 ) and
 STATE = 'A'
