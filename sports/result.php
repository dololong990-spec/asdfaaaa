<?php

$homeScore = json_decode('{"f_g":"1","l_g":"1","1":"1","2":"0","ht":"1","ft":"1","score":"1"}',true);
$awayScore = json_decode('{"f_g":"0","l_g":"0","1":"0","2":"0","ht":"0","ft":"0","score":"0"}',true);
$match_id = 10001;
/*
$homeScore['score'] // 홈 토탈 점수
$awayScore['score'] // 어웨이 토탈 점수
$homeScore['1'] // 홈 전반 점수
$awayScore['1'] // 어웨이 전반 점수
$homeScore['2'] // 홈 후반 점수 
$homeScore['2'] // 어웨이 전반 점수
*/
switch($match_id){
    case 10001:
        if($homeScore['score'] > $awayScore['score']) {
            //homeScore['score'] 이 $awayScore['score'] 보다 크면 홈 당첨
            $result = "Home";
        } else if($homeScore['score'] == $awayScore['score']) {
            //homeScore['score'] 이 $awayScore['score'] 랑 같으면 무승부
            $result = "Draw";
        } else if($homeScore['score'] < $awayScore['score']) {
            //homeScore['score'] 이 $awayScore['score'] 보다 작으면 어웨이우승
            $result = "Away";
        } 
        //승무패는 여기에 결과처리 박아야함
        break;
    case 10002:
        if($homeScore['score'] > $awayScore['score'] || $homeScore['score'] == $awayScore['score']){
            $result = "Home/Draw";
            //더블찬스는 여기에 결과처리 박아야함
        }
        if($homeScore['score'] > $awayScore['score'] || $homeScore['score'] < $awayScore['score']){
            $result = "Home/Away";
            //더블찬스는 여기에 결과처리 박아야함
        }
        if($homeScore['score'] < $awayScore['score'] || $homeScore['score'] == $awayScore['score']){
            $result = "Draw/Away";
            //더블찬스는 여기에 결과처리 박아야함
        }

        break;
    case 10003:
        if($homeScore['score'] > 0 && $awayScore['score'] > 0){
            $result = "Yes";
        } else {
            $result = "No";
        }
        break;
    case 10004:
        if($homeScore['score'] > $awayScore['score']) {
            $result = "Home"; 
        } else if($homeScore['score'] < $awayScore['score']) {
            $result = "Away";
        } else { 
            $result = "return";
        }
        break;
    case 10008:
    case 10009:
        $home = ($handiunov + $homeScore['score']);
        if($home > $awayScore['score']) {
            $result = "Home";
        } else if($home < $awayScore['score']) {
            $result = "Away";
        } else {
            $result = "return";
        }
        break;
    case 10011:
    case 10012:
    case 10013:
    case 10014:
        $total = $homeScore['score'] + $awayScore['score'];
        if($handiunov > $total) {
            $result = "Under";
        } else if($handiunov < $total) {
            $result = "Over";
        } else if($handiunov == $total) {
            $result = "return";
        }
        break;
    case 10018:
        $home = ($handiunov + $homeScore['1']);
        if($home > $awayScore['1']) {
            $result = "Home";
        } else if($home < $awayScore['1']) {
            $result = "Away";
        } else {
            $result = "return";
        }
        break;
    case 10024:
        $total = $homeScore['score'] + $awayScore['score'];
        if ($total % 2 == 0) {
            $return = "Even";
        } else {
            $return = "Odd";
        }
        break;
    case 10025:
        if($homeScore['1'] > 0 && $awayScore['1'] > 0){
            $result = "Yes";
        } else {
            $result = "No";
        }
        break;
        
    case 10026:
        if($homeScore['2'] > 0 && $awayScore['2'] > 0){
            $result = "Yes";
        } else {
            $result = "No";
        }
        break;
    case 10027:
        $total = $homeScore['1'] + $awayScore['1'];
        if($handiunov > $total) {
            $result = "Under";
        } else if($handiunov < $total) {
            $result = "Over";
        } else if($handiunov == $total) {
            $result = "return";
        }
        break;
    
    case 10028:
        $total = $homeScore['2'] + $awayScore['2'];
        if($handiunov > $total) {
            $result = "Under";
        } else if($handiunov < $total) {
            $result = "Over";
        } else if($handiunov == $total) {
            $result = "return";
        }
        break;
    case 10031:
        $total = $homeScore['score'] + $awayScore['score'];
        if($homeScore['score'] > $awayScore['score']) {
            //homeScore['score'] 이 $awayScore['score'] 보다 크면 홈 당첨
            if($handiunov > $total) {
                $result = "Under";
            } else if($handiunov < $total) {
                $result = "Over";
            } else if($handiunov == $total) {
                $result = "return";
            }
        } else {
            $result = "Lose";
        }
        break;
    case 10034:
        if($homeScore['1'] > $awayScore['1'] || $homeScore['1'] == $awayScore['1']){
            $result = "Home/Draw";
            //더블찬스는 여기에 결과처리 박아야함
        }
        if($homeScore['1'] > $awayScore['1'] || $homeScore['1'] < $awayScore['1']){
            $result = "Home/Away";
            //더블찬스는 여기에 결과처리 박아야함
        }
        if($homeScore['1'] < $awayScore['1'] || $homeScore['1'] == $awayScore['1']){
            $result = "Draw/Away";
            //더블찬스는 여기에 결과처리 박아야함
        }
        break;
    case 10036:
        $home = ($handiunov + $homeScore['1']);
        if($home > $awayScore['1']) {
            $result = "Home";
        } else if($home < $awayScore['1']) {
            $result = "Away";
        } else {
            $result = "return";
        }
        break;
    case 10037:
        $total = $homeScore['1'] + $awayScore['1'];
        if($handiunov > $total) {
            $result = "Under";
        } else if($handiunov < $total) {
            $result = "Over";
        } else if($handiunov == $total) {
            $result = "return";
        }
    
        break;
    case 10041:
        $total = $homeScore['1'] + $awayScore['1'];
        if ($total % 2 == 0) {
            $return = "Even";
        } else {
            $return = "Odd";
        }
        break;
    case 10042:
        $total = $homeScore['2'] + $awayScore['2'];
        if ($total % 2 == 0) {
            $return = "Even";
        } else {
            $return = "Odd";
        }
        break;
    case 10033:

        if($homeScore['1'] > $awayScore['1']) {
            //homeScore['score'] 이 $awayScore['score'] 보다 크면 홈 당첨
            $result = "Home";
        } else if($homeScore['1'] == $awayScore['1']) {
            //homeScore['score'] 이 $awayScore['score'] 랑 같으면 무승부
            $result = "Draw";
        } else if($homeScore['1'] < $awayScore['1']) {
            //homeScore['score'] 이 $awayScore['score'] 보다 작으면 어웨이우승
            $result = "Away";
        } 
        break;
    case 10043:
        if($homeScore['2'] > $awayScore['2']) {
            //homeScore['score'] 이 $awayScore['score'] 보다 크면 홈 당첨
            $result = "Home";
        } else if($homeScore['2'] == $awayScore['2']) {
            //homeScore['score'] 이 $awayScore['score'] 랑 같으면 무승부
            $result = "Draw";
        } else if($homeScore['2'] < $awayScore['2']) {
            //homeScore['score'] 이 $awayScore['score'] 보다 작으면 어웨이우승
            $result = "Away";
        } 
        break;
    case 10052:
        $total = $homeScore['1'] + $awayScore['1'];
        if($handiunov > $total) {
            $result = "Under";
        } else if($handiunov < $total) {
            $result = "Over";
        } else if($handiunov == $total) {
            $result = "return";
        }
        break;
}