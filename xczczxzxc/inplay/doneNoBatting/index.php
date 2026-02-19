<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_game_manage inplay content_inplay_doneNoBatting">
		<div class="title-area">
			<div class="title">
				인플레이 완료(베팅실린게임만)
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
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_118_list" aria-autocomplete="list" aria-controls="rc_select_118_list" readonly="" unselectable="on" value="" id="rc_select_118" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">자동처리여부</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select select_mint css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_119_list" aria-autocomplete="list" aria-controls="rc_select_119_list" readonly="" unselectable="on" value="" id="rc_select_119" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">출력상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_120_list" aria-autocomplete="list" aria-controls="rc_select_120_list" readonly="" unselectable="on" value="" id="rc_select_120" style="opacity: 0;"></span><span class="ant-select-selection-item" title="베팅불가능">베팅불가능</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span><span class="ant-select-clear" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_121_list" aria-autocomplete="list" aria-controls="rc_select_121_list" readonly="" unselectable="on" value="" id="rc_select_121" style="opacity: 0;"></span><span class="ant-select-selection-item" title="베팅된">베팅된</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span><span class="ant-select-clear" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_122_list" aria-autocomplete="list" aria-controls="rc_select_122_list" readonly="" unselectable="on" value="" id="rc_select_122" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">종목선택</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
						</div>
						<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
							<div class="ant-select-selector">
								<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_123_list" aria-autocomplete="list" aria-controls="rc_select_123_list" readonly="" unselectable="on" value="" id="rc_select_123" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">배당상태</span>
							</div>
							<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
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
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783409">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783409" style="text-align: center;">
											8783409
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
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="워싱턴 위저즈" style="text-align: center;">
											워싱턴 위저즈
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="클리블랜드 카발리어스" style="text-align: center;">
											클리블랜드 카발리어스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<span class="abs_divide_date">08:00</span>
												<div class="color_dark_red">
													2024-02-26 08:00
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<span style="text-decoration: underline; cursor: pointer;">15,000 / 2</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="105-114" style="text-align: center;">
											105-114
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 10:25:56 " style="text-align: center;">
											2024-02-26 10:25:56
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
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9097462">
										<td class="ant-table-cell ant-table-selection-column ant-table-cell-row-hover">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="9097462" style="text-align: center;">
											9097462
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="종료" style="text-align: center;">
											<span class="color_red">종료</span>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell is_top ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="테니스" style="text-align: center;">
											테니스
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/noimg.gif" alt="" class="img_league_logo">샌디에고 - 예선전
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="Marina Melnikova" style="text-align: center;">
											Marina Melnikova
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="Rebecca Sramkova" style="text-align: center;">
											Rebecca Sramkova
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div class="play_date_wrap">
												<span class="abs_divide_date">05:00</span>
												<div class="color_dark_red">
													2024-02-26 05:30
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span style="text-decoration: underline; cursor: pointer;">20,000 / 4</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis ant-table-cell-row-hover" title="2-1" style="text-align: center;">
											2-1
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="2024-02-26 07:58:39 " style="text-align: center;">
											2024-02-26 07:58:39
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="적특" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green bnt_more"><span>적특</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue bnt_more" style="cursor: pointer;"><span>+51 (마켓등록)</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8783175">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8783175" style="text-align: center;">
											8783175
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
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="피츠버그 펭귄즈" style="text-align: center;">
											피츠버그 펭귄즈
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="필라델피아 플라이어스" style="text-align: center;">
											필라델피아 플라이어스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 05:30
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<span style="text-decoration: underline; cursor: pointer;">10,000 / 2</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="7-6" style="text-align: center;">
											7-6
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 08:26:57 " style="text-align: center;">
											2024-02-26 08:26:57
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
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8851304">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8851304" style="text-align: center;">
											8851304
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
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="야구" style="text-align: center;">
											야구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">메이저리그 - 프리시즌
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="시애틀" style="text-align: center;">
											시애틀
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="클리블랜드 가디언스" style="text-align: center;">
											클리블랜드 가디언스
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 05:10
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<span style="text-decoration: underline; cursor: pointer;">65,000 / 2</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="4-8" style="text-align: center;">
											4-8
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 07:52:16 " style="text-align: center;">
											2024-02-26 07:52:16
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
									<tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="8851299">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="8851299" style="text-align: center;">
											8851299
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
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="야구" style="text-align: center;">
											야구
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="league_wrap">
												<img src="./img/448.png" alt="" class="img_league_logo">메이저리그 - 프리시즌
											</div>
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="시카고 컵스" style="text-align: center;">
											시카고 컵스
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="샌디에이고" style="text-align: center;">
											샌디에이고
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" style="text-align: center;">
											<div class="play_date_wrap">
												<div class="color_dark_red">
													2024-02-26 05:05
												</div>
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<span style="text-decoration: underline; cursor: pointer;">60,000 / 2</span>
										</td>
										<td class="ant-table-cell score ant-table-cell-ellipsis" title="0-7" style="text-align: center;">
											0-7
										</td>
										<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
											<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label>
										</td>
										<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="2024-02-26 07:50:24 " style="text-align: center;">
											2024-02-26 07:50:24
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
</body>
</html>