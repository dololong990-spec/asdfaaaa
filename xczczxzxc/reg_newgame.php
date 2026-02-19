<?php
include_once("/var/www/toto/_/common.php");
var_dump($_POST);
$match_id = time().mt_rand(0,9);
sql_query("INSERT INTO sports_data SET 
match_id = '{$match_id}',
sport = '{$sports}',
league_name = '{$league_name}',
home_name = '{$home_name}',
away_name = '{$away_name}'
`time` = '{$time}',
status_kr = '경기전'");
sql_query("INSERT INTO sport_odds SET
");