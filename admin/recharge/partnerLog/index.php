<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_recharge_partnerLog">
		<div class="title-area">
			<div class="title">
				총판 정산금 내역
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
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_432_list" aria-autocomplete="list" aria-controls="rc_select_432_list" readonly="" unselectable="on" value="" id="rc_select_432" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">전체</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_433_list" aria-autocomplete="list" aria-controls="rc_select_433_list" value="" id="rc_select_433"></span><span class="ant-select-selection-placeholder">총판/가맹점 검색 및 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;"><input placeholder="검색어를 입력해주세요.(아이디,닉네임,예금주,회원번호)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 300px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
			</div>
			<div class="summary_head">
				<div class="summary_item">
					[전체 : 14]
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 80px;"><col style="width: 100px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell money_type ant-table-cell-ellipsis" title="구분" scope="col" style="text-align: center;">
											구분
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="지급 아이디" scope="col" style="text-align: center;">
											지급 아이디
										</th>
										<th class="ant-table-cell amount ant-table-cell-ellipsis" title="정산액" scope="col" style="text-align: center;">
											정산액
										</th>
										<th class="ant-table-cell after_amount ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
											결과
										</th>
										<th class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="지급률" scope="col" style="text-align: center;">
											지급률
										</th>
										<th class="ant-table-cell comment ant-table-cell-ellipsis" title="메모" scope="col" style="text-align: center;">
											메모
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="정산일시" scope="col" style="text-align: center;">
											정산일시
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3701">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3701" style="text-align: center;">
											3701
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,865" style="text-align: center;">
											7,865
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 09:31:03 " style="text-align: center;">
											2024-02-26 09:31:03
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3699">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3699" style="text-align: center;">
											3699
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="110" style="text-align: center;">
											<span class="color_green">110</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,810" style="text-align: center;">
											7,810
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 09:30:14 " style="text-align: center;">
											2024-02-26 09:30:14
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3692">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3692" style="text-align: center;">
											3692
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,700" style="text-align: center;">
											7,700
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:58 " style="text-align: center;">
											2024-02-26 07:44:58
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3690">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3690" style="text-align: center;">
											3690
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,645" style="text-align: center;">
											7,645
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:51 " style="text-align: center;">
											2024-02-26 07:44:51
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3688">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3688" style="text-align: center;">
											3688
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,590" style="text-align: center;">
											7,590
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:40 " style="text-align: center;">
											2024-02-26 07:44:40
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3686">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3686" style="text-align: center;">
											3686
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,535" style="text-align: center;">
											7,535
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:37 " style="text-align: center;">
											2024-02-26 07:44:37
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3684">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3684" style="text-align: center;">
											3684
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,480" style="text-align: center;">
											7,480
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:06 " style="text-align: center;">
											2024-02-26 07:44:06
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3682">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3682" style="text-align: center;">
											3682
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,425" style="text-align: center;">
											7,425
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:03 " style="text-align: center;">
											2024-02-26 07:44:03
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3680">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3680" style="text-align: center;">
											3680
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,370" style="text-align: center;">
											7,370
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:42:46 " style="text-align: center;">
											2024-02-26 07:42:46
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3678">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="3678" style="text-align: center;">
											3678
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis ant-table-cell-row-hover" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="55" style="text-align: center;">
											<span class="color_green">55</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="7,315" style="text-align: center;">
											7,315
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis ant-table-cell-row-hover" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="2024-02-26 07:42:39 " style="text-align: center;">
											2024-02-26 07:42:39
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3676">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3676" style="text-align: center;">
											3676
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="550" style="text-align: center;">
											<span class="color_green">550</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="7,260" style="text-align: center;">
											7,260
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:41:45 " style="text-align: center;">
											2024-02-26 07:41:45
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3674">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3674" style="text-align: center;">
											3674
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="605" style="text-align: center;">
											<span class="color_green">605</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="6,710" style="text-align: center;">
											6,710
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:41:40 " style="text-align: center;">
											2024-02-26 07:41:40
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3672">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3672" style="text-align: center;">
											3672
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="110" style="text-align: center;">
											<span class="color_green">110</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="6,105" style="text-align: center;">
											6,105
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:41:32 " style="text-align: center;">
											2024-02-26 07:41:32
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3670">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3670" style="text-align: center;">
											3670
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="베팅 롤링 정산금" style="text-align: center;">
											베팅 롤링 정산금
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="110" style="text-align: center;">
											<span class="color_green">110</span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="5,995" style="text-align: center;">
											5,995
										</td>
										<td class="ant-table-cell average_cost_rate ant-table-cell-ellipsis" title="1.1%" style="text-align: center;">
											1.1%
										</td>
										<td class="ant-table-cell comment ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:41:12 " style="text-align: center;">
											2024-02-26 07:41:12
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