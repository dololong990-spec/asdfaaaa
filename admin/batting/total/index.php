<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_batting_total">
		<div class="title-area">
			<div class="title">
				전체 베팅내역
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="easy_filter_group">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>3달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>2달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>1달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>어제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>오늘</span></button>
					</div>
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input readonly="" placeholder="시작일" size="21" autocomplete="off" value="2024-02-28 00:00:00">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input readonly="" placeholder="종료일" size="21" autocomplete="off" value="2024-02-28 23:59:59">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 184px; position: absolute;">
						</div>
						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_148_list" aria-autocomplete="list" aria-controls="rc_select_148_list" readonly="" unselectable="on" value="" id="rc_select_148" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">레벨</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_149_list" aria-autocomplete="list" aria-controls="rc_select_149_list" value="" id="rc_select_149"></span><span class="ant-select-selection-placeholder">총판/가맹점 검색 및 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;"><input placeholder="검색어를 입력해주세요.(아이디,닉네임)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 300px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							베팅상태
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="null" checked=""><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="-1"><span class="ant-radio-inner"></span></span><span>오류</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="0"><span class="ant-radio-inner"></span></span><span>대기</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>당첨</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>낙첨</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="3"><span class="ant-radio-inner"></span></span><span>적특</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="4"><span class="ant-radio-inner"></span></span><span>관리자 취소</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="5"><span class="ant-radio-inner"></span></span><span>유저 취소</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							회원구분
						</div>
						<div class="ant-checkbox-group filter_area_checkbox_group css-1x5bhkn">
							<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="1"><span class="ant-checkbox-inner"></span></span><span>대기회원</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="2"><span class="ant-checkbox-inner"></span></span><span>무료회원</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="3"><span class="ant-checkbox-inner"></span></span><span>유료회원</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="4"><span class="ant-checkbox-inner"></span></span><span>VIP회원</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="5"><span class="ant-checkbox-inner"></span></span><span>테스트회원</span></label>
						</div>
					</div>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn" style="margin-bottom: 20px;">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="총베팅" scope="col" style="text-align: center;">
											총베팅
										</th>
										<th class="ant-table-cell win_amount ant-table-cell-ellipsis" title="총결과" scope="col" style="text-align: center;">
											총결과
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="총베팅수익" scope="col" style="text-align: center;">
											총베팅수익
										</th>
										<th class="ant-table-cell bet_count ant-table-cell-ellipsis" title="베팅건" scope="col" style="text-align: center;">
											베팅건
										</th>
										<th class="ant-table-cell win_count ant-table-cell-ellipsis" title="적중건" scope="col" style="text-align: center;">
											적중건
										</th>
										<th class="ant-table-cell lose_count ant-table-cell-ellipsis" title="낙첨건" scope="col" style="text-align: center;">
											낙첨건
										</th>
										<th class="ant-table-cell tie_count ant-table-cell-ellipsis" title="적특건" scope="col" style="text-align: center;">
											적특건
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7">
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="35,000" style="text-align: center;">
											<span class="color_blue">35,000</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="35,000" style="text-align: center;">
											<span class="color_blue">35,000</span>
										</td>
										<td class="ant-table-cell bet_count ant-table-cell-ellipsis" title="7" style="text-align: center;">
											<span class="color_blue">7</span>
										</td>
										<td class="ant-table-cell win_count ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell lose_count ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell tie_count ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
										</td>
									</tr>
									</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row_all_expand_wrap">
				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_expand"><span class="all_text">전체 펼치기</span><span role="img" aria-label="arrow-down" class="anticon anticon-arrow-down"><svg viewbox="64 64 896 896" focusable="false" data-icon="arrow-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M862 465.3h-81c-4.6 0-9 2-12.1 5.5L550 723.1V160c0-4.4-3.6-8-8-8h-60c-4.4 0-8 3.6-8 8v563.1L255.1 470.8c-3-3.5-7.4-5.5-12.1-5.5h-81c-6.8 0-10.5 8.1-6 13.2L487.9 861a31.96 31.96 0 0048.3 0L868 478.5c4.5-5.2.8-13.2-6-13.2z"></path></svg></span></button>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: 1720px; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 50px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 140px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 100px;"><col style="width: 100px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="최상위" scope="col" style="text-align: center;">
											최상위
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="상위" scope="col" style="text-align: center;">
											상위
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디(닉네임)" scope="col" style="text-align: center;">
											아이디(닉네임)
										</th>
										<th class="ant-table-cell user_category ant-table-cell-ellipsis" title="회원구분" scope="col" style="text-align: center;">
											회원구분
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="베팅일시" scope="col" style="text-align: center;">
											베팅일시
										</th>
										<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="게임구분" scope="col" style="text-align: center;">
											게임구분
										</th>
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="베팅액" scope="col" style="text-align: center;">
											베팅액
										</th>
										<th class="ant-table-cell win_amount ant-table-cell-ellipsis" title="당첨금" scope="col" style="text-align: center;">
											당첨금
										</th>
										<th class="ant-table-cell bet_result ant-table-cell-ellipsis" title="베팅상태" scope="col" style="text-align: center;">
											베팅상태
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2275">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2275" style="text-align: center;">
											2275
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:35 " style="text-align: center;">
											2024-02-28 00:03:35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											<div class="game_name_flex">
												<div class="name">
													스포츠INPLAY
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											5,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell" style="">
										<td class="ant-table-cell" colspan="10">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2275,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;승무패&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2347,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:13,&quot;name&quot;:&quot;무승부&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="승무패" style="text-align: center;">
																				승무패
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./ADMINISTRATOR_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="무승부" style="text-align: center;">
																				무승부
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="13" style="text-align: center;">
																				13
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2274">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2274" style="text-align: center;">
											2274
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:32 " style="text-align: center;">
											2024-02-28 00:03:32
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											<div class="game_name_flex">
												<div class="name">
													스포츠INPLAY
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											5,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell" style="">
										<td class="ant-table-cell" colspan="10">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2274,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;승무패&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2346,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.87,&quot;name&quot;:&quot;Konyaspor&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="승무패" style="text-align: center;">
																				승무패
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./ADMINISTRATOR_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="Konyaspor" style="text-align: center;">
																				Konyaspor
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.87" style="text-align: center;">
																				1.87
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2273">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2273" style="text-align: center;">
											2273
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:30 " style="text-align: center;">
											2024-02-28 00:03:30
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											<div class="game_name_flex">
												<div class="name">
													스포츠INPLAY
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											5,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell" style="">
										<td class="ant-table-cell" colspan="10">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2273,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;승패&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2345,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.92,&quot;name&quot;:&quot;OGM 오르만스포르&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="승패" style="text-align: center;">
																				승패
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./ADMINISTRATOR_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="OGM 오르만스포르" style="text-align: center;">
																				OGM 오르만스포르
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.92" style="text-align: center;">
																				1.92
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2272">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2272" style="text-align: center;">
											2272
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:27 " style="text-align: center;">
											2024-02-28 00:03:27
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											<div class="game_name_flex">
												<div class="name">
													스포츠INPLAY
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											5,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell" style="">
										<td class="ant-table-cell" colspan="10">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2272,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;승패&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2344,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.82,&quot;name&quot;:&quot;Konyaspor&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="승패" style="text-align: center;">
																				승패
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./ADMINISTRATOR_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="Konyaspor" style="text-align: center;">
																				Konyaspor
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.82" style="text-align: center;">
																				1.82
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2271">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2271" style="text-align: center;">
											2271
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:20 " style="text-align: center;">
											2024-02-28 00:03:20
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											<div class="game_name_flex">
												<div class="name">
													스포츠INPLAY
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											5,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell" style="">
										<td class="ant-table-cell" colspan="10">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9444850,&quot;bet_history_no&quot;:2271,&quot;home_name&quot;:&quot;알 나다&quot;,&quot;away_name&quot;:&quot;알 나스르&quot;,&quot;category&quot;:&quot;2팀 오버언더 - 후반&quot;,&quot;sports_category_no&quot;:1,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T13:30:00+00:00&quot;,&quot;folder_history_no&quot;:2343,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:1.5,&quot;odds&quot;:4.19,&quot;name&quot;:&quot;오버&quot;,&quot;league&quot;:&quot;술탄컵&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9444850" style="text-align: center;">
																				9444850
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 22:30:00 " style="text-align: center;">
																				2024-02-27 22:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="2팀 오버언더 - 후반" style="text-align: center;">
																				2팀 오버언더 - 후반
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./ADMINISTRATOR_files/menu1.png" class="img_sports"><span class="ellipsis">술탄컵</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>알 나다</span>VS<span>알 나스르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="오버" style="text-align: center;">
																				오버
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="1.5" style="text-align: center;">
																				1.5
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="4.19" style="text-align: center;">
																				4.19
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2270">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2270" style="text-align: center;">
											2270
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:18 " style="text-align: center;">
											2024-02-28 00:03:18
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											<div class="game_name_flex">
												<div class="name">
													스포츠INPLAY
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											5,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell" style="">
										<td class="ant-table-cell" colspan="10">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9444850,&quot;bet_history_no&quot;:2270,&quot;home_name&quot;:&quot;알 나다&quot;,&quot;away_name&quot;:&quot;알 나스르&quot;,&quot;category&quot;:&quot;짝홀 - 후반&quot;,&quot;sports_category_no&quot;:1,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T13:30:00+00:00&quot;,&quot;folder_history_no&quot;:2342,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:2.51,&quot;name&quot;:&quot;짝&quot;,&quot;league&quot;:&quot;술탄컵&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9444850" style="text-align: center;">
																				9444850
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 22:30:00 " style="text-align: center;">
																				2024-02-27 22:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="짝홀 - 후반" style="text-align: center;">
																				짝홀 - 후반
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./ADMINISTRATOR_files/menu1.png" class="img_sports"><span class="ellipsis">술탄컵</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>알 나다</span>VS<span>알 나스르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="짝" style="text-align: center;">
																				짝
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="2.51" style="text-align: center;">
																				2.51
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2269">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2269" style="text-align: center;">
											2269
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:12 " style="text-align: center;">
											2024-02-28 00:03:12
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											<div class="game_name_flex">
												<div class="name">
													스포츠INPLAY
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											5,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell" style="">
										<td class="ant-table-cell" colspan="10">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9444850,&quot;bet_history_no&quot;:2269,&quot;home_name&quot;:&quot;알 나다&quot;,&quot;away_name&quot;:&quot;알 나스르&quot;,&quot;category&quot;:&quot;짝홀&quot;,&quot;sports_category_no&quot;:1,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T13:30:00+00:00&quot;,&quot;folder_history_no&quot;:2341,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.5,&quot;name&quot;:&quot;짝&quot;,&quot;league&quot;:&quot;술탄컵&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9444850" style="text-align: center;">
																				9444850
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 22:30:00 " style="text-align: center;">
																				2024-02-27 22:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="짝홀" style="text-align: center;">
																				짝홀
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./ADMINISTRATOR_files/menu1.png" class="img_sports"><span class="ellipsis">술탄컵</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>알 나다</span>VS<span>알 나스르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="짝" style="text-align: center;">
																				짝
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.5" style="text-align: center;">
																				1.5
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td>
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