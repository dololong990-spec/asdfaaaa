<?php
include_once("/var/www/toto/_/common.php");

sql_query("UPDATE macro SET `{$_POST['num']}` = '{$_POST['content']}'");

?>