SELECT
 AID as WID,
 WID as PID
 FROM common.aggregation
 WHERE (@WHERE) and SUBSTR(AID,  1,  2) = 'RF'
