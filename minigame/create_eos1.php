<?php
include_once ("/var/www/toto/_/common.php");
$now = time();
$today = date("Y-m-d 00:00:00",time());
$now = $today - $now;
var_dump($now);
var_dump($now / 1440);
