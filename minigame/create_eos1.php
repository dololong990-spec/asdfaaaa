<?php
include_once ("/var/www/toto/_/common.php");
$now = time();
$today = strtotime(date("Y-m-d 00:00:00",time()));
$now = abs($now - $today);
var_dump($now);
var_dump(floor($now / 60));
