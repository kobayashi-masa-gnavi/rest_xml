SELECT
 s.SID as SID,
 s.WID as WID,
 w.PID as PID,
 to_char(s.START_DATE,'yyyy-mm-dd hh24:mi:ss') as START_DATE,
 to_char(s.END_DATE,'yyyy-mm-dd hh24:mi:ss') as END_DATE,
 s.PRIORITY as PRIORITY,
 s.STATE as STATE,
 s.REGISTDATE as REGISTDATE,
 s.UPDATEDATE as UPDATEDATE,
 s.REGIST_USER as REGIST_USER,
 s.UPDATE_USER as UPDATE_USER,
 s.NOTE as NOTE
 FROM common.shop_word s, common.word w
 WHERE (s.WID = w.WID) and (@WHERE) and (s.STATE = 'A') and (NOT REGEXP_LIKE(s.WID,'^(CTG|LCT)') or PRIORITY in (1, 2))
 ORDER BY PRIORITY
