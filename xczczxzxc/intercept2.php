<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
$mb = get_member($mb_id);
if(!$mb) alert("존재하지 않는 회원입니다");
$today = date("Ymd");
sql_query("UPDATE g5_member SET is_ban = 1,mb_leave_date='{$today}',mb_intercept_date = '{$today}' WHERE mb_id = '{$mb['mb_id']}'");
alert("처리되었습니다.");
?>