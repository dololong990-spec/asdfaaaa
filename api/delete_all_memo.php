<?php
include_once("/var/www/toto/_/common.php");
sql_query("UPDATE g5_memo SET me_nondisp = 1,me_read_datetime = '$now'  WHERE me_recv_mb_id = '{$member['mb_id']}'");
alert("처리되었습니다.","/memo_list.php");