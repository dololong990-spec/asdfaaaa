<?php
include_once('../../../admin/admin_head.php');
require_once '../../../admin/datepicker.php';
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
	<div class="content__wrapper content_game_manage prematch content_prematch_done">
		<div class="title-area">
			<div class="title">
				프리매치 완료
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="top_pos">
					<div class="easy_filter_group">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>3달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>1달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>어제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>오늘</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>내일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>모레</span></button>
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
					<label class="ant-checkbox-wrapper game_manage_filter_area_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span><span>삭제 게임만 표시</span></label><input placeholder="검색어를 입력해주세요.(리그, 팀명)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 220px; margin-right: 4px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="bottom_pos">
					<div class="filter_area_select_group">
						<div class="ant-select ant-select-sm filter_area_select select_yellow css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_36_list" aria-autocomplete="list" aria-controls="rc_select_36_list" readonly="" unselectable="on" value="" id="rc_select_36" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">자동처리여부</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select select_mint css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_37_list" aria-autocomplete="list" aria-controls="rc_select_37_list" readonly="" unselectable="on" value="" id="rc_select_37" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">출력상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_38_list" aria-autocomplete="list" aria-controls="rc_select_38_list" readonly="" unselectable="on" value="" id="rc_select_38" style="opacity: 0;"></span><span class="ant-select-selection-item" title="베팅불가능">베팅불가능</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span><span class="ant-select-clear" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_39_list" aria-autocomplete="list" aria-controls="rc_select_39_list" readonly="" unselectable="on" value="" id="rc_select_39" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">베팅된상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_40_list" aria-autocomplete="list" aria-controls="rc_select_40_list" readonly="" unselectable="on" value="" id="rc_select_40" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">종목선택</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_41_list" aria-autocomplete="list" aria-controls="rc_select_41_list" readonly="" unselectable="on" value="" id="rc_select_41" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">배당상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_42_list" aria-autocomplete="list" aria-controls="rc_select_42_list" readonly="" unselectable="on" value="" id="rc_select_42" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체 경기">전체 경기</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span><span class="ant-select-clear" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
						</div>
					</div>
				</div>
			</div>
			<div class="etc_filter_area">
				<div class="etc_filters">
					<div class="label">
						* 선택 경기 :
					</div>
					<div class="etc_btn_box">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blue"><span>출력</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blue"><span>미출력</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blue"><span>상단고정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blue"><span>수동</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blue"><span>자동</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_red"><span>삭제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_red"><span>결과 취소</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_green"><span>적특</span></button>
					</div>
				</div>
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
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9200335">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9200335" style="text-align: center;">
											9200335
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/333.png" alt="" class="img_league_logo">내셔널 디비전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="디페르댕" style="text-align: center;">
											디페르댕
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="카에렝" style="text-align: center;">
											카에렝
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<span class="abs_divide_date">00:00</span>
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="4-0" style="text-align: center;">
											4-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:56:42 " style="text-align: center;">
											2024-02-26 01:56:42
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+53 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9165075">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9165075" style="text-align: center;">
											9165075
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="배구" style="text-align: center;">
											배구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/304.png" alt="" class="img_league_logo">엑스트라리가 (여)
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="KNRC 여" style="text-align: center;">
											KNRC 여
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="SZBBRA 여" style="text-align: center;">
											SZBBRA 여
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="3-1" style="text-align: center;">
											3-1
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:49:11 " style="text-align: center;">
											2024-02-26 01:49:11
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+36 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9165071">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9165071" style="text-align: center;">
											9165071
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="배구" style="text-align: center;">
											배구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/304.png" alt="" class="img_league_logo">엑스트라리가
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="케츠케메티 RC" style="text-align: center;">
											케츠케메티 RC
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="MEAFC Miskolc" style="text-align: center;">
											MEAFC Miskolc
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="3-0" style="text-align: center;">
											3-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:17:30 " style="text-align: center;">
											2024-02-26 01:17:30
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+36 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9165060">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9165060" style="text-align: center;">
											9165060
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="배구" style="text-align: center;">
											배구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/101.png" alt="" class="img_league_logo">쉔커 리그
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Selver TalTech" style="text-align: center;">
											Selver TalTech
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="RTU" style="text-align: center;">
											RTU
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="3-2" style="text-align: center;">
											3-2
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 02:10:04 " style="text-align: center;">
											2024-02-26 02:10:04
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+35 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9165059">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9165059" style="text-align: center;">
											9165059
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="배구" style="text-align: center;">
											배구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/101.png" alt="" class="img_league_logo">쉔커 리그
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Barrus Voru" style="text-align: center;">
											Barrus Voru
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Jekabpils Lusi" style="text-align: center;">
											Jekabpils Lusi
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-3" style="text-align: center;">
											2-3
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 02:20:03 " style="text-align: center;">
											2024-02-26 02:20:03
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+36 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9112863">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9112863" style="text-align: center;">
											9112863
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/366.png" alt="" class="img_league_logo">NPFL
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Kano Pillars" style="text-align: center;">
											Kano Pillars
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Sunshine Stars" style="text-align: center;">
											Sunshine Stars
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="5-1" style="text-align: center;">
											5-1
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:10:09 " style="text-align: center;">
											2024-02-26 03:10:09
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+32 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9105248">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9105248" style="text-align: center;">
											9105248
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/286.png" alt="" class="img_league_logo">여자 DBBL
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Hannover (Women)" style="text-align: center;">
											Hannover (Women)
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Marburg 여" style="text-align: center;">
											Marburg 여
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="80-52" style="text-align: center;">
											80-52
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:00:06 " style="text-align: center;">
											2024-02-26 03:00:06
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+30 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9105247">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9105247" style="text-align: center;">
											9105247
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/286.png" alt="" class="img_league_logo">여자 DBBL
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Halle Lions (Women)" style="text-align: center;">
											Halle Lions (Women)
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="오스나브루크 여" style="text-align: center;">
											오스나브루크 여
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="80-71" style="text-align: center;">
											80-71
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:00:05 " style="text-align: center;">
											2024-02-26 03:00:05
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+30 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9067291">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9067291" style="text-align: center;">
											9067291
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="테니스" style="text-align: center;">
											테니스
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/noimg.gif" alt="" class="img_league_logo">산티아고 - 예선전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Francisco Comesana" style="text-align: center;">
											Francisco Comesana
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Roman Andres Burruchaga" style="text-align: center;">
											Roman Andres Burruchaga
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="0-2" style="text-align: center;">
											0-2
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:42:12 " style="text-align: center;">
											2024-02-26 01:42:12
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+31 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9054533">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9054533" style="text-align: center;">
											9054533
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/419.png" alt="" class="img_league_logo">테르세라 RFEF - 그룹 17
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="에헤아" style="text-align: center;">
											에헤아
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Tamarite" style="text-align: center;">
											Tamarite
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="3-1" style="text-align: center;">
											3-1
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:00:07 " style="text-align: center;">
											2024-02-26 03:00:07
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+43 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9054531">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9054531" style="text-align: center;">
											9054531
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/419.png" alt="" class="img_league_logo">테르세라 RFEF - 그룹 11
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="SD Portmany" style="text-align: center;">
											SD Portmany
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Llosetense" style="text-align: center;">
											Llosetense
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="0-0" style="text-align: center;">
											0-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:00:07 " style="text-align: center;">
											2024-02-26 03:00:07
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+44 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9042021">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9042021" style="text-align: center;">
											9042021
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/366.png" alt="" class="img_league_logo">NPFL
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Niger Tornadoes" style="text-align: center;">
											Niger Tornadoes
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Abia Warriors" style="text-align: center;">
											Abia Warriors
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="1-0" style="text-align: center;">
											1-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:10:03 " style="text-align: center;">
											2024-02-26 03:10:03
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+38 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9042003">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9042003" style="text-align: center;">
											9042003
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/333.png" alt="" class="img_league_logo">내셔널 디비전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Union Titus Petange" style="text-align: center;">
											Union Titus Petange
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Victoria Rosport" style="text-align: center;">
											Victoria Rosport
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-3" style="text-align: center;">
											2-3
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:00:06 " style="text-align: center;">
											2024-02-26 03:00:06
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+54 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9040496">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9040496" style="text-align: center;">
											9040496
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/385.png" alt="" class="img_league_logo">캄페오나투 데 포르투갈
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Portosantense" style="text-align: center;">
											Portosantense
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Limianos" style="text-align: center;">
											Limianos
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="0-1" style="text-align: center;">
											0-1
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:59:15 " style="text-align: center;">
											2024-02-26 01:59:15
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+50 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9040495">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9040495" style="text-align: center;">
											9040495
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/385.png" alt="" class="img_league_logo">캄페오나투 데 포르투갈
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="O Elvas C.A.D." style="text-align: center;">
											O Elvas C.A.D.
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Serpa" style="text-align: center;">
											Serpa
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="1-0" style="text-align: center;">
											1-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 02:00:56 " style="text-align: center;">
											2024-02-26 02:00:56
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+50 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9040491">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9040491" style="text-align: center;">
											9040491
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/385.png" alt="" class="img_league_logo">캄페오나투 데 포르투갈
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Marco 09" style="text-align: center;">
											Marco 09
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Lamelas" style="text-align: center;">
											Lamelas
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="1-0" style="text-align: center;">
											1-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:58:52 " style="text-align: center;">
											2024-02-26 01:58:52
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+50 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9040486">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9040486" style="text-align: center;">
											9040486
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/385.png" alt="" class="img_league_logo">캄페오나투 데 포르투갈
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Alverca II" style="text-align: center;">
											Alverca II
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="모르타과" style="text-align: center;">
											모르타과
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="1-2" style="text-align: center;">
											1-2
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 02:06:44 " style="text-align: center;">
											2024-02-26 02:06:44
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+51 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9040448">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9040448" style="text-align: center;">
											9040448
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/333.png" alt="" class="img_league_logo">내셔널 디비전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Mondorf-les-Bains" style="text-align: center;">
											Mondorf-les-Bains
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="UNA 스트라센" style="text-align: center;">
											UNA 스트라센
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="1-1" style="text-align: center;">
											1-1
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:00:05 " style="text-align: center;">
											2024-02-26 03:00:05
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+55 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9040446">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9040446" style="text-align: center;">
											9040446
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/333.png" alt="" class="img_league_logo">내셔널 디비전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="뒤들랑주" style="text-align: center;">
											뒤들랑주
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="몽데르샹쥐" style="text-align: center;">
											몽데르샹쥐
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="4-2" style="text-align: center;">
											4-2
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 03:00:05 " style="text-align: center;">
											2024-02-26 03:00:05
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+53 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8994731">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8994731" style="text-align: center;">
											8994731
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/384.png" alt="" class="img_league_logo">1. 리가
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Poli. Opolska" style="text-align: center;">
											Poli. Opolska
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="포즈난" style="text-align: center;">
											포즈난
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="89-88" style="text-align: center;">
											89-88
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:58:29 " style="text-align: center;">
											2024-02-26 01:58:29
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+45 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8993237">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8993237" style="text-align: center;">
											8993237
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/286.png" alt="" class="img_league_logo">여자 DBBL
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Keltern 여" style="text-align: center;">
											Keltern 여
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Veilchen Goettingen (Women)" style="text-align: center;">
											Veilchen Goettingen (Women)
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="79-68" style="text-align: center;">
											79-68
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:49:50 " style="text-align: center;">
											2024-02-26 01:49:50
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+40 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8830680">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8830680" style="text-align: center;">
											8830680
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/384.png" alt="" class="img_league_logo">1. 리가
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Bydgoszcz" style="text-align: center;">
											Bydgoszcz
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="폴로니아 바르스자바" style="text-align: center;">
											폴로니아 바르스자바
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="75-64" style="text-align: center;">
											75-64
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:43:43 " style="text-align: center;">
											2024-02-26 01:43:43
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+47 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783405">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783405" style="text-align: center;">
											8783405
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/426.png" alt="" class="img_league_logo">바스켓리간 (여자)
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="마르보 여" style="text-align: center;">
											마르보 여
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="알비크 여" style="text-align: center;">
											알비크 여
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="54-79" style="text-align: center;">
											54-79
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:35:47 " style="text-align: center;">
											2024-02-26 01:35:47
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+47 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783398">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783398" style="text-align: center;">
											8783398
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/278.png" alt="" class="img_league_logo">1 디비지오나 A
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="HBA-마르스키 헬싱키" style="text-align: center;">
											HBA-마르스키 헬싱키
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Kipina" style="text-align: center;">
											Kipina
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="80-92" style="text-align: center;">
											80-92
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:41:25 " style="text-align: center;">
											2024-02-26 01:41:25
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+54 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783387">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783387" style="text-align: center;">
											8783387
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/101.png" alt="" class="img_league_logo">유로바스켓
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="불가리아" style="text-align: center;">
											불가리아
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="독일" style="text-align: center;">
											독일
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="67-62" style="text-align: center;">
											67-62
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 02:13:06 " style="text-align: center;">
											2024-02-26 02:13:06
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+60 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783385">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783385" style="text-align: center;">
											8783385
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/100.png" alt="" class="img_league_logo">월드컵
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="아일랜드" style="text-align: center;">
											아일랜드
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="스위스" style="text-align: center;">
											스위스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="63-86" style="text-align: center;">
											63-86
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:45:55 " style="text-align: center;">
											2024-02-26 01:45:55
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+57 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783324">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783324" style="text-align: center;">
											8783324
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="배구" style="text-align: center;">
											배구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/427.png" alt="" class="img_league_logo">NLA
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Schonenwerd" style="text-align: center;">
											Schonenwerd
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Chenois" style="text-align: center;">
											Chenois
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-3" style="text-align: center;">
											2-3
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:56:37 " style="text-align: center;">
											2024-02-26 01:56:37
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+37 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783322">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783322" style="text-align: center;">
											8783322
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="배구" style="text-align: center;">
											배구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/426.png" alt="" class="img_league_logo">엘리트시리즈
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="외르켈륭가" style="text-align: center;">
											외르켈륭가
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="솔렌투나" style="text-align: center;">
											솔렌투나
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="1-3" style="text-align: center;">
											1-3
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 02:19:10 " style="text-align: center;">
											2024-02-26 02:19:10
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+37 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783318">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783318" style="text-align: center;">
											8783318
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="배구" style="text-align: center;">
											배구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/384.png" alt="" class="img_league_logo">타우론 리가
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="LKS 로즈 여" style="text-align: center;">
											LKS 로즈 여
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="MKS Kalisz 여" style="text-align: center;">
											MKS Kalisz 여
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="3-2" style="text-align: center;">
											3-2
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 02:24:38 " style="text-align: center;">
											2024-02-26 02:24:38
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+37 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783313">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783313" style="text-align: center;">
											8783313
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
											<span class="color_red">베팅마감</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="배구" style="text-align: center;">
											배구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/313.png" alt="" class="img_league_logo">수페르레가
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="루베 시비타노바" style="text-align: center;">
											루베 시비타노바
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="피아첸차" style="text-align: center;">
											피아첸차
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 00:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="0-3" style="text-align: center;">
											0-3
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 01:37:48 " style="text-align: center;">
											2024-02-26 01:37:48
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+33 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									</tbody>
									</table>
								</div>
							</div>
						</div>
						<ul class="ant-pagination ant-pagination-mini ant-table-pagination ant-table-pagination-center css-1x5bhkn">
							<li title="이전 페이지" class="ant-pagination-prev ant-pagination-disabled" aria-disabled="true"><button class="ant-pagination-item-link" type="button" tabindex="-1" disabled=""><span role="img" aria-label="left" class="anticon anticon-left"><svg viewbox="64 64 896 896" focusable="false" data-icon="left" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path></svg></span></button></li>
							<li title="1" class="ant-pagination-item ant-pagination-item-1 ant-pagination-item-active" tabindex="0"><a rel="nofollow">1</a></li>
							<li title="2" class="ant-pagination-item ant-pagination-item-2" tabindex="0"><a rel="nofollow">2</a></li>
							<li title="3" class="ant-pagination-item ant-pagination-item-3" tabindex="0"><a rel="nofollow">3</a></li>
							<li title="4" class="ant-pagination-item ant-pagination-item-4" tabindex="0"><a rel="nofollow">4</a></li>
							<li title="5" class="ant-pagination-item ant-pagination-item-5 ant-pagination-item-before-jump-next" tabindex="0"><a rel="nofollow">5</a></li>
							<li title="다음 5 페이지" tabindex="0" class="ant-pagination-jump-next ant-pagination-jump-next-custom-icon"><a class="ant-pagination-item-link">
							<div class="ant-pagination-item-container">
								<span role="img" aria-label="double-right" class="anticon anticon-double-right ant-pagination-item-link-icon"><svg viewbox="64 64 896 896" focusable="false" data-icon="double-right" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M533.2 492.3L277.9 166.1c-3-3.9-7.7-6.1-12.6-6.1H188c-6.7 0-10.4 7.7-6.3 12.9L447.1 512 181.7 851.1A7.98 7.98 0 00188 864h77.3c4.9 0 9.6-2.3 12.6-6.1l255.3-326.1c9.1-11.7 9.1-27.9 0-39.5zm304 0L581.9 166.1c-3-3.9-7.7-6.1-12.6-6.1H492c-6.7 0-10.4 7.7-6.3 12.9L751.1 512 485.7 851.1A7.98 7.98 0 00492 864h77.3c4.9 0 9.6-2.3 12.6-6.1l255.3-326.1c9.1-11.7 9.1-27.9 0-39.5z"></path></svg></span><span class="ant-pagination-item-ellipsis">•••</span>
							</div>
							</a></li>
							<li title="17" class="ant-pagination-item ant-pagination-item-17" tabindex="0"><a rel="nofollow">17</a></li>
							<li title="다음 페이지" tabindex="0" class="ant-pagination-next" aria-disabled="false"><button class="ant-pagination-item-link" type="button" tabindex="-1"><span role="img" aria-label="right" class="anticon anticon-right"><svg viewbox="64 64 896 896" focusable="false" data-icon="right" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path></svg></span></button></li>
						</ul>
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
			<div role="dialog" aria-labelledby=":r9:" aria-modal="true" class="ant-modal css-1x5bhkn modal_prematch_add_game admin__modal" style="top: 0px; width: 520px; transform-origin: 1126px 226px;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r9:">
						</div>
					</div>
					<div class="ant-modal-body">
						<form class="ant-form ant-form-horizontal css-1x5bhkn">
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
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="market_info_no" style="width: 200px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_7_list" aria-autocomplete="list" aria-controls="rc_select_7_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_7"></span><span class="ant-select-selection-placeholder">종목을 선택해주세요.</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										리그*
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" name="legue_info_no" style="width: 200px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_8_list" aria-autocomplete="list" aria-controls="rc_select_8_list" value="" id="rc_select_8"></span><span class="ant-select-selection-placeholder">리그를 선택해주세요.</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										홈팀*
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<input name="home_team_name" placeholder="홈팀을 입력하세요." class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 200px;">
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										원정팀*
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<input name="away_team_name" placeholder="원정팀을 입력하세요." class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 200px;">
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
													<input readonly="" placeholder="날짜 선택" title="2024-02-27 22:12:41" size="21" autocomplete="off" value="2024-02-27 22:12:41"><span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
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
												<input name="odds.0" step="0.1" type="number" class="ant-input css-1x5bhkn ant-input-compact-item" value="0.0" style="width: 50px;">
											</div>
											<span class="divide">-</span>
											<div class="error_wrapper">
												<input name="odds.1" step="0.1" type="number" class="ant-input css-1x5bhkn ant-input-compact-item" value="0.0" style="width: 50px;">
											</div>
											<span class="divide">-</span>
											<div class="error_wrapper">
												<input name="odds.2" step="0.1" type="number" class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" value="0.0" style="width: 50px;">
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

			<div role="dialog" aria-labelledby=":r15u:" aria-modal="true" class="ant-modal css-1x5bhkn modal_prematch_inplay admin__modal" style="top: 0px; width: 1900px; transform-origin: 1834px 422px;">
		<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
		</div>
		<div class="ant-modal-content">
			<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
			<div class="close_modal_icon_box">
				<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
			</div>
			</span></button>
			<div class="ant-modal-header">
				<div class="ant-modal-title" id=":r15u:">
				</div>
			</div>
			<div class="ant-modal-body">
				<div class="title_box">
					<div class="label">
						<span>프리매치</span><span>축구</span><img class="flag_img" src="./ADMINISTRATOR_files/308.png"><span style="margin-right: 20px;">페르시안 걸프 프로리그</span><span class="team_name">홈팀 - 에스테갈 F.C.</span><span class="team_name">원정팀 - 세파한</span><span>2024-02-27 22:45:00 </span><span>(게임번호 : 9360438)</span>
					</div>
					<div class="etc_button">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
					</div>
				</div>
				<div class="add_form">
					<form class="ant-form ant-form-horizontal css-1x5bhkn form_wrapper">
						<div class="title">
							추가 마켓 등록
						</div>
						<div class="form_item">
							<div class="item_label">
								출력
							</div>
							<div class="item_value">
								<div class="error_wrapper">
									<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
								</div>
							</div>
						</div>
						<div class="form_item">
							<div class="item_label">
								마켓 종류
							</div>
							<div class="item_value">
								<div class="error_wrapper">
									<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="market_info_no" style="width: 100px;">
										<div class="ant-select-selector">
											<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_100_list" aria-autocomplete="list" aria-controls="rc_select_100_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_100"></span><span class="ant-select-selection-placeholder">마켓 등록</span>
										</div>
										<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
									</div>
								</div>
							</div>
						</div>
						<div class="form_item">
							<div class="item_label">
								기준점
							</div>
							<div class="item_value">
								<div class="error_wrapper">
									<input name="base" placeholder="기준점" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0.0" style="width: 50px;">
								</div>
							</div>
						</div>
						<div class="form_item">
							<div class="item_label">
								배당
							</div>
							<div class="item_value">
								<div class="error_wrapper">
									<input name="odds.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0.0" style="width: 50px; margin-right: 2px;">
								</div>
								<div class="error_wrapper">
									<input name="odds.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0.0" style="width: 50px; margin-right: 2px;">
								</div>
							</div>
							<span class="ant-tag ant-tag-cyan tag_label css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="100"><span class="ant-input-group-addon">%</span></span></span>
						</div>
						<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>마켓 등록</span></button>
					</form>
					<form class="ant-form ant-form-horizontal css-1x5bhkn batch_score_wrap">
						<div class="batch_title">
							점수 일괄 적용
							<div class="desc">
								(점수 개별 선택한 목록이 없으면 현재 필터링된 전체 목록이 일괄 적용됩니다.)
							</div>
						</div>
						<div class="fieid_batch_score">
							<div class="error_wrapper">
								<input type="number" name="score1" class="ant-input ant-input-sm css-1x5bhkn" value="" style="width: 100px;">
							</div>
							<span>-</span>
							<div class="error_wrapper">
								<input type="number" name="score2" class="ant-input ant-input-sm css-1x5bhkn" value="" style="width: 100px;">
							</div>
						</div>
						<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>일괄 적용</span></button>
					</form>
				</div>
				<div class="filter_box">
					<div class="filter_area">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter active"><span>전체</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter"><span>풀타임</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter"><span>전반</span></button>
					</div>
					<div class="filter_area">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter active"><span>전체 배당 보기</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter"><span>베팅 마켓만 보기</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter"><span>최근 배당 변경 보기</span></button>
					</div>
				</div>
				<div class="ant-table-wrapper css-1x5bhkn">
					<div class="ant-spin-nested-loading css-1x5bhkn">
						<div class="ant-spin-container">
							<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
								<div class="ant-table-container">
									<div class="ant-table-content" style="overflow: auto hidden;">
										<table style="width: auto; min-width: 100%; table-layout: fixed;">
										<colgroup><col class="ant-table-selection-col"><col style="width: 60px;"><col style="width: 60px;"><col style="width: 100px;"><col style="width: 120px;"><col style="width: 40px;"><col style="width: 40px;"><col style="width: 100px;"><col style="width: 620px;"><col style="width: 140px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 120px;"></colgroup>
										<thead class="ant-table-thead">
										<tr>
											<td class="ant-table-cell ant-table-selection-column">
											</td>
											<th class="ant-table-cell status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
												상태
											</th>
											<th class="ant-table-cell is_admin ant-table-cell-ellipsis" scope="col" style="text-align: center;">
												관리자<br>
												등록
											</th>
											<th class="ant-table-cell market_name ant-table-cell-ellipsis" title="종류" scope="col" style="text-align: center;">
												종류
											</th>
											<th class="ant-table-cell to ant-table-cell-ellipsis" title="구분" scope="col" style="text-align: center;">
												구분
											</th>
											<th class="ant-table-cell is_public ant-table-cell-ellipsis" title="출력" scope="col" style="text-align: center;">
												출력
											</th>
											<th class="ant-table-cell is_manual ant-table-cell-ellipsis" title="수동" scope="col" style="text-align: center;">
												수동
											</th>
											<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
												기준점
											</th>
											<th class="ant-table-cell is_update ant-table-cell-ellipsis" scope="col" style="text-align: left;">
												<div class="is_update_th_wrapper">
													배당<br>
													<div class="rate_th_tag_box">
														<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">북메이커배당</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">트루배당</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">마진율</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">마진배당</span>
													</div>
													<div class="etc_desc">
														(최종적용배당: 북메이커배당과 마진배당 중 낮은값, 최소/최대배당, 직접수정한 배당)
													</div>
													<div class="btn_add_wrap">
														<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_add_explain"><span>추가설명</span></button>
													</div>
												</div>
											</th>
											<th class="ant-table-cell update_date ant-table-cell-ellipsis" title="마지막배당변경시" scope="col" style="text-align: center;">
												마지막배당변경시
											</th>
											<th class="ant-table-cell ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
												베팅
											</th>
											<th class="ant-table-cell scores ant-table-cell-ellipsis" title="점수" scope="col" style="text-align: center;">
												점수
											</th>
											<th class="ant-table-cell ant-table-cell-ellipsis" title="관리" scope="col" style="text-align: center;">
												관리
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
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546262">
											<td class="ant-table-cell ant-table-selection-column ant-table-cell-row-hover">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis ant-table-cell-row-hover" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis ant-table-cell-row-hover" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="승무패" style="text-align: center;">
												승무패
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis ant-table-cell-row-hover" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="6"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="에스테갈 F.C." class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">에스테갈 F.C.</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.59" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.59</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.77</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.77</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="무승부" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">무승부</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.85" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.85</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">3.05</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">3.05</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="세파한" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">세파한</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.2.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="3.01" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">3.01</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">3.22</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">3.22</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.0.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.0.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546276">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
												핸디캡
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="5"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="에스테갈 F.C." class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">에스테갈 F.C.</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.76" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.76</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.85</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.85</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="세파한" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">세파한</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.06" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.06</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.17</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.17</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.1.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.1.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546275">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
												핸디캡
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="-1" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="5"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="에스테갈 F.C." class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">에스테갈 F.C.</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="4.43" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">4.43</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">4.66</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">4.66</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="세파한" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">세파한</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.21" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.21</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.27</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.27</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.2.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.2.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546274">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
												핸디캡
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="-1.5" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="5"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="에스테갈 F.C." class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">에스테갈 F.C.</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="5.69" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">5.69</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">5.99</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">5.99</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="세파한" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">세파한</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.14" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.14</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.2</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.2</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.3.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.3.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546266">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
												오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="2" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="5"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.04" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.04</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.15</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.15</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.77" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.77</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.87</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.87</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.4.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.4.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546265">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
												오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="1.5" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="6"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.54" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.54</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.65</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.65</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.38" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.38</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.54</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.54</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.5.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.5.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546267">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
												오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="2.5" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="6"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.65" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.65</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.83</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.83</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.45" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.45</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.55</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.55</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.6.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.6.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546280">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
												1팀 오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="1" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="5"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.12" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.12</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.23</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.23</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.72" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.72</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.81</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.81</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.7.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.7.scores.1" type="number" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546279">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
												1팀 오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="0.5" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="6"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.46" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.46</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.55</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.55</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.65" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.65</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.82</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.82</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.8.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.8.scores.1" type="number" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546281">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
												1팀 오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="1.5" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="6"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="3.01" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">3.01</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">3.2</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">3.2</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.37" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.37</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.45</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.45</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.9.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.9.scores.1" type="number" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546284">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="2팀 오버언더" style="text-align: center;">
												2팀 오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="0.5" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="6"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.59" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.59</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.7</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.7</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.29" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.29</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.43</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.43</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.10.scores.0" type="number" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.10.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546285">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="2팀 오버언더" style="text-align: center;">
												2팀 오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="1" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="5"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="2.57" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">2.57</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.71</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.71</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.5" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.5</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.59</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.59</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.11.scores.0" type="number" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.11.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546286">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="2팀 오버언더" style="text-align: center;">
												2팀 오버언더
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="1.5" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="6"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="오버" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">오버</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="3.5" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">3.5</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">3.72</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">3.72</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="언더" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">언더</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.28" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.28</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.37</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.37</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.12.scores.0" type="number" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.12.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532546289">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="짝홀" style="text-align: center;">
												짝홀
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
												풀타임
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="9"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="짝" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">짝</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.7" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.7</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">1.86</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">1.86</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="홀" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">홀</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.98" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.98</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.16</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.16</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.13.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.13.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="532573399">
											<td class="ant-table-cell ant-table-selection-column">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell status ant-table-cell-ellipsis" title="베팅마감" style="text-align: center;">
												<span class="color_red">베팅마감</span>
											</td>
											<td class="ant-table-cell is_admin ant-table-cell-ellipsis" title="-" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="승무패 - 전반" style="text-align: center;">
												승무패 - 전반
											</td>
											<td class="ant-table-cell to ant-table-cell-ellipsis" title="전반" style="text-align: center;">
												전반
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input name="data.is_manual" class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												-
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="calculate_box">
																<span class="ant-tag ant-tag-cyan title css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="10"><span class="ant-input-group-addon">%</span></span></span>
															</div>
															<div class="score_box">
																<div class="score_item">
																	<span title="에스테갈 F.C." class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">에스테갈 F.C.</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="3.27" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">3.27</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">3.64</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">3.64</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="무승부" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">무승부</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.85" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">1.85</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">2.05</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">2.05</span>
																	</div>
																</div>
																<div class="score_item">
																	<span title="세파한" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn">세파한</span>
																	<div class="error_wrapper">
																		<input name="data.option_list.2.odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="3.78" style="width: 160px; text-align: center;">
																	</div>
																	<div class="tag_wrap">
																		<span class="ant-tag ant-tag-blue row_rate css-1x5bhkn">3.78</span><span class="ant-tag ant-tag-gold row_rate css-1x5bhkn">4.2</span><span class="ant-tag ant-tag-magenta row_rate css-1x5bhkn">0%</span><span class="ant-tag ant-tag-red row_rate css-1x5bhkn">4.2</span>
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-27 22:39:08 " style="text-align: center;">
												2024-02-27 22:39:08
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.14.scores.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.14.scores.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특</span></button>
												</div>
											</td>
										</tr>
										</tbody>
										</table>
									</div>
								</div>
							</div>
							<ul class="ant-pagination ant-pagination-mini ant-table-pagination ant-table-pagination-center css-1x5bhkn">
								<li title="이전 페이지" class="ant-pagination-prev ant-pagination-disabled" aria-disabled="true"><button class="ant-pagination-item-link" type="button" tabindex="-1" disabled=""><span role="img" aria-label="left" class="anticon anticon-left"><svg viewbox="64 64 896 896" focusable="false" data-icon="left" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path></svg></span></button></li>
								<li title="1" class="ant-pagination-item ant-pagination-item-1 ant-pagination-item-active" tabindex="0"><a rel="nofollow">1</a></li>
								<li title="2" class="ant-pagination-item ant-pagination-item-2" tabindex="0"><a rel="nofollow">2</a></li>
								<li title="다음 페이지" tabindex="0" class="ant-pagination-next" aria-disabled="false"><button class="ant-pagination-item-link" type="button" tabindex="-1"><span role="img" aria-label="right" class="anticon anticon-right"><svg viewbox="64 64 896 896" focusable="false" data-icon="right" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path></svg></span></button></li>
							</ul>
						</div>
					</div>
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
</body>
</html>