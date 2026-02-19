<?php
include_once('./admin_head.php');
include_once('./datepicker.php');

$sql_common = " from 입금 ";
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
$total_count = $row['cnt'];

$rows = $config['cf_page_rows'];
$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
if ($page < 1) {
    $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
}
$from_record = ($page - 1) * $rows; // 시작 열을 구함

$sql = " select *
            {$sql_common}
            {$sql_search} {$reseller_1}
            {$sql_order}
            limit {$from_record}, {$rows} ";
$result = sql_query($sql);
$date = date("Y-m-d",time());
$complete = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금  {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' {$sql_order}");
$approval = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '처리완료'  {$sql_order}");
$request = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '대기중'  {$sql_order}");
$cancel = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '취소' {$sql_order}");
$returnVal = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '환수' {$sql_order}");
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
            <?php if(!$iframedata) { ?>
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
                <div class="summary_item cancel">
                    [환수 : <?=number_format($returnVal['cnt'])?>건 (<?=number_format($returnVal['amt'])?>원)]
                </div>
				<div style="right: 0;position: absolute;padding-right: 15px;">
                   <a href="./cash_excel.php"  style="background-color: #3fadf7;border-color: #3fadf7;border-radius: 3px;font-size: 15px;">엑셀 다운</a>
                </div>
            </div>
            <?php } ?>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 80px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 70px;"><col style="width: 50px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 110px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 110px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 70px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="최상위" scope="col" style="text-align: center;">
											최상위
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="상위" scope="col" style="text-align: center;">
											상위
										</th>
										<th class="ant-table-cell user_category ant-table-cell-ellipsis" title="등급" scope="col" style="text-align: center;">
											등급
										</th>
										<th class="ant-table-cell user_level ant-table-cell-ellipsis" title="레벨" scope="col" style="text-align: center;">
											레벨
										</th>
										<th class="ant-table-cell charge_count ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											기준일<br>
											충전
										</th>
										<th class="ant-table-cell exchange_count ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											기준일<br>
											환전
										</th>
										<th class="ant-table-cell account_owner ant-table-cell-ellipsis" title="가입입금자명" scope="col" style="text-align: center;">
											가입입금자명
										</th>
										<th class="ant-table-cell personal_account ant-table-cell-ellipsis" title="전용계좌" scope="col" style="text-align: center;">
											계좌
										</th>
										<th class="ant-table-cell charge_bonus_info ant-table-cell-ellipsis" title="충전보너스 유형" scope="col" style="text-align: center;">
											충전보너스 유형
										</th>
										<th class="ant-table-cell expect_point ant-table-cell-ellipsis" title="포인트 지급" scope="col" style="text-align: center;">
											포인트 지급
										</th>
										<th class="ant-table-cell amount ant-table-cell-ellipsis" title="충전금액" scope="col" style="text-align: center;">
											충전요청금액
										</th>
										<th class="ant-table-cell ip ant-table-cell-ellipsis" title="IP" scope="col" style="text-align: center;">
											IP
										</th>
										<th class="ant-table-cell request_date ant-table-cell-ellipsis" title="신청일" scope="col" style="text-align: center;">
											신청일
										</th>
										<th class="ant-table-cell result_date ant-table-cell-ellipsis" title="처리일" scope="col" style="text-align: center;">
											처리일
										</th>
										<th class="ant-table-cell money_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
											상태
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="메세지" scope="col" style="text-align: center;">
											메세지
										</th>
									</tr>
									</thead>
									<tbody class="ant-table-tbody">
										<?php 
                                    while($row = sql_fetch_array($result)){
										$mb = get_member($row['아이디']);
										?>
									<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="<?=$row['idx']?>">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="<?=$row['idx']?>" style="text-align: center;">
										<?=$row['idx']?>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span title="<?=$mb['mb_id']?>" class="modal_member_trigger" data-mbno="<?=$mb['mb_no']?>" style="cursor: pointer;"><?=$mb['mb_id']?></span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span title="<?=$mb['mb_name']?>" class="modal_member_trigger" data-mbno="<?=$mb['mb_no']?>" style="cursor: pointer;"><?=$mb['mb_name']?></span>
										</td>										
										<td class="ant-table-cell user_category ant-table-cell-ellipsis ant-table-cell-row-hover" title="<?=get_member(get_member($mb['mb_recommend'])['mb_recommend'])['mb_id']?>" style="text-align: center;">
											<span class="color_gray"><?=get_member(get_member($mb['mb_recommend'])['mb_recommend'])['mb_id']?></span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis ant-table-cell-row-hover" title="<?=$mb['mb_recommend']?>" style="text-align: center;">
											<span class="color_gray"><?=$mb['mb_recommend']?></span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis ant-table-cell-row-hover" title="<?=$row['상태']?>" style="text-align: center;">
											<span class="color_gray"><?=$row['상태']?></span>
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis ant-table-cell-row-hover" title="1" style="text-align: center;">
                                            <?=$mb['mb_level_2']?>
										</td>
										<td class="ant-table-cell charge_count ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div class="color_red">
                                                <?php
                                                $userDep = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 WHERE 신청일 LIKE '{$date}%' AND 아이디 = '{$member['mb_id']}' AND 상태 = '처리완료'");
                                                ?>
												[<?=number_format($userDep['cnt'])?>]
											</div>
											<div>
                                                <?=number_format($userDep['amt'])?>
											</div>
										</td>
										<td class="ant-table-cell exchange_count ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
                                            <div class="color_red">
                                                <?php
                                                $userWith = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 출금 WHERE 신청일 LIKE '{$date}%' AND 아이디 = '{$member['mb_id']}' AND 상태 = '처리완료'");
                                                ?>
                                                [<?=number_format($userWith['cnt'])?>]
                                            </div>
                                            <div>
                                                <?=number_format($userWith['amt'])?>
                                            </div>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis ant-table-cell-row-hover" title="" style="text-align: center;">
                                            <?=$mb['mb_name']?>
										</td>
										<td class="ant-table-cell personal_account ant-table-cell-ellipsis ant-table-cell-row-hover" title="" style="text-align: center;">
                                            <?=$mb['mb_2']?>-<?=$mb['mb_3']?>
										</td>
										<td class="ant-table-cell charge_bonus_info ant-table-cell-ellipsis ant-table-cell-row-hover" title="" style="text-align: center;">
                                            <?=$row['충전보너스유형']?>
										</td>
										<td class="ant-table-cell expect_point ant-table-cell-ellipsis ant-table-cell-row-hover" title="-" style="text-align: center;">
											<?php if($member['mb_level'] == 10 ) { ?>
												<button class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_note" onclick="reqpoint(<?=$row['idx']?>,40)">40%</button>
												<button class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_note" onclick="reqpoint(<?=$row['idx']?>,20)">20%</button>
												<button class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_note" onclick="reqpoint(<?=$row['idx']?>,15)">15%</button>
												<button class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_note" onclick="reqpoint(<?=$row['idx']?>,10)">10%</button>
												<button class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_note" onclick="reqpoint(<?=$row['idx']?>,5)">5%</button>
											<?php } ?>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="10,000" style="text-align: center;">
											<span class="color_blue"><?=number_format($row['충전금액'])?></span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis ant-table-cell-row-hover" title="183.109.127.35" style="text-align: center;">
											<?=$row['IP']?>
										</td>
										<td class="ant-table-cell request_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="2024-02-26 13:21:45 " style="text-align: center;">
                                            <?=$row['신청일']?>
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="2024-02-26 13:21:55 " style="text-align: center;">
                                            <?=$row['처리일']?>
										</td>
										<td class="ant-table-cell money_status ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
                                            <?php
                                            if($member['mb_level'] == 10){
                                                if($row['상태'] == "대기중"){?>
                                                    <div class="btn_group">
                                                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="acceptReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>승인</span></button>
                                                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="cancelReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>취소</span></button>
                                                    </div>
                                                    <?php
                                                } else if($row['상태'] == "처리완료"){?>

                                                    <div class="btn_group">
                                                        처리완료<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="returnReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>환수</span></button>
                                                    </div>
                                                    <?php
                                                } else if($row['상태'] == "취소"){?>
                                                    <div class="btn_group">
                                                        취소<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="hideReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>숨기기</span></button>
                                                    </div>
                                                <?php
                                                } else {?>
                                                    <div class="btn_group">
                                                        환수<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="hideReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>숨기기</span></button>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <?php
                                            if($member['mb_level'] == 9){
                                                if($row['상태'] == "대기중"){?>
                                                    대기중
                                                    <?php
                                                } else if($row['상태'] == "처리완료"){?>
                                                    처리완료
                                                    <?php
                                                } else if($row['상태'] == "취소"){?>
                                                    취소
                                                <?php
                                                } else {?>
                                                    환수
                                                    <?php
                                                }
                                            }
                                            ?>

										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_note" style="cursor: pointer;"><span>쪽지</span></button>
										</td>
									</tr>
									<?php } ?>
									</tbody>
									</table>
								</div>
							</div>
						</div>
						
<?php echo get_paging2(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, "{$_SERVER['SCRIPT_NAME']}?$qstr&amp;page="); ?>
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

<div>
	<div class="ant-modal-root css-1x5bhkn">
		<div class="ant-modal-mask">
		</div>
		<div tabindex="-1" class="ant-modal-wrap">

			
			<div role="dialog" aria-labelledby=":r2v:" aria-modal="true" class="ant-modal css-1x5bhkn modal_about_member admin__modal" style="top: 0px; width: 1000px; transform-origin: 181px 368.594px;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close" onclick="location.reload()"><span class="ant-modal-close-x">
				<div class="close_modal_icon_box">
					<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
				</div>
				</span></button>
				<div class="ant-modal-header">
					<div class="ant-modal-title" id=":r2v:">
					</div>
				</div>
				<div class="ant-modal-body">
					<div class="info_wrapper">
						<div class="title_info_box">
							<div class="info">
								<div class="nickname">
									[레벨1] <span></span>
								</div>
								<div class="id">
									아이디 : 
									
								</div>
								<input type="hidden" id="real_mb_id">
								<div class="name">
									이름 : 
								</div>
							</div>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/black.php?mb_id='+$('#real_mb_id').val()"><span>블랙 등록/해제</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/intercept.php?mb_id='+$('#real_mb_id').val()"><span>회원승인</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/intercept2.php?mb_id='+$('#real_mb_id').val()"><span>회원거절</span></button>
						</div>
						<div class="info_row_box">
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										휴대폰번호
									</div>
									<span class="value mb_hp"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										회원식별아이디
									</div>
									<span class="value mb_no"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최상위
									</div>
									<span class="value top_top"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										상 위
									</div>
									<span class="value top"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										가입 일시
									</div>
									<span class="value regdate"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최종 로그인 일시
									</div>
									<span class="value lastlogin"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										보유금
									</div>
									<span class="value blue money">0원</span>
								</div>
								<!-- <a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargeMoneyLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a> -->
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										포인트
									</div>
									<span class="value point">0원</span>
								</div>
								<!-- <a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargePointLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a> -->
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										충전
									</div>
									<span class="value blue recharge">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										환전
									</div>
									<span class="value red exchange">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										수익
									</div>
									<span class="value red site_win">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										블랙 등록일자
									</div>
									<span class="value red mb_leave_date"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										회원 레벨
									</div>
									<span class="value red mb_level_2"></span>
								</div>
							</div>

						</div>
						<?php if($member['mb_level'] == 10){ ?>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/betting_total.php?sfl=mb_id&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>베팅 내역</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/deposit.php?sst=신청일&sod=DESC&sfl=아이디&stx2=전체&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>입금 내역</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/withdraw.php?sfl=아이디&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>출금 내역</span></button>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/extract.php?exec=money&mb_id='+$('#real_mb_id').val()"><span>머니 회수</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/extract.php?exec=point&mb_id='+$('#real_mb_id').val()"><span>포인트 회수</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/make_resell.php?mb_id='+$('#real_mb_id').val()"><span>총판으로 전환</span></button>
						</div>
						
						<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/write_memo.php" method="post">
								<input type="hidden" name="mb_id" id="memo_mb_id">
								<textarea placeholder="유저 메모" id="mb_memo" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>메모작성</span></button>
								</div>
							</form>

							
						
						<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/send_memo.php" method="post">
								<input type="hidden" name="mb_id" id="send_memo_mb_id">
								<input type="text" name="subject" id="subject" class="ant-input ant-input-sm" placeholder="쪽지 제목">
								<textarea placeholder="쪽지 발송" id="mb_memo" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>쪽지발송</span></button>
								</div>
							</form>

							<?php } ?>
					</div>
					<div class="tab_wrapper">
						<!-- <div class="ant-btn-group ant-btn-group-sm tab_seg css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block active"><span>전체</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block"><span>지난 일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block"><span>어제~오늘</span></button>
						</div> -->
						<div class="short_money_log">
							<div class="log_detail">
								<div class="title">
									프리매치
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value prematch_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value prematch_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value prematch_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									미니게임
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value minigame_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value minigame_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value minigame_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									카지노
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value casino_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value casino_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value casino_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									슬롯
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value slot_bet">
											0원
										</div>
									</div>
									<div class="detail_item ">
										<div class="label">
											당첨금
										</div>
										<div class="value slot_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value slot_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="total_margin">
								<div class="label">
									총 베팅 수익
								</div>
								<div class="value total_bet_site_win">
									0원
								</div>
							</div>
						</div>
						<?php if($member['mb_level'] == 10){ ?>
						<div class="pay_group">
							<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/insert.php" method="POST">
								<input type="hidden" name="mb_id" id="insert_mb_id">
								<div class="title">
									<div class="ant-radio-group ant-radio-group-outline ant-radio-group-small info_radio_group css-1x5bhkn">
									<input name="exec" class="ant-radio-input" type="radio" value="point"><label>포인트</label>
									<input name="exec" class="ant-radio-input" type="radio" value="money" checked=""><label>머니</label>
									</div>
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper input_money ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" placeholder="-입력시 차감" name="amount" class="ant-input ant-input-sm css-1x5bhkn" value=""><span class="ant-input-group-addon">원</span></span></span>
									</div>
								</div>
								<textarea placeholder="메모" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="overflow-y: hidden; resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>지급</span></button>
								</div>
							</form>
						</div>
						<?php } ?>
					</div>
				</div>
				<div class="ant-modal-footer">
				</div>
			</div>
			<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
			</div>
		</div>
		
	</div>
</div>
<script>
    function reqpoint(idx,percent){
        
        if(confirm("정말 지급하시겠습니까?")){
            $.ajax({
                url:"./api/addpoint.php",
                method: "POST",
                data: {idx: idx,per: percent},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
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
<script>
	
	$('.modal_send_memo').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_about_member.admin__modal').css('display', 'none');
		$(".modal_note_big").show();
	});
	$('.modal_member_trigger').on("click", function(e){
		<?php if(!$iframedata) { ?>
		$(".modal_note_big").hide();
		var mb_no = $(this).data("mbno");
		$.ajax({
			type: "GET",
			url: "/xczczxzxc/ajax.member.php",
			async: false,
			data: {"mb_no":mb_no},
			success: function (res) {
				console.log(res);
				$(".mb_leave_date").html(res.member.mb_leave_date);
				$("#real_mb_id").val(res.member.mb_id);
				$("#memo_mb_id").val(res.member.mb_id);
				$("#send_memo_mb_id").val(res.member.mb_id);
				$("#insert_mb_id").val(res.member.mb_id);
				$(".mb_level_2").html(res.member.mb_level_2);
				
				$("#mb_memo").val(res.member.mb_memo);
				$(".info .nickname").html("닉네임: "+res.member.mb_nick);
				$(".info .id").html("아이디: "+res.member.mb_id);
				$(".info .name").html("회원이름: "+res.member.mb_name);
				$(".mb_no").html(res.member.mb_no);
				$(".mb_hp").html(res.member.mb_hp);
				$(".top_top").html(res.top_top);
				$(".top").html(res.top);
				$(".site_win").html(res.site_win+"원");
				$(".regdate").html(res.member.mb_datetime);
				$(".lastlogin").html(res.member.mb_today_login);
				$(".money").html(res.member.mb_money+"원");
				$(".point").html(res.member.mb_point+"원");
				$(".recharge").html(res.dep_log+"원");
				$(".exchange").html(res.with_log+"원");
				$(".prematch_bet").html(res.prematch_bet+"원");
				$(".prematch_user_win").html(res.prematch_user_win+"원");
				$(".prematch_site_win").html(res.prematch_site_win+"원");
				
				$(".minigame_bet").html(res.minigame_bet+"원");
				$(".minigame_user_win").html(res.minigame_user_win+"원");
				$(".minigame_site_win").html(res.minigame_site_win+"원");
				
				$(".slot_bet").html(res.slot_bet+"원");
				$(".slot_user_win").html(res.slot_user_win+"원");
				$(".slot_site_win").html(res.slot_site_win+"원");

				
				$(".casino_bet").html(res.casino_bet+"원");
				$(".casino_user_win").html(res.casino_win+"원");
				$(".casino_site_win").html(res.casino_site_win+"원");
				$(".total_bet_site_win").html(res.total_bet_site_win+"원");
				
			}
		});
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_about_member.admin__modal').css('display', 'block');
		<?php } else { ?>
			parent.location.href='/xczczxzxc/member.php'
		<?php } ?>
	});
</script>
</body>
</html>
