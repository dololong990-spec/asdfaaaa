<?php
include_once("/var/www/toto/_/common.php");
include_once("common.php");
$data = post_acc("http://api.vendor-khan.com/Balance","username={$member['mb_id']}");

$data = json_decode($data,true);
echo number_format($data['total_balance'])."원";