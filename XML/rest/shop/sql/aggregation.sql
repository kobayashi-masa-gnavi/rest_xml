SELECT
 AID as WID,
 WID as PID
 FROM common.aggregation
 WHERE (@WHERE) and (SUBSTR(AID,  1,  2) = 'RF' or SUBSTR(AID,  1,  3) = 'CAT' or SUBSTR(AID,  1,  3) = 'ALS' or SUBSTR(AID,  1,  5) = 'CFALS')
