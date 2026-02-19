<?php
include_once("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
$mb = get_member($mb_id);
if(!$mb) alert("존재하지 않는 회원입니다");
$comment = nl2br(str_replace("'",'"',$comment));

$me_recv_mb_id = $mb['mb_id'];
$me_send_mb_id = "admin";
$me_send_datetime = date("Y-m-d H:i:s");
$me_read_datetime = "0000-00-00 00:00:00";
$me_memo        = $comment;
$me_type        = 'send';
$me_send_ip     = "127.0.0.1";


$sql = "
INSERT INTO g5_memo SET
me_recv_mb_id = '$me_recv_mb_id',
me_send_mb_id = '$me_send_mb_id',
me_send_datetime = '$me_send_datetime',
me_read_datetime = '{$me_read_datetime}',
me_subject = '{$subject}',
me_memo          = '{$me_memo}',
me_type          = '{$me_type}',
me_send_ip      = '{$me_send_ip}'
";

sql_query($sql);
alert("발송 완료");