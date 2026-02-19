<?php
include_once('./admin_head.php'); 
if($member['mb_level'] < 10){
    include_once("404.php");
    exit();
}
require_once './datepicker.php';
require_once '../_/common.php';

$sql_common = " from sports_data ";
$now = date("Y-m-d H:i:s", time());
if(!$search) {
	$sql_search = " where (time > '{$now}' OR status_kr = '상태대기')  ";
} else {
	$sql_search = " where (1) ";
}
if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        default:
            $sql_search .= " ({$sfl} like '%{$stx}%') ";
            break;
    }
    $sql_search .= " ) ";
}
if($search){
	$sql_search .= " and ( ";
            $sql_search .= " (home_name like '%{$search}%' OR away_name like '%{$search}%' OR league_name like '%{$search}%' ) ";
    $sql_search .= " ) ";
}
if (!$sst) {
    $sst = "time";
    $sod = "asc";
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
	<div class="content__wrapper content_game_manage prematch content_prematch_manage">
		<div class="title-area">
			<div class="title">
				프리매치 게임관리
			</div>
		</div>
		<div class="content-area">
			<!-- <div class="filter_area">
				<div class="top_pos">
					<div class="easy_filter_group">
					<button type="button" onclick="" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm">
						<span>3달</span>
					</button>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm">
						<span>1달</span>
					</button>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm">
						<span>일주일</span>
					</button>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm">
						<span>어제</span>
					</button>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm">
						<span>오늘</span>
					</button>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm">
						<span>내일</span>
					</button>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm">
						<span>모레</span>
					</button>

					</div>
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input id="fr_date" readonly="" placeholder="시작일" size="12" autocomplete="off" value="<?=date("Y-m-d");?>">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input id="to_date" readonly="" placeholder="종료일" size="12" autocomplete="off" value="<? echo date("Y-m-d", strtotime(date("Y-m-d")."+1 days")); ?>">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 121px; position: absolute;">
						</div>
						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					<div class="ant-radio-group ant-radio-group-outline filter_area_radio css-1x5bhkn">
						<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;play_date&quot;}" checked=""><span class="ant-radio-inner"></span></span><span>오래된 경기 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;play_date&quot;}"><span class="ant-radio-inner"></span></span><span>최근 경기 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;update_date&quot;}"><span class="ant-radio-inner"></span></span><span>최근 수정 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;update_date&quot;}"><span class="ant-radio-inner"></span></span><span>오래된 수정 우선</span></label>
					</div>
					<label class="ant-checkbox-wrapper game_manage_filter_area_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span><span>삭제 게임만 표시</span></label><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="bottom_pos">
					<div class="filter_area_select_group">
						<div class="ant-select ant-select-sm filter_area_select select_yellow css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_29_list" aria-autocomplete="list" aria-controls="rc_select_29_list" readonly="" unselectable="on" value="" id="rc_select_29" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">자동처리여부</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select select_mint css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_30_list" aria-autocomplete="list" aria-controls="rc_select_30_list" readonly="" unselectable="on" value="" id="rc_select_30" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">출력상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_31_list" aria-autocomplete="list" aria-controls="rc_select_31_list" readonly="" unselectable="on" value="" id="rc_select_31" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">베팅가능여부</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_32_list" aria-autocomplete="list" aria-controls="rc_select_32_list" readonly="" unselectable="on" value="" id="rc_select_32" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">베팅된상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_33_list" aria-autocomplete="list" aria-controls="rc_select_33_list" readonly="" unselectable="on" value="" id="rc_select_33" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">종목선택</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_34_list" aria-autocomplete="list" aria-controls="rc_select_34_list" readonly="" unselectable="on" value="" id="rc_select_34" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">배당상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_35_list" aria-autocomplete="list" aria-controls="rc_select_35_list" readonly="" unselectable="on" value="" id="rc_select_35" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체 경기">전체 경기</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span><span class="ant-select-clear" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
						</div>
					</div>
				</div>
			</div> -->
			<div class="filter_area">
				<form method="get">
					<input placeholder="검색어를 입력해주세요.(리그, 팀명)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" name="search" value="<?=$_GET['search']?>" style="width: 220px; margin-right: 4px;">
					<button type="submit">검색</button>
				</form>
			</div>

			<div class="etc_filter_area">
				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green" style="cursor: pointer;"><span>추가 게임 등록</span></button>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col class="ant-table-selection-col"><col style="width: 80px;"><col style="width: 60px;"><col style="width: 40px;"><col style="width: 40px;"><col style="width: 40px;"><col style="width: 100px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 160px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 40px;"><col style="width: 140px;"><col style="width: 60px;"><col style="width: 100px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell ant-table-selection-column" scope="col">
										</th>
										<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
											게임번호
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
											상태
										</th>
										<th class="ant-table-cell is_public ant-table-cell-ellipsis" title="출력" scope="col" style="text-align: center;">
											출력
										</th>
										<th class="ant-table-cell is_top ant-table-cell-ellipsis" title="상단" scope="col" style="text-align: center;">
											상단
										</th>
										<th class="ant-table-cell is_admin ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											관리자<br>
											등록
										</th>
										<th class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="종목" scope="col" style="text-align: center;">
											종목
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
											리그
										</th>
										<th class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="홈팀" scope="col" style="text-align: center;">
											홈팀
										</th>
										<th class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="원정팀" scope="col" style="text-align: center;">
											원정팀
										</th>
										<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일시" scope="col" style="text-align: center;">
											경기일시
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="베팅액/수" scope="col" style="text-align: center;">
											베팅액/수
										</th>
										<th class="ant-table-cell score ant-table-cell-ellipsis" title="점수(홈-원정)" scope="col" style="text-align: center;">
											점수(홈-원정)
										</th>
										<th class="ant-table-cell is_manual ant-table-cell-ellipsis" title="수동" scope="col" style="text-align: center;">
											수동
										</th>
										<th class="ant-table-cell update_date ant-table-cell-ellipsis" title="최종반영시간" scope="col" style="text-align: center;">
											최종반영시간
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="관리" scope="col" style="text-align: center;">
											관리
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="더보기" scope="col" style="text-align: center;">
											더보기
										</th>
									</tr>
									</thead>
									<tbody class="ant-table-tbody">
									<tr aria-hidden="true" class="ant-table-measure-row" style="height: 0px; font-size: 0px;">
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
									</tr>
                                    <?php
                                    while($row = sql_fetch_array($result)){
                                        ?>
                                    
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="<?=$row['match_id']?>">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="<?=$row['match_id']?>" style="text-align: center;">
											<?=$row['match_id']?>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="<?=$row['status_kr']?>" style="text-align: center;">
											<span class="color_blue"><?=$row['status_kr']?></span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" checked=""></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											<?=($row['is_adm_reg'] == 2)?"Y":"N"?>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											<?=$row['sport']?>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="<?=$row['cc_image']?>" alt="" class="img_league_logo"><?=$row['league_name']?>
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="아레마 말랑" style="text-align: center;">
											<?=$row['home_name']?>
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="페르시야 자카르타" style="text-align: center;">
                                            <?=$row['away_name']?>
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													<?=$row['time']?>
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
                                        <?php
                                        $home = json_decode($row['score_home'],true)['score'];
                                        $away = json_decode($row['score_away'],true)['score'];
                                        echo "{$home}-{$away}";
                                        ?>
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="<?=$row['latest']?>" style="text-align: center;">
                                            <?=$row['latest']?>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis"  data-row="<?=$row['match_id']?>" style="text-align: center;">
											<div>
												<a href="/xczczxzxc/prematch_odd.php?match_id=<?=$row['match_id']?>" rel="modal:open" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>+<?php
                                                $count = sql_fetch("SELECT COUNT(*) AS cnt FROM sport_odds WHERE match_id = '{$row['match_id']}'");
                                                echo $count['cnt'];
                                                ?> (마켓등록)</span></a>
											</div>
										</td>
									</tr>
                                    <?php
                                    } 
                                    ?>
									</tbody>
									</table>
								</div>
							</div>
						</div>
						
