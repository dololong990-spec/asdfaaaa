<?php
include_once("/var/www/toto/_/common.php");
$exist = sql_fetch("SELECT * FROM 환전 WHERE 아이디 = '{$member['mb_id']}' AND 상태 = '대기중'");
if($exist){
    alert("대기중인 환전건은 삭제할 수 없습니다.");
} else {
    sql_query("UPDATE 환전 SET display = 0 WHERE idx = '{$idx}'");
    alert("삭제완료");
}