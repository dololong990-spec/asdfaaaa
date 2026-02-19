<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
$mb_hp = $user_phone;
$today = date("Y-m-d",time());
$now   = date("Y-m-d H:i:s",time());
$mb_email = "tmp".time().mt_rand(0,100)."@tempmail.com";
sql_query("INSERT INTO g5_member SET 
    mb_level = 2,
    mb_nick_date = '{$today}',
    mb_today_login = '{$now}',
    mb_login_ip    = '127.0.0.1',
    mb_datetime    = '{$now}',
    mb_ip          = '127.0.0.1',
    mb_email_certify = '{$now}',
    mb_open_date    = '{$today}',
    mb_level_2      = 1,
    mb_recommendable = 0,
    mb_recommend     = '{$mb_recommend}',
    mb_name          = '{$mb_name}',
    mb_nick           = '{$mb_nick}',
    mb_id               = '{$mb_id}',
    mb_email            = '{$mb_email}',
    mb_password        = '".get_encrypt_string($mb_password)."',
    mb_hp            = '{$mb_hp}',
    mb_1            = '{$mb_1}',
    mb_3            = '{$mb_2}',
    mb_2            = '{$account_number}',
    mb_memo         = '{$mb_memo}'
");

alert("추가되었습니다.");