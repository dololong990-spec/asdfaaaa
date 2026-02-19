<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
sql_query("DELETE FROM g5_memo WHERE me_id = '{$me_id}'");
alert("처리되었습니다.");