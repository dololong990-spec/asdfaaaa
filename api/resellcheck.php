<?php
include_once("/var/www/toto/_/common.php");
$recomable = sql_fetch("SELECT * FROM g5_member WHERE mb_id = '{$recom}' AND mb_recommendable = 1");
if(!$recomable){
    die("존재하지 않는 가입코드입니다.");
} else {
    die("success");
}