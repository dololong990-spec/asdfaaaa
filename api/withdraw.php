<?php
include_once("/var/www/toto/_/common.php");
$exist = sql_fetch("SELECT * FROM 환전 WHERE 아이디 = '{$member['mb_id']}' AND 상태 = '대기중'");
if($exist){
    die("이미 대기중인 환전 건이 있습니다.");
}
if(!is_numeric($amount)){
    die("올바르지않은 금액입니다");
} else {
    if($member['mb_money'] < $amount){
        die("보유머니가 부족합니다.");
    } else {
        $출금전 = $member['mb_money'];
        $출금후 = $member['mb_money'] - $amount;

        $a = insert_money($member['mb_id'],$amount * -1,date("Y-m-d H:i:s")." 출금 신청", '@money', "admin", time().mt_rand(0,999));
        sql_query("INSERT INTO 환전 SET 아이디 = '{$member['mb_id']}',출금후 = '{$출금후}',출금전 = '{$출금전}', 충전금액 = '{$amount}', IP = '{$_SERVER['REMOTE_ADDR']}',상태='대기중'");
        var_dump("INSERT INTO 환전 SET 아이디 = '{$member['mb_id']}',출금후 = '{$출금후}',출금전 = '{$출금전}', 충전금액 = '{$amount}', IP = '{$_SERVER['REMOTE_ADDR']}',상태='대기중'");
        die("신청되었습니다.");
    }
}

?>
