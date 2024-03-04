<?php
include_once("/var/www/toto/_/common.php");
$exist = sql_fetch("SELECT * FROM 입금 WHERE 아이디 = '{$member['mb_id']}' AND 상태 = '대기중'");
if($exist){
    die("이미 대기중인 입금 건이 있습니다.");
}
if(!is_numeric($amount)){
    die("올바르지않은 금액입니다");
} else {
    sql_query("INSERT INTO 입금 SET 아이디 = '{$member['mb_id']}', 입금자명 = '{$member['mb_name']}', 충전보너스유형 = '{$deposit_type}', 포인트지급 = '', 충전금액 = '{$amount}', IP = '{$_SERVER['REMOTE_ADDR']}',상태='대기중'");
    die("신청되었습니다.");
}

?>
