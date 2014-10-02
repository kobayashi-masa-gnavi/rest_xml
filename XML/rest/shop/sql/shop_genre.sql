SELECT
 sg.ID,
 sg.ST_ID,
 sg.FG_ID,
 wm.WID as WID,
 wm.PID as PID,
 sg.STATE,
 sg.ST_ORDER,
 sg.FG_ORDER
from
 common.shop_style_genre sg,
 common.word ws,
 common.word wm
where
 (@WHERE)
 AND sg.FG_ID = ws.WID
 AND ws.PID = wm.WID
 AND sg.STATE = 'A'
 AND ws.STATE = 'A'
 AND wm.STATE = 'A'
 ORDER BY sg.ST_ORDER,sg.FG_ORDER
