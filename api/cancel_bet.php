<?php
include_once("/var/www/toto/_/common.php");
$cfgs = sql_fetch("SELECT * FROM site_setting");
$sql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$unique}'"); 
while($row = sql_fetch_array($sql)){
    if($row['odds_id'] != 777){
        $odds = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$row['odds_id']}'");
        $data = sql_fetch("SELECT * FROM sports_data WHERE match_id = '{$odds['match_id']}'");
        if(strtotime($data['time']) < time()){
            alert("취소 불가능한 경기입니다.");
        }
    }
}

$sql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$unique}'"); 
while($row = sql_fetch_array($sql)){
        sql_query("UPDATE betting_log_odds SET status = '적특', odds = '1.0' WHERE idx = '{$row['idx']}'");
}
sql_query("UPDATE betting_log SET is_cancel = 1 WHERE `unique` = '{$unique}'");
alert("취소처리 되었습니다.");
