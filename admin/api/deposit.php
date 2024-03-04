<?php
include_once ("/var/www/toto/_/common.php");
$exist = sql_fetch("SELECT * FROM 입금 WHERE idx = '{$idx}'");
switch ($exec){
    case "accept":
        $now = date("Y-m-d H:i:s");
        $a = insert_money($exist['아이디'],$exist['충전금액'],date("Y-m-d H:i:s")." 입금 승인", '@deposit', "admin", $idx);
        sql_query("UPDATE 입금 SET 처리일 = '{$now}', 상태='처리완료' WHERE idx = '{$idx}'");
        die("처리완료");
        break;
    case "cancel":
        $now = date("Y-m-d H:i:s");
        sql_query("UPDATE 입금 SET 처리일 = '{$now}', 상태='취소' WHERE idx = '{$idx}'");
        die("처리완료");
        break;
    case "return":
        $exist = sql_fetch("SELECT * FROM g5_money WHERE po_rel_table = '@deposit' AND po_rel_action='{$idx}'");
        if($exist){
            $now = date("Y-m-d H:i:s");
            $a = insert_money($exist['아이디'],$exist['충전금액'] * -1,date("Y-m-d H:i:s")." 입금 환수", '@depminus', "admin", time().mt_rand(0,999));
            var_dump($a);
            exit;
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