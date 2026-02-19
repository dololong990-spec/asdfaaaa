<?php
include_once("/var/www/toto/_/common.php");
$cfgs = sql_fetch("SELECT * FROM site_setting");
$exist = sql_fetch("SELECT * FROM 입금 WHERE 아이디 = '{$member['mb_id']}' AND 상태 = '대기중'");
if($exist){
    die("이미 대기중인 입금 건이 있습니다.");
}
function isMultipleOfThousand($number) {
    global $cfgs;
    if ($number % $cfgs['min_dep_val'] === 0) {
        return true;
    } else {
        return false;
    }
}

if(!isMultipleOfThousand($amount)){
    die("올바른 신청 단위가 아닙니다. ".$cfgs['min_dep_val']."원 단위로 신청해주세요.");
}
if($amount < $cfgs['min_dep']) {
    die("최소 입금 금액은 ".number_format($cfgs['min_dep'])."원입니다");
}
if(!is_numeric($amount)){
    die("올바르지않은 금액입니다");
} else {
    sql_query("INSERT INTO 입금 SET 아이디 = '{$member['mb_id']}', 입금자명 = '{$member['mb_name']}', 충전보너스유형 = '{$deposit_type}', 포인트지급 = '', 충전금액 = '{$amount}', IP = '{$_SERVER['REMOTE_ADDR']}',상태='대기중'");
    
    sql_query("UPDATE live_message_alarm SET charge_alarm = charge_alarm + 1");
    die("신청되었습니다.");
}

?>
