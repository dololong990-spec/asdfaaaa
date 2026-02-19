<?php
include_once("/var/www/toto/_/common.php");
$sport = sql_query("SELECT * FROM sports_data WHERE sport = 'baseball' AND is_proc = 0 AND status_kr != '경기전'");
//{"1":"2","2":"1","3":"0","4":"0","5":"0","6":"0","7":"0","8":"0","9":"0","ft":"3","score":"3"}
while($match = sql_fetch_array($sport)){
    if(!sql_fetch("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}'")) continue;
    var_dump($match);
    if($match['status_kr'] == "경기연기" || $match['status_kr'] == "경기중단(Susp.)"){
        $win = "return";    
        $sql = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}'");
        while($res = sql_fetch_array($sql)){
            sql_query("UPDATE sport_odds SET win = '{$win}',home_score = '{$homeScore}',away_score = '{$awayScore}' WHERE idx = '{$res['idx']}'");
        }
    }
    
    if($match['status_kr'] == '경기중') {
        if($match['period_kr'] == '2이닝'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14022) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'];
                    $awayScore = json_decode($match['score_away'],true)['1'];
                    $win = '';
                    switch($odds['market_id']){
                        case 14022:
                            if($homeScore > 0 && $awayScore > 0){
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
        if($match['period_kr'] == '4이닝'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14008,14009,14010,14011) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3'];
                    $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3'];
                    $win = '';
                    switch($odds['market_id']){
                        case 14008:
                        case 14010:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 14009:
                        case 14011:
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
        // --
        
        if($match['period_kr'] == '6이닝'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14012,14013,14014,14015) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3']+ json_decode($match['score_home'],true)['4']+ json_decode($match['score_home'],true)['5'];
                    $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3']+ json_decode($match['score_home'],true)['4']+ json_decode($match['score_home'],true)['5'];
                    $win = '';
                    switch($odds['market_id']){
                        case 14012:
                        case 14014:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 14013:
                        case 14015:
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
        //--

        
        if($match['period_kr'] == '8이닝'){
            $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14016,14017,14018,14019) AND (win IS NULL OR win = '')");
            while($odds = sql_fetch_array($sql_odds)){
                if(!$odds['win']){
                    $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3']+ json_decode($match['score_home'],true)['4']+ json_decode($match['score_home'],true)['5'];
                    $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3']+ json_decode($match['score_home'],true)['4']+ json_decode($match['score_home'],true)['5'];
                    $win = '';
                    switch($odds['market_id']){
                        case 14012:
                        case 14014:
                            if(($homeScore + $odds['point']) > $awayScore){
                                $win = "w";    
                            } else {
                                $win = "l"; 
                            }
                            break;
                        case 14013:
                        case 14015:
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
        //--
    }
    if($match['status_kr'] == '경기종료') {

        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14022) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['1'];
                $awayScore = json_decode($match['score_away'],true)['1'];
                $win = '';
                switch($odds['market_id']){
                    case 14022:
                        if($homeScore > 0 && $awayScore > 0){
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
        
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14008,14009,14010,14011) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3'];
                $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3'];
                $win = '';
                switch($odds['market_id']){
                    case 14008:
                    case 14010:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 14009:
                    case 14011:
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
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14012,14013,14014,14015) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3']+ json_decode($match['score_home'],true)['4']+ json_decode($match['score_home'],true)['5'];
                $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3']+ json_decode($match['score_home'],true)['4']+ json_decode($match['score_home'],true)['5'];
                $win = '';
                switch($odds['market_id']){
                    case 14012:
                    case 14014:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 14013:
                    case 14015:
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
        
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14016,14017,14018,14019) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3']+ json_decode($match['score_home'],true)['4']+ json_decode($match['score_home'],true)['5'];
                $awayScore = json_decode($match['score_away'],true)['1'] + json_decode($match['score_home'],true)['2'] + json_decode($match['score_home'],true)['3']+ json_decode($match['score_home'],true)['4']+ json_decode($match['score_home'],true)['5'];
                $win = '';
                switch($odds['market_id']){
                    case 14012:
                    case 14014:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 14013:
                    case 14015:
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
        
        $sql_odds = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$match['match_id']}' AND market_id IN (14001,14002,14005,14003,14006) AND (win IS NULL OR win = '')");
        while($odds = sql_fetch_array($sql_odds)){
            if(!$odds['win']){
                $homeScore = json_decode($match['score_home'],true)['score'];
                $awayScore = json_decode($match['score_away'],true)['score'];
                $win = '';
                switch($odds['market_id']){
                    case 14001:
                        if($homeScore > $awayScore){
                            $win = "w";    
                        } else if($homeScore == $awayScore){
                            $win = "return";    
                        } else if($homeScore < $awayScore){
                            $win = "l";    
                        } 
                        break;
                    
                    case 14002:
                    case 14005:
                        if(($homeScore + $odds['point']) > $awayScore){
                            $win = "w";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 14003:
                    case 14006:
                        if(($homeScore + $awayScore) < $odds['point']){
                            $win = "w";    
                        } else if(($homeScore + $awayScore) == $odds['point']){
                            $win = "return";    
                        } else {
                            $win = "l"; 
                        }
                        break;
                    case 14004:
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