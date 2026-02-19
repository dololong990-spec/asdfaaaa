<?php
$db_host = "localhost";
$db_name = "bellygom";

$db_id = 'root';
$db_pw = '1Q2w3e4r!';


$db_host2 = "localhost";
$db_name2 = "bellygon_dev";

$db_id2 = 'root';
$db_pw2 = '1Q2w3e4r!';

while(true){
$dbconn = mysqli_connect("$db_host", "$db_id", "$db_pw", "$db_name");
$data = file_get_contents("https://odds.api-77.com/{$argv[1]}/list?token=Vp6UBgOMOHELI4iDk9eMolygzvuf8qkI");
$data = json_decode($data,true);
foreach($data['result'] as $row){
    $homeScore = json_encode($row['score']['home']);
    $awayScore = json_encode($row['score']['away']);
    
    $odds = file_get_contents("https://odds.api-77.com/{$argv[1]}/multi?token=Vp6UBgOMOHELI4iDk9eMolygzvuf8qkI&id={$row['id']}");
    $odds = json_decode($odds,true);
    $odds = $odds['result'][0]['market'];
    foreach($odds as $row2){
        foreach($row2 as $key => $odd){
            if(in_array($key,["updated_at","market_name","market_id","stop"])) continue;
            foreach($odd as $data){
                $exist = mysqli_fetch_array(mysqli_query($dbconn,"SELECT * FROM sport_odds WHERE match_id = '{$row['id']}' AND market_id = '{$row2['market_id']}'"));
                if(!$exist){
                    switch($row2['market_id']){
                        case "10014":
                            $market_name = "득점 언더오버(추가기준점)";
                            break;
                        case "10013":
                            $market_name = "득점 언더오버";
                            break;
                        case "10037":
                            $market_name = "전반전 아시안 언더오버";
                            break;
                        default:
                            $market_name = $row2['market_name'];
                            break;
                    }
                    if(count($data['odds']) == 2 && $data['odds'][0]['value'] && $data['odds'][1]['value']){
                        mysqli_query($dbconn, "INSERT INTO sport_odds SET
                        market_id = '{$row2['market_id']}',
                        market_name = '{$market_name}',
                        match_id = '{$row['id']}',
                        home_name = '{$data['odds'][0]['name']}',
                        home = '{$data['odds'][0]['value']}',
                        away_name = '{$data['odds'][1]['name']}',
                        away = '{$data['odds'][1]['value']}',
                        `point` = '{$data['name']}'
                        ");
                    } else if(count($data['odds']) == 3 && $data['odds'][0]['value'] && $data['odds'][2]['value'] &&  $data['odds'][1]['value']){
    
                        mysqli_query($dbconn, "INSERT INTO sport_odds SET
                        market_id = '{$row2['market_id']}',
                        market_name = '{$row2['market_name']}',
                        match_id = '{$row['id']}',
                        home_name = '{$data['odds'][0]['name']}',
                        home = '{$data['odds'][0]['value']}',
                        draw_name = '{$data['odds'][1]['name']}',
                        draw = '{$data['odds'][1]['value']}',
                        away_name = '{$data['odds'][2]['name']}',
                        away = '{$data['odds'][2]['value']}',
                        `point` = '{$data['name']}'
                        ");
                    }
                }
                if($exist['is_manual'] == 0){
                    switch($row2['market_id']){
                        case "10014":
                            $market_name = "득점 언더오버(추가기준점)";
                            break;
                        case "10013":
                            $market_name = "득점 언더오버";
                            break;
                        case "10037":
                            $market_name = "전반전 아시안 언더오버";
                            break;
                        default:
                            $market_name = $row2['market_name'];
                            break;
                    }
                    if(count($data['odds']) == 2 && $data['odds'][0]['value'] && $data['odds'][1]['value']){
                        mysqli_query($dbconn, "UPDATE sport_odds SET
                        market_name = '{$market_name}',
                        home_name = '{$data['odds'][0]['name']}',
                        home = '{$data['odds'][0]['value']}',
                        away_name = '{$data['odds'][1]['name']}',
                        away = '{$data['odds'][1]['value']}',
                        `point` = '{$data['name']}'
                        WHERE idx = '{$exist['idx']}'
                        ");
                    } else if(count($data['odds']) == 3 && $data['odds'][0]['value'] && $data['odds'][2]['value'] &&  $data['odds'][1]['value']){
    
                        mysqli_query($dbconn, "UPDATE sport_odds SET
                        market_name = '{$row2['market_name']}',
                        home_name = '{$data['odds'][0]['name']}',
                        home = '{$data['odds'][0]['value']}',
                        draw_name = '{$data['odds'][1]['name']}',
                        draw = '{$data['odds'][1]['value']}',
                        away_name = '{$data['odds'][2]['name']}',
                        away = '{$data['odds'][2]['value']}',
                        `point` = '{$data['name']}'
                        WHERE idx = '{$exist['idx']}'
                        ");
                    }
                }
            }
        }
    }
    mysqli_query($dbconn,"INSERT INTO sports_data 
        SET
         match_id = '{$row['id']}',
         sport = '{$row['sport']}',
         prematch_id = '{$row['prematch_id']}',
         inplay_id = '{$row['inplay_id']}',
         status_id = '{$row['status_id']}',
         status_kr = '{$row['status_kr']}',
         period_id = '{$row['period_id']}',
         period_kr = '{$row['period_kr']}',
         is_inplay_ing = '{$row['is_inplay_ing']}',
         league_id = '{$row['league_id']}',
         league_name = '{$row['league_name']}',
         home_id = '{$row['home_id']}',
         home_name = '{$row['home_name']}',
         home_image = '{$row['home_image']}',
         away_id = '{$row['away_id']}',
         away_name = '{$row['away_name']}',
         away_image = '{$row['away_image']}',
         cc = '{$row['cc']}',
         cc_kr = '{$row['cc_kr']}',
         cc_image = '{$row['cc_image']}',
         `time`   = '{$row['time']}',
         updated_at = '{$row['updated_at']}',
         score_home = '{$homeScore}',
         score_away = '{$awayScore}'
         ON DUPLICATE KEY UPDATE
         prematch_id = '{$row['prematch_id']}',
         inplay_id = '{$row['inplay_id']}',
         status_id = '{$row['status_id']}',
         status_kr = '{$row['status_kr']}',
         period_id = '{$row['period_id']}',
         period_kr = '{$row['period_kr']}',
         is_inplay_ing = '{$row['is_inplay_ing']}',
         league_id = '{$row['league_id']}',
         league_name = '{$row['league_name']}',
         home_id = '{$row['home_id']}',
         home_name = '{$row['home_name']}',
         home_image = '{$row['home_image']}',
         away_id = '{$row['away_id']}',
         away_name = '{$row['away_name']}',
         away_image = '{$row['away_image']}',
         cc = '{$row['cc']}',
         cc_kr = '{$row['cc_kr']}',
         cc_image = '{$row['cc_image']}',
         `time`   = '{$row['time']}',
         updated_at = '{$row['updated_at']}',
         score_home = '{$homeScore}',
         score_away = '{$awayScore}';
    ");
}
sleep(30);
}