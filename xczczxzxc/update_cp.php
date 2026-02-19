<?php
include_once("/var/www/toto/_/common.php");
sql_query("UPDATE g5_member SET mb_5 = '{$mb_5}',mb_6 = '{$mb_6}',mb_7 = '{$mb_7}',mb_8 = '{$mb_8}',mb_9 = '{$mb_9}' WHERE mb_id = '{$mb_id}'");
alert("처리완료");