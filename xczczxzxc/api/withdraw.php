<?php
include_once ("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
$exist = sql_fetch("SELECT * FROM 환전 WHERE idx = '{$idx}'");
switch ($exec){
    case "accept":

        $now = date("Y-m-d H:i:s");
        sql_query("UPDATE 환전 SET 처리일 = '{$now}', 상태='처리완료' WHERE idx = '{$idx}'");
        die("처리완료");
        break;
    case "cancel":

        sql_query("UPDATE live_message_alarm SET exchange_alarm = 0");
        $now = date("Y-m-d H:i:s");
        $top_top_top = get_member(get_member(get_member(get_member($exist['아이디'])['mb_recommend'])['mb_recommend'])['mb_recommend']);
        $top_top = get_member(get_member(get_member($exist['아이디'])['mb_recommend'])['mb_recommend']);
        $top = get_member(get_member($exist['아이디'])['mb_recommend']);
        $top3_jukjang_fee = round($exist['출금액'] / 100 * (($top_top_top['mb_9'] - $top_top['mb_9'])));
        $top2_jukjang_fee = round($exist['출금액'] / 100 * ($top_top['mb_9'] - $top['mb_9']));
        $top1_jukjang_fee = round($exist['출금액'] / 100 * ($top['mb_9']));
        if($top['mb_9']){
            $a = insert_money($top['mb_id'],$top1_jukjang_fee,date("Y-m-d H:i:s")." 출금 취소_1", '@money', "admin", time().mt_rand(0,999));
            if($top_top['mb_9']){
                $a = insert_money($top_top['mb_id'],$top2_jukjang_fee,date("Y-m-d H:i:s")." 출금 취소_2", '@money', "admin", time().mt_rand(0,999));
                if($top_top_top['mb_9']){
                    $a = insert_money($top_top_top['mb_id'],$top3_jukjang_fee,date("Y-m-d H:i:s")." 출금 취소_3", '@money', "admin", time().mt_rand(0,999));
                }
            }
        }

        $a = insert_money($exist['아이디'],$exist['출금액'],date("Y-m-d H:i:s")." 출금 취소", '@withadm', "admin", $idx);
        sql_query("UPDATE 환전 SET 처리일 = '{$now}', 상태='취소' WHERE idx = '{$idx}'");
        die("처리완료");
        break;
    case "hide":
        sql_query("UPDATE 환전 SET disp_adm = 0 WHERE idx = '{$idx}'");
        die("처리완료");
        break;
    case "처리대기":

        sql_query("UPDATE live_message_alarm SET exchange_alarm = 0");
        sql_query("UPDATE 환전 SET 상태 = '대기중' WHERE idx = '{$idx}'");
        die("처리완료");
        break;
        
}