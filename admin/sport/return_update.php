<?php
include_once("/var/www/toto/_/common.php");
$exist = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$idx}'");
if($exist){
    $win = "return";
    sql_query("UPDATE sport_odds SET is_manual = 1, win = '{$win}' WHERE idx = '{$idx}' ");
    die("정상처리되었습니다");
} else {
    die("없는 배당입니다.");
}