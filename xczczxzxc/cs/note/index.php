<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_cs_note">
		<div class="title-area">
			<div class="title">
				쪽지관리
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
							<input readonly="" placeholder="시작일" size="12" autocomplete="off" value="2024-02-19">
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
					<input placeholder="검색(닉네임,아이디,고유번호,내용)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="easy_filter_group">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" style="cursor: pointer;"><span>쪽지발송</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm red_back"><span>읽지않은 쪽지 모두삭제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm red_back"><span>쪽지 모두삭제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm red_back"><span>7일 이전 모두삭제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm red_back"><span>30일 이전 모두삭제</span></button>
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
									<colgroup><col style="width: 500px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 160px;"><col style="width: 200px;"><col style="width: 200px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell title ant-table-cell-ellipsis" title="내용" scope="col" style="text-align: center;">
											내용
										</th>
										<th class="ant-table-cell is_force ant-table-cell-ellipsis" title="강제 쪽지 여부" scope="col" style="text-align: center;">
											강제 쪽지 여부
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="받는 사람" scope="col" style="text-align: center;">
											받는 사람
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="보낸 날짜" scope="col" style="text-align: center;">
											보낸 날짜
										</th>
										<th class="ant-table-cell reply_read_date ant-table-cell-ellipsis" title="읽은 / 보낸수" scope="col" style="text-align: center;">
											읽은 / 보낸수
										</th>
										<th class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" scope="col" style="text-align: center;">
											삭제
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="292">
										<td class="ant-table-cell title ant-table-cell-ellipsis" title="환영합니당" style="text-align: center;">
											환영합니당
										</td>
										<td class="ant-table-cell is_force ant-table-cell-ellipsis" title="강제 쪽지" style="text-align: center;">
											강제 쪽지
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test123 (test123)" class="modal_member_trigger" style="cursor: pointer;">test123 (test123)</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:15:44 " style="text-align: center;">
											2024-02-26 17:15:44
										</td>
										<td class="ant-table-cell reply_read_date ant-table-cell-ellipsis" title="0 / 1" style="text-align: center;">
											0 / 1
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_delete"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="291">
										<td class="ant-table-cell title ant-table-cell-ellipsis" title="환영합니당" style="text-align: center;">
											환영합니당
										</td>
										<td class="ant-table-cell is_force ant-table-cell-ellipsis" title="강제 쪽지" style="text-align: center;">
											강제 쪽지
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest2 (rytest2)" class="modal_member_trigger" style="cursor: pointer;">rytest2 (rytest2)</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-23 15:03:21 " style="text-align: center;">
											2024-02-23 15:03:21
										</td>
										<td class="ant-table-cell reply_read_date ant-table-cell-ellipsis" title="0 / 1" style="text-align: center;">
											0 / 1
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_delete"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="290">
										<td class="ant-table-cell title ant-table-cell-ellipsis" title="환영합니당" style="text-align: center;">
											환영합니당
										</td>
										<td class="ant-table-cell is_force ant-table-cell-ellipsis" title="강제 쪽지" style="text-align: center;">
											강제 쪽지
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1 (rytest1)" class="modal_member_trigger" style="cursor: pointer;">rytest1 (rytest1)</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-23 15:02:56 " style="text-align: center;">
											2024-02-23 15:02:56
										</td>
										<td class="ant-table-cell reply_read_date ant-table-cell-ellipsis" title="0 / 1" style="text-align: center;">
											0 / 1
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_delete"><span>삭제</span></button>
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