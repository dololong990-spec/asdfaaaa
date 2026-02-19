<?php
include_once('./head.php'); 
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/");
    die();
}
include_once('./memo_l.php'); 
//include_once('./quick.php'); 
include_once('./tail.php');
?>