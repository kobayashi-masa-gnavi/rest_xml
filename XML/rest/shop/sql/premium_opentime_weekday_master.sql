select
 weekday_id,
 delete_flag,
 opentime_weekday,
 create_date,
 update_date
 from opentime_weekday_master
 where (@WHERE)
