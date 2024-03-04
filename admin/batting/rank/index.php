<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_batting_rank">
		<div class="title-area">
			<div class="title">
				베팅순위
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
							<input readonly="" placeholder="시작일" size="12" autocomplete="off" value="2024-02-25">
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
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_217_list" aria-autocomplete="list" aria-controls="rc_select_217_list" value="" id="rc_select_217"></span><span class="ant-select-selection-placeholder">총판/가맹점 검색 및 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							정렬
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;bet_amount&quot;}" checked=""><span class="ant-radio-inner"></span></span><span>베팅금 높은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;win_amount&quot;}"><span class="ant-radio-inner"></span></span><span>당첨금 높은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;bet_profit_amount&quot;}"><span class="ant-radio-inner"></span></span><span>수익금 높은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;bet_profit_amount&quot;}"><span class="ant-radio-inner"></span></span><span>수익금 낮은순</span></label>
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
									<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell rank ant-table-cell-ellipsis" title="순위" scope="col" style="text-align: center;">
											순위
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="베팅금" scope="col" style="text-align: center;">
											베팅금
										</th>
										<th class="ant-table-cell sport_bet_amount ant-table-cell-ellipsis" title="스포츠 베팅금" scope="col" style="text-align: center;">
											스포츠 베팅금
										</th>
										<th class="ant-table-cell casino_slot_bet_amount ant-table-cell-ellipsis" title="카지노/슬롯 베팅금" scope="col" style="text-align: center;">
											카지노/슬롯 베팅금
										</th>
										<th class="ant-table-cell win_amount ant-table-cell-ellipsis" title="당첨금" scope="col" style="text-align: center;">
											당첨금
										</th>
										<th class="ant-table-cell sport_win_amount ant-table-cell-ellipsis" title="스포츠 당첨금" scope="col" style="text-align: center;">
											스포츠 당첨금
										</th>
										<th class="ant-table-cell casino_slot_win_amount ant-table-cell-ellipsis" title="카지노/슬롯 당첨금" scope="col" style="text-align: center;">
											카지노/슬롯 당첨금
										</th>
										<th class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="수익" scope="col" style="text-align: center;">
											수익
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1">
										<td class="ant-table-cell rank ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="1,330,000" style="text-align: center;">
											1,330,000
										</td>
										<td class="ant-table-cell sport_bet_amount ant-table-cell-ellipsis" title="1,330,000" style="text-align: center;">
											1,330,000
										</td>
										<td class="ant-table-cell casino_slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="1,265,200" style="text-align: center;">
											1,265,200
										</td>
										<td class="ant-table-cell sport_win_amount ant-table-cell-ellipsis" title="1,265,200" style="text-align: center;">
											1,265,200
										</td>
										<td class="ant-table-cell casino_slot_win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="64,800" style="text-align: center;">
											<span class="color_blue">64,800</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2">
										<td class="ant-table-cell rank ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="615,000" style="text-align: center;">
											615,000
										</td>
										<td class="ant-table-cell sport_bet_amount ant-table-cell-ellipsis" title="615,000" style="text-align: center;">
											615,000
										</td>
										<td class="ant-table-cell casino_slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="536,945" style="text-align: center;">
											536,945
										</td>
										<td class="ant-table-cell sport_win_amount ant-table-cell-ellipsis" title="536,945" style="text-align: center;">
											536,945
										</td>
										<td class="ant-table-cell casino_slot_win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="78,055" style="text-align: center;">
											<span class="color_blue">78,055</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3">
										<td class="ant-table-cell rank ant-table-cell-ellipsis" title="3" style="text-align: center;">
											3
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk3" class="modal_member_trigger" style="cursor: pointer;">zkfk3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk333" class="modal_member_trigger" style="cursor: pointer;">zkfk333</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="115,000" style="text-align: center;">
											115,000
										</td>
										<td class="ant-table-cell sport_bet_amount ant-table-cell-ellipsis" title="115,000" style="text-align: center;">
											115,000
										</td>
										<td class="ant-table-cell casino_slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="520,000" style="text-align: center;">
											520,000
										</td>
										<td class="ant-table-cell sport_win_amount ant-table-cell-ellipsis" title="520,000" style="text-align: center;">
											520,000
										</td>
										<td class="ant-table-cell casino_slot_win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="-405,000" style="text-align: center;">
											<span class="color_red">-405,000</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="4">
										<td class="ant-table-cell rank ant-table-cell-ellipsis" title="4" style="text-align: center;">
											4
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk2" class="modal_member_trigger" style="cursor: pointer;">zkfk2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk2" class="modal_member_trigger" style="cursor: pointer;">zkfk2</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											50,000
										</td>
										<td class="ant-table-cell sport_bet_amount ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											50,000
										</td>
										<td class="ant-table-cell casino_slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="100,499" style="text-align: center;">
											100,499
										</td>
										<td class="ant-table-cell sport_win_amount ant-table-cell-ellipsis" title="100,499" style="text-align: center;">
											100,499
										</td>
										<td class="ant-table-cell casino_slot_win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="-50,499" style="text-align: center;">
											<span class="color_red">-50,499</span>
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