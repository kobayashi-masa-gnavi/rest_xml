SELECT
 d.SHOP_ID as SID,
 a.WID as WID,
 a.AID as AID,
 p.PID as PID,
 d.DG_ORDER as PRIORITY,
 d.DEL_FLG as DEL_FLG
 FROM restaurant.shop_dish_genre d
 INNER JOIN common.aggregation a
 ON (d.DG_ID = a.WID)
 LEFT JOIN common.word p
 ON (a.AID = p.WID)
 WHERE (@WHERE) and (SUBSTR(a.AID,  1,  5) = 'RSFST' or SUBSTR(a.AID,  1,  5) = 'LSFST') and (d.DEL_FLG = 0)
 ORDER BY d.DG_ORDER