<?php echo get_paging2(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, "{$_SERVER['REQUEST_URI']}?&$qstr&amp;page="); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
</div>

<script>
function regScore(idx){
	var home = $(`#score_home_${idx}`).val();
	var away = $(`#score_away_${idx}`).val();
	var process = false;
	console.log(home);
	console.log(away);
	if(home == away){
		if(confirm("적특 혹은 무승부 처리됩니다.")){
			process = true;
		} else {
			return;
		}
	} else {
		process = true;
	}
	if(process == true){
		$.ajax({
			type: "post",
			url: "/xczczxzxc/sport/score_update.php",
			data: {"idx": idx, "home": home,"away": away},
			success: function (response) {
				alert(response);
			}
		});
	}
}
function returnScore(idx){
	
	if(confirm("정말 적특처리 하시겠습니까?")){
		$.ajax({
		type: "post",
		url: "/xczczxzxc/sport/return_update.php",
		data: {"idx": idx},
		success: function (response) {
			alert(response);
		}
	});
	}
}
function updateOdds(idx){
	
	var home = $(`#odds_home_${idx}`).val();
	var away = $(`#odds_away_${idx}`).val();
	var draw = $(`#odds_draw_${idx}`).val();
	if(home == 0 || away == 0){
		alert("잘못된 배당입니다.");
		return;
	} else {
		$.ajax({
			type: "post",
			url: "/xczczxzxc/sport/odds_update.php",
			data: {"idx": idx, "home": home,"away": away,"draw": draw},
			success: function (response) {
				alert(response);
			}
		});
	}
}
function toggleOdds(idx){
	$.ajax({
		type: "post",
		url: "/xczczxzxc/sport/disp_odds_update.php",
		data: {"idx": idx},
		success: function (response) {
			alert(response);
		}
	});
}
</script>
<div>
	<div class="ant-modal-root css-1x5bhkn" style="display: none;">
		<div class="ant-modal-mask">
		</div>
		<div tabindex="-1" class="ant-modal-wrap">
			<div role="dialog" aria-labelledby=":r9:" aria-modal="true" class="ant-modal css-1x5bhkn modal_prematch_add_game admin__modal" style="top: 0px; width: 520px; transform-origin: 1126px 226px; display: block;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r9:">
						</div>
					</div>
					<div class="ant-modal-body">
						<form class="ant-form ant-form-horizontal css-1x5bhkn" action="./reg_newgame.php" method="POST">
							<div class="finish_button">
								<button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm form_btn"><span>게임 등록</span></button>
							</div>
							<div class="form_modal_wrapper">
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										종목*
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<select name="sports" id="">
												<option value="soccer">축구</option>
												<option value="baseball">야구</option>
												<option value="basketball">농구</option>
												<option value="icehockey">아이스하키</option>
												<option value="volleyball">배구</option>
												<option value="handball">핸드볼</option>
												<option value="esports">이스포츠</option>
											</select>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										리그*
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<input type="text" name="league_name" value="" placeholder="리그명을 입력해주세요" class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item">
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										홈팀*
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<input name="home_name" placeholder="홈팀을 입력하세요." class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 200px;">
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										원정팀*
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<input name="away_name" placeholder="원정팀을 입력하세요." class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 200px;">
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										경기일시*
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<div class="ant-picker ant-picker-small css-1x5bhkn ant-picker-compact-item ant-picker-compact-last-item setting_date_picker">
												<div class="ant-picker-input">
													<input placeholder="날짜 시간 입력" name="time" size="21" autocomplete="off" value="<?=date("Y-m-d H:i:s")?>">
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										배당*
									</div>
									<div class="form_item_value_area">
										<div class="ant-space-compact css-1x5bhkn ant-space-compact-block">
											<div class="error_wrapper">
												<input name="home" step="0.01" type="number" class="ant-input css-1x5bhkn ant-input-compact-item" value="0.0" style="width: 50px;">
											</div>
											<span class="divide">-</span>
											<div class="error_wrapper">
												<input name="draw" step="0.01" type="number" class="ant-input css-1x5bhkn ant-input-compact-item" value="0.0" style="width: 50px;">
											</div>
											<span class="divide">-</span>
											<div class="error_wrapper">
												<input name="away" step="0.01" type="number" class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" value="0.0" style="width: 50px;">
											</div>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="ant-modal-footer">
					</div>
				</div>
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
			</div>		

		<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
		</div>
	</div>

	</div>
</div>

</div>
</body>
</html>