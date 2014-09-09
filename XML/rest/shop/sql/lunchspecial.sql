SELECT
 * 
 from 
 restaurant.lunch_special 
 where 
 (order_no in (1,2,3,4,5)) and
 (@WHERE)
