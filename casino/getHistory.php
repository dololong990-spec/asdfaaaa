<?php
include_once("/var/www/toto/_/common.php");
include_once("common.php");
$time = date("Y-m-d H:i:s.001",time() - 3600);
$data = post_acc("http://api.vendor-khan.com/Historys","begin_at={$time}&size=1000");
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
            $comp = ($row['amount'] / 100 * 1);
            insert_point($row['username'], $comp, "{$row['game_name']} 슬롯 베팅", "slot", $row['transaction_key'], 'comp');
        } else if($row['type'] == "BET" && $row['category'] != "slot"){
            $comp = ($row['amount'] / 100 * 0.2);
            insert_point($row['username'], $comp, "{$row['game_name']} 카지노 베팅", "casino", $row['transaction_key'], 'comp');
        
        }
    }
}
sleep(30);