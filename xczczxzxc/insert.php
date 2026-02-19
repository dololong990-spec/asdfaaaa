<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
$mb = get_member($mb_id);
if(!$mb) alert("존재하지 않는 회원입니다");
$comment = str_replace("'",'"',$comment);
switch($exec){
    case "money";
    $a = insert_money($mb['mb_id'],$amount ,date("Y-m-d H:i:s")." {$comment}", '@admin', "admin", time().mt_rand(0,100));
    break;
    case "point":
    $a = insert_point($mb['mb_id'],$amount,date("Y-m-d H:i:s")." {$comment}", '@admin', "admin", time().mt_rand(0,100));
    break;
}
alert("처리되었습니다.");
?>