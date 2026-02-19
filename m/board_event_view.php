<?php
include_once('../m/head_my.php'); 
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/m/");
    die();
}
include_once('../m/event_view.php'); 
include_once('../m/tail_my.php');
?>