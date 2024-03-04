<?php
include "/var/www/html/include/dbconn.html";
$data = file_get_contents("php://input");
file_put_contents("bet.txt",$data);
$data = json_decode($data,true);
$row = mysqli_fetch_array(mysqli_query($dbconn,"UPDATE casino_user SET money = money - {$data['bet_amount']} WHERE userid = '{$data['login_id']}'"));
echo '{
  "status": "success"
}';