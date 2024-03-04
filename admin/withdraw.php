<?php
include_once('./admin_head.php');
include_once('./datepicker.php');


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
            {$sql_search2}
            {$sql_order} ";
$row = sql_fetch($sql);
$total_count = $row['cnt'];

$rows = $config['cf_page_rows'];
$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
if ($page < 1) {
    $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
}
$from_record = ($page - 1) * $rows; // 시작 열을 구함

$sql = " select *
            {$sql_common}
            {$sql_search}
            {$sql_order}
            limit {$from_record}, {$rows} ";
$result = sql_query($sql);
$date = date("Y-m-d",time());
$complete = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전  {$sql_search} and 신청일 LIKE '{$date}%' {$sql_order}");
$approval = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} and 신청일 LIKE '{$date}%' AND 상태 = '처리완료'  {$sql_order}");
$request = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} and 신청일 LIKE '{$date}%' AND 상태 = '대기중'  {$sql_order}");
$cancel = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} and 신청일 LIKE '{$date}%' AND 상태 = '취소' {$sql_order}");
$returnVal = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} and 신청일 LIKE '{$date}%' AND 상태 = '환수' {$sql_order}");
$month_3 = date("Y-m-d",time() - 7776000);
$month_1 = date("Y-m-d",time() - 2592000);
$week_1 =  date("Y-m-d",time() - 604800);
$yesterday =  date("Y-m-d",time() - 86400);
$today = date("Y-m-d");
if(strtotime($fr_date) > strtotime($to_date) && $fr_date && $to_date){
    alert("날짜 기준이 잘못되었습니다");
}
?>


<script>
    $(function() {
        $("#fr_date, #to_date").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "yy-mm-dd",
            numberOfMonths: 1,
            showButtonPanel: true,
            yearRange: "c-99:c+99",
            maxDate: "+365d"
        });
    });
</script>

