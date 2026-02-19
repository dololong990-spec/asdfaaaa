<?php
include_once("/var/www/toto/_/common.php");
$sport = sql_query("SELECT * FROM sports_data WHERE sport = 'volleyball' AND is_proc = 0 AND status_kr != '경기전'");
//{"1_set":"1","2_set":"0","3_set":"0","4_set":"1","5_set":"1","1":"25","2":"28","3":"20","4":"25","5":"15","score":"113","score_set":"3"}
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
        if($match['period_kr'] == '2세트'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (18009,18010,18011,18012,18013,18014) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'];
                    $awayScore = json_decode($match['score_away'],true)['1'];
                    $win = '';
                    switch($odds['market_id']){
                        case 18009:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "return";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 18010:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 18011:
                            if(($homeScore + $awayScore) < $odds['point']){
                                $win = "w";    
                            } else if(($homeScore + $awayScore) == $odds['point']){
                                $win = "return";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 18012:
                            
                            if (($homeScore + $awayScore) % 2 == 0) {
                                $win = "l";
                            } else {
                                $win = "w";
                            }
                            break;
                        
                        case 18013:
                            if ($homeScore >=24 && $awayScore >= 24) {
                                $win = "w";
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

        }
    }

    if($match['status_kr'] == '경기종료') {
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (18009,18010,18011,18012,18013,18014) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['1'];
                $awayScore = json_decode($match['score_away'],true)['1'];
                $win = '';
                switch($odds['market_id']){
                    case 18009:
                        if($homeScore > $awayScore){
                            $win = "w";    
                        } else if($homeScore == $awayScore){
                            $win = "return";    
                        } else if($homeScore < $awayScore){
                            $win = "l";    
                        } 
                        break;
                    case 18010:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 18011:
                        if(($homeScore + $awayScore) < $odds['point']){
                            $win = "w";    
                        } else if(($homeScore + $awayScore) == $odds['point']){
                            $win = "return";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 18012:
                        
                        if (($homeScore + $awayScore) % 2 == 0) {
                            $win = "l";
                        } else {
                            $win = "w";
                        }
                        break;
                    
                    case 18013:
                        if ($homeScore >=24 && $awayScore >= 24) {
                            $win = "w";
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
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (18001,18002) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['score_set'];
                    $awayScore = json_decode($match['score_away'],true)['score_set'];
                    $win = '';
                    switch($odds['market_id']){
                        
                        case 18001:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "return";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 18002:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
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
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (18003,18004,18057) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['score'];
                    $awayScore = json_decode($match['score_away'],true)['score'];
                    $win = '';
                    switch($odds['market_id']){
                        case 18057:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 18003:
                            if(($homeScore + $awayScore) < $odds['point']){
                                $win = "w";    
                            } else if(($homeScore + $awayScore) == $odds['point']){
                                $win = "return";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 18004:
                            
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
        sql_query("UPDATE sports_data SET is_proc = 1 WHERE idx = '{$match['idx']}'");
    }
}

