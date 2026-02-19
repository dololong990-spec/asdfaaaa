<?php
include_once("/var/www/toto/_/common.php");
$sport = sql_query("SELECT * FROM sports_data WHERE sport = 'esports' AND is_proc = 0 AND status_kr != '경기전'");
//{"k1":"8","k2":"15","k3":"9",
// 첫 타워"f_t1":"1",
// 첫 바론"f_b1":"0",
// 첫 용"f_d1":"0",
//"1":"0","2":"1","3":"0","score":"1"}
//{"k1":"19","k2":"7","k3":"10","f_t1":"1","f_b1":"1","f_d1":"0","1":"1","2":"0","score":"1"}
while($match = sql_fetch_array($sport)){
    if(!sql_fetch("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}'")) continue;
    if($match['status_kr'] == "경기연기" || $match['status_kr'] == "경기중단(Susp.)"){

        $win = "return";    
        $sql = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE sport_odds SET win = '{$win}',home_score = '{$homeScore}',away_score = '{$awayScore}' WHERE idx = '{$res['idx']}'");
        }
    }
    
    if($match['status_kr'] == '경기종료') {
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (20001,20002,20003) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['score'];
                $awayScore = json_decode($match['score_away'],true)['score'];
                $win = '';
                switch($odds['market_id']){
                    case 20001:
                        if($homeScore > $awayScore){
                            $win = "w";    
                        } else if($homeScore == $awayScore){
                            $win = "return";    
                        } else if($homeScore < $awayScore){
                            $win = "l";    
                        } 
                        break;
                    case 20002:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 20003:
                        if(($homeScore + $awayScore) < $odds['point']){
                            $win = "w";    
                        } else if(($homeScore + $awayScore) == $odds['point']){
                            $win = "return";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                        
                }
                
                $sql = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id = '{$odds['market_id']}' AND point = '{$odds['point']}'");
                while($res = sql_fetch_array($sql)){
                    sql_query("UPDATE sport_odds SET win = '{$win}',home_score = '{$homeScore}',away_score = '{$awayScore}' WHERE idx = '{$res['idx']}'");
                }
                
            }
        }
        sql_query("UPDATE sports_data SET is_proc = 1 WHERE idx = '{$match['idx']}'");
    }
}




$sql = "SELECT * FROM betting_log WHERE bet_status = '대기' AND sport_type = 'sports'";
$sql = sql_query($sql);
while($row = sql_fetch_array($sql)){
    $odds = sql_query("SELECT * FROM betting_log_odds WHERE `bet_id` = '{$row['unique']}' AND odds_id != 777");
    $total_odds = 1;
    while($data = sql_fetch_array($odds)){
        if($row['sport_type'] == 'sports'){
            $oddsdata = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$data['odds_id']}'");
            if($oddsdata['win'] && $data['bet_where'] != 'return'){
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
                    if($data['marketname']){

                        switch($data['bet_where']){
                            case "w":
                                $returnOdds = $data['home_odds'];
                                break;
                            case "t":
                                $returnOdds = $data['draw_odds'];
                                break;
                            case "l":
                                $returnOdds = $data['away_odds'];
                                break;
                        }
                    }
                    if($data['odds_id'] == 777){
                        $returnOdds = $data['odds'];
                    }
                    $total_odds = $total_odds * $returnOdds;
                }
            }
            if($data['bet_where'] == "return"){
                $total_odds = $total_odds * 1;

            }
        }
    }
    $recheck = sql_fetch("SELECT count(*) as cnt FROM betting_log_odds WHERE `bet_id` = '{$row['unique']}' AND status = '대기중'");
    if($recheck['cnt'] == 0){
        if($total_odds > 0){

            $a = insert_money($row['mb_id'],floor($row['betting_amt'] * round($total_odds,2)) ,date("Y-m-d H:i:s")." 스포츠 베팅 당첨", '@sport', "admin", $row['unique']);
            sql_query("UPDATE betting_log SET bet_status = '당첨' WHERE `unique` = '{$row['unique']}'");
        } else {
            sql_query("UPDATE betting_log SET bet_status = '낙첨' WHERE `unique` = '{$row['unique']}'");
        }
    }
}
sleep(10);