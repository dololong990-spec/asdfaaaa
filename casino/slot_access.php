<?php
include_once("/var/www/toto/_/common.php");
include_once("common.php");
$a = insert_money($member['mb_id'],$member['mb_money'] * -1,date("Y-m-d H:i:s")." 카지노 입장", '@casino', "admin", time().mt_rand(0,999));
$data = post_acc("http://api.vendor-khan.com/Deposit","username={$member['mb_id']}&amount={$member['mb_money']}&unique_key=".time());
$data = post_acc("http://api.vendor-khan.com/Link","thirdparty={$id}&uuid={$uuid}&username={$member['mb_id']}");
echo $data;