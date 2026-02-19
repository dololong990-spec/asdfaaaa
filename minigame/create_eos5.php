<?php
include_once ("/var/www/toto/_/common.php");
$now = time();
$today = strtotime(date("Y-m-d 00:00:00",time()));
$now = abs($now - $today);
$next = floor($now / 300) + 2;
$match_id = date("Ymd")."005".$next;
$type = "EOS_5";
$status = "대기중";
$status_kr = "대기중";
$league_id = "EOS_5";
$league_name = "EOS 5분 파워볼 {$next} 회차";
$time = date("Y-m-d H:i:s", time());
sql_query("INSERT INTO minigame_data SET match_id = '{$match_id}', type = '{$type}',status_id = '{$status}', status_kr = '{$status_kr}',league_id='{$league_id}',
                          league_name = '{$league_name}',time='{$time}'");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '파워볼홀짝',
                          home = '1.95',
                          home_name = '파워볼 홀',
                          draw = '',
                          draw_name = '',
                          away = '1.95',
                          away_name = '파워볼 짝'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '파워볼언더오버',
                          home = '1.95',
                          home_name = '파워볼 언더',
                          draw = '',
                          draw_name = '',
                          away = '1.95',
                          away_name = '파워볼 오버'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '일반볼홀짝',
                          home = '1.95',
                          home_name = '일반볼 홀',
                          draw = '',
                          draw_name = '',
                          away = '1.95',
                          away_name = '일반볼 짝'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '일반볼언더오버',
                          home = '1.95',
                          home_name = '일반볼 언더',
                          draw = '',
                          draw_name = '',
                          away = '1.95',
                          away_name = '일반볼 오버'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '파워볼홀언더오버',
                          home = '4.12',
                          home_name = '파워볼 홀 언더',
                          draw = '',
                          draw_name = '',
                          away = '3.02',
                          away_name = '파워볼 홀 오버'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '파워볼짝언더오버',
                          home = '3.02',
                          home_name = '파워볼 짝 언더',
                          draw = '',
                          draw_name = '',
                          away = '4.12',
                          away_name = '파워볼 짝 오버'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '일반볼짝언더오버',
                          home = '3.70',
                          home_name = '일반볼 짝 언더',
                          draw = '',
                          draw_name = '',
                          away = '3.70',
                          away_name = '일반볼 짝 오버'
                          ");
sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '일반볼홀언더오버',
                          home = '3.70',
                          home_name = '일반볼 홀 언더',
                          draw = '',
                          draw_name = '',
                          away = '3.70',
                          away_name = '일반볼 홀 오버'
                          ");

sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '파워볼홀일반홀짝',
                          home = '3.20',
                          home_name = '파홀일홀',
                          draw = '',
                          draw_name = '',
                          away = '3.20',
                          away_name = '파홀일짝'
                          ");

sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '파워볼짝일반홀짝',
                          home = '3.20',
                          home_name = '파짝일홀',
                          draw = '',
                          draw_name = '',
                          away = '3.20',
                          away_name = '파짝일짝'
                          ");

sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '일반볼홀대중소',
                          home = '4.4',
                          home_name = '홀 대',
                          draw = '4.2',
                          draw_name = '홀 중',
                          away = '4.4',
                          away_name = '홀 소'
                          ");

sql_query("INSERT INTO minigame_odds SET
                          match_id = '{$match_id}',
                          league_name = '{$league_name}',
                          market_name = '일반볼짝대중소',
                          home = '4.4',
                          home_name = '짝 대',
                          draw = '4.2',
                          draw_name = '짝 중',
                          away = '4.4',
                          away_name = '짝 소'
                          ");