<div class="admin_contents">
	<div class="content__wrapper content_recharge_charge">
		<div class="title-area">
			<div class="title">
				충전내역
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="easy_filter_group">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$month_3?>&to_date=<?=date("Y-m-d H:i:s")?>&sst=<?=$sst?>&sod=<?=$sod?>&sfl=<?=$sfl?>&stx=<?=$stx?>'"><span>3달</span></button>
                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$month_1?>&to_date=<?=date("Y-m-d H:i:s")?>&sst=<?=$sst?>&sod=<?=$sod?>&sfl=<?=$sfl?>&stx=<?=$stx?>'"><span>1달</span></button>
                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$week_1?>&to_date=<?=date("Y-m-d H:i:s")?>&sst=<?=$sst?>&sod=<?=$sod?>&sfl=<?=$sfl?>&stx=<?=$stx?>'"><span>일주일</span></button>
                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$yesterday?>&to_date=<?=date("Y-m-d H:i:s")?>&sst=<?=$sst?>&sod=<?=$sod?>&sfl=<?=$sfl?>&stx=<?=$stx?>'"><span>어제</span></button>
                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$today?>&to_date=<?=date("Y-m-d H:i:s")?>&sst=<?=$sst?>&sod=<?=$sod?>&sfl=<?=$sfl?>&stx=<?=$stx?>'"><span>오늘</span></button>
					</div>
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input readonly="" placeholder="시작일" size="12" id="fr_date" autocomplete="off" onchange="changeLoc()" value="<?=($fr_date)?$fr_date:date("Y-m-d")?>">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input readonly="" placeholder="종료일" size="12" id="to_date" onchange="changeLoc()" autocomplete="off" value="<?=($to_date)?$to_date:date("Y-m-d")?>">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 121px; position: absolute;">
						</div>
                        <script>
                            function changeLoc(){
                                var frdate = $("#fr_date").val();
                                var todate = $("#to_date").val();
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}&sst=<?=$sst?>&sod=<?=$sod?>&sfl=<?=$sfl?>&stx=<?=$stx?>&stx2=<?=$stx2?>`;
                            }
                            function changeLocRecommend(){
                                var frdate = $("#fr_date").val();
                                var todate = $("#to_date").val();
                                var recom_stx = $("#recom_stx").val();
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}&sst=<?=$sst?>&sod=<?=$sod?>&sfl=recommend&stx=${recom_stx}&stx2=<?=$stx2?>`;

                            }
                            function changeLocSearch(){
                                var frdate = $("#fr_date").val();
                                var todate = $("#to_date").val();
                                var stx = $("#stx").val();
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}&sst=<?=$sst?>&sod=<?=$sod?>&sfl=아이디&stx=${stx}&stx2=<?=$stx2?>`;

                            }
                            function changeLocMem(val){
                                var frdate = $("#fr_date").val();
                                var todate = $("#to_date").val();
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}&sst=<?=$sst?>&sod=<?=$sod?>&sfl=member&stx=${val}&stx2=<?=$stx2?>`;
                            }
                            function changeLocReq(sod){
                                var frdate = $("#fr_date").val();
                                var todate = $("#to_date").val();
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}&sst=신청일&sod=${sod}&sfl=<?=$sfl?>&stx=<?=$stx?>&stx2=<?=$stx2?>`;
                            }
                            function changeLocApprov(sod){
                                var frdate = $("#fr_date").val();
                                var todate = $("#to_date").val();
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}&sst=처리일&sod=${sod}&sfl=<?=$sfl?>&stx=<?=$stx?>&stx2=<?=$stx2?>`;
                            }
                            function changeLocAmount(sod){
                                var frdate = $("#fr_date").val();
                                var todate = $("#to_date").val();
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}&sst=충전금액&sod=${sod}&sfl=<?=$sfl?>&stx=<?=$stx?>&stx2=<?=$stx2?>`;
                            }
                            function changeLocStatus(sod){
                                var frdate = $("#fr_date").val();
                                var todate = $("#to_date").val();
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}&sst=충전금액&sod=${sod}&sfl=<?=$sfl?>&stx=<?=$stx?>&stx2=${sod}`;
                            }

                        </script>

						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" id="recom_stx" onchange="changeLocRecommend()" value="<?=($sfl == "recommend" && $stx)?$stx:""?>" style="width: 200px;">

					<input placeholder="아이디를 입력해주세요." class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" id="stx" onchange="changeLocSearch()" value="<?=(($sfl != "recommend" && $sfl != "member") && $stx)?$stx:""?>" style="width: 210px;">
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							정렬
						</div>
						<div class="">

                            <input type="checkbox" id="sfl_all" onclick="changeLocReq('<?=($sod == 'DESC')?"ASC":"DESC"?>')" <?=($sst == "신청일")?"checked":""?> value="">
                            <label for="sfl_all"  onclick="changeLocReq('<?=($sod == 'DESC')?"ASC":"DESC"?>')">신청일 기준</label>

                            <input type="checkbox" id="sfl_normal"  onclick="changeLocApprov('<?=($sod == 'DESC')?"ASC":"DESC"?>')" <?=($sst == '처리일')?"checked":""?> value="normal">
                            <label for="sfl_normal" onclick="changeLocApprov('<?=($sod == 'DESC')?"ASC":"DESC"?>')">처리일 기준</label>

                            <input type="checkbox" id="sfl_test" onclick="changeLocAmount('<?=($sod == 'DESC')?"ASC":"DESC"?>')" <?=($sst == '충전금액')?"checked":""?> value="test">
                            <label for="sfl_test" onclick="changeLocAmount('<?=($sod == 'DESC')?"ASC":"DESC"?>')">금액 기준</label>
                        </div>
					</div>
					<div class="part">
						<div class="top_label">
							상태
						</div>
                        <div class="">

                            <input type="checkbox" id="statusall" onclick="changeLocStatus('전체')" <?=($stx2 == "전체")?"checked":""?> value="">
                            <label for="statusall"  onclick="changeLocStatus('전체')">전체</label>

                            <input type="checkbox" id="wait"  onclick="changeLocStatus('대기중')" <?=($stx2 == '대기중')?"checked":""?> value="normal">
                            <label for="wait" onclick="changeLocStatus('대기중')">대기</label>

                            <input type="checkbox" id="compdepo"  onclick="changeLocStatus('처리완료')" <?=($stx2 == '처리완료')?"checked":""?> value="normal">
                            <label for="compdepo" onclick="changeLocStatus('처리완료')">완료</label>

                            <input type="checkbox" id="cancel"  onclick="changeLocStatus('취소')" <?=($stx2 == '취소')?"checked":""?> value="normal">
                            <label for="cancel" onclick="changeLocStatus('취소')">취소</label>

                            <input type="checkbox" id="cancel"  onclick="changeLocStatus('환수')" <?=($stx2 == '환수')?"checked":""?> value="normal">
                            <label for="cancel" onclick="changeLocStatus('환수')">환수</label>

                        </div>
					</div>
					<div class="part">
						<div class="top_label">
							회원상태
						</div>
						<div class="">
                            <input type="checkbox" id="locmem" onclick="changeLocMem('')" <?=($stx == "")?"checked":""?> value="">
                            <label for="locmem" onclick="changeLocMem('')">전체</label>

                            <input type="checkbox" id="locmemnor" onclick="changeLocMem('normal')" <?=($stx == "normal")?"checked":""?> value="normal">
                            <label for="locmemnor" onclick="changeLocMem('normal')">일반 회원</label>

                            <input type="checkbox" id="locmemtest"  onclick="changeLocMem('test')" <?=($stx == "test")?"checked":""?> value="test">
                            <label for="locmemtest" onclick="changeLocMem('test')">테스트 회원</label>

						</div>
					</div>
				</div>
			</div>


            <div class="summary_head">
                <div class="summary_item">
                    [전체 : <?=number_format($complete['cnt'])?>건 (<?=number_format($complete['amt'])?>원)]
                </div>
                <div class="summary_item complete">
                    [승인 : <?=number_format($approval['cnt'])?>건 (<?=number_format($approval['amt'])?>원)]
                </div>
                <div class="summary_item confirm">
                    [신청 : <?=number_format($request['cnt'])?>건 (<?=number_format($request['amt'])?>원)]
                </div>
                <div class="summary_item cancel">
                    [취소 : <?=number_format($cancel['cnt'])?>건 (<?=number_format($cancel['amt'])?>원)]
                </div>
            </div>
            <div class="ant-table-wrapper css-1x5bhkn">
                <div class="ant-spin-nested-loading css-1x5bhkn">
                    <div class="ant-spin-container">
                        <div class="ant-table ant-table-small ant-table-empty ant-table-ping-right ant-table-layout-fixed ant-table-scroll-horizontal">
                            <div class="ant-table-container">
                                <div class="ant-table-content" style="overflow: auto hidden;">
                                    <table style="width: auto; min-width: 100%; table-layout: fixed;">
                                        <colgroup><col class="ant-table-selection-col"><col style="width: 80px;"><col style="width: 110px;"><col style="width: 70px;"><col style="width: 50px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 40px;"><col style="width: 40px;"><col style="width: 50px;"><col style="width: 50px;"><col style="width: 50px;"><col style="width: 50px;"><col style="width: 50px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 95px;"><col style="width: 95px;"><col style="width: 80px;"><col style="width: 95px;"><col style="width: 110px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 70px;"></colgroup>
                                        <thead class="ant-table-thead">
                                        <tr>
                                            <th class="ant-table-cell ant-table-selection-column" scope="col" rowspan="2">
                                                <div class="ant-table-selection">
                                                    <label class="ant-checkbox-wrapper ant-checkbox-wrapper-disabled css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-disabled"><input aria-label="Select all" class="ant-checkbox-input" disabled="" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
                                                </div>
                                            </th>
                                            <th class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="No" scope="col" rowspan="2" style="text-align: center;">
                                                No
                                            </th>
                                            <th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" rowspan="2" style="text-align: center;">
                                                아이디
                                            </th>
                                            <th class="ant-table-cell user_category ant-table-cell-ellipsis" title="등급" scope="col" rowspan="2" style="text-align: center;">
                                                등급
                                            </th>
                                            <th class="ant-table-cell user_level ant-table-cell-ellipsis" title="레벨" scope="col" rowspan="2" style="text-align: center;">
                                                레벨
                                            </th>
                                            <th class="ant-table-cell charge_count ant-table-cell-ellipsis" scope="col" rowspan="2" style="text-align: center;">
                                                기준일<br>
                                                충전
                                            </th>
                                            <th class="ant-table-cell exchange_count ant-table-cell-ellipsis" scope="col" rowspan="2" style="text-align: center;">
                                                기준일<br>
                                                환전
                                            </th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="마지막 충전 대비 롤링%" scope="colgroup" colspan="7" style="text-align: center;">
                                                마지막 충전 대비 롤링%
                                            </th>
                                            <th class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="수익" scope="col" rowspan="2" style="text-align: center;">
                                                수익
                                            </th>
                                            <th class="ant-table-cell after_amount ant-table-cell-ellipsis" title="출금후" scope="col" rowspan="2" style="text-align: center;">
                                                출금후
                                            </th>
                                            <th class="ant-table-cell before_amount ant-table-cell-ellipsis" title="출금전" scope="col" rowspan="2" style="text-align: center;">
                                                출금전
                                            </th>
                                            <th class="ant-table-cell current_bet_amount ant-table-cell-ellipsis" scope="col" rowspan="2" style="text-align: center;">
                                                신청시점<br>
                                                진행중<br>
                                                베팅금
                                            </th>
                                            <th class="ant-table-cell account_bank ant-table-cell-ellipsis" title="은행명" scope="col" rowspan="2" style="text-align: center;">
                                                은행명
                                            </th>
                                            <th class="ant-table-cell account_number ant-table-cell-ellipsis" title="계좌번호" scope="col" rowspan="2" style="text-align: center;">
                                                계좌번호
                                            </th>
                                            <th class="ant-table-cell amount ant-table-cell-ellipsis" title="출금액" scope="col" rowspan="2" style="text-align: center;">
                                                출금액
                                            </th>
                                            <th class="ant-table-cell account_owner ant-table-cell-ellipsis" title="예금주" scope="col" rowspan="2" style="text-align: center;">
                                                예금주
                                            </th>
                                            <th class="ant-table-cell ip ant-table-cell-ellipsis" title="IP" scope="col" rowspan="2" style="text-align: center;">
                                                IP
                                            </th>
                                            <th class="ant-table-cell request_date ant-table-cell-ellipsis" title="신청일시" scope="col" rowspan="2" style="text-align: center;">
                                                신청일시
                                            </th>
                                            <th class="ant-table-cell result_date ant-table-cell-ellipsis" title="처리일시" scope="col" rowspan="2" style="text-align: center;">
                                                처리일시
                                            </th>
                                            <th class="ant-table-cell money_status ant-table-cell-ellipsis" title="상태" scope="col" rowspan="2" style="text-align: center;">
                                                상태
                                            </th>
                                            <th class="ant-table-cell message ant-table-cell-ellipsis" title="쪽지" scope="col" rowspan="2" style="text-align: center;">
                                                쪽지
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="적합 여부" scope="col" style="text-align: center;">
                                                적합 여부
                                            </th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="전체" scope="col" style="text-align: center;">
                                                전체
                                            </th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
                                                스포츠<br>
                                                (단폴)
                                            </th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
                                                스포츠<br>
                                                (다폴)
                                            </th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
                                                미니<br>
                                                게임
                                            </th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="카지노" scope="col" style="text-align: center;">
                                                카지노
                                            </th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="슬롯" scope="col" style="text-align: center;">
                                                슬롯
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody class="ant-table-tbody">
                                        <tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9911">
                                            <td class="ant-table-cell ant-table-selection-column"><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label></td>
                                            <td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="9911" style="text-align: center;">9911</td>
                                            <td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;"><span title="zkfk1(카라1)" class="modal_member_trigger" style="cursor: pointer;">zkfk1(카라1)</span></td>
                                            <td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;"><span class="color_gray">대기</span></td>
                                            <td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">1</td>
                                            <td class="ant-table-cell charge_count ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="color_red">[0]</div>
                                                <div>0</div>
                                            </td>
                                            <td class="ant-table-cell exchange_count ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="color_red">[4]</div>
                                                <div>150,000</div>
                                            </td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="is_bonus_row">
                                                    <span class="ant-tag ant-tag-blue tag_in_row css-1x5bhkn">
                                                        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" class="icon_info blue" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"></path>
                                                        </svg>
                                                        적합
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;"><span class="color_dark_blue">1.5%</span></td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue">1%</div>
                                                    <div class="target_bonus_rate"><span class="ant-tag ant-tag-geekblue-inverse css-1x5bhkn" style="margin: 0px; width: 100%; text-align: center;">0%</span></div>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue">0%</div>
                                                    <div class="target_bonus_rate"><span class="ant-tag ant-tag-geekblue-inverse css-1x5bhkn" style="margin: 0px; width: 100%; text-align: center;">0%</span></div>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue">0.5%</div>
                                                    <div class="target_bonus_rate"><span class="ant-tag ant-tag-geekblue-inverse css-1x5bhkn" style="margin: 0px; width: 100%; text-align: center;">0%</span></div>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue">0%</div>
                                                    <div class="target_bonus_rate"><span class="ant-tag ant-tag-geekblue-inverse css-1x5bhkn" style="margin: 0px; width: 100%; text-align: center;">0%</span></div>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue">0%</div>
                                                    <div class="target_bonus_rate"><span class="ant-tag ant-tag-geekblue-inverse css-1x5bhkn" style="margin: 0px; width: 100%; text-align: center;">0%</span></div>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="880,000" style="text-align: center;"><span class="color_blue">880,000</span></td>
                                            <td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="1,019,910" style="text-align: center;"><span class="color_blue">1,019,910</span></td>
                                            <td class="ant-table-cell before_amount ant-table-cell-ellipsis" title="1,029,910" style="text-align: center;"><span class="color_blue">1,029,910</span></td>
                                            <td class="ant-table-cell current_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">0</td>
                                            <td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
                                                <div>SC제일</div>
                                                <div>333344445555</div>
                                            </td>
                                            <td class="ant-table-cell amount ant-table-cell-ellipsis" title="-10,000" style="text-align: center;"><span class="color_red">-10,000</span></td>
                                            <td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="카라" style="text-align: center;">카라</td>
                                            <td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;"><span class="color_blue">183.109.127.35</span></td>
                                            <td class="ant-table-cell request_date ant-table-cell-ellipsis" style="text-align: center;">
                                                <div>2024-03-04</div>
                                                <div>15:10:58</div>
                                            </td>
                                            <td class="ant-table-cell result_date ant-table-cell-ellipsis" style="text-align: center;">
                                                <div>2024-03-04</div>
                                                <div>15:11:04</div>
                                            </td>
                                            <td class="ant-table-cell money_status ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="btn_group"><span>확정</span><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>숨기기</span></button></div>
                                            </td>
                                            <td class="ant-table-cell message ant-table-cell-ellipsis" style="text-align: center;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_note" style="cursor: pointer;"><span>쪽지</span></button></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div>
