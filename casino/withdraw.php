<?php
include_once("/var/www/toto/_/common.php");
include_once("common.php");
$data = post_acc("http://api.vendor-khan.com/Withdraw","username={$member['mb_id']}&unique_key=".time());
$data = json_decode($data,true);
$a = insert_money($member['mb_id'],$data['amount'],date("Y-m-d H:i:s")." 카지노 출금", '@casino', "admin", time().mt_rand(0,999));
alert("출금완료");