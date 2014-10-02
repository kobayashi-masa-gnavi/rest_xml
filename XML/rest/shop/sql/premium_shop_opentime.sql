select
 shop_id,
 opentime_id,
 delete_flag,
 name_id,
 weekday_id,
 start_time,
 end_time,
 lo_time,
 note,
 create_date,
 update_date
 from shop_opentime
 where (@WHERE)
