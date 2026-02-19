<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_batting_member">
		<div class="title-area">
			<div class="title">
				회원별게임통계
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="easy_filter_group">
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>3달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>1달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>3일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>2일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>어제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>오늘</span></button>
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
				<input placeholder="검색어를 입력해주세요.(아이디,닉네임,예금주,회원번호)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 300px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 100px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"></colgroup>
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
										<th class="ant-table-cell money_balance ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											보유<br>
											게임머니
										</th>
										<th class="ant-table-cell point_balance ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											보유<br>
											포인트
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
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="베팅금" scope="col" style="text-align: center;">
											베팅금
										</th>
										<th class="ant-table-cell win_amount ant-table-cell-ellipsis" title="당첨금" scope="col" style="text-align: center;">
											당첨금
										</th>
										<th class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="베팅수익" scope="col" style="text-align: center;">
											베팅수익
										</th>
										<th class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="프리매치" scope="col" style="text-align: center;">
											프리매치
										</th>
										<th class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="인플레이" scope="col" style="text-align: center;">
											인플레이
										</th>
										<th class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="미니게임" scope="col" style="text-align: center;">
											미니게임
										</th>
										<th class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="카지노" scope="col" style="text-align: center;">
											카지노
										</th>
										<th class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="슬롯" scope="col" style="text-align: center;">
											슬롯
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="264">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test123" class="modal_member_trigger" style="cursor: pointer;">test123</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test123" class="modal_member_trigger" style="cursor: pointer;">test123</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="263">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="rytest1" style="text-align: center;">
											rytest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest2" class="modal_member_trigger" style="cursor: pointer;">rytest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest2" class="modal_member_trigger" style="cursor: pointer;">rytest2</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="262">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="260">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xxtest1" style="text-align: center;">
											xxtest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest2" class="modal_member_trigger" style="cursor: pointer;">xxtest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest2" class="modal_member_trigger" style="cursor: pointer;">xxtest2</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span>100,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="259">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest1" class="modal_member_trigger" style="cursor: pointer;">xxtest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest1" class="modal_member_trigger" style="cursor: pointer;">xxtest1</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span>100,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="257">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="497,349" style="text-align: center;">
											<span>497,349</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="10,050" style="text-align: center;">
											<span>10,050</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="256">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe1" class="modal_member_trigger" style="cursor: pointer;">qwe1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe123" class="modal_member_trigger" style="cursor: pointer;">qwe123</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span>1,000,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="30,000" style="text-align: center;">
											<span>30,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="253">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest4" class="modal_member_trigger" style="cursor: pointer;">pptest4</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest4" class="modal_member_trigger" style="cursor: pointer;">pptest4</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span>100,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											<span>10,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="252">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="3,337,200" style="text-align: center;">
											<span>3,337,200</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="37,250" style="text-align: center;">
											<span>37,250</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="251">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="skfk" class="modal_member_trigger" style="cursor: pointer;">skfk</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="나라" class="modal_member_trigger" style="cursor: pointer;">나라</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span>1,000,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span>100,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="250">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk90" class="modal_member_trigger" style="cursor: pointer;">zkfk90</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카칼" class="modal_member_trigger" style="cursor: pointer;">카칼</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span>1,000,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											<span>50,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="249">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk7979" class="modal_member_trigger" style="cursor: pointer;">zkfk7979</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠구칠구" class="modal_member_trigger" style="cursor: pointer;">카라칠구칠구</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
											<span>5,000,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="650,000" style="text-align: center;">
											<span>650,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="248">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk7878" class="modal_member_trigger" style="cursor: pointer;">zkfk7878</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠팔칠팔" class="modal_member_trigger" style="cursor: pointer;">카라칠팔칠팔</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="3,000,000" style="text-align: center;">
											<span>3,000,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="450,000" style="text-align: center;">
											<span>450,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="247">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2" class="modal_member_trigger" style="cursor: pointer;">pptest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2" class="modal_member_trigger" style="cursor: pointer;">pptest2</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,045,000" style="text-align: center;">
											<span>1,045,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="102,550" style="text-align: center;">
											<span>102,550</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="246">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,021,945" style="text-align: center;">
											<span>1,021,945</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="1,350" style="text-align: center;">
											<span>1,350</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="180,000" style="text-align: center;">
											<span class="color_blue">180,000</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="144,250" style="text-align: center;">
											<span class="color_red">144,250</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="35,750" style="text-align: center;">
											<span class="color_blue">35,750</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="-180,000" style="text-align: center;">
											<span>-180,000</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="244">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="kntest1" style="text-align: center;">
											kntest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="kntest2" class="modal_member_trigger" style="cursor: pointer;">kntest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="kntest2" class="modal_member_trigger" style="cursor: pointer;">kntest2</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span>100,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="243">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="kntest1" class="modal_member_trigger" style="cursor: pointer;">kntest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="kntest1" class="modal_member_trigger" style="cursor: pointer;">kntest1</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span>100,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="241">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk555" class="modal_member_trigger" style="cursor: pointer;">zkfk555</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라555" class="modal_member_trigger" style="cursor: pointer;">카라555</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="2,495,800" style="text-align: center;">
											<span>2,495,800</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="150,250" style="text-align: center;">
											<span>150,250</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="240">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest4" style="text-align: center;">
											wontest4
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wontest5" class="modal_member_trigger" style="cursor: pointer;">wontest5</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="원테스트오" class="modal_member_trigger" style="cursor: pointer;">원테스트오</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="19,675,750" style="text-align: center;">
											<span>19,675,750</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="239">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest3" style="text-align: center;">
											wontest3
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wontest4" class="modal_member_trigger" style="cursor: pointer;">wontest4</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="원테스트사" class="modal_member_trigger" style="cursor: pointer;">원테스트사</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="238">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest2" style="text-align: center;">
											wontest2
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wontest3" class="modal_member_trigger" style="cursor: pointer;">wontest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="원테스트삼" class="modal_member_trigger" style="cursor: pointer;">원테스트삼</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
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
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="236">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk100" class="modal_member_trigger" style="cursor: pointer;">zkfk100</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라백" class="modal_member_trigger" style="cursor: pointer;">카라백</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="235">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk999" class="modal_member_trigger" style="cursor: pointer;">zkfk999</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라구구구" class="modal_member_trigger" style="cursor: pointer;">카라구구구</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,130,000" style="text-align: center;">
											<span>1,130,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="300,010" style="text-align: center;">
											<span>300,010</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="234">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="testp1" style="text-align: center;">
											testp1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testp11" class="modal_member_trigger" style="cursor: pointer;">testp11</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testp11" class="modal_member_trigger" style="cursor: pointer;">testp11</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="2,300,000" style="text-align: center;">
											<span>2,300,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="233">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testp1" class="modal_member_trigger" style="cursor: pointer;">testp1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testp1" class="modal_member_trigger" style="cursor: pointer;">testp1</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="232">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk777" class="modal_member_trigger" style="cursor: pointer;">zkfk777</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠칠칠" class="modal_member_trigger" style="cursor: pointer;">카라칠칠칠</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="4,684,020" style="text-align: center;">
											<span>4,684,020</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="231">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk12" class="modal_member_trigger" style="cursor: pointer;">zkfk12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라십이" class="modal_member_trigger" style="cursor: pointer;">카라십이</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,302,350" style="text-align: center;">
											<span>1,302,350</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="230">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wpfl1" style="text-align: center;">
											wpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wpfl4" class="modal_member_trigger" style="cursor: pointer;">wpfl4</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="제리사" class="modal_member_trigger" style="cursor: pointer;">제리사</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,006,900" style="text-align: center;">
											<span>1,006,900</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="335,000" style="text-align: center;">
											<span>335,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="229">
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="testj1" style="text-align: center;">
											testj1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testj2" class="modal_member_trigger" style="cursor: pointer;">testj2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="제이이" class="modal_member_trigger" style="cursor: pointer;">제이이</span>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span>100,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell bet_profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="">0</span>
										</td>
										<td class="ant-table-cell free_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell inplay_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell minigame_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell casino_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
										</td>
										<td class="ant-table-cell slot_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span>0</span>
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