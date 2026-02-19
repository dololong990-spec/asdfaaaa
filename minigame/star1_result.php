<?php
include_once("/var/www/toto/_/common.php");
$data = file_get_contents("https://boscore.com/plugin/ladder/ladder_result.php?ld_mode=1");
$data = json_decode($data,true);
var_dump($data);
$match_id = "%021".$data['times'];
switch($data['start_point']){
    case "first":
        $win = "w";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '출발점좌우' AND (win IS NULL or win = '')");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        //첫번째
        break;
    case "second":
        $win = "l";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '출발점좌우' AND (win IS NULL or win = '')");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        //두번째
        break;
} 
switch($data['ladder_type']){
    case "type1":
        $win = "w";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '사다리34줄' AND (win IS NULL or win = '')");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        //3줄
        break;
    case "type2":
        //4줄
        $win = "l";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '사다리34줄' AND (win IS NULL or win = '')");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        
        break;
} 
switch($data['answer']){
    case "odd":
        $win = "w";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '사다리홀짝' AND (win IS NULL or win = '')");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        //홀
        break;
    case "even":
        $win = "l";
        $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '사다리홀짝' AND (win IS NULL or win = '')");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
        }
        //짝
        break;
} 
if($data['start_point'] == "first" && $data['answer'] == "even" && $data['ladder_type'] == "type1"){
    
    $win = "w";
    $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '일반조합1' AND (win IS NULL or win = '')");
    while($res = sql_fetch_array($sql)){
        sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
    }
    $win = "lose";
    $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '일반조합2' AND (win IS NULL or win = '')");
    while($res = sql_fetch_array($sql)){
        sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
    }
} else if($data['start_point'] == "first" && $data['answer'] == "odd" && $data['ladder_type'] == "type2"){

    $win = "w";
    $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '일반조합2' AND (win IS NULL or win = '')");
    while($res = sql_fetch_array($sql)){
        sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
    }
    $win = "lose";
    $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '일반조합1' AND (win IS NULL or win = '')");
    while($res = sql_fetch_array($sql)){
        sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
    }
} else if($data['start_point'] == "second" && $data['answer'] == "odd" && $data['ladder_type'] == "type1"){

    $win = "l";
    $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '일반조합1' AND (win IS NULL or win = '')");
    while($res = sql_fetch_array($sql)){
        sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
    }
    $win = "lose";
    $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '일반조합2' AND (win IS NULL or win = '')");
    while($res = sql_fetch_array($sql)){
        sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
    }
} else if($data['start_point'] == "second" && $data['answer'] == "even" && $data['ladder_type'] == "type2"){

    $win = "l";
    $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '일반조합2' AND (win IS NULL or win = '')");
    while($res = sql_fetch_array($sql)){
        sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
    }
    $win = "lose";
    $sql = sql_query("SELECT * FROM minigame_odds WHERE match_id LIKE '{$match_id}' AND market_name = '일반조합1' AND (win IS NULL or win = '')");
    while($res = sql_fetch_array($sql)){
        sql_query("UPDATE minigame_odds SET win = '{$win}' WHERE idx = '{$res['idx']}'");
    }
} 
var_dump($match_id);
sql_query("UPDATE minigame_data SET status_id = '완료', status_kr = '완료' WHERE match_id LIKE '{$match_id}'");

$sql = "SELECT * FROM betting_log WHERE bet_status = '대기' AND sport_type = 'minigame'";
$sql = sql_query($sql);
while($row = sql_fetch_array($sql)){
    $odds = sql_query("SELECT * FROM betting_log_odds WHERE `bet_id` = '{$row['unique']}'");
    $total_odds = 1;
    while($data = sql_fetch_array($odds)){
        if($row['sport_type'] == 'minigame'){
            $oddsdata = sql_fetch("SELECT * FROM minigame_odds WHERE idx = '{$data['odds_id']}'");
            if($oddsdata['win']){
                if($oddsdata['win'] != $data['bet_where']){
                    sql_query("UPDATE betting_log_odds SET status = '패배' WHERE idx = '{$data['idx']}'");
                    $total_odds = 0;
                } else if($oddsdata['win'] == $data['bet_where']){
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