<?php
include_once("/var/www/toto/_/common.php");
$sport = sql_query("SELECT * FROM sports_data WHERE sport = 'soccer' AND is_proc = 0 AND status_kr != '경기전'");
while($match = sql_fetch_array($sport)){
    if(!sql_fetch("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}'")) continue;
    if($match['status_kr'] == "경기연기" || $match['status_kr'] == "경기중단(Susp.)"){

        $win = "return";    
        $sql = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE sport_odds SET win = '{$win}',home_score = '{$homeScore}',away_score = '{$awayScore}' WHERE idx = '{$res['idx']}'");
        }
    }
    if($match['status_kr'] == '경기중') {
        if($match['period_kr'] == '하프타임'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (10025,10027,10018,10033,10036,10037,10039,10041,10052) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'];
                    $awayScore = json_decode($match['score_away'],true)['1'];
                    $win = '';
                    switch($odds['market_id']){
                        case 10025:
                            if($homeScore > 0 && $awayScore > 0){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        
                        case 10018:
                        case 10036:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 10027:
                        case 10037:

                            if(($homeScore + $awayScore) < $odds['point']){
                                $win = "w";    
                            } else if(($homeScore + $awayScore) == $odds['point']){
                                $win = "return";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 10033:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "t";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 10041:
                            
                            if (($homeScore + $awayScore) % 2 == 0) {
                                $win = "l";
                            } else {
                                $win = "w";
                            }
                            break;
                            
                    }
                    
                    $sql = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id = '{$odds['market_id']}' AND point = '{$odds['point']}'");
                    while($res = sql_fetch_array($sql)){
                        sql_query("UPDATE sport_odds SET win = '{$win}',home_score = '{$homeScore}',away_score = '{$awayScore}' WHERE idx = '{$res['idx']}'");
                    }
                    
                }
            }

        }
    }
    if($match['status_kr'] == '경기종료') {
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (10025,10027,10018,10033,10036,10037,10039,10041,10052) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'];
                    $awayScore = json_decode($match['score_away'],true)['1'];
                    $win = '';
                    switch($odds['market_id']){
                        case 10025:
                            if($homeScore > 0 && $awayScore > 0){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        
                        case 10018:
                        case 10036:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 10027:
                        case 10037:

                            if(($homeScore + $awayScore) < $odds['point']){
                                $win = "w";    
                            } else if(($homeScore + $awayScore) == $odds['point']){
                                $win = "return";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 10033:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "t";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 10041:
                            
                            if (($homeScore + $awayScore) % 2 == 0) {
                                $win = "l";
                            } else {
                                $win = "w";
                            }
                            break;
                            
                    }
                    
                    $sql = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id = '{$odds['market_id']}' AND point = '{$odds['point']}'");
                    while($res = sql_fetch_array($sql)){
                        sql_query("UPDATE sport_odds SET win = '{$win}',home_score = '{$homeScore}',away_score = '{$awayScore}' WHERE idx = '{$res['idx']}'");
                    }
                    
                }
            }

            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (10026,10028,10043,10042) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    
                    $homeScore = json_decode($match['score_home'],true)['2'];
                    $awayScore = json_decode($match['score_away'],true)['2'];
                    $win = '';
                    switch($odds['market_id']){
                        case 10026:
                            if($homeScore > 0 && $awayScore > 0){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 10028:

                            if(($homeScore + $awayScore) < $odds['point']){
                                $win = "w";    
                            } else if(($homeScore + $awayScore) == $odds['point']){
                                $win = "return";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 10043:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "t";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 10042:
                            
                            if (($homeScore + $awayScore) % 2 == 0) {
                                $win = "l";
                            } else {
                                $win = "w";
                            }
                            break;
                            
                    }
                    $sql = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id = '{$odds['market_id']}' AND point = '{$odds['point']}'");
                    while($res = sql_fetch_array($sql)){
                        sql_query("UPDATE sport_odds SET win = '{$win}',home_score = '{$homeScore}',away_score = '{$awayScore}' WHERE idx = '{$res['idx']}'");
                    }
                }
            }
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id NOT IN (10026,10028,10043,10042,10025,10027,10033,10036,10037,10039,10041,10052) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'];
                    $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_away'],true)['2'];
                    $win = '';
                    switch($odds['market_id']){
                        case 10003:
                            if($homeScore > 0 && $awayScore > 0){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        
                        case 10009:
                        case 10008:
                        case 10010:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 10011:
                        case 10012:
                        case 10013:
                        case 10014:
                        case 10015:

                            if(($homeScore + $awayScore) < $odds['point']){
                                $win = "w";    
                            } else if(($homeScore + $awayScore) == $odds['point']){
                                $win = "return";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 10001:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "t";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 10024:
                            
                            if (($homeScore + $awayScore) % 2 == 0) {
                                $win = "l";
                            } else {
                                $win = "w";
                            }
                            break;
                        case 10004:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "return";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            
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

