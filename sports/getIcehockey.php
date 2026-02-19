<?php
include_once("/var/www/toto/_/common.php");
$sport = sql_query("SELECT * FROM sports_data WHERE sport = 'icehockey' AND is_proc = 0 AND status_kr != '경기전'");
//{"1":"1","2":"3","3":"2","ft":"6","score":"6"}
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
        if($match['period_kr'] == '2피리어드'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (15013,15014,15015,15018,15019) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'];
                    $awayScore = json_decode($match['score_away'],true)['1'];
                    $win = '';
                    switch($odds['market_id']){
                        case 15013:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "return";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 15014:
                        case 15018:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 15019:
                        case 15015:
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

        }
    }
    if($match['status_kr'] == '경기종료') {

        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (15013,15014,15015,15018,15019) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['1'];
                $awayScore = json_decode($match['score_away'],true)['1'];
                $win = '';
                switch($odds['market_id']){
                    case 15013:
                        if($homeScore > $awayScore){
                            $win = "w";    
                        } else if($homeScore == $awayScore){
                            $win = "return";    
                        } else if($homeScore < $awayScore){
                            $win = "l";    
                        } 
                        break;
                    case 15014:
                    case 15018:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 15019:
                    case 15015:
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
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (15001,15002,15003,15009,15004,15051,15052,15053,15054) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['ft'];
                    $awayScore = json_decode($match['score_away'],true)['ft'];
                    $win = '';
                    switch($odds['market_id']){
                        case 15001:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "return";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 15004:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "t";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 15002:
                        case 15051:
                        case 15053:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 15003:
                        case 15052:
                        case 15054:
                            if(($homeScore + $awayScore) < $odds['point']){
                                $win = "w";    
                            } else if(($homeScore + $awayScore) == $odds['point']){
                                $win = "return";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                            
                        case 15009:
                            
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

