SELECT
 s.SID as SID,
 s.WID as WID,
 w.PID as PID,
 s.START_DATE as START_DATE,
 s.END_DATE as END_DATE,
 s.PRIORITY as PRIORITY,
 s.STATE as STATE,
 s.REGISTDATE as REGISTDATE,
 s.UPDATEDATE as UPDATEDATE,
 s.REGIST_USER as REGIST_USER,
 s.UPDATE_USER as UPDATE_USER,
 s.NOTE as NOTE
 FROM common.shop_word s, common.word w
 WHERE (s.WID = w.WID) and (@WHERE) and (SUBSTR(s.WID,  1,  3) = 'EDB' or SUBSTR(s.WID,  1,  3) = 'CTG' or SUBSTR(s.WID,  1,  3) = 'LCT') and (s.PRIORITY = 1 or s.PRIORITY = 2 or s.PRIORITY = 3) and (s.STATE = 'A')
 ORDER BY PRIORITY
