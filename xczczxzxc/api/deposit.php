<?php
include_once ("/var/www/toto/_/common.php");
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}

$current_time = date('H:i:s');
	
$cfg = sql_fetch("SELECT s_time, e_time, bonus FROM site_setting");

$start_time = strtotime($cfg['s_time']);
$end_time = strtotime($cfg['e_time']);

$exist = sql_fetch("SELECT * FROM 입금 WHERE idx = '{$idx}'");
switch ($exec){
    case "accept":
        sql_query("UPDATE live_message_alarm SET charge_alarm = 0");
        $now = date("Y-m-d H:i:s");
        $top_top_top = get_member(get_member(get_member(get_member($exist['아이디'])['mb_recommend'])['mb_recommend'])['mb_recommend']);
        $top_top = get_member(get_member(get_member($exist['아이디'])['mb_recommend'])['mb_recommend']);
        $top = get_member(get_member($exist['아이디'])['mb_recommend']);
        $top3_jukjang_fee = round($exist['충전금액'] / 100 * (($top_top_top['mb_9'] - $top_top['mb_9'])));
        $top2_jukjang_fee = round($exist['충전금액'] / 100 * ($top_top['mb_9'] - $top['mb_9']));
        $top1_jukjang_fee = round($exist['충전금액'] / 100 * ($top['mb_9']));
        if($top['mb_9']){
            $a = insert_money($top['mb_id'],$top1_jukjang_fee,date("Y-m-d H:i:s")." 입금 승인_1", '@money', "admin", time().mt_rand(0,999));
            if($top_top['mb_9']){
                $a = insert_money($top_top['mb_id'],$top2_jukjang_fee,date("Y-m-d H:i:s")." 입금 승인_2", '@money', "admin", time().mt_rand(0,999));
                if($top_top_top['mb_9']){
                    $a = insert_money($top_top_top['mb_id'],$top3_jukjang_fee,date("Y-m-d H:i:s")." 입금 승인_3", '@money', "admin", time().mt_rand(0,999));
                }
            }
        }

        $a = insert_money($exist['아이디'],$exist['충전금액'],date("Y-m-d H:i:s")." 입금 승인", '@deposit', "admin", $idx);

		if (($end_time < $start_time && (strtotime($current_time) >= $start_time || strtotime($current_time) <= $end_time)) || ($end_time >= $start_time && strtotime($current_time) >= $start_time && strtotime($current_time) <= $end_time)) {
			$bonus_percentage = (float)$cfg['bonus'] / 100;
			$point_bonus = $exist['충전금액'] * $bonus_percentage;
			$b = insert_point($exist['아이디'],$point_bonus,date("Y-m-d H:i:s")." 입금 보너스", '@deposit', "admin", $idx);
		}

        sql_query("UPDATE 입금 SET 처리일 = '{$now}', 상태='처리완료' WHERE idx = '{$idx}'");
        die("처리완료");
        break;
    case "cancel":

        
        sql_query("UPDATE live_message_alarm SET charge_alarm = 0");
        $now = date("Y-m-d H:i:s");
        sql_query("UPDATE 입금 SET 처리일 = '{$now}', 상태='취소' WHERE idx = '{$idx}'");
        die("처리완료");
        break;
    case "return":
        $exist2 = sql_fetch("SELECT * FROM g5_money WHERE po_rel_table = '@deposit' AND po_rel_action='{$idx}'");
        if($exist2){
            $now = date("Y-m-d H:i:s");
            $top_top_top = get_member(get_member(get_member(get_member($exist['아이디'])['mb_recommend'])['mb_recommend'])['mb_recommend']);
            $top_top = get_member(get_member(get_member($exist['아이디'])['mb_recommend'])['mb_recommend']);
            $top = get_member(get_member($exist['아이디'])['mb_recommend']);
            $top3_jukjang_fee = round($exist['충전금액'] / 100 * (($top_top_top['mb_9'] - $top_top['mb_9'])));
            $top2_jukjang_fee = round($exist['충전금액'] / 100 * ($top_top['mb_9'] - $top['mb_9']));
            $top1_jukjang_fee = round($exist['충전금액'] / 100 * ($top['mb_9']));
            if($top['mb_9']){
                $a = insert_money($top['mb_id'],$top1_jukjang_fee * -1,date("Y-m-d H:i:s")." 입금 환수_1", '@money', "admin", time().mt_rand(0,999));
                if($top_top['mb_9']){
                    $a = insert_money($top_top['mb_id'],$top2_jukjang_fee * -1,date("Y-m-d H:i:s")." 입금 환수_2", '@money', "admin", time().mt_rand(0,999));
                    if($top_top_top['mb_9']){
                        $a = insert_money($top_top_top['mb_id'],$top3_jukjang_fee * -1,date("Y-m-d H:i:s")." 입금 환수_3", '@money', "admin", time().mt_rand(0,999));
                    }
                }
            }

            $a = insert_money($exist['아이디'],$exist['충전금액'] * -1,date("Y-m-d H:i:s")." 입금 환수", '@depminus', "admin", time().mt_rand(0,999));

            sql_query("UPDATE 입금 SET 처리일 = '{$now}', 상태='환수' WHERE idx = '{$idx}'");
            die("처리완료");
        } else {
            die("처리되지 않았습니다.");
        }
        break;
    case "hide":
        sql_query("UPDATE 입금 SET disp_adm = 0 WHERE idx = '{$idx}'");
        die("처리완료");
        break;
}