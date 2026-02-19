<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

include_once("/var/www/toto/_/common.php");

if($member['mb_level'] == 9){
    
    $first = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$member['mb_id']}'");
    $tmpmem = explode(",",$first['grp']);
    foreach($tmpmem as $grp_str){
        if(!$grp_str) continue;
        if($reseller_1_str) $reseller_1_str .= ",";
        $reseller_1_str .= "'".$grp_str."'";
        $sec = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str}'");
        if($sec){
            $tmpmem2 = explode(",",$sec['grp']);
            foreach($tmpmem2 as $grp_str2){
                if(!$grp_str2) continue;
                if($reseller_1_str) $reseller_1_str .= ",";
                $reseller_1_str .= "'".$grp_str2."'";
                $third = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str2}'");
                if($third){
                    $tmpmem3 = explode(",",$third['grp']);
                    foreach($tmpmem3 as $grp_str3){
                        if(!$grp_str3) continue;
                        if($reseller_1_str) $reseller_1_str .= ",";
                        $reseller_1_str .= "'".$grp_str3."'";
                    }

                }
            }
        }
    }

    $reseller_1 = " AND 아이디 IN ({$reseller_1_str})";
    $reseller_2 = " AND mb_id IN ({$reseller_1_str})";
    $reseller_3 = " AND username IN ({$reseller_1_str})";
}

$sql_common = " from 환전 ";
$sql_search = " where (disp_adm=1)  ";
if(!$stx2) $stx2 = "전체";
if($stx2){
    switch($stx2){
        case "전체":
            break;
        case "대기중":
        case "처리완료":
        case "취소":
        case "환수":
            $sql_search .= " and 상태 = '{$stx2}' ";
    }
}
if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        case "member":
            if($stx == "all"){

            } else if($stx == "normal") {
                $sql_search .= "아이디 IN (SELECT mb_id FROM g5_member WHERE mb_test  = 0)";

            } else if($stx == "test") {
                $sql_search .= "아이디 IN (SELECT mb_id FROM g5_member WHERE mb_test  = 1)";

            }
            break;
        case "recommend":
            $sql_search .= "아이디 IN (SELECT mb_id FROM g5_member WHERE mb_recommend = '{$stx}')";
            break;
        default:
            $sql_search .= " ({$sfl} like '%{$stx}%') ";
            break;
    }
    $sql_search .= " ) ";
}
if($fr_date && $to_date){
    $sql_search2 = "and 신청일 BETWEEN '{$fr_date}' AND '{$to_date}'";
}
if (!$sst) {
    $sst = "신청일";
    $sod = "DESC";
}
$sql_order = " order by {$sst} {$sod} ";

$sql = " select count(*) as cnt
            {$sql_common}
            {$sql_search}
            {$sql_search2} {$reseller_1}
            {$sql_order} ";
$row = sql_fetch($sql);

$sql = " select *
            {$sql_common}
            {$sql_search} {$reseller_1}
            {$sql_order}
            {$rows} ";
$result = sql_query($sql);
$date = date("Y-m-d",time());
$complete = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전  {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' {$sql_order}");
$approval = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '처리완료'  {$sql_order}");
$request = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '대기중'  {$sql_order}");
$cancel = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '취소' {$sql_order}");
$returnVal = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '환수' {$sql_order}");
$month_3 = date("Y-m-d",time() - 7776000);
$month_1 = date("Y-m-d",time() - 2592000);
$week_1 =  date("Y-m-d",time() - 604800);
$yesterday =  date("Y-m-d",time() - 86400);
$today = date("Y-m-d");
if(strtotime($fr_date) > strtotime($to_date) && $fr_date && $to_date){
    alert("날짜 기준이 잘못되었습니다");
}

if(!@sql_num_rows($result))
    alert('출력할 내역이 없습니다.');

header( "Content-type: application/vnd.ms-excel; charset=utf-8");
header( "Content-Disposition: attachment; filename = 환전내역 리스트_".date("Ymd_Hms").".xls" );     //filename = 저장되는 파일명을 설정합니다.
header( "Content-Description: PHP4 Generated Data" );

$EXCEL_FILE = "
<style>
	table * {mso-number-format:'\@';} 
	<td { text-align:center; }
</style>

<table border='1'>
	<thead>    			
	<tr bgcolor='silver'>
		<th scope='col' >No</th>
		<th scope='col' >아이디</th>
		<th scope='col' >닉네임</th>
		<th scope='col' >최상위</th>
		<th scope='col' >상위</th>		
		<th scope='col' >레벨</th>		
		<th scope='col' >수익</th>
		<th scope='col' >출금후</th>
		<th scope='col' >출금전</th>		
		<th scope='col' >은행명</th>
		<th scope='col' >출금액</th>
		<th scope='col' >예금주</th>
		<th scope='col' >IP</th>
		<th scope='col' >신청일</th>
		<th scope='col' >처리일</th>
		<th scope='col' >상태</th>
	</tr>   
";

for($i=0; $row=sql_fetch_array($result); $i++) {
$mb = get_member($row['아이디']);

$total_dep = sql_fetch("SELECT sum(충전금액) as sum FROM 입금 WHERE 아이디 = '{$row['아이디']}' AND 상태 = '처리완료'");
$total_with = sql_fetch("SELECT sum(출금액) as sum FROM 환전 WHERE 아이디 = '{$row['아이디']}' AND 상태 = '처리완료'");
$total_win = $total_dep['sum'] - $total_with['sum'];

$신청일 = explode(" ",$row['신청일']);
$처리일 = explode(" ",$row['처리일']);
	
$no =sprintf('%04d',$i+1); 
$EXCEL_FILE .= "
		<tr>
			<td>{$no}</td>		<!--No-->
			<td>{$mb['mb_id']}</td>		<!--아이디-->
			<td>{$mb['mb_name']}</td>	<!--닉네임-->
			<td>".get_member(get_member($mb['mb_recommend'])['mb_recommend'])['mb_id']."</td>	<!--최상위-->
			<td>{$mb['mb_recommend']}</td>	<!--상위-->			
			<td>{$mb['mb_level_2']}</td>	 <!--레벨-->
			<td>".number_format( $total_win)."</td>	 <!--수익-->
			<td>".number_format($row['출금후'])."</td>	 <!--출금후-->
			<td>".number_format($row['출금전'])."</td>	 <!--출금 전-->
			<td>{$mb['mb_1']} {$mb['mb_2']}</td>	<!--은행명-->
			<td>".number_format($row['출금액'] * -1)."</td>	<!--출금액-->
			<td>{$mb['mb_name']}</td>	<!--예금주-->
			<td>{$mb['mb_ip']}</td>	<!--IP-->
			<td>{$신청일[0]}<br>{$신청일[1]}</td>	<!--신청일-->
			<td>{$처리일[0]}<br>{$처리일[1]}</td> <!--처리일-->
			<td>{$row['상태']}</td> <!--상태-->			
			</tr>
		";
}


$EXCEL_FILE .= "	</tbody>
				</table>
";
	

echo $EXCEL_FILE;

?>