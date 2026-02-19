<?php
include_once("/var/www/toto/_/common.php");
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/");
    die();
}
$price = str_replace(",","",$price);
switch($DS){
    case "Bett_minigame":
        $unique = time().mt_rand(0,9999);
        if($member['mb_money'] < $price){
            alert("보유머니가 부족합니다.");
        }
        foreach($bett as $key=>$odds){
            $choose = explode("_",$key)[0]; 
            $idx = explode("_",$key)[1]; 
            $oddsrow = sql_fetch("SELECT * FROM minigame_odds WHERE idx = '{$idx}'");
            $match = sql_fetch("SELECT * FROM minigame_data WHERE match_id = '{$oddsrow['match_id']}'");
            $match_detail = sql_query("SELECT * FROM minigame_odds WHERE match_id = '{$oddsrow['match_id']}'");
            switch($SN){
                case "001":
                    $num = 60;
                    break;
                case "003":
                    $num = (180*2)-60;
                    break;
                case "005":
                    $num = (300*2)-60;
                    break;
                    
                case "021":
                    $num = 60;
                    break;
                case "022":
                    $num = 180;
                    break;
                case "023":
                    $num = (180*2)-60;
                    break;
            }
            if(strtotime($match['time']) + $num + 40 < time() ){
                alert("베팅이 마감되었습니다.");
            } else {
                switch($choose){
                    case "w":
                        $bet_odds = $oddsrow['home'];
                        break;   
                    case "t":
                        $bet_odds = $oddsrow['draw'];
                        break;                    
                    case "l":
                        $bet_odds = $oddsrow['away'];
                        break;
                }
                if($bet_odds != $odds){
                    alert("?");
                } else {
                    $exist = sql_fetch("SELECT * FROM betting_log WHERE `unique` = '{$unique}'");
                    if(!$exist){
                        
                        $top_top_top = get_member(get_member(get_member(get_member($member['mb_id'])['mb_recommend'])['mb_recommend'])['mb_recommend']);
                        $top_top = get_member(get_member(get_member($member['mb_id'])['mb_recommend'])['mb_recommend']);
                        $top = get_member(get_member($member['mb_id'])['mb_recommend']);
                        $top3_jukjang_fee = round($price / 100 * (($top_top_top['mb_8'] - $top_top['mb_8'])));
                        $top2_jukjang_fee = round($price / 100 * ($top_top['mb_8'] - $top['mb_8']));
                        $top1_jukjang_fee = round($price / 100 * ($top['mb_8']));
                        if($top['mb_8']){
                            $a = insert_money($top['mb_id'],$top1_jukjang_fee,date("Y-m-d H:i:s")." 미니게임 베팅 롤링_1", '@money', "admin", time().mt_rand(0,999));
                            if($top_top['mb_8']){
                                $a = insert_money($top_top['mb_id'],$top2_jukjang_fee,date("Y-m-d H:i:s")." 미니게임 베팅 롤링_2", '@money', "admin", time().mt_rand(0,999));
                                if($top_top_top['mb_8']){
                                    $a = insert_money($top_top_top['mb_id'],$top3_jukjang_fee,date("Y-m-d H:i:s")." 미니게임 베팅 롤링_3", '@money', "admin", time().mt_rand(0,999));
                                }
                            }
                        }
                        
                        $a = insert_money($member['mb_id'],$price * -1,date("Y-m-d H:i:s")." 미니게임 베팅", '@minigame', "admin", time().mt_rand(0,999));
                        sql_query("INSERT INTO betting_log SET
                        mb_id = '{$member['mb_id']}',
                        sport_type = 'minigame',
                        betting_amt = '{$price}',
                        bet_status = '대기',
                        `unique` = '{$unique}',
                        match_id = '{$oddsrow['match_id']}'
                        ");
                    }   
                    sql_query("INSERT INTO betting_log_odds SET
                    bet_id = '{$unique}',
                    odds_id = '{$idx}',
                    bet_where = '{$choose}',
                    odds = '{$odds}',
                    status = '대기중' 
                    ");
                }

            }
        }
        alert("베팅이 완료되었습니다.");
        break;
        case "Bett_prematch":
            $unique = time().mt_rand(0,9999);
            if($member['mb_money'] < $price){
                alert("보유머니가 부족합니다.");
            }
            unset($bett['w_777']);
            unset($bett['t_777']);
            unset($bett['l_777']);
            foreach($bett as $key=>$odds){
                $choose = explode("_",$key)[0]; 
                $idx = explode("_",$key)[1]; 
                $oddsrow = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$idx}'");
                $match = sql_fetch("SELECT * FROM sports_data WHERE match_id = '{$oddsrow['match_id']}'");
                if(strtotime($match['time']) < time() ){
                    alert("베팅이 마감되었습니다.");
                } 
            }
            foreach($bett as $key=>$odds){
                $choose = explode("_",$key)[0]; 
                $idx = explode("_",$key)[1]; 
                $oddsrow = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$idx}'");
                $match = sql_fetch("SELECT * FROM sports_data WHERE match_id = '{$oddsrow['match_id']}'");
                $match_detail = sql_query("SELECT * FROM sport_odds WHERE match_id = '{$oddsrow['match_id']}'");
                if(strtotime($match['time']) + $num + 40 < time() ){
                    alert("베팅이 마감되었습니다.");
                } else {
                    switch($choose){
                        case "w":
                            $bet_odds = $oddsrow['home'];
                            break;   
                        case "t":
                            $bet_odds = $oddsrow['draw'];
                            break;                    
                        case "l":
                            $bet_odds = $oddsrow['away'];
                            break;
                    }
                    if($bet_odds != $odds){
                        alert("배당이 서버값과 다릅니다");
                    } else {
                        $exist = sql_fetch("SELECT * FROM betting_log WHERE `unique` = '{$unique}'");
                        if(!$exist){
                       
                                 
                            $top_top_top = get_member(get_member(get_member(get_member($member['mb_id'])['mb_recommend'])['mb_recommend'])['mb_recommend']);
                            $top_top = get_member(get_member(get_member($member['mb_id'])['mb_recommend'])['mb_recommend']);
                            $top = get_member(get_member($member['mb_id'])['mb_recommend']);
                            $top3_jukjang_fee = round($price / 100 * (($top_top_top['mb_5'] - $top_top['mb_5'])));
                            $top2_jukjang_fee = round($price / 100 * ($top_top['mb_5'] - $top['mb_5']));
                            $top1_jukjang_fee = round($price / 100 * ($top['mb_5']));
                            if($top['mb_5']){
                                $a = insert_money($top['mb_id'],$top1_jukjang_fee,date("Y-m-d H:i:s")." 미니게임 베팅 롤링_1", '@money', "admin", time().mt_rand(0,999));
                                if($top_top['mb_5']){
                                    $a = insert_money($top_top['mb_id'],$top2_jukjang_fee,date("Y-m-d H:i:s")." 미니게임 베팅 롤링_2", '@money', "admin", time().mt_rand(0,999));
                                    if($top_top_top['mb_5']){
                                        $a = insert_money($top_top_top['mb_id'],$top3_jukjang_fee,date("Y-m-d H:i:s")." 미니게임 베팅 롤링_3", '@money', "admin", time().mt_rand(0,999));
                                    }
                                }
                            }
                            $a = insert_money($member['mb_id'],$price * -1,date("Y-m-d H:i:s")." 스포츠 베팅", '@sports', "admin", time().mt_rand(0,999));
                            sql_query("INSERT INTO betting_log SET
                            mb_id = '{$member['mb_id']}',
                            sport_type = 'sports',
                            betting_amt = '{$price}',
                            bet_status = '대기',
                            `unique` = '{$unique}'
                            ");
                        }   
                        sql_query("INSERT INTO betting_log_odds SET
                        bet_id = '{$unique}',
                        odds_id = '{$idx}',
                        bet_where = '{$choose}',
                        odds = '{$odds}',
                        home_odds = '{$oddsrow['home']}',
                        home_name = '{$oddsrow['home_name']}',
                        draw_odds = '{$oddsrow['draw']}',
                        draw_name = '{$oddsrow['draw_name']}',
                        away_odds = '{$oddsrow['away']}',
                        away_name = '{$oddsrow['away_name']}',
                        marketname = '{$oddsrow['market_name']}',
                        status = '대기중' 
                        ");
                    }
    
                }
            }
            if(count($bett) == 4){
                
                sql_query("INSERT INTO betting_log_odds SET
                bet_id = '{$unique}',
                odds_id = '777',
                bet_where = 'w',
                odds = '1.03',
                home_odds = '1.03',
                home_name = '4폴 이상',
                draw_odds = '1.05',
                draw_name = '5폴 이상',
                away_odds = '1.07',
                away_name = '6폴 이상',
                marketname = '승무패',
                status = '승리' 
                ");
            }
            
            if(count($bett) == 5){
                
                sql_query("INSERT INTO betting_log_odds SET
                bet_id = '{$unique}',
                odds_id = '777',
                bet_where = 't',
                odds = '1.05',
                home_odds = '1.03',
                home_name = '4폴 이상',
                draw_odds = '1.05',
                draw_name = '5폴 이상',
                away_odds = '1.07',
                away_name = '6폴 이상',
                marketname = '승무패',
                status = '승리' 
                ");
            }
            if(count($bett) >= 6){
                
                sql_query("INSERT INTO betting_log_odds SET
                bet_id = '{$unique}',
                odds_id = '777',
                bet_where = 'l',
                odds = '1.07',
                home_odds = '1.03',
                home_name = '4폴 이상',
                draw_odds = '1.05',
                draw_name = '5폴 이상',
                away_odds = '1.07',
                away_name = '6폴 이상',
                marketname = '승무패',
                status = '승리' 
                ");
            }
            alert("베팅이 완료되었습니다.");
            break;
    }