<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 9){
    include_once("404.php");
    exit();
}


if($member['mb_level'] == 9){
    
    $first = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$member['mb_id']}'");
    $tmpmem = explode(",",$first['grp']);
    foreach($tmpmem as $grp_str){
        if(!$grp_str) continue;
        if($reseller_1_str) $reseller_1_str .= ",";
        $reseller_1_str .= "'".$grp_str."'";
        $sec = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str}'");
        if($sec){
            $tmpmem2 = explode(",",$sec['grp']);
            foreach($tmpmem2 as $grp_str2){
                if(!$grp_str2) continue;
                if($reseller_1_str) $reseller_1_str .= ",";
                $reseller_1_str .= "'".$grp_str2."'";
                $third = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str2}'");
                if($third){
                    $tmpmem3 = explode(",",$third['grp']);
                    foreach($tmpmem3 as $grp_str3){
                        if(!$grp_str3) continue;
                        if($reseller_1_str) $reseller_1_str .= ",";
                        $reseller_1_str .= "'".$grp_str3."'";
                    }

                }
            }
        }
    }

    $reseller_1 = " AND 아이디 IN ({$reseller_1_str})";
    $reseller_2 = " AND mb_id IN ({$reseller_1_str})";
    $reseller_3 = " AND username IN ({$reseller_1_str})";
}
header('Content-Type: application/json');
$mb = sql_fetch("SELECT * FROM g5_member WHERE mb_no = '{$mb_no}' {$reseller_2}");
$dep_log = sql_fetch("SELECT SUM(충전금액) AS sum FROM 입금 WHERE 아이디 = '{$mb['mb_id']}' AND 상태 = '처리완료' {$reseller_1}")['sum'];
$with_log = sql_fetch("SELECT SUM(출금액) AS sum FROM 환전 WHERE 아이디 = '{$mb['mb_id']}'  AND 상태 = '처리완료' {$reseller_1}")['sum'];
$top_top = get_member(get_member($mb['mb_recommend'])['mb_recommend'])['mb_id'];
$top = get_member($mb['mb_recommend'])['mb_id'];

$prematch = sql_fetch("SELECT SUM(betting_amt) as sum FROM betting_log WHERE mb_id = '{$mb['mb_id']}' AND sport_type = 'sports' {$reseller_2}")['sum'];
$minigame = sql_fetch("SELECT SUM(betting_amt) as sum FROM betting_log WHERE mb_id = '{$mb['mb_id']}' AND sport_type = 'minigame' {$reseller_2}")['sum'];
$slot_bet = sql_fetch("SELECT SUM(amount) AS sum FROM casino_bet_info WHERE category = 'slot' AND `type` = 'BET' AND username = '{$mb['mb_id']}' {$reseller_3}")['sum'];
$slot_win = sql_fetch("SELECT SUM(amount) AS sum FROM casino_bet_info WHERE category = 'slot' AND `type` = 'WIN' AND username = '{$mb['mb_id']}' {$reseller_3}")['sum'];

$casino_bet = sql_fetch("SELECT SUM(amount) AS sum FROM casino_bet_info WHERE category != 'slot' AND `type` = 'BET' AND username = '{$mb['mb_id']}' {$reseller_3}")['sum'];
$casino_win = sql_fetch("SELECT SUM(amount) AS sum FROM casino_bet_info WHERE category != 'slot' AND `type` = 'WIN' AND username = '{$mb['mb_id']}' {$reseller_3}")['sum'];


$prematch_win_sql = sql_query("SELECT * FROM betting_log WHERE bet_status = '당첨' AND sport_type = 'sports' AND mb_id = '{$mb['mb_id']}' {$reseller_2}");
while($row = sql_fetch_array($prematch_win_sql)){
    $subsql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
    $total_odds = 1;
    while($odds = sql_fetch_array($subsql)){
        $total_odds = $total_odds * $odds['odds'];
    }
    $prematch_win += round(round($total_odds,2) * $row['betting_amt'],2);
}

$minigame_win_sql = sql_query("SELECT * FROM betting_log WHERE bet_status = '당첨' AND sport_type = 'minigame' AND mb_id = '{$mb['mb_id']}' {$reseller_2}");
while($row = sql_fetch_array($minigame_win_sql)){
    $subsql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
    $total_odds = 1;
    while($odds = sql_fetch_array($subsql)){
        $total_odds = $total_odds * $odds['odds'];
    }
    $minigame_win += round(round($total_odds,2) * $row['betting_amt'],2);
}

$site_win = number_format($dep_log - $with_log);
$casino_site_win = number_format($casino_bet - $casino_win);
$slot_site_win = number_format($slot_bet - $slot_win);
$prematch_site_win = number_format($prematch - $prematch_win);
$minigame_site_win = number_format($minigame - $minigame_win);
$total_bet_site_win = number_format(str_replace(",","",$prematch_site_win) + str_replace(",","",$minigame_site_win) + str_replace(",","",$slot_site_win) + str_replace(",","",$casino_site_win) );

$prematch = number_format($prematch);
$minigame = number_format($minigame);
$prematch_win = number_format($prematch_win);
$minigame_win = number_format($minigame_win);
$slot_bet   = number_format($slot_bet);
$slot_win   = number_format($slot_win);
$dep_log    = number_format($dep_log);
$with_log   = number_format($with_log);
$casino_bet   = number_format($casino_bet);
$casino_win   = number_format($casino_win);
unset($mb['mb_password']);
$mb['mb_money'] = number_format($mb['mb_money']);
$mb['mb_point'] = number_format($mb['mb_point']);
$result = [
    "member"        => $mb,
    "prematch_site_win" => $prematch_site_win,
    "minigame_site_win" => $minigame_site_win,
    "prematch_bet" => $prematch,
    "minigame_bet" => $minigame,
    "prematch_user_win" => $prematch_win,
    "minigame_user_win"  => $minigame_win,
    "slot_site_win" => $slot_site_win,
    "slot_bet"      => $slot_bet,
    "slot_user_win" => $slot_win,
    "casino_site_win" => $casino_site_win,
    "casino_bet"      => $casino_bet,
    "casino_win"      => $casino_win,
    "dep_log"         => $dep_log,
    "with_log"        => $with_log,
    "site_win"        => $site_win,
    "total_bet_site_win" => $total_bet_site_win,
    "top_top"       =>$top_top,
    "top"           => $top
];
echo json_encode($result,JSON_UNESCAPED_UNICODE);