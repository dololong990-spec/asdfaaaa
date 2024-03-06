<?php
include_once ("/var/www/toto/_/common.php");
$now = time();
$today = strtotime(date("Y-m-d 00:00:00",time()));
$now = abs($now - $today);
$next = floor($now / 180) + 1;
$match_id = date("Ymd")."013".$next;
$type = "STAR_3";
$status = "대기중";
$status_kr = "대기중";
$league_id = "STAR_3";
$league_name = "별다리 3분 사다리 {$next} 회차";
$time = date("Y-m-d H:i:s", time());
sql_query("INSERT INTO minigame_data SET match_id = '{$match_id}', type = '{$type}',status_id = '{$status}', status_kr = '{$status_kr}',league_id='{$league_id}',
                          league_name = '{$league_name}',time='{$time}'");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '사다리홀짝',
                          home = '1.95',
                          home_name = '사다리 홀',
                          draw = '',
                          draw_name = '',
                          away = '1.95',
                          away_name = '사다리 짝'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '출발점좌우',
                          home = '1.95',
                          home_name = '출발점 좌',
                          draw = '',
                          draw_name = '',
                          away = '1.95',
                          away_name = '출발점 우'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '사다리34줄',
                          home = '1.95',
                          home_name = '사다리 3줄',
                          draw = '',
                          draw_name = '',
                          away = '1.95',
                          away_name = '사다리 4줄'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '일반조합1',
                          home = '3.50',
                          home_name = '좌+3줄+짝',
                          draw = '',
                          draw_name = '',
                          away = '3.50',
                          away_name = '우+3줄+홀'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '일반조합2',
                          home = '3.50',
                          home_name = '좌+4줄+홀',
                          draw = '',
                          draw_name = '',
                          away = '3.50',
                          away_name = '우+4줄+짝'
                          ");