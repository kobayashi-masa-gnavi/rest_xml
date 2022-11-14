SELECT
 s.SID as SID,
 s.WID as WID,
 a.AID as AID,
 p.PID as PID,
 s.START_DATE as START_DATE,
 s.END_DATE as END_DATE,
 s.PRIORITY as PRIORITY,
 s.STATE as STATE,
 s.REGISTDATE as REGISTDATE,
 s.UPDATEDATE as UPDATEDATE,
 s.REGIST_USER as REGIST_USER,
 s.UPDATE_USER as UPDATE_USER,
 s.NOTE as NOTE
 FROM common.shop_word s
 JOIN common.aggregation a ON s.WID = a.WID
 LEFT JOIN common.word p ON a.AID = p.WID
 WHERE (@WHERE) and (SUBSTR(a.AID,  1,  5) = 'RSKWD') and (s.STATE = 'A') and ((s.WID LIKE 'CTG%' AND s.PRIORITY IN ('1','2')) OR (s.WID LIKE 'EDB%' AND s.PRIORITY IN ('1','2','3')) OR (s.WID NOT LIKE 'CTG%' AND s.WID NOT LIKE 'EDB%' ))
ORDER BY 
PRIORITY IS NULL,
PRIORITY
