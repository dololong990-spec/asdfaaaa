<?php
include_once("/var/www/toto/_/common.php");
include_once("common.php");
$time = date("Y-m-d H:i:s.001",time() - 20000);
$data = post_acc("http://api.vendor-khan.com/Historys","begin_at={$time}&size=3000");
$data = json_decode($data,true)['data'];
foreach($data as $row){
    $exist = sql_fetch("SELECT * FROM casino_bet_info WHERE transaction_key = '{$row['transaction_key']}'");
    if(!$exist){
        sql_query("INSERT INTO casino_bet_info SET
        username = '{$row['username']}',
        type = '{$row['type']}',
        amount = '{$row['amount']}',
        category = '{$row['category']}',
        game_name = '{$row['game_name']}',
        game_symbol = '{$row['game_symbol']}',
        thirdparty = '{$row['thirdparty']}',
        transaction_key = '{$row['transaction_key']}',
        pair_transaction_key = '{$row['pair_transaction_key']}',
        processed_at = '{$row['processed_at']}',
        synchronized_at = '{$row['synchronized_at']}'
        ");
        if($row['type'] == "BET" && $row['category'] == "slot"){
            
                                 
            $top_top_top = get_member(get_member(get_member(get_member($row['username'])['mb_recommend'])['mb_recommend'])['mb_recommend']);
            $top_top = get_member(get_member(get_member($row['username'])['mb_recommend'])['mb_recommend']);
            $top = get_member(get_member($row['username'])['mb_recommend']);
            $top3_jukjang_fee = round($row['amount'] / 100 * (($top_top_top['mb_7'] - $top_top['mb_7'])));
            $top2_jukjang_fee = round($row['amount'] / 100 * ($top_top['mb_7'] - $top['mb_7']));
            $top1_jukjang_fee = round($row['amount'] / 100 * ($top['mb_7']));
            if($top['mb_7']){
                $a = insert_money($top['mb_id'],$top1_jukjang_fee,date("Y-m-d H:i:s")." 슬롯 베팅 롤링_1", '@slot', "admin", time().mt_rand(0,999));
                if($top_top['mb_7']){
                    $a = insert_money($top_top['mb_id'],$top2_jukjang_fee,date("Y-m-d H:i:s")." 슬롯 베팅 롤링_2", '@slot', "admin", time().mt_rand(0,999));
                    if($top_top_top['mb_7']){
                        $a = insert_money($top_top_top['mb_id'],$top3_jukjang_fee,date("Y-m-d H:i:s")." 슬롯 베팅 롤링_3", '@slot', "admin", time().mt_rand(0,999));
                    }
                }
            }

            $comp = round($row['amount'] / 100 * 0.1,1);
            insert_point($row['username'], $comp, "{$row['game_name']} 슬롯 베팅", "slot", $row['transaction_key'], 'comp');
        } else if($row['type'] == "BET" && $row['category'] != "slot"){
            
            $top_top_top = get_member(get_member(get_member(get_member($row['username'])['mb_recommend'])['mb_recommend'])['mb_recommend']);
            $top_top = get_member(get_member(get_member($row['username'])['mb_recommend'])['mb_recommend']);
            $top = get_member(get_member($row['username'])['mb_recommend']);
            $top3_jukjang_fee = round($row['amount'] / 100 * (($top_top_top['mb_6'] - $top_top['mb_6'])));
            $top2_jukjang_fee = round($row['amount'] / 100 * ($top_top['mb_6'] - $top['mb_6']));
            $top1_jukjang_fee = round($row['amount'] / 100 * ($top['mb_6']));
            if($top['mb_6']){
                $a = insert_money($top['mb_id'],$top1_jukjang_fee,date("Y-m-d H:i:s")." 카지노 베팅 롤링_1", '@slot', "admin", time().mt_rand(0,999));
                if($top_top['mb_6']){
                    $a = insert_money($top_top['mb_id'],$top2_jukjang_fee,date("Y-m-d H:i:s")." 카지노 베팅 롤링_2", '@slot', "admin", time().mt_rand(0,999));
                    if($top_top_top['mb_6']){
                        $a = insert_money($top_top_top['mb_id'],$top3_jukjang_fee,date("Y-m-d H:i:s")." 카지노 베팅 롤링_3", '@slot', "admin", time().mt_rand(0,999));
                    }
                }
            }
            $comp = round($row['amount'] / 100 * 0.1,1);
            insert_point($row['username'], $comp, "{$row['game_name']} 카지노 베팅", "casino", $row['transaction_key'], 'comp');
        
        }
    }
}
sleep(30);
