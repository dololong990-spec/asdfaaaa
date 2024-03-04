<?php
include_once('./admin_head.php');
include_once('./datepicker.php');


$sql_common = " from 입금 ";
$sql_search = " where (disp_adm=1)  ";
if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        default:
            $sql_search .= " ({$sfl} like '%{$stx}%') ";
            break;
    }
    $sql_search .= " ) ";
}

if (!$sst) {
    $sst = "신청일";
    $sod = "DESC";
}
$sql_order = " order by {$sst} {$sod} ";

$sql = " select count(*) as cnt
            {$sql_common}
            {$sql_search}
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
$complete = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 WHERE 신청일 LIKE '{$date}%'");
$approval = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 WHERE 신청일 LIKE '{$date}%' AND 상태 = '처리완료'");
$request = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 WHERE 신청일 LIKE '{$date}%' AND 상태 = '대기중'");
$cancel = sql_fetch("SELECT SUM(충전금액) as amt, count(*) as cnt FROM 입금 WHERE 신청일 LIKE '{$date}%' AND 상태 = '취소'");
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
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$month_3?>&to_date=<?=date("Y-m-d H:i:s")?>'"><span>3달</span></button>
                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$month_1?>&to_date=<?=date("Y-m-d H:i:s")?>'"><span>1달</span></button>
                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$week_1?>&to_date=<?=date("Y-m-d H:i:s")?>'"><span>일주일</span></button>
                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$yesterday?>&to_date=<?=date("Y-m-d H:i:s")?>'"><span>어제</span></button>
                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" onclick="location.href='deposit.php?fr_date=<?=$today?>&to_date=<?=date("Y-m-d H:i:s")?>'"><span>오늘</span></button>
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
                                location.href=`deposit.php?fr_date=${frdate}&to_date=${todate}`;
                            }
                        </script>

						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 70px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_417_list" aria-autocomplete="list" aria-controls="rc_select_417_list" readonly="" unselectable="on" value="" id="rc_select_417" style="opacity: 0;"></span><span class="ant-select-selection-item" title="20개">20개</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_418_list" aria-autocomplete="list" aria-controls="rc_select_418_list" value="" id="rc_select_418"></span><span class="ant-select-selection-placeholder">총판/가맹점 검색 및 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;">
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 200px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_419_list" aria-autocomplete="list" aria-controls="rc_select_419_list" readonly="" unselectable="on" value="" id="rc_select_419" style="opacity: 0;"></span><span class="ant-select-selection-item" title="닉네임">닉네임</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="검색어를 입력해주세요." class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 210px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							정렬
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;request_date&quot;}" checked=""><span class="ant-radio-inner"></span></span><span>신청일 기준</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;result_date&quot;}"><span class="ant-radio-inner"></span></span><span>처리일 기준</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;amount&quot;}"><span class="ant-radio-inner"></span></span><span>금액 큰 기준</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							상태
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="null" checked=""><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="3"><span class="ant-radio-inner"></span></span><span>대기</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>완료</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="4"><span class="ant-radio-inner"></span></span><span>취소</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							회원상태
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="[]"><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="[1,2,3,4]" checked=""><span class="ant-radio-inner"></span></span><span>일반 회원</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="[5]"><span class="ant-radio-inner"></span></span><span>테스트 회원</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							레벨
						</div>
						<div class="ant-checkbox-group filter_area_checkbox_group css-1x5bhkn">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span><span>1</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="2" checked=""><span class="ant-checkbox-inner"></span></span><span>2</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="3" checked=""><span class="ant-checkbox-inner"></span></span><span>3</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="4" checked=""><span class="ant-checkbox-inner"></span></span><span>4</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="5" checked=""><span class="ant-checkbox-inner"></span></span><span>5</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="6" checked=""><span class="ant-checkbox-inner"></span></span><span>6</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="7" checked=""><span class="ant-checkbox-inner"></span></span><span>7</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="8" checked=""><span class="ant-checkbox-inner"></span></span><span>8</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="9" checked=""><span class="ant-checkbox-inner"></span></span><span>9</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="10" checked=""><span class="ant-checkbox-inner"></span></span><span>10</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="11" checked=""><span class="ant-checkbox-inner"></span></span><span>11</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="12" checked=""><span class="ant-checkbox-inner"></span></span><span>12</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="13" checked=""><span class="ant-checkbox-inner"></span></span><span>13</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="14" checked=""><span class="ant-checkbox-inner"></span></span><span>14</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="15" checked=""><span class="ant-checkbox-inner"></span></span><span>15</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="16" checked=""><span class="ant-checkbox-inner"></span></span><span>16</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="17" checked=""><span class="ant-checkbox-inner"></span></span><span>17</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="18" checked=""><span class="ant-checkbox-inner"></span></span><span>18</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="19" checked=""><span class="ant-checkbox-inner"></span></span><span>19</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="20" checked=""><span class="ant-checkbox-inner"></span></span><span>20</span></label>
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
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 80px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 70px;"><col style="width: 50px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 110px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 110px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 70px;"></colgroup>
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
											충전금액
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
											<span title="<?=$mb['mb_id']?>" class="modal_member_trigger" style="cursor: pointer;"><?=$mb['mb_id']?></span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span title="<?=$mb['mb_name']?>" class="modal_member_trigger" style="cursor: pointer;"><?=$mb['mb_name']?></span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis ant-table-cell-row-hover" title="<?=$row['상태']?>" style="text-align: center;">
											<span class="color_gray"><?=$row['상태']?></span>
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis ant-table-cell-row-hover" title="1" style="text-align: center;">
                                            <?=$row['mb_level_2']?>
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
											<?=number_format($row['포인트지급'])?>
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
                                            if($row['상태'] == "대기중"){?>
                                                <div class="btn_group">
                                                    <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="acceptReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>승인</span></button>
                                                    <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="cancelReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>취소</span></button>
                                                </div>
                                                <?php
                                            } else if($row['상태'] == "처리완료"){?>

                                                <div class="btn_group">
                                                    처리완료<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="returnReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>회수</span></button>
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
						<ul class="ant-pagination ant-pagination-mini ant-table-pagination ant-table-pagination-center css-1x5bhkn">
							<li title="이전 페이지" class="ant-pagination-prev ant-pagination-disabled" aria-disabled="true"><button class="ant-pagination-item-link" type="button" tabindex="-1" disabled=""><span role="img" aria-label="left" class="anticon anticon-left"><svg viewbox="64 64 896 896" focusable="false" data-icon="left" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path></svg></span></button></li>
							<li title="1" class="ant-pagination-item ant-pagination-item-1 ant-pagination-item-active" tabindex="0"><a rel="nofollow">1</a></li>
							<li title="다음 페이지" class="ant-pagination-next ant-pagination-disabled" aria-disabled="true"><button class="ant-pagination-item-link" type="button" tabindex="-1" disabled=""><span role="img" aria-label="right" class="anticon anticon-right"><svg viewbox="64 64 896 896" focusable="false" data-icon="right" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path></svg></span></button></li>
						</ul>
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
