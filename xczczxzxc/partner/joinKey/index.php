<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_partner_joinKey">
		<div class="title-area">
			<div class="title">
				가입코드 관리
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="part">
						<div class="top_label">
							삭제가입코드
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="" checked=""><span class="ant-radio-inner"></span></span><span>전체 가입코드 보기</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="0"><span class="ant-radio-inner"></span></span><span>삭제된 가입코드 보기</span></label>
						</div>
					</div>
				</div>
			</div>
			<div class="content_button_area">
				<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button green" style="cursor: pointer;"><span>추천인 키 등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button red"><span>회원의 추천인 정보에서 삭제된 추천인 키를 제거</span></button>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell join_code_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell join_code ant-table-cell-ellipsis" title="가입 코드" scope="col" style="text-align: center;">
											가입 코드
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="갱신일" scope="col" style="text-align: center;">
											갱신일
										</th>
										<th class="ant-table-cell limit_date ant-table-cell-ellipsis" title="시간 제한" scope="col" style="text-align: center;">
											시간 제한
										</th>
										<th class="ant-table-cell limit_count ant-table-cell-ellipsis" title="사용 횟수 제한" scope="col" style="text-align: center;">
											사용 횟수 제한
										</th>
										<th class="ant-table-cell use_count ant-table-cell-ellipsis" title="사용 횟수" scope="col" style="text-align: center;">
											사용 횟수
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="6">
										<td class="ant-table-cell join_code_no ant-table-cell-ellipsis" title="6" style="text-align: center;">
											6
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1" class="modal_member_trigger" style="cursor: pointer;">xpfl1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
											xpfl1
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-06 17:16:58 " style="text-align: center;">
											2024-02-06 17:16:58
										</td>
										<td class="ant-table-cell limit_date ant-table-cell-ellipsis" title="2025-02-06 17:16:56 " style="text-align: center;">
											2025-02-06 17:16:56
										</td>
										<td class="ant-table-cell limit_count ant-table-cell-ellipsis" title="9999" style="text-align: center;">
											9999
										</td>
										<td class="ant-table-cell use_count ant-table-cell-ellipsis" style="text-align: center;">
											<span class="use_count_text">0회 사용<span class="modal_trigger" style="cursor: pointer;">[사용 회원 확인]</span></span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="row_flex">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" style="cursor: pointer;"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="4">
										<td class="ant-table-cell join_code_no ant-table-cell-ellipsis" title="4" style="text-align: center;">
											4
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wpfl1" class="modal_member_trigger" style="cursor: pointer;">wpfl1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="Wpfl" style="text-align: center;">
											Wpfl
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-31 16:51:45 " style="text-align: center;">
											2024-01-31 16:51:45
										</td>
										<td class="ant-table-cell limit_date ant-table-cell-ellipsis" title="2025-01-31 16:51:45 " style="text-align: center;">
											2025-01-31 16:51:45
										</td>
										<td class="ant-table-cell limit_count ant-table-cell-ellipsis" title="9999" style="text-align: center;">
											9999
										</td>
										<td class="ant-table-cell use_count ant-table-cell-ellipsis" style="text-align: center;">
											<span class="use_count_text">3회 사용<span class="modal_trigger" style="cursor: pointer;">[사용 회원 확인]</span></span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="row_flex">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" style="cursor: pointer;"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3">
										<td class="ant-table-cell join_code_no ant-table-cell-ellipsis" title="3" style="text-align: center;">
											3
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testgd" class="modal_member_trigger" style="cursor: pointer;">testgd</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="gdgd" style="text-align: center;">
											gdgd
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-30 12:38:37 " style="text-align: center;">
											2024-01-30 12:38:37
										</td>
										<td class="ant-table-cell limit_date ant-table-cell-ellipsis" title="2025-01-30 13:37:43 " style="text-align: center;">
											2025-01-30 13:37:43
										</td>
										<td class="ant-table-cell limit_count ant-table-cell-ellipsis" title="9999" style="text-align: center;">
											9999
										</td>
										<td class="ant-table-cell use_count ant-table-cell-ellipsis" style="text-align: center;">
											<span class="use_count_text">4회 사용<span class="modal_trigger" style="cursor: pointer;">[사용 회원 확인]</span></span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="row_flex">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" style="cursor: pointer;"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2">
										<td class="ant-table-cell join_code_no ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk1" class="modal_member_trigger" style="cursor: pointer;">zkfk1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="Zkfk" style="text-align: center;">
											Zkfk
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-29 15:41:18 " style="text-align: center;">
											2024-01-29 15:41:18
										</td>
										<td class="ant-table-cell limit_date ant-table-cell-ellipsis" title="2025-01-29 15:41:17 " style="text-align: center;">
											2025-01-29 15:41:17
										</td>
										<td class="ant-table-cell limit_count ant-table-cell-ellipsis" title="9999" style="text-align: center;">
											9999
										</td>
										<td class="ant-table-cell use_count ant-table-cell-ellipsis" style="text-align: center;">
											<span class="use_count_text">13회 사용<span class="modal_trigger" style="cursor: pointer;">[사용 회원 확인]</span></span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="row_flex">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" style="cursor: pointer;"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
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