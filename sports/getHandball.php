<?php
include_once("/var/www/toto/_/common.php");
$sport = sql_query("SELECT * FROM sports_data WHERE sport = 'handball' AND is_proc = 0 AND status_kr != '경기전'");
//{"1":"13","2":"16","ft":"29","score":"29"}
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

        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (17001,17002,17003) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['score'];
                    $awayScore = json_decode($match['score_away'],true)['score'];
                    $win = '';
                    switch($odds['market_id']){
                        case 17001:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "t";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 17002:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 17003:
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