</div>
</div>
</div>
</div>
<div>
<div class="ant-tooltip ant-tooltip-hidden tooltip_connect css-1x5bhkn ant-tooltip-placement-bottom" style="--arrow-x: 125px; --arrow-y: -6px; inset: 122.5px auto auto 966.094px; box-sizing: border-box; pointer-events: none;">
<div class="ant-tooltip-arrow" style="position: absolute; left: 125px; top: 0px;">
</div>
<div class="ant-tooltip-content">
<div class="ant-tooltip-inner" role="tooltip">
	<div class="connect_users_wrap">
		<div class="connect_users_item">
			번호 : 104 / 아이디 : k2 / 닉네임 : k2
		</div>
		<div class="connect_users_item">
			번호 : 105 / 아이디 : wontest / 닉네임 : 원테스트
		</div>
	</div>
</div>
</div>
</div>
</div>
<script>
    function acceptReq(idx){
        if(confirm("정말 승인하시겠습니까?")){
            $.ajax({
                url:"./api/deposit.php",
                method: "POST",
                data: {exec:"accept", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
    function cancelReq(idx){
        if(confirm("정말 취소하시겠습니까?")){
            $.ajax({
                url:"./api/deposit.php",
                method: "POST",
                data: {exec:"cancel", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
    function returnReq(idx){
        if(confirm("정말 회수하시겠습니까?")){
            $.ajax({
                url:"./api/deposit.php",
                method: "POST",
                data: {exec:"return", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
    function hideReq(idx){
        if(confirm("정말 숨기시겠습니까?")){
            $.ajax({
                url:"./api/deposit.php",
                method: "POST",
                data: {exec:"hide", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
</script>
</body>
</html>
