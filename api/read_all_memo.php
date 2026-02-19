<?php
include_once("/var/www/toto/_/common.php");
$now = date("Y-m-d H:i:s");
sql_query("UPDATE g5_memo SET me_read_datetime = '$now' WHERE me_recv_mb_id = '{$member['mb_id']}'");
alert("처리되었습니다.","/memo_list.php");