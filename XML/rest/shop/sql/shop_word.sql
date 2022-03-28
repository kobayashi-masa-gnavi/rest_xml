SELECT
 s.SID as SID,
 s.WID as WID,
 w.PID as PID,
 DATE_FORMAT(s.START_DATE,'%Y-%m-%d %T') as START_DATE,
 DATE_FORMAT(s.END_DATE,'%Y-%m-%d %T') as END_DATE,
 s.PRIORITY as PRIORITY,
 s.STATE as STATE,
 s.REGISTDATE as REGISTDATE,
 s.UPDATEDATE as UPDATEDATE,
 s.REGIST_USER as REGIST_USER,
 s.UPDATE_USER as UPDATE_USER,
 s.NOTE as NOTE
 FROM common.shop_word s, common.word w
 WHERE (s.WID = w.WID) and (@WHERE) and s.STATE = 'A' and (s.WID NOT REGEXP '^(CTG|LCT)' or PRIORITY in (1, 2))
 ORDER BY PRIORITY
