<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
$idx = $bet_log_odds_idx;
$data = sql_fetch("SELECT * FROM betting_log_odds WHERE idx = '{$idx}'");
$data2 = sql_fetch("SELECT * FROM betting_log  WHERE `unique` = '{$data['bet_id']}'");
if($data){
    sql_query("UPDATE betting_log_odds SET bet_where = 'return',`status` = '적특',odds = 1 WHERE idx = '{$data['idx']}'");
    sql_query("UPDATE betting_log SET bet_status = '대기' WHERE `unique` = '{$data['bet_id']}'");
    delete_money($data2['mb_id'],'@sport', "admin", $data['bet_id']);
    alert("처리완료");
} else {
    alert("오류발생");
}