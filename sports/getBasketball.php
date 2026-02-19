<?php
include_once("/var/www/toto/_/common.php");
$sport = sql_query("SELECT * FROM sports_data WHERE sport = 'basketball' AND is_proc = 0 AND status_kr != '경기전'");
//{"1":"30","2":"28","3":"18","4":"14","ft":"90","score":"90"}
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
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16004,16005,16006) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'];
                    $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_home'],true)['2'];
                    $win = '';
                    switch($odds['market_id']){
                        case 16004:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "return";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 16005:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 16006:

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
        if($match['period_kr'] == '2쿼터'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16007,16008,16009) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'];
                    $awayScore = json_decode($match['score_away'],true)['1'];
                    $win = '';
                    switch($odds['market_id']){
                        case 16007:
                            if($homeScore > $awayScore){
                                $win = "w";    
                            } else if($homeScore == $awayScore){
                                $win = "return";    
                            } else if($homeScore < $awayScore){
                                $win = "l";    
                            } 
                            break;
                        case 16008:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 16009:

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
        if($match['period_kr'] == '3쿼터'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16014,16015) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['2'];
                    $awayScore = json_decode($match['score_away'],true)['2'];
                    $win = '';
                    switch($odds['market_id']){
                        case 16014:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 16015:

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
        
        if($match['period_kr'] == '4쿼터'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16016,16017) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['3'];
                    $awayScore = json_decode($match['score_away'],true)['3'];
                    $win = '';
                    switch($odds['market_id']){
                        case 16016:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 16017:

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
        if($match['period_kr'] == '연장전'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16018,16019) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['4'];
                    $awayScore = json_decode($match['score_away'],true)['4'];
                    $win = '';
                    switch($odds['market_id']){
                        case 16018:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 16019:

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

        
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16004,16005,16006) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'];
                $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_home'],true)['2'];
                $win = '';
                switch($odds['market_id']){
                    case 16004:
                        if($homeScore > $awayScore){
                            $win = "w";    
                        } else if($homeScore == $awayScore){
                            $win = "return";    
                        } else if($homeScore < $awayScore){
                            $win = "l";    
                        } 
                        break;
                    case 16005:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 16006:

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
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16007,16008,16009) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['1'];
                $awayScore = json_decode($match['score_away'],true)['1'];
                $win = '';
                switch($odds['market_id']){
                    case 16007:
                        if($homeScore > $awayScore){
                            $win = "w";    
                        } else if($homeScore == $awayScore){
                            $win = "return";    
                        } else if($homeScore < $awayScore){
                            $win = "l";    
                        } 
                        break;
                    case 16008:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 16009:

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
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16014,16015) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['2'];
                $awayScore = json_decode($match['score_away'],true)['2'];
                $win = '';
                switch($odds['market_id']){
                    case 16014:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 16015:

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

        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16016,16017) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['3'];
                $awayScore = json_decode($match['score_away'],true)['3'];
                $win = '';
                switch($odds['market_id']){
                    case 16016:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 16017:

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

        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16018,16019) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['4'];
                    $awayScore = json_decode($match['score_away'],true)['4'];
                    $win = '';
                    switch($odds['market_id']){
                        case 16018:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 16019:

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
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (16001,16002,16003,16020,16021) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['score'];
                $awayScore = json_decode($match['score_away'],true)['score'];
                $win = '';
                switch($odds['market_id']){
                    case 16001:
                        if($homeScore > $awayScore){
                            $win = "w";    
                        } else if($homeScore == $awayScore){
                            $win = "return";    
                        } else if($homeScore < $awayScore){
                            $win = "l";    
                        } 
                        break;
                    case 16002:
                    case 16020:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 16003:
                    case 16021:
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

