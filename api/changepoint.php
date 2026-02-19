<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_point'] < 1000){
    alert("보유 포인트가 부족합니다.\\r\\n1,000P 이상부터 가능합니다.");
} else {
    $a = insert_money($member['mb_id'],$member['mb_point'] ,date("Y-m-d H:i:s")." {$comment}", '@admin', "admin", time().mt_rand(0,100));
    $a = insert_point($member['mb_id'],$member['mb_point'] * -1 ,date("Y-m-d H:i:s")." 포인트 전환", '@user', "admin", time().mt_rand(0,100));
    alert("포인트 전환이 정상적으로 처리되었습니다.");
}