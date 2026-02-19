<?php
include_once("/var/www/toto/_/common.php");
$data = file_get_contents("https://ntry.com/data/json/games/eos_powerball/1min/recent_result.json");
$data = json_decode($data,true);
foreach($data as $row){
    $match_id = date("Ymd",strtotime($row['reg_date']))."001".$row['date_round'];
    $exist = sql_fetch("SELECT * FROM minigame_data WHERE match_id = '{$match_id}' AND status_kr = '완료'");
    $normal = $row['ball_1'] +$row['ball_2'] + $row['ball_3'] + $row['ball_4'] + $row['ball_5'];     
    if($exist) continue;
    if ($row['powerball'] % 2 == 0) {
        $win = "l";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼홀짝'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        if($row['powerball'] > 5){
            $win = "l";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼짝언더오버'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else {
            $win = "w";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼짝언더오버'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        }
        
        $win = "lose";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼홀언더오버'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        $win = "lose";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼홀일반홀짝'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        if($normal % 2 == 0){
            $win = "l";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼짝일반홀짝'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else {

            $win = "w";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼짝일반홀짝'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        }
    } else {
        $win = 'w';
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼홀짝'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }

        if($row['powerball'] > 5){
            $win = "l";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼홀언더오버'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else {
            $win = "w";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼홀언더오버'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        }
        
        $win = "lose";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼짝언더오버'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        $win = "lose";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼짝일반홀짝'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        if($normal % 2 == 0){
            $win = "l";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼홀일반홀짝'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else {

            $win = "w";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼홀일반홀짝'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        }
    }
    if($normal % 2 == 0){
        $win = "l";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀짝'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
            
        if($normal > 72){
            $win = "l";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼짝언더오버'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else {
            $win = "w";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼짝언더오버'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        }
        $win = "lose";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀언더오버'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        $win = "lose";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀대중소'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        if($normal < 64){

            $win = "l";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼짝대중소'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else if($normal > 64 && $normal < 81){

            $win = "t";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼짝대중소'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else if($normal > 81){

            $win = "w";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼짝대중소'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        }
    } else {

        $win = "w";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀짝'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        
        if($normal > 72){
            $win = "l";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀언더오버'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else {
            $win = "w";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀언더오버'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        }
        $win = "lose";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼짝언더오버'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        $win = "lose";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼짝대중소'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }

        if($normal < 64){

            $win = "l";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀대중소'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else if($normal > 64 && $normal < 81){

            $win = "t";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀대중소'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        } else if($normal > 81){

            $win = "w";
            $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼홀대중소'");
            while($res = sql_fetch_array($sql)){
                sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
            }
        }
    }
    
    if($normal > 72){
        $win = "l";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼언더오버'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
    } else {
        $win = "w";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '일반볼언더오버'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
    }

    if($row['powerball'] >= 5){
        $win = "l";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼언더오버'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
    } else {
        $win = "w";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$match_id}' AND market_name = '파워볼언더오버'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
    }
    sql_query("UPDATE minigame_data SET status_id = '완료', status_kr = '완료' WHERE match_id = '{$match_id}'");
}
$sql = "SELECT * FROM betting_log WHERE bet_status = '대기' AND sport_type = 'minigame'";
$sql = sql_query($sql);
while($row = sql_fetch_array($sql)){
    $odds = sql_query("SELECT * FROM betting_log_odds WHERE `bet_id` = '{$row['unique']}'");
    $total_odds = 1;
    while($data = sql_fetch_array($odds)){
        if($row['sport_type'] == 'minigame'){
            $oddsdata = sql_fetch("SELECT * FROM minigame_odds WHERE idx = '{$data['odds_id']}'");
            if($oddsdata['win']){
                if($oddsdata['win'] != $data['bet_where'] && $oddsdata['win'] != "return"){
                    sql_query("UPDATE betting_log_odds SET status = '패배' WHERE idx = '{$data['idx']}'");
                    $total_odds = 0;
                } 
                if($oddsdata['win'] == "return"){
                    sql_query("UPDATE betting_log_odds SET status = '적특' WHERE idx = '{$data['idx']}'");
                    
                    $total_odds = $total_odds * 1;
                }
                if($oddsdata['win'] == $data['bet_where']){
                    sql_query("UPDATE betting_log_odds SET status = '승리' WHERE idx = '{$data['idx']}'");
                    switch($data['bet_where']){
                        case "w":
                            $returnOdds = $oddsdata['home'];
                            break;
                        case "t":
                            $returnOdds = $oddsdata['draw'];
                            break;
                        case "l":
                            $returnOdds = $oddsdata['away'];
                            break;
                    }
                    $total_odds = $total_odds * $returnOdds;
                }
            }
        }
    }
    $recheck = sql_fetch("SELECT count(*) as cnt FROM betting_log_odds WHERE `bet_id` = '{$row['unique']}' AND status = '대기중'");
    if($recheck['cnt'] == 0){
        if($total_odds > 0){

            $a = insert_money($row['mb_id'],floor($row['betting_amt'] * $total_odds) ,date("Y-m-d H:i:s")." 미니게임 베팅 당첨", '@minigame', "admin", $row['unique']);
            sql_query("UPDATE betting_log SET bet_status = '당첨' WHERE `unique` = '{$row['unique']}'");
        } else {
            sql_query("UPDATE betting_log SET bet_status = '낙첨' WHERE `unique` = '{$row['unique']}'");
        }
    }
}
/*
 [0]=>
  object(stdClass)#1 (10) {
    ["ball_1"]=>
    int(14)
    ["ball_2"]=>
    int(20)
    ["ball_3"]=>
    int(12)
    ["ball_4"]=>
    int(25)
    ["ball_5"]=>
    int(28)
    ["powerball"]=>
    int(8)
    ["reg_date"]=>
    string(10) "2024-03-07"
    ["date_round"]=>
    int(745)
    ["round"]=>
    int(330270925)
    ["fixed_date_round"]=>
    string(5) "74280"
  }
*/