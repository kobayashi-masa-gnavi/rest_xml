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
 WHERE (s.WID = w.WID) and (@WHERE) and (SUBSTR(s.WID,  1,  6) = 'BRNEDB') and (s.STATE = 'A')
 ORDER BY PRIORITY
