select distinct
 sg.ID,
 sg.ST_ID,
 w.PID,
 sg.STATE,
 sg.ST_ORDER
FROM
 common.shop_style_genre sg,
 common.word w
WHERE
 (@WHERE)
 AND sg.ST_ID = w.WID
 AND sg.STATE = 'A'
 AND w.STATE = 'A'
 ORDER BY sg.ST_ORDER
