<?php
include_once("/var/www/toto/_/common.php");
if(!login_password_check($member, $prev, $member['mb_password'])){
    alert("비밀번호가 다릅니다.");
} else {
    if($change_1 != $change_2){
        alert("동일한 비밀번호를 입력해주세요");
    } 
    if(!$change_1){
        alert("빈 비밀번호는 허용되지 않습니다");
    }
    if(!$change_2){
        alert("빈 비밀번호는 허용되지 않습니다.");
    }
    $new_pass = get_encrypt_string($change_1);
    sql_query("UPDATE g5_member SET mb_password = '{$new_pass}' WHERE mb_id = '{$member['mb_id']}'");
    alert("비밀번호 변경완료");
}