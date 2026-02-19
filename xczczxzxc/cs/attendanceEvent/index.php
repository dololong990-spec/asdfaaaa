<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_cs_attendanceEvent">
		<div class="title-area">
			<div class="title">
				유저 출석부 관리
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="easy_filter_group">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>3달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>1달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>어제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>오늘</span></button>
					</div>
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input readonly="" placeholder="시작일" size="12" autocomplete="off" value="2024-01-26">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input readonly="" placeholder="종료일" size="12" autocomplete="off" value="2024-02-26">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 121px; position: absolute;">
						</div>
						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_527_list" aria-autocomplete="list" aria-controls="rc_select_527_list" readonly="" unselectable="on" value="" id="rc_select_527" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">전체</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="검색어를 입력해주세요.(아이디,닉네임,회원번호)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 260px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
			</div>
			<div class="summary_attendance_table">
				<div class="row">
					<div class="item">
						<div class="label">
							* 충전 출석 이벤트 사용
						</div>
						<div class="value">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked filter_area_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 유저가 직접 수령
						</div>
						<div class="value">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked filter_area_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 최소 충전 금액
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="50000">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 매달 1일 초기화
						</div>
						<div class="value">
							<label class="ant-checkbox-wrapper filter_area_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
						</div>
					</div>
					<div class="item full span2">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_save"><span>저장</span></button>
					</div>
				</div>
				<div class="row">
					<div class="item">
						<div class="label">
							* 5일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="10000">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 10일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="30000">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 15일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="0">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 20일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="50000">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 25일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="100000">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 30일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="0">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="item">
						<div class="label">
							* 7일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="0">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 14일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="0">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 21일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="0">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 28일 연출
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="0">
						</div>
					</div>
					<div class="item">
						<div class="label">
							* 당일 출석
						</div>
						<div class="value">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" value="10000">
						</div>
					</div>
					<div class="item full">
						* 당일출석은 다른출석과 중복 지급 됩니다
					</div>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 100px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 160px;"><col style="width: 200px;"><col style="width: 100px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="날짜" scope="col" style="text-align: center;">
											날짜
										</th>
										<th class="ant-table-cell amount ant-table-cell-ellipsis" title="금액" scope="col" style="text-align: center;">
											금액
										</th>
										<th class="ant-table-cell continue_date ant-table-cell-ellipsis" title="연속일" scope="col" style="text-align: center;">
											연속일
										</th>
										<th class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="종류" scope="col" style="text-align: center;">
											종류
										</th>
										<th class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
											상태
										</th>
										<th class="ant-table-cell manange ant-table-cell-ellipsis" title="관리" scope="col" style="text-align: center;">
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="92">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="92" style="text-align: center;">
											92
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-25" style="text-align: center;">
											2024-02-25
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="91">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="91" style="text-align: center;">
											91
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2" class="modal_member_trigger" style="cursor: pointer;">pptest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2" class="modal_member_trigger" style="cursor: pointer;">pptest2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-25" style="text-align: center;">
											2024-02-25
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="90">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="90" style="text-align: center;">
											90
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-25" style="text-align: center;">
											2024-02-25
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="89">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="89" style="text-align: center;">
											89
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk3" class="modal_member_trigger" style="cursor: pointer;">zkfk3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk333" class="modal_member_trigger" style="cursor: pointer;">zkfk333</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-23" style="text-align: center;">
											2024-02-23
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="88">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="88" style="text-align: center;">
											88
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-22" style="text-align: center;">
											2024-02-22
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="87">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="87" style="text-align: center;">
											87
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk1" class="modal_member_trigger" style="cursor: pointer;">zkfk1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라1" class="modal_member_trigger" style="cursor: pointer;">카라1</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-21" style="text-align: center;">
											2024-02-21
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="86">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="86" style="text-align: center;">
											86
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-16" style="text-align: center;">
											2024-02-16
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="85">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="85" style="text-align: center;">
											85
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe1" class="modal_member_trigger" style="cursor: pointer;">qwe1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe123" class="modal_member_trigger" style="cursor: pointer;">qwe123</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-16" style="text-align: center;">
											2024-02-16
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="84">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="84" style="text-align: center;">
											84
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ptest1" class="modal_member_trigger" style="cursor: pointer;">ptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ptest1" class="modal_member_trigger" style="cursor: pointer;">ptest1</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-16" style="text-align: center;">
											2024-02-16
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="83">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="83" style="text-align: center;">
											83
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-16" style="text-align: center;">
											2024-02-16
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="82">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="82" style="text-align: center;">
											82
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest4" class="modal_member_trigger" style="cursor: pointer;">pptest4</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest4" class="modal_member_trigger" style="cursor: pointer;">pptest4</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-16" style="text-align: center;">
											2024-02-16
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="81">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="81" style="text-align: center;">
											81
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-16" style="text-align: center;">
											2024-02-16
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="80">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="80" style="text-align: center;">
											80
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk7979" class="modal_member_trigger" style="cursor: pointer;">zkfk7979</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠구칠구" class="modal_member_trigger" style="cursor: pointer;">카라칠구칠구</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-15" style="text-align: center;">
											2024-02-15
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="79">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="79" style="text-align: center;">
											79
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk7878" class="modal_member_trigger" style="cursor: pointer;">zkfk7878</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠팔칠팔" class="modal_member_trigger" style="cursor: pointer;">카라칠팔칠팔</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-15" style="text-align: center;">
											2024-02-15
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="78">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="78" style="text-align: center;">
											78
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k2" class="modal_member_trigger" style="cursor: pointer;">k2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k2" class="modal_member_trigger" style="cursor: pointer;">k2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-15" style="text-align: center;">
											2024-02-15
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="77">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="77" style="text-align: center;">
											77
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest4" class="modal_member_trigger" style="cursor: pointer;">pptest4</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest4" class="modal_member_trigger" style="cursor: pointer;">pptest4</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-15" style="text-align: center;">
											2024-02-15
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="76">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="76" style="text-align: center;">
											76
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-15" style="text-align: center;">
											2024-02-15
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="75">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="75" style="text-align: center;">
											75
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2" class="modal_member_trigger" style="cursor: pointer;">pptest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2" class="modal_member_trigger" style="cursor: pointer;">pptest2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-15" style="text-align: center;">
											2024-02-15
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="74">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="74" style="text-align: center;">
											74
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="skfk" class="modal_member_trigger" style="cursor: pointer;">skfk</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="나라" class="modal_member_trigger" style="cursor: pointer;">나라</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-14" style="text-align: center;">
											2024-02-14
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="73">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="73" style="text-align: center;">
											73
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk3" class="modal_member_trigger" style="cursor: pointer;">zkfk3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk333" class="modal_member_trigger" style="cursor: pointer;">zkfk333</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-14" style="text-align: center;">
											2024-02-14
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="72">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="72" style="text-align: center;">
											72
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk2" class="modal_member_trigger" style="cursor: pointer;">zkfk2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk2" class="modal_member_trigger" style="cursor: pointer;">zkfk2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-14" style="text-align: center;">
											2024-02-14
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="71">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="71" style="text-align: center;">
											71
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk90" class="modal_member_trigger" style="cursor: pointer;">zkfk90</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카칼" class="modal_member_trigger" style="cursor: pointer;">카칼</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-14" style="text-align: center;">
											2024-02-14
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="70">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="70" style="text-align: center;">
											70
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk7979" class="modal_member_trigger" style="cursor: pointer;">zkfk7979</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠구칠구" class="modal_member_trigger" style="cursor: pointer;">카라칠구칠구</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-14" style="text-align: center;">
											2024-02-14
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="69">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="69" style="text-align: center;">
											69
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk7878" class="modal_member_trigger" style="cursor: pointer;">zkfk7878</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠팔칠팔" class="modal_member_trigger" style="cursor: pointer;">카라칠팔칠팔</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-14" style="text-align: center;">
											2024-02-14
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="68">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="68" style="text-align: center;">
											68
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk555" class="modal_member_trigger" style="cursor: pointer;">zkfk555</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라555" class="modal_member_trigger" style="cursor: pointer;">카라555</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-14" style="text-align: center;">
											2024-02-14
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="67">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="67" style="text-align: center;">
											67
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testgd22" class="modal_member_trigger" style="cursor: pointer;">testgd22</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="유저입장" class="modal_member_trigger" style="cursor: pointer;">유저입장</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-11" style="text-align: center;">
											2024-02-11
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="66">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="66" style="text-align: center;">
											66
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk555" class="modal_member_trigger" style="cursor: pointer;">zkfk555</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라555" class="modal_member_trigger" style="cursor: pointer;">카라555</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-10" style="text-align: center;">
											2024-02-10
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="65">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="65" style="text-align: center;">
											65
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk555" class="modal_member_trigger" style="cursor: pointer;">zkfk555</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라555" class="modal_member_trigger" style="cursor: pointer;">카라555</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-09" style="text-align: center;">
											2024-02-09
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="64">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="64" style="text-align: center;">
											64
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl2" class="modal_member_trigger" style="cursor: pointer;">xpfl2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리2" class="modal_member_trigger" style="cursor: pointer;">테리2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-06" style="text-align: center;">
											2024-02-06
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="63">
										<td class="ant-table-cell attendance_event_no ant-table-cell-ellipsis" title="63" style="text-align: center;">
											63
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk999" class="modal_member_trigger" style="cursor: pointer;">zkfk999</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라구구구" class="modal_member_trigger" style="cursor: pointer;">카라구구구</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-06" style="text-align: center;">
											2024-02-06
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											10,000
										</td>
										<td class="ant-table-cell continue_date ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell attendance_event_type ant-table-cell-ellipsis" title="당일출석" style="text-align: center;">
											당일출석
										</td>
										<td class="ant-table-cell attendance_event_status ant-table-cell-ellipsis" title="출석미수령" style="text-align: center;">
											출석미수령
										</td>
										<td class="ant-table-cell manange ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="margin-right: 4px;"><span>지급</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_calendar" style="cursor: pointer;"><span>달력 보기</span></button>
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
</body>
</html>