<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_game_manage inplay content_inplay_allocation">
		<div class="title-area">
			<div class="title">
				인플레이 배당완료(일반)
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
							<input readonly="" placeholder="시작일" size="12" autocomplete="off" value="2024-02-26">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input readonly="" placeholder="종료일" size="12" autocomplete="off" value="2024-02-27">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 121px; position: absolute;">
						</div>
						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					<div class="ant-radio-group ant-radio-group-outline filter_area_radio css-1x5bhkn">
						<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;play_date&quot;}"><span class="ant-radio-inner"></span></span><span>오래된 경기 우선</span></label><label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;play_date&quot;}" checked=""><span class="ant-radio-inner"></span></span><span>최근 경기 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;update_date&quot;}"><span class="ant-radio-inner"></span></span><span>최근 수정 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;update_date&quot;}"><span class="ant-radio-inner"></span></span><span>오래된 수정 우선</span></label>
					</div>
					<label class="ant-checkbox-wrapper game_manage_filter_area_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span><span>삭제 게임만 표시</span></label><input placeholder="검색어를 입력해주세요.(리그, 팀명)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 220px; margin-right: 4px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="bottom_pos">
					<div class="filter_area_select_group">
						<div class="ant-select ant-select-sm filter_area_select select_yellow css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_124_list" aria-autocomplete="list" aria-controls="rc_select_124_list" readonly="" unselectable="on" value="" id="rc_select_124" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">자동처리여부</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select select_mint css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_125_list" aria-autocomplete="list" aria-controls="rc_select_125_list" readonly="" unselectable="on" value="" id="rc_select_125" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">출력상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_126_list" aria-autocomplete="list" aria-controls="rc_select_126_list" readonly="" unselectable="on" value="" id="rc_select_126" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">베팅가능여부</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_127_list" aria-autocomplete="list" aria-controls="rc_select_127_list" readonly="" unselectable="on" value="" id="rc_select_127" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">베팅된상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_128_list" aria-autocomplete="list" aria-controls="rc_select_128_list" readonly="" unselectable="on" value="" id="rc_select_128" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">종목선택</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_129_list" aria-autocomplete="list" aria-controls="rc_select_129_list" readonly="" unselectable="on" value="" id="rc_select_129" style="opacity: 0;"></span><span class="ant-select-selection-item" title="완료">완료</span>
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
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col class="ant-table-selection-col"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 40px;"><col style="width: 40px;"><col style="width: 100px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 160px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 40px;"><col style="width: 140px;"><col style="width: 60px;"><col style="width: 100px;"></colgroup>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="8782895">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782895" style="text-align: center;">
											8782895
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="시작전" style="text-align: center;">
											<span class="color_dark_gray">시작전</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/307.png" alt="" class="img_league_logo">리가 1
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="아레마 말랑" style="text-align: center;">
											아레마 말랑
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="페르시야 자카르타" style="text-align: center;">
											페르시야 자카르타
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<span class="abs_divide_date">17:00</span>
												<div class="color_dark_red">
													2024-02-26 17:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 16:44:52 " style="text-align: center;">
											2024-02-26 16:44:52
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783415">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783415" style="text-align: center;">
											8783415
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">NBA
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="LA 클리퍼스" style="text-align: center;">
											LA 클리퍼스
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="새크라맨토 킹스" style="text-align: center;">
											새크라맨토 킹스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<span class="abs_divide_date">11:00</span>
												<div class="color_dark_red">
													2024-02-26 11:30
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="107-123" style="text-align: center;">
											107-123
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 14:02:09 " style="text-align: center;">
											2024-02-26 14:02:09
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+103 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783414">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783414" style="text-align: center;">
											8783414
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">NBA
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="포틀랜드 트레인 블레이저스" style="text-align: center;">
											포틀랜드 트레인 블레이저스
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="샬럿 호넷츠" style="text-align: center;">
											샬럿 호넷츠
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 11:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="80-93" style="text-align: center;">
											80-93
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 13:10:32 " style="text-align: center;">
											2024-02-26 13:10:32
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+105 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783045">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783045" style="text-align: center;">
											8783045
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">메이저리그사커
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="LA 갤럭시" style="text-align: center;">
											LA 갤럭시
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="인터 마이애미" style="text-align: center;">
											인터 마이애미
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 11:00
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 13:10:10 " style="text-align: center;">
											2024-02-26 13:10:10
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782859">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782859" style="text-align: center;">
											8782859
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/251.png" alt="" class="img_league_logo">프리메라 A
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="페레이라" style="text-align: center;">
											페레이라
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="주니오르" style="text-align: center;">
											주니오르
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<span class="abs_divide_date">10:00</span>
												<div class="color_dark_red">
													2024-02-26 10:30
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="3-3" style="text-align: center;">
											3-3
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 12:35:32 " style="text-align: center;">
											2024-02-26 12:35:32
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783384">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783384" style="text-align: center;">
											8783384
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/100.png" alt="" class="img_league_logo">아메리컵
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="바하마" style="text-align: center;">
											바하마
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="푸에르토리코" style="text-align: center;">
											푸에르토리코
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 10:10
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="67-86" style="text-align: center;">
											67-86
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:55:52 " style="text-align: center;">
											2024-02-26 11:55:52
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+78 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783413">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783413" style="text-align: center;">
											8783413
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">NBA
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="유타 재즈" style="text-align: center;">
											유타 재즈
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="샌안토니오 스퍼스" style="text-align: center;">
											샌안토니오 스퍼스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 10:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="128-109" style="text-align: center;">
											128-109
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 12:24:45 " style="text-align: center;">
											2024-02-26 12:24:45
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+108 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783180">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783180" style="text-align: center;">
											8783180
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="하키" style="text-align: center;">
											하키
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">NHL
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="애나하임 덕스" style="text-align: center;">
											애나하임 덕스
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="내슈빌 프레데터즈" style="text-align: center;">
											내슈빌 프레데터즈
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 10:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-4" style="text-align: center;">
											2-4
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 12:36:46 " style="text-align: center;">
											2024-02-26 12:36:46
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+65 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782863">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782863" style="text-align: center;">
											8782863
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/254.png" alt="" class="img_league_logo">리가 데 아센소
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Consultants Desamparados" style="text-align: center;">
											Consultants Desamparados
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Ad Aserri" style="text-align: center;">
											Ad Aserri
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 10:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-0" style="text-align: center;">
											2-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 12:06:30 " style="text-align: center;">
											2024-02-26 12:06:30
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782807">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782807" style="text-align: center;">
											8782807
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/211.png" alt="" class="img_league_logo">코파 데 라 리가 프로페셔널
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="인스티투토" style="text-align: center;">
											인스티투토
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="고도이크루스" style="text-align: center;">
											고도이크루스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 10:00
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 12:05:07 " style="text-align: center;">
											2024-02-26 12:05:07
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+41 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782806">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782806" style="text-align: center;">
											8782806
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/211.png" alt="" class="img_league_logo">코파 데 라 리가 프로페셔널
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="라누스" style="text-align: center;">
											라누스
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="반필드" style="text-align: center;">
											반필드
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 10:00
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:57:06 " style="text-align: center;">
											2024-02-26 11:57:06
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+41 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782801">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782801" style="text-align: center;">
											8782801
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/107.png" alt="" class="img_league_logo">골드컵 (여)
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="엘살바도르 여" style="text-align: center;">
											엘살바도르 여
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="코스타리카 여" style="text-align: center;">
											코스타리카 여
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 10:00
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 12:05:30 " style="text-align: center;">
											2024-02-26 12:05:30
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+39 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782816">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782816" style="text-align: center;">
											8782816
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/211.png" alt="" class="img_league_logo">프리메라 나시오날
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="퀼메스" style="text-align: center;">
											퀼메스
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="차카리타 주니어스" style="text-align: center;">
											차카리타 주니어스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<span class="abs_divide_date">09:00</span>
												<div class="color_dark_red">
													2024-02-26 09:45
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:44:03 " style="text-align: center;">
											2024-02-26 11:44:03
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783383">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783383" style="text-align: center;">
											8783383
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/100.png" alt="" class="img_league_logo">아메리컵
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="칠레" style="text-align: center;">
											칠레
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="아르헨티나" style="text-align: center;">
											아르헨티나
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 09:20
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="79-77" style="text-align: center;">
											79-77
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:26:00 " style="text-align: center;">
											2024-02-26 11:26:00
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+91 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8864111">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8864111" style="text-align: center;">
											8864111
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">NBA
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="애틀랜타 호크스" style="text-align: center;">
											애틀랜타 호크스
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="올랜도 매직" style="text-align: center;">
											올랜도 매직
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 09:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="109-92" style="text-align: center;">
											109-92
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:17:37 " style="text-align: center;">
											2024-02-26 11:17:37
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+105 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783412">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783412" style="text-align: center;">
											8783412
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">NBA
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="뉴올리언즈 펠리컨즈" style="text-align: center;">
											뉴올리언즈 펠리컨즈
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="시카고 불스" style="text-align: center;">
											시카고 불스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 09:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="106-114" style="text-align: center;">
											106-114
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:17:38 " style="text-align: center;">
											2024-02-26 11:17:38
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+108 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783411">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783411" style="text-align: center;">
											8783411
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">NBA
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="휴스턴 로켓츠" style="text-align: center;">
											휴스턴 로켓츠
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="오클라호마시티 썬더" style="text-align: center;">
											오클라호마시티 썬더
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 09:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="110-123" style="text-align: center;">
											110-123
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:24:29 " style="text-align: center;">
											2024-02-26 11:24:29
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+108 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783410">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783410" style="text-align: center;">
											8783410
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">NBA
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="골든스테이트 워리어즈" style="text-align: center;">
											골든스테이트 워리어즈
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="덴버 너겟츠" style="text-align: center;">
											덴버 너겟츠
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 09:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="103-119" style="text-align: center;">
											103-119
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:36:13 " style="text-align: center;">
											2024-02-26 11:36:13
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+108 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782937">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782937" style="text-align: center;">
											8782937
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/381.png" alt="" class="img_league_logo">리가 1
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="Deportivo Garcilaso" style="text-align: center;">
											Deportivo Garcilaso
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="세자르 발레이오" style="text-align: center;">
											세자르 발레이오
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 09:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-0" style="text-align: center;">
											2-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:54:58 " style="text-align: center;">
											2024-02-26 10:54:58
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782923">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782923" style="text-align: center;">
											8782923
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/347.png" alt="" class="img_league_logo">리가 MX
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="산토스 라구나" style="text-align: center;">
											산토스 라구나
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Mazatlan FC" style="text-align: center;">
											Mazatlan FC
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 09:00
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:10:20 " style="text-align: center;">
											2024-02-26 11:10:20
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782862">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782862" style="text-align: center;">
											8782862
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/254.png" alt="" class="img_league_logo">프리메라 디비전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="젤레돈" style="text-align: center;">
											젤레돈
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="카르타기네스" style="text-align: center;">
											카르타기네스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 09:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-2" style="text-align: center;">
											2-2
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 11:01:42 " style="text-align: center;">
											2024-02-26 11:01:42
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782934">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782934" style="text-align: center;">
											8782934
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/380.png" alt="" class="img_league_logo">프리메라 디비전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="과라니" style="text-align: center;">
											과라니
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="올림피아 아순시온" style="text-align: center;">
											올림피아 아순시온
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<span class="abs_divide_date">08:00</span>
												<div class="color_dark_red">
													2024-02-26 08:45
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:37:47 " style="text-align: center;">
											2024-02-26 10:37:47
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8794921">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8794921" style="text-align: center;">
											8794921
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/251.png" alt="" class="img_league_logo">프리메라 A
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="라 에퀴다드" style="text-align: center;">
											라 에퀴다드
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Atl. 나시오날" style="text-align: center;">
											Atl. 나시오날
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 08:30
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-0" style="text-align: center;">
											2-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:29:53 " style="text-align: center;">
											2024-02-26 10:29:53
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782857">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782857" style="text-align: center;">
											8782857
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/246.png" alt="" class="img_league_logo">프리메라 B
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="산 마르코스 데 아리카" style="text-align: center;">
											산 마르코스 데 아리카
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="데포르테스 테무코" style="text-align: center;">
											데포르테스 테무코
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 08:30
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:29:48 " style="text-align: center;">
											2024-02-26 10:29:48
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782856">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782856" style="text-align: center;">
											8782856
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/246.png" alt="" class="img_league_logo">프리메라 디비전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="코브레살" style="text-align: center;">
											코브레살
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="U. 에스파놀라" style="text-align: center;">
											U. 에스파놀라
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 08:30
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-2" style="text-align: center;">
											2-2
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:31:43 " style="text-align: center;">
											2024-02-26 10:31:43
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782833">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782833" style="text-align: center;">
											8782833
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/231.png" alt="" class="img_league_logo">캄페오나투 카리오카
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="보아비스타" style="text-align: center;">
											보아비스타
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Sampaio Correa RJ" style="text-align: center;">
											Sampaio Correa RJ
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 08:30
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
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:39:29 " style="text-align: center;">
											2024-02-26 10:39:29
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782828">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782828" style="text-align: center;">
											8782828
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/227.png" alt="" class="img_league_logo">디비전 프로페셔널
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="블루밍" style="text-align: center;">
											블루밍
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="오리엔테 페트롤레로" style="text-align: center;">
											오리엔테 페트롤레로
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 08:30
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-1" style="text-align: center;">
											2-1
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:30:59 " style="text-align: center;">
											2024-02-26 10:30:59
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783382">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783382" style="text-align: center;">
											8783382
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="농구" style="text-align: center;">
											농구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/100.png" alt="" class="img_league_logo">아메리컵
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="콜롬비아" style="text-align: center;">
											콜롬비아
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="베네수엘라" style="text-align: center;">
											베네수엘라
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 08:10
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="67-64" style="text-align: center;">
											67-64
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:07:20 " style="text-align: center;">
											2024-02-26 10:07:20
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+94 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8782921">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8782921" style="text-align: center;">
											8782921
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/347.png" alt="" class="img_league_logo">리가 데 엑스판시온 MX
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="셀라야" style="text-align: center;">
											셀라야
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="알레브레스 오악사카" style="text-align: center;">
											알레브레스 오악사카
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 08:05
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="2-0" style="text-align: center;">
											2-0
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:21:55 " style="text-align: center;">
											2024-02-26 10:21:55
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
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9003436">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9003436" style="text-align: center;">
											9003436
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/302.png" alt="" class="img_league_logo">리가 나시오날
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="비다" style="text-align: center;">
											비다
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="Real Sociedad Tocoa" style="text-align: center;">
											Real Sociedad Tocoa
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 08:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
											<span>0 / 0</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="3-4" style="text-align: center;">
											3-4
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 09:57:19 " style="text-align: center;">
											2024-02-26 09:57:19
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+42 (마켓등록)</span></button>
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
							<li title="15" class="ant-pagination-item ant-pagination-item-15" tabindex="0"><a rel="nofollow">15</a></li>
							<li title="다음 페이지" tabindex="0" class="ant-pagination-next" aria-disabled="false"><button class="ant-pagination-item-link" type="button" tabindex="-1"><span role="img" aria-label="right" class="anticon anticon-right"><svg viewbox="64 64 896 896" focusable="false" data-icon="right" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path></svg></span></button></li>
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
</body>
</html>