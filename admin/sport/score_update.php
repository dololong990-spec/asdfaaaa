<?php
include_once("/var/www/toto/_/common.php");
$exist = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$idx}'");
if($exist){
    if($home > $away){
        $win = "home";
    } else if($home < $away){
        $win = "away";
    } else {
        if($exist['draw'] > 0){
            $win = "draw";
        } else {
            $win = "return";
        }
    }
    sql_query("UPDATE sport_odds SET home_score = '{$home}', away_score = '{$away}', is_manual = 1, win = '{$win}' WHERE idx = '{$idx}' ");
    die("정상처리되었습니다");
} else {
    die("없는 배당입니다.");
}