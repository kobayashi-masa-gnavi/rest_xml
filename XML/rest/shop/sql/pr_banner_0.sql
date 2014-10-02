SELECT
 PR_ID,
 FRAME_ID,
 PR_TYPE,
 ID,
 to_char(START_DATE,'yyyy-mm-dd"T"hh24:mi:ss"Z"ss') as START_DATE,
 to_char(END_DATE,'yyyy-mm-dd"T"hh24:mi:ss"Z"ss') as END_DATE,
 REGISTDATE,
 UPDATEDATE
 FROM restaurant.pr_banner
 WHERE (@WHERE) and 
 (sysdate <= END_DATE) and (PR_TYPE = 0)
 ORDER BY START_DATE ASC, PR_ID DESC
