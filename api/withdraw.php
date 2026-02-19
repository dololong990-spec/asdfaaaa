<?php
include_once("/var/www/toto/_/common.php");
$cfgs = sql_fetch("SELECT * FROM site_setting");
$exist = sql_fetch("SELECT * FROM 환전 WHERE 아이디 = '{$member['mb_id']}' AND 상태 = '대기중'");
if($exist){
    die("이미 대기중인 환전 건이 있습니다.");
}
if($amount < $cfgs['min_with']) {
    die("최소 환전 금액은 ".number_format($cfgs['min_with'])."원입니다");
}
$todayStr = date("Y-m-d");
$today = sql_fetch("SELECT SUM(출금액) as sum FROM 환전 WHERE 아이디 = '{$member['mb_id']}' AND 상태 = '처리완료' AND 신청일 BETWEEN '{$todayStr} 00:00:00' AND '{$todayStr} 23:59:59'");
$now = date("Y-m-d H:i:s");
$nowminushour = date("Y-m-d H:i:s",time() - ($cfgs['with_between'] * 60));
$existBetween = sql_fetch("SELECT SUM(출금액) as sum FROM 환전 WHERE 아이디 = '{$member['mb_id']}' AND 상태 = '처리완료' AND 신청일 BETWEEN '{$nowminushour}' AND '{$now}'");
if($existBetween['sum'] > 0){
    die("{$cfgs['with_between']} 분 마다 환전신청이 가능합니다.");
}
function isMultipleOfThousand($number) {
    global $cfgs;
    if ($number % $cfgs['min_with_val'] === 0) {
        return true;
    } else {
        return false;
    }
}

if(!isMultipleOfThousand($amount)){
    die("올바른 신청 단위가 아닙니다. ".$cfgs['min_with_val']."원 단위로 신청해주세요.");
}
if($amount > $cfgs['max_with_per_cnt']){
    die("최대 1회 환전 금액은 ".number_format($cfgs['max_with_per_cnt'])."원 입니다.");
}
if(($today['sum'] + $amount) > $cfgs['daily_max_with_amt']){
    die("최대 1일 환전 금액은 ".number_format($cfgs['daily_max_with_amt'])."원 입니다.");
}
if(!is_numeric($amount)){
    die("올바르지않은 금액입니다");
} else {
    if($member['mb_money'] < $amount){
        die("보유머니가 부족합니다.");
    } else {
        $출금전 = $member['mb_money'];
        $출금후 = $member['mb_money'] - $amount;
        sql_query("UPDATE live_message_alarm SET exchange_alarm = exchange_alarm + 1");
        $top_top_top = get_member(get_member(get_member(get_member($member['mb_id'])['mb_recommend'])['mb_recommend'])['mb_recommend']);
        $top_top = get_member(get_member(get_member($member['mb_id'])['mb_recommend'])['mb_recommend']);
        $top = get_member(get_member($member['mb_id'])['mb_recommend']);
        $top3_jukjang_fee = round($amount / 100 * (($top_top_top['mb_9'] - $top_top['mb_9'])));
        $top2_jukjang_fee = round($amount / 100 * ($top_top['mb_9'] - $top['mb_9']));
        $top1_jukjang_fee = round($amount / 100 * ($top['mb_9']));
        if($top['mb_9']){
            $a = insert_money($top['mb_id'],$top1_jukjang_fee * -1,date("Y-m-d H:i:s")." 출금 신청_1", '@money', "admin", time().mt_rand(0,999));
            if($top_top['mb_9']){
                $a = insert_money($top_top['mb_id'],$top2_jukjang_fee * -1,date("Y-m-d H:i:s")." 출금 신청_2", '@money', "admin", time().mt_rand(0,999));
                if($top_top_top['mb_9']){
                    $a = insert_money($top_top_top['mb_id'],$top3_jukjang_fee * -1,date("Y-m-d H:i:s")." 출금 신청_3", '@money', "admin", time().mt_rand(0,999));
                }
            }
        }
        $a = insert_money($member['mb_id'],$amount * -1,date("Y-m-d H:i:s")." 출금 신청", '@money', "admin", time().mt_rand(0,999));
        sql_query("INSERT INTO 환전 SET 아이디 = '{$member['mb_id']}',출금후 = '{$출금후}',출금전 = '{$출금전}', 출금액 = '{$amount}', IP = '{$_SERVER['REMOTE_ADDR']}',상태='신청완료'");
        
        die("신청되었습니다.");
    }
}

?>
