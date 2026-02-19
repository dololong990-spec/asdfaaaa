<?php
include_once('../m/head.php'); 
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/m/");
    die();
}
include_once('../m/l_casino.php'); 
include_once('../m/tail.php');
?>