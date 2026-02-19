<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_recharge_totalStatus">
		<div class="title-area">
			<div class="title">
				종합 매출 현황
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
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 100px;"><col><col><col style="width: 100px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell target_date ant-table-cell-ellipsis" title="날짜" scope="col" rowspan="2" style="text-align: center;">
											날짜
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="충전/환전" scope="colgroup" colspan="3" style="text-align: center;">
											충전/환전
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="정산금" scope="colgroup" colspan="2" style="text-align: center;">
											정산금
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="베팅" scope="colgroup" colspan="6" style="text-align: center;">
											베팅
										</th>
									</tr>
									<tr>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="전체충전" scope="col" style="text-align: center;">
											전체충전
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="전체환전" scope="col" style="text-align: center;">
											전체환전
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="수익" scope="col" style="text-align: center;">
											수익
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="총판정산금" scope="col" style="text-align: center;">
											총판정산금
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="총판환전" scope="col" style="text-align: center;">
											총판환전
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<b class="th_bold">프리매치</b><br>
											베팅금<br>
											당첨금<br>
											수익금
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<b class="th_bold">인플레이</b><br>
											베팅금<br>
											당첨금<br>
											수익금
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<b class="th_bold">미니게임</b><br>
											베팅금<br>
											당첨금<br>
											수익금
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<b class="th_bold">카지노</b><br>
											베팅금<br>
											당첨금<br>
											수익금
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<b class="th_bold">슬롯</b><br>
											베팅금<br>
											당첨금<br>
											수익금
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<b>합계</b><br>
											베팅금<br>
											당첨금<br>
											수익금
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-26T14:59:59.999000+00:00">
										<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-26" style="text-align: center;">
											2024-02-26
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1,980" style="text-align: center;">
											<span class="color_green">1,980</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												10,000
											</div>
											<div class="color_red">
												0
											</div>
											<div class="color_blue">
												10,000
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												170,000
											</div>
											<div class="color_red">
												144,250
											</div>
											<div class="color_blue">
												25,750
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												0
											</div>
											<div class="color_red">
												0
											</div>
											<div class="color_blue">
												0
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												0
											</div>
											<div class="color_red">
												0
											</div>
											<div class="color_blue">
												0
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												0
											</div>
											<div class="color_red">
												0
											</div>
											<div class="color_blue">
												0
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												180,000
											</div>
											<div class="color_red">
												144,250
											</div>
											<div class="color_blue">
												35,750
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 bg_gray" data-row-key="1999-12-31T15:00:00+00:00">
										<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="총계" style="text-align: center;">
											총계
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="1,980" style="text-align: center;">
											<span class="color_green">1,980</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												10,000
											</div>
											<div class="color_red">
												0
											</div>
											<div class="color_blue">
												10,000
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												170,000
											</div>
											<div class="color_red">
												144,250
											</div>
											<div class="color_blue">
												25,750
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												0
											</div>
											<div class="color_red">
												0
											</div>
											<div class="color_blue">
												0
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												0
											</div>
											<div class="color_red">
												0
											</div>
											<div class="color_blue">
												0
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												0
											</div>
											<div class="color_red">
												0
											</div>
											<div class="color_blue">
												0
											</div>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div>
												180,000
											</div>
											<div class="color_red">
												144,250
											</div>
											<div class="color_blue">
												35,750
											</div>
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
