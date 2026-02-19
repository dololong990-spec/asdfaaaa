<?php
include_once ("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
$exist = sql_fetch("SELECT * FROM 입금 WHERE idx = '{$idx}'");
$addPoint = round($exist['충전금액'] / 100 * $per);
$now = date("Y-m-d H:i:s");
$a = insert_point($exist['아이디'],$addPoint,date("Y-m-d H:i:s")." 입금 보너스", '@deposit', "admin", $idx);
die("포인트 지급완료");