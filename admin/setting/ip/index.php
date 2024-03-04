<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_setting_ip">
		<div class="title-area">
			<div class="title">
				IP차단
			</div>
		</div>
		<div class="content-area">
			<form class="ant-form ant-form-horizontal css-1x5bhkn">
				<div class="content_button_area">
					<div class="btn_area">
						<button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button"><span>저장하기</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button"><span>추가하기</span></button>
					</div>
				</div>
				<div class="ant-table-wrapper css-1x5bhkn">
					<div class="ant-spin-nested-loading css-1x5bhkn">
						<div class="ant-spin-container">
							<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
								<div class="ant-table-container">
									<div class="ant-table-content" style="overflow: auto hidden;">
										<table style="width: auto; min-width: 100%; table-layout: fixed;">
										<colgroup><col><col><col><col style="width: 200px;"></colgroup>
										<thead class="ant-table-thead">
										<tr>
											<th class="ant-table-cell ip ant-table-cell-ellipsis" title="차단 아이피" scope="col" style="text-align: center;">
												차단 아이피
											</th>
											<th class="ant-table-cell memo ant-table-cell-ellipsis" title="메모" scope="col" style="text-align: center;">
												메모
											</th>
											<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="일시" scope="col" style="text-align: center;">
												일시
											</th>
											<th class="ant-table-cell ant-table-cell-ellipsis" title="삭제" scope="col" style="text-align: center;">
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
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="&quot;[object Object]&quot;">
											<td class="ant-table-cell ip ant-table-cell-ellipsis" style="text-align: center;">
												<div class="error_wrapper">
													<input name="ip_block_list.0.ip" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="1.1.1.1" style="width: 150px; border-color: rgb(153, 153, 153);">
												</div>
											</td>
											<td class="ant-table-cell memo ant-table-cell-ellipsis" style="text-align: center;">
												<input name="ip_block_list.0.memo" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="ddd" style="width: 150px; border-color: rgb(153, 153, 153);">
											</td>
											<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2023-12-14 16:16:01 " style="text-align: center;">
												2023-12-14 16:16:01
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm" style="color: rgb(0, 0, 0); border-color: rgb(51, 51, 51); background: rgb(240, 240, 240);"><span>삭제</span></button>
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
			</form>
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