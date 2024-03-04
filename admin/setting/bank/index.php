<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_setting_bank">
		<div class="title-area">
			<div class="title">
				은행설정
			</div>
		</div>
		<div class="content-area">
			<form class="ant-form ant-form-horizontal css-1x5bhkn">
				<div class="content_button_area">
					<div class="btn_area">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button green"><span>신규 등록</span></button><button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button green"><span>저장</span></button>
					</div>
				</div>
				<div class="ant-table-wrapper css-1x5bhkn">
					<div class="ant-spin-nested-loading css-1x5bhkn">
						<div class="ant-spin-container">
							<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
								<div class="ant-table-container">
									<div class="ant-table-content" style="overflow: auto hidden;">
										<table style="width: auto; min-width: 100%; table-layout: fixed;">
										<colgroup><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"></colgroup>
										<thead class="ant-table-thead">
										<tr>
											<th class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="최상위" scope="col" style="text-align: center;">
												최상위
											</th>
											<th class="ant-table-cell user_level ant-table-cell-ellipsis" title="레벨" scope="col" style="text-align: center;">
												레벨
											</th>
											<th class="ant-table-cell content ant-table-cell-ellipsis" title="내용" scope="col" style="text-align: center;">
												내용
											</th>
											<th class="ant-table-cell ant-table-cell-ellipsis" title="관리" scope="col" style="text-align: center;">
												관리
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
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;user_level&quot;:&quot;1&quot;,&quot;content&quot;:&quot;계좌번호 :1123123&quot;,&quot;user_info_no&quot;:2008,&quot;id&quot;:&quot;5852330f-d233-4feb-8c16-bd600d3eb87b&quot;}">
											<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" style="text-align: center;">
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow ant-select-show-search" style="width: 220px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_591_list" aria-autocomplete="list" aria-controls="rc_select_591_list" value="" id="rc_select_591"></span><span class="ant-select-selection-item" title="2008">2008</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 200px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_592_list" aria-autocomplete="list" aria-controls="rc_select_592_list" readonly="" unselectable="on" value="" id="rc_select_592" style="opacity: 0;"></span><span class="ant-select-selection-item" title="1">1</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</td>
											<td class="ant-table-cell content ant-table-cell-ellipsis" style="text-align: center;">
												<input placeholder="내용을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn" type="text" value="계좌번호 :1123123" style="width: 200px;">
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;user_level&quot;:&quot;1&quot;,&quot;content&quot;:&quot;계좌번호 :111&quot;,&quot;user_info_no&quot;:2154,&quot;id&quot;:&quot;df224458-6a1e-4a9f-9df2-422e6f8d90fe&quot;}">
											<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" style="text-align: center;">
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow ant-select-show-search" style="width: 220px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_593_list" aria-autocomplete="list" aria-controls="rc_select_593_list" value="" id="rc_select_593"></span><span class="ant-select-selection-item" title="2154">2154</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 200px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_594_list" aria-autocomplete="list" aria-controls="rc_select_594_list" readonly="" unselectable="on" value="" id="rc_select_594" style="opacity: 0;"></span><span class="ant-select-selection-item" title="1">1</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</td>
											<td class="ant-table-cell content ant-table-cell-ellipsis" style="text-align: center;">
												<input placeholder="내용을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn" type="text" value="계좌번호 :111" style="width: 200px;">
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;user_level&quot;:1,&quot;content&quot;:&quot;계좌번호 : 1111&quot;,&quot;user_info_no&quot;:224,&quot;id&quot;:&quot;12819e5e-50e5-499d-bb9c-14ca718880dc&quot;}">
											<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" style="text-align: center;">
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow ant-select-show-search" style="width: 220px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_595_list" aria-autocomplete="list" aria-controls="rc_select_595_list" value="" id="rc_select_595"></span><span class="ant-select-selection-item" title="224">224</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 200px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_596_list" aria-autocomplete="list" aria-controls="rc_select_596_list" readonly="" unselectable="on" value="" id="rc_select_596" style="opacity: 0;"></span><span class="ant-select-selection-item" title="1">1</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</td>
											<td class="ant-table-cell content ant-table-cell-ellipsis" style="text-align: center;">
												<input placeholder="내용을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn" type="text" value="계좌번호 : 1111" style="width: 200px;">
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;user_level&quot;:&quot;1&quot;,&quot;content&quot;:&quot;계좌번호 : 11&quot;,&quot;user_info_no&quot;:103,&quot;id&quot;:&quot;522d15f2-2889-4a91-b47d-2fdd511b3a05&quot;}">
											<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" style="text-align: center;">
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow ant-select-show-search" style="width: 220px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_597_list" aria-autocomplete="list" aria-controls="rc_select_597_list" value="" id="rc_select_597"></span><span class="ant-select-selection-item" title="xpfl1">xpfl1</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 200px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_598_list" aria-autocomplete="list" aria-controls="rc_select_598_list" readonly="" unselectable="on" value="" id="rc_select_598" style="opacity: 0;"></span><span class="ant-select-selection-item" title="1">1</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</td>
											<td class="ant-table-cell content ant-table-cell-ellipsis" style="text-align: center;">
												<input placeholder="내용을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn" type="text" value="계좌번호 : 11" style="width: 200px;">
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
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
				<div class="info_box">
					<p>
						* 최상위 회원을 비워놓으면, 전체 회원의 각 레벨에 적용됩니다.
					</p>
					<p>
						* 사용자 계좌 조회시 조회 순서 :
					</p>
					<p class="inline">
						1.총판&amp;레벨 이 맞는 경우
					</p>
					<p class="inline">
						2.레벨 이 맞는 경우
					</p>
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