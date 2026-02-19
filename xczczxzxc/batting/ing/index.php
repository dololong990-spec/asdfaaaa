<?php
include_once('../../../admin/admin_head.php'); 
?> 
<div class="admin_contents">
	<div class="content__wrapper content_batting_ing">
		<div class="title-area">
			<div class="title">
				진행중인 베팅경기
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="easy_filter_group">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_date"><span>1달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>3일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>2일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>어제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>오늘</span></button>
					</div>
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input readonly="" placeholder="시작일" size="12" autocomplete="off" value="2024-02-26">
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
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow" style="width: 140px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_216_list" aria-autocomplete="list" aria-controls="rc_select_216_list" readonly="" unselectable="on" value="" id="rc_select_216" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">상태 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="검색어를 입력해주세요.(리그,홈,원정)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 300px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							정렬 방식
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="null" checked=""><span class="ant-radio-inner"></span></span><span>시간 순(최근)</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;all_bet_amount&quot;}"><span class="ant-radio-inner"></span></span><span>베팅액 많은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;all_bet_count&quot;}"><span class="ant-radio-inner"></span></span><span>베팅건수 많은순</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							베팅금액(이상)
						</div>
						<div class="bat_group">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm bat_item"><span>전체</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm bat_item"><span>100,000원</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm bat_item"><span>500,000원</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm bat_item"><span>1,000,000원</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm bat_item"><span>2,000,000원</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm bat_item"><span>3,000,000원</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm bat_item"><span>5,000,000원</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm bat_item"><span>10,000,000원</span></button>
						</div>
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
									<colgroup><col style="width: 80px;"><col style="width: 120px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 60px;"><col style="width: 120px;"><col style="width: 80px;"><col style="width: 120px;"><col style="width: 80px;"><col style="width: 120px;"><col style="width: 200px;"><col style="width: 120px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="No" scope="col" rowspan="2" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기시간" scope="col" rowspan="2" style="text-align: center;">
											경기시간
										</th>
										<th class="ant-table-cell to ant-table-cell-ellipsis" title="구분" scope="col" rowspan="2" style="text-align: center;">
											구분
										</th>
										<th class="ant-table-cell market_name ant-table-cell-ellipsis" title="게임종류" scope="col" rowspan="2" style="text-align: center;">
											게임종류
										</th>
										<th class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="리그" scope="col" rowspan="2" style="text-align: center;">
											리그
										</th>
										<th class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="승(홈팀)" scope="col" rowspan="2" style="text-align: center;">
											승(홈팀)
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="베팅액/금액" scope="colgroup" colspan="6" style="text-align: center;">
											베팅액/금액
										</th>
										<th class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="패(원정팀)" scope="col" rowspan="2" style="text-align: center;">
											패(원정팀)
										</th>
										<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="상태" scope="col" rowspan="2" style="text-align: center;">
											상태
										</th>
									</tr>
									<tr>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="승" scope="col" style="text-align: center;">
											승
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="베팅액/건수" scope="col" style="text-align: center;">
											베팅액/건수
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="무or기준점" scope="col" style="text-align: center;">
											무or기준점
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="베팅액/건수" scope="col" style="text-align: center;">
											베팅액/건수
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="패" scope="col" style="text-align: center;">
											패
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="베팅액/건수" scope="col" style="text-align: center;">
											베팅액/건수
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866203">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866203" style="text-align: center;">
											492866203
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="승무패" style="text-align: center;">
											승무패
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.57" style="text-align: center;">
											1.57
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3.76" style="text-align: center;">
											3.76
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="6.01" style="text-align: center;">
											6.01
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866215">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866215" style="text-align: center;">
											492866215
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="11" style="text-align: center;">
											11
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-4.5" style="text-align: center;">
											-4.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.01" style="text-align: center;">
											1.01
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866216">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="492866216" style="text-align: center;">
											492866216
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis ant-table-cell-row-hover" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="9.8" style="text-align: center;">
											9.8
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="-4" style="text-align: center;">
											-4
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="1.01" style="text-align: center;">
											1.01
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866217">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866217" style="text-align: center;">
											492866217
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="9.68" style="text-align: center;">
											9.68
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-3.5" style="text-align: center;">
											-3.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.05" style="text-align: center;">
											1.05
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866218">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866218" style="text-align: center;">
											492866218
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="8.58" style="text-align: center;">
											8.58
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-3" style="text-align: center;">
											-3
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.07" style="text-align: center;">
											1.07
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866219">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866219" style="text-align: center;">
											492866219
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4.27" style="text-align: center;">
											4.27
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-2.5" style="text-align: center;">
											-2.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.22" style="text-align: center;">
											1.22
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866220">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866220" style="text-align: center;">
											492866220
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3.5" style="text-align: center;">
											3.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-2" style="text-align: center;">
											-2
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.3" style="text-align: center;">
											1.3
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866221">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866221" style="text-align: center;">
											492866221
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2.27" style="text-align: center;">
											2.27
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-1.5" style="text-align: center;">
											-1.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.59" style="text-align: center;">
											1.59
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866222">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866222" style="text-align: center;">
											492866222
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.83" style="text-align: center;">
											1.83
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-1" style="text-align: center;">
											-1
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.98" style="text-align: center;">
											1.98
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866223">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866223" style="text-align: center;">
											492866223
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.19" style="text-align: center;">
											1.19
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4.31" style="text-align: center;">
											4.31
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866204">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866204" style="text-align: center;">
											492866204
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.02" style="text-align: center;">
											1.02
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0.5" style="text-align: center;">
											0.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="12" style="text-align: center;">
											12
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866205">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866205" style="text-align: center;">
											492866205
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="10.5" style="text-align: center;">
											10.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866206">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866206" style="text-align: center;">
											492866206
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.19" style="text-align: center;">
											1.19
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.5" style="text-align: center;">
											1.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4.33" style="text-align: center;">
											4.33
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866207">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866207" style="text-align: center;">
											492866207
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.31" style="text-align: center;">
											1.31
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3.46" style="text-align: center;">
											3.46
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866208">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866208" style="text-align: center;">
											492866208
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.62" style="text-align: center;">
											1.62
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2.5" style="text-align: center;">
											2.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2.2" style="text-align: center;">
											2.2
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866209">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866209" style="text-align: center;">
											492866209
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2.08" style="text-align: center;">
											2.08
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3" style="text-align: center;">
											3
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.75" style="text-align: center;">
											1.75
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866210">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866210" style="text-align: center;">
											492866210
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2.48" style="text-align: center;">
											2.48
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3.5" style="text-align: center;">
											3.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.5" style="text-align: center;">
											1.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866211">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866211" style="text-align: center;">
											492866211
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3.87" style="text-align: center;">
											3.87
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4" style="text-align: center;">
											4
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.26" style="text-align: center;">
											1.26
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866212">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866212" style="text-align: center;">
											492866212
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4.23" style="text-align: center;">
											4.23
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4.5" style="text-align: center;">
											4.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.2" style="text-align: center;">
											1.2
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866213">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866213" style="text-align: center;">
											492866213
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="7.5" style="text-align: center;">
											7.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="5" style="text-align: center;">
											5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.04" style="text-align: center;">
											1.04
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866214">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866214" style="text-align: center;">
											492866214
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="6.84" style="text-align: center;">
											6.84
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="5.5" style="text-align: center;">
											5.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.08" style="text-align: center;">
											1.08
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866224">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866224" style="text-align: center;">
											492866224
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.11" style="text-align: center;">
											1.11
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0.5" style="text-align: center;">
											0.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="6.02" style="text-align: center;">
											6.02
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866225">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866225" style="text-align: center;">
											492866225
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.11" style="text-align: center;">
											1.11
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="5.5" style="text-align: center;">
											5.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866226">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866226" style="text-align: center;">
											492866226
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.54" style="text-align: center;">
											1.54
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.5" style="text-align: center;">
											1.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2.4" style="text-align: center;">
											2.4
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866227">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866227" style="text-align: center;">
											492866227
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.81" style="text-align: center;">
											1.81
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866228">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866228" style="text-align: center;">
											492866228
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2.65" style="text-align: center;">
											2.65
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="2.5" style="text-align: center;">
											2.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.46" style="text-align: center;">
											1.46
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866229">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866229" style="text-align: center;">
											492866229
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4.49" style="text-align: center;">
											4.49
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3" style="text-align: center;">
											3
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.21" style="text-align: center;">
											1.21
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866230">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866230" style="text-align: center;">
											492866230
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3.95" style="text-align: center;">
											3.95
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="3.5" style="text-align: center;">
											3.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.2" style="text-align: center;">
											1.2
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866231">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866231" style="text-align: center;">
											492866231
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="6.6" style="text-align: center;">
											6.6
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4" style="text-align: center;">
											4
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.08" style="text-align: center;">
											1.08
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="492866232">
										<td class="ant-table-cell game_market_base_no ant-table-cell-ellipsis" title="492866232" style="text-align: center;">
											492866232
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-26 00:00" style="text-align: center;">
											2024-02-26 00:00
										</td>
										<td class="ant-table-cell to ant-table-cell-ellipsis" title="풀타임" style="text-align: center;">
											풀타임
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="프리미어리그" style="text-align: center;">
											프리미어리그
										</td>
										<td class="ant-table-cell home_team_public_name ant-table-cell-ellipsis" title="카라바흐" style="text-align: center;">
											카라바흐
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="8.5" style="text-align: center;">
											8.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="4.5" style="text-align: center;">
											4.5
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1.05" style="text-align: center;">
											1.05
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0원 / 0건" style="text-align: center;">
											0원 / 0건
										</td>
										<td class="ant-table-cell away_team_public_name ant-table-cell-ellipsis" title="숨가이트" style="text-align: center;">
											숨가이트
										</td>
										<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="시작후" style="text-align: center;">
											<span class="color_red">시작후</span>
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
							<li title="3503" class="ant-pagination-item ant-pagination-item-3503" tabindex="0"><a rel="nofollow">3503</a></li>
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