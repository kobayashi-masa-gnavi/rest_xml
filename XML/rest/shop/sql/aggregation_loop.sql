SELECT
 AID as WID,
 WID as PID
 FROM common.aggregation
 WHERE (@WHERE) and ((SUBSTR(WID,  1,  2) = 'RF' and SUBSTR(AID,  1,  2) = 'RF') or (SUBSTR(WID,  1,  3) = 'CAT' and SUBSTR(AID,  1,  3) = 'CAT'))
