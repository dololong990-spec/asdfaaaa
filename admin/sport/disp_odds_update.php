<?php
include_once("/var/www/toto/_/common.php");
$exist = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$idx}'");
if($exist){
    if($exist['display'] == 1){

        sql_query("UPDATE sport_odds SET display = 0 WHERE idx = '{$idx}' ");
    } else {

        sql_query("UPDATE sport_odds SET display = 1 WHERE idx = '{$idx}' ");
    }
    die("정상처리되었습니다");
} else {
    die("없는 배당입니다.");
}