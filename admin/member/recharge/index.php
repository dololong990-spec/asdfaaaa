<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_member_recharge">
		<div class="title-area">
			<div class="title">
				회원별 충/환전 통계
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
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_579_list" aria-autocomplete="list" aria-controls="rc_select_579_list" value="" id="rc_select_579"></span><span class="ant-select-selection-placeholder">총판/가맹점 검색 및 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							수익
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;profit_amount&quot;}" checked=""><span class="ant-radio-inner"></span></span><span>적은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;profit_amount&quot;}"><span class="ant-radio-inner"></span></span><span>많은순</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							충전금
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;charge_amount&quot;}"><span class="ant-radio-inner"></span></span><span>적은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;charge_amount&quot;}"><span class="ant-radio-inner"></span></span><span>많은순</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							충전횟수
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;charge_count&quot;}"><span class="ant-radio-inner"></span></span><span>적은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;charge_count&quot;}"><span class="ant-radio-inner"></span></span><span>많은순</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							환전금
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;exchange_amount&quot;}"><span class="ant-radio-inner"></span></span><span>적은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;exchange_amount&quot;}"><span class="ant-radio-inner"></span></span><span>많은순</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							환전횟수
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;exchange_count&quot;}"><span class="ant-radio-inner"></span></span><span>적은순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;exchange_count&quot;}"><span class="ant-radio-inner"></span></span><span>많은순</span></label>
						</div>
					</div>
				</div>
			</div>
			<div class="summary_head">
				<div class="summary_item ready">
					[충전 : 0건 (0원)]
				</div>
				<div class="summary_item ready">
					[환전 : 0건 (0원)]
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 110px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="상위" scope="col" style="text-align: center;">
											상위
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell user_category ant-table-cell-ellipsis" title="회원분류" scope="col" style="text-align: center;">
											회원분류
										</th>
										<th class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="충전" scope="col" style="text-align: center;">
											충전
										</th>
										<th class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="환전" scope="col" style="text-align: center;">
											환전
										</th>
										<th class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="수익" scope="col" style="text-align: center;">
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="101">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="imblack" class="modal_member_trigger" style="cursor: pointer;">imblack</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="블랙위도우" class="modal_member_trigger" style="cursor: pointer;">블랙위도우</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="103">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1" class="modal_member_trigger" style="cursor: pointer;">xpfl1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1" class="modal_member_trigger" style="cursor: pointer;">테리1</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="106">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
											xpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl2" class="modal_member_trigger" style="cursor: pointer;">xpfl2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리2" class="modal_member_trigger" style="cursor: pointer;">테리2</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="테스트회원" style="text-align: center;">
											<span class="">테스트회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="162">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl2" style="text-align: center;">
											xpfl2
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl3" class="modal_member_trigger" style="cursor: pointer;">xpfl3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl3" class="modal_member_trigger" style="cursor: pointer;">xpfl3</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="163">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl3" style="text-align: center;">
											xpfl3
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl4" class="modal_member_trigger" style="cursor: pointer;">xpfl4</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl4" class="modal_member_trigger" style="cursor: pointer;">xpfl4</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="164">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl4" style="text-align: center;">
											xpfl4
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl5" class="modal_member_trigger" style="cursor: pointer;">xpfl5</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl5" class="modal_member_trigger" style="cursor: pointer;">xpfl5</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="166">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
											xpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl6" class="modal_member_trigger" style="cursor: pointer;">xpfl6</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리6" class="modal_member_trigger" style="cursor: pointer;">테리6</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="167">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
											xpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="Xpfl7" class="modal_member_trigger" style="cursor: pointer;">Xpfl7</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리칠" class="modal_member_trigger" style="cursor: pointer;">테리칠</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="173">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
											xpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl0000" class="modal_member_trigger" style="cursor: pointer;">xpfl0000</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="동서남북금3하3금" class="modal_member_trigger" style="cursor: pointer;">동서남북금3하3금</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="237">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
											xpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1234" class="modal_member_trigger" style="cursor: pointer;">xpfl1234</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1234" class="modal_member_trigger" style="cursor: pointer;">테리1234</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="104">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k2" class="modal_member_trigger" style="cursor: pointer;">k2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k2" class="modal_member_trigger" style="cursor: pointer;">k2</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="168">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="k2" style="text-align: center;">
											k2
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k3" class="modal_member_trigger" style="cursor: pointer;">k3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k3" class="modal_member_trigger" style="cursor: pointer;">k3</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="105">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="color: rgb(40, 30, 11); background: rgb(255, 165, 0); text-align: center;">
											<span title="wontest" class="modal_member_trigger" style="cursor: pointer;">wontest</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="color: rgb(40, 30, 11); background: rgb(255, 165, 0); text-align: center;">
											<span title="원테스트" class="modal_member_trigger" style="cursor: pointer;">원테스트</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="219">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest" style="text-align: center;">
											wontest
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test1111" class="modal_member_trigger" style="cursor: pointer;">test1111</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testddd" class="modal_member_trigger" style="cursor: pointer;">testddd</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="107">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="stest1" class="modal_member_trigger" style="cursor: pointer;">stest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="stest1" class="modal_member_trigger" style="cursor: pointer;">stest1</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="109">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testH" class="modal_member_trigger" style="cursor: pointer;">testH</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testH" class="modal_member_trigger" style="cursor: pointer;">testH</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="111">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test11" class="modal_member_trigger" style="cursor: pointer;">test11</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test11" class="modal_member_trigger" style="cursor: pointer;">test11</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="112">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="test11" style="text-align: center;">
											test11
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test22" class="modal_member_trigger" style="cursor: pointer;">test22</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test22" class="modal_member_trigger" style="cursor: pointer;">test22</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="113">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="atest1" class="modal_member_trigger" style="cursor: pointer;">atest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="atest1" class="modal_member_trigger" style="cursor: pointer;">atest1</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="117">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="atest1" style="text-align: center;">
											atest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="atest11" class="modal_member_trigger" style="cursor: pointer;">atest11</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="atest11" class="modal_member_trigger" style="cursor: pointer;">atest11</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="114">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="btest1" class="modal_member_trigger" style="cursor: pointer;">btest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="btest1" class="modal_member_trigger" style="cursor: pointer;">btest1</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="118">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="btest1" style="text-align: center;">
											btest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="btest11" class="modal_member_trigger" style="cursor: pointer;">btest11</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="btest11" class="modal_member_trigger" style="cursor: pointer;">btest11</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="115">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="color: rgb(107, 64, 64); background: rgb(255, 252, 0); text-align: center;">
											<span title="ctest1" class="modal_member_trigger" style="cursor: pointer;">ctest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="color: rgb(107, 64, 64); background: rgb(255, 252, 0); text-align: center;">
											<span title="ctest1" class="modal_member_trigger" style="cursor: pointer;">ctest1</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="119">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="ctest1" style="text-align: center;">
											ctest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ctest11" class="modal_member_trigger" style="cursor: pointer;">ctest11</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ctest11" class="modal_member_trigger" style="cursor: pointer;">ctest11</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="116">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="dtest1" class="modal_member_trigger" style="cursor: pointer;">dtest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="dtest1" class="modal_member_trigger" style="cursor: pointer;">dtest1</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="120">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="dtest1" style="text-align: center;">
											dtest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="dtest11" class="modal_member_trigger" style="cursor: pointer;">dtest11</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="dtest11" class="modal_member_trigger" style="cursor: pointer;">dtest11</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="161">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="dtest11" style="text-align: center;">
											dtest11
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ttlttl" class="modal_member_trigger" style="cursor: pointer;">ttlttl</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ttlttl" class="modal_member_trigger" style="cursor: pointer;">ttlttl</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="145">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k6" class="modal_member_trigger" style="cursor: pointer;">k6</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k6" class="modal_member_trigger" style="cursor: pointer;">k6</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="146">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k7" class="modal_member_trigger" style="cursor: pointer;">k7</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k7" class="modal_member_trigger" style="cursor: pointer;">k7</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="100">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k1" class="modal_member_trigger" style="cursor: pointer;">k1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k1닉네임" class="modal_member_trigger" style="cursor: pointer;">k1닉네임</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기회원" style="text-align: center;">
											<span class="color_gray">대기회원</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red">0</span> / <span class="color_blue">0</span>회
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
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
							<li title="5" class="ant-pagination-item ant-pagination-item-5" tabindex="0"><a rel="nofollow">5</a></li>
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