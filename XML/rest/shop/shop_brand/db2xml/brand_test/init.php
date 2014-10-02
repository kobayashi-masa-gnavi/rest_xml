<?php
function init()
{
    $sql="delete brand.brandmenutab where brandid = '2027'";
    update(null,$sql);
    $sql="delete brand.brandmenu where brandid = '2027'";
    update(null,$sql);
    $sql="delete brand.brandfair where brandid = '2027'";
    update(null,$sql);
    $sql="delete brand.brandfair_menu where brandid = '2027'";
    update(null,$sql);
    $sql="delete brand.brand where brandid = '2027'";
    update(null,$sql);
    $sql="delete brand.brand_info where brandid = '2027'";
    update(null,$sql);
    $sql="delete brand.brandcouponpage where brandid = '2027'";
    update(null,$sql);
}



?>
