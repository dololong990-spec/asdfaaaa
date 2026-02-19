<?php
include_once('../m/head.php'); 
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/m/");
    die();
}
include_once('../m/mini_game.php'); 
include_once('../m/tail.php');
?>