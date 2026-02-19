<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 9){
    include_once("404.php");
    exit();
}

header('Content-Type: application/json');

$live_message_alarm = sql_fetch("SELECT * FROM live_message_alarm");
$result = [
    "exchange_alarm" => $live_message_alarm['exchange_alarm'],
    "charge_alarm" => $live_message_alarm['charge_alarm'],
    "board_alarm" => $live_message_alarm['board_alarm'],
    "customer_alarm" => $live_message_alarm['customer_alarm'],
    "memo_alarm" => $live_message_alarm['memo_alarm'],
    "new_member_alarm" => $live_message_alarm['new_member_alarm'],
    	
	"prematch_site_win" => $prematch_site_win,
    "minigame_site_win" => $minigame_site_win,
    "minigame_bet" => $minigame,
  
    "prematch_user_win" => $prematch_win,
    "minigame_user_win"  => $minigame_win,
    "slot_site_win" => $slot_site_win,
    "slot_bet"      => $slot_bet,

    "slot_user_win" => $slot_win,
    "casino_site_win" => $casino_site_win,
    "casino_bet"      => $casino_bet,
    "casino_win"      => $casino_win,

    "total_bet_site_win" => $total_bet_site_win,
];
echo json_encode($result,JSON_UNESCAPED_UNICODE);