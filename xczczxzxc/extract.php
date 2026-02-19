<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
$mb = get_member($mb_id);
if(!$mb) alert("존재하지 않는 회원입니다");
switch($exec){
    case "money";
    $a = insert_money($mb['mb_id'],$mb['mb_money'] * -1 ,date("Y-m-d H:i:s")." 관리자 강제 회수", '@admin', "admin", time().mt_rand(0,100));
    break;
    case "point":
    $a = insert_point($mb['mb_id'],$mb['mb_point'] * -1 ,date("Y-m-d H:i:s")." 관리자 강제 회수", '@admin', "admin", time().mt_rand(0,100));
    break;
}
alert("처리되었습니다.");
?>