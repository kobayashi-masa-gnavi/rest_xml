select
 s.shop_id,
 s.card_id,
 s.delete_flag,
 c.card_name
 from shop_card s, card_master c
 where (@WHERE) and (s.card_id = c.card_id)