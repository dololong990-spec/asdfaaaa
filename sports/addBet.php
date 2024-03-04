<?php
include "/var/www/html/include/dbconn.html";
header("Content-type: application/json; charset=utf-8");
$odds = $_POST['odds'];
$odds = explode("@",$odds);
if($odds[1] == "핸디캡" && (array_key_exists($odds[0]."@승패",$_SESSION['odds']) || array_key_exists($odds[0]."@승무패",$_SESSION['odds']))){
    $return = [
        "msg" => "묶을수 없는 조합입니다 - 3조합",
        "code"  => false
    ];
    die(json_encode($return,JSON_UNESCAPED_UNICODE));
}
if(array_key_exists($odds[0]."@".$odds[1],$_SESSION['odds'])) {
    $return = [
        "msg" => "이미 존재합니다.",
        "code"  => false
    ];
    die(json_encode($return,JSON_UNESCAPED_UNICODE));
} else {
    $_SESSION['odds'][$odds[0]."@".$odds[1]] = $_POST['odds'];
    $return = [
        "msg" => "",
        "code"  => true
    ];
    die(json_encode($return,JSON_UNESCAPED_UNICODE));
}
