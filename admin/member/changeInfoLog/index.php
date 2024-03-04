<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_member_changeInfoLog">
		<div class="title-area">
			<div class="title">
				회원정보수정내역
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
			</div>
			<div>
				<div style="color: rgb(0, 0, 0); font-size: 0.9rem;">
					* 회원 정보 수정 정보를 보여줍니다.
				</div>
				<div style="color: rgb(255, 0, 0); font-size: 0.9rem;">
					* 전화 번호와 비밀번호는 보안상의 문제로 수정 여부만 파악 가능하며, 실제 값을 알 수는 없습니다.
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 80px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 140px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell change_key ant-table-cell-ellipsis" title="변경 필드명" scope="col" style="text-align: center;">
											변경 필드명
										</th>
										<th class="ant-table-cell before_value ant-table-cell-ellipsis" title="기존 값" scope="col" style="text-align: center;">
											기존 값
										</th>
										<th class="ant-table-cell after_value ant-table-cell-ellipsis" title="수정 값" scope="col" style="text-align: center;">
											수정 값
										</th>
										<th class="ant-table-cell result_id ant-table-cell-ellipsis" title="수정 아이디" scope="col" style="text-align: center;">
											수정 아이디
										</th>
										<th class="ant-table-cell ip ant-table-cell-ellipsis" title="수정 아이피" scope="col" style="text-align: center;">
											수정 아이피
										</th>
										<th class="ant-table-cell result_date ant-table-cell-ellipsis" title="수정 시각" scope="col" style="text-align: center;">
											수정 시각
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="314">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="314" style="text-align: center;">
											314
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="전체 게임 허용 여부" style="text-align: center;">
											전체 게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="todn10" style="text-align: center;">
											todn10
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="223.28.192.213" style="text-align: center;">
											223.28.192.213
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-25 06:22:57 " style="text-align: center;">
											2024-02-25 06:22:57
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="311">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="311" style="text-align: center;">
											311
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="하부 요율 수정 허용 여부" style="text-align: center;">
											하부 요율 수정 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-23 15:03:04 " style="text-align: center;">
											2024-02-23 15:03:04
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="310">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="310" style="text-align: center;">
											310
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="파트너페이지 접속 허용 여부" style="text-align: center;">
											파트너페이지 접속 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-23 15:03:04 " style="text-align: center;">
											2024-02-23 15:03:04
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="313">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="313" style="text-align: center;">
											313
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="가입코드 관리 허용 여부" style="text-align: center;">
											가입코드 관리 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-23 15:03:04 " style="text-align: center;">
											2024-02-23 15:03:04
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="312">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="312" style="text-align: center;">
											312
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="하부 연락처 보기 허용 여부" style="text-align: center;">
											하부 연락처 보기 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-23 15:03:04 " style="text-align: center;">
											2024-02-23 15:03:04
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="309">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="309" style="text-align: center;">
											309
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="연락처" style="text-align: center;">
											연락처
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="010100232" style="text-align: center;">
											010100232
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="0101002322" style="text-align: center;">
											0101002322
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 13:11:30 " style="text-align: center;">
											2024-02-21 13:11:30
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="308">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="308" style="text-align: center;">
											308
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="연락처" style="text-align: center;">
											연락처
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="010100232" style="text-align: center;">
											010100232
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 13:11:16 " style="text-align: center;">
											2024-02-21 13:11:16
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="307">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="307" style="text-align: center;">
											307
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe1" class="modal_member_trigger" style="cursor: pointer;">qwe1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe123" class="modal_member_trigger" style="cursor: pointer;">qwe123</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="연락처" style="text-align: center;">
											연락처
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="0101231234" style="text-align: center;">
											0101231234
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="01012312342" style="text-align: center;">
											01012312342
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 13:10:34 " style="text-align: center;">
											2024-02-21 13:10:34
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="306">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="306" style="text-align: center;">
											306
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe1" class="modal_member_trigger" style="cursor: pointer;">qwe1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe123" class="modal_member_trigger" style="cursor: pointer;">qwe123</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="연락처" style="text-align: center;">
											연락처
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="0101231234" style="text-align: center;">
											0101231234
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 13:10:25 " style="text-align: center;">
											2024-02-21 13:10:25
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="305">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="305" style="text-align: center;">
											305
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wontest5" class="modal_member_trigger" style="cursor: pointer;">wontest5</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="원테스트오" class="modal_member_trigger" style="cursor: pointer;">원테스트오</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="연락처" style="text-align: center;">
											연락처
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="01000000000" style="text-align: center;">
											01000000000
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 13:00:49 " style="text-align: center;">
											2024-02-21 13:00:49
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="304">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="304" style="text-align: center;">
											304
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="전체 게임 허용 여부" style="text-align: center;">
											전체 게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:48:56 " style="text-align: center;">
											2024-02-21 10:48:56
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="303">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="303" style="text-align: center;">
											303
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="카지노 허용 여부" style="text-align: center;">
											카지노 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:48:54 " style="text-align: center;">
											2024-02-21 10:48:54
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="302">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="302" style="text-align: center;">
											302
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk1" class="modal_member_trigger" style="cursor: pointer;">zkfk1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라1" class="modal_member_trigger" style="cursor: pointer;">카라1</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="전체 게임 허용 여부" style="text-align: center;">
											전체 게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:28:26 " style="text-align: center;">
											2024-02-21 10:28:26
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="301">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="301" style="text-align: center;">
											301
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk1" class="modal_member_trigger" style="cursor: pointer;">zkfk1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라1" class="modal_member_trigger" style="cursor: pointer;">카라1</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="전체 게임 허용 여부" style="text-align: center;">
											전체 게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:27:35 " style="text-align: center;">
											2024-02-21 10:27:35
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="300">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="300" style="text-align: center;">
											300
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="전체 게임 허용 여부" style="text-align: center;">
											전체 게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:09:48 " style="text-align: center;">
											2024-02-21 10:09:48
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="299">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="299" style="text-align: center;">
											299
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="전체 게임 허용 여부" style="text-align: center;">
											전체 게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:09:24 " style="text-align: center;">
											2024-02-21 10:09:24
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="298">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="298" style="text-align: center;">
											298
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="미니게임 허용 여부" style="text-align: center;">
											미니게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:06:47 " style="text-align: center;">
											2024-02-21 10:06:47
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="297">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="297" style="text-align: center;">
											297
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="인플레이 허용 여부" style="text-align: center;">
											인플레이 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:06:46 " style="text-align: center;">
											2024-02-21 10:06:46
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="296">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="296" style="text-align: center;">
											296
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="프리매치 허용 여부" style="text-align: center;">
											프리매치 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:06:44 " style="text-align: center;">
											2024-02-21 10:06:44
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="295">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="295" style="text-align: center;">
											295
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="카지노 허용 여부" style="text-align: center;">
											카지노 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:02:48 " style="text-align: center;">
											2024-02-21 10:02:48
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="294">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="294" style="text-align: center;">
											294
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="미니게임 허용 여부" style="text-align: center;">
											미니게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:02:47 " style="text-align: center;">
											2024-02-21 10:02:47
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="293">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="293" style="text-align: center;">
											293
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="인플레이 허용 여부" style="text-align: center;">
											인플레이 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:02:45 " style="text-align: center;">
											2024-02-21 10:02:45
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="292">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="292" style="text-align: center;">
											292
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="프리매치 허용 여부" style="text-align: center;">
											프리매치 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:02:44 " style="text-align: center;">
											2024-02-21 10:02:44
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="291">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="291" style="text-align: center;">
											291
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="전체 게임 허용 여부" style="text-align: center;">
											전체 게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 10:02:30 " style="text-align: center;">
											2024-02-21 10:02:30
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="290">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="290" style="text-align: center;">
											290
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="미니게임 허용 여부" style="text-align: center;">
											미니게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 04:50:22 " style="text-align: center;">
											2024-02-21 04:50:22
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="289">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="289" style="text-align: center;">
											289
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="미니게임 허용 여부" style="text-align: center;">
											미니게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 04:50:11 " style="text-align: center;">
											2024-02-21 04:50:11
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="288">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="288" style="text-align: center;">
											288
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="전체 게임 허용 여부" style="text-align: center;">
											전체 게임 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-21 04:48:48 " style="text-align: center;">
											2024-02-21 04:48:48
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="287">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="287" style="text-align: center;">
											287
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk7979" class="modal_member_trigger" style="cursor: pointer;">zkfk7979</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠구칠구" class="modal_member_trigger" style="cursor: pointer;">카라칠구칠구</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="메모" style="text-align: center;">
											메모
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ " style="text-align: center;">
											ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ " style="text-align: center;">
											ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ ㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁㅁ
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-18 15:12:24 " style="text-align: center;">
											2024-02-18 15:12:24
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="286">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="286" style="text-align: center;">
											286
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk7979" class="modal_member_trigger" style="cursor: pointer;">zkfk7979</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠구칠구" class="modal_member_trigger" style="cursor: pointer;">카라칠구칠구</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="메모" style="text-align: center;">
											메모
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ " style="text-align: center;">
											ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ ㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇㅇ
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-18 15:11:58 " style="text-align: center;">
											2024-02-18 15:11:58
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="285">
										<td class="ant-table-cell user_edit_log_no ant-table-cell-ellipsis" title="285" style="text-align: center;">
											285
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest2" class="modal_member_trigger" style="cursor: pointer;">xxtest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest2" class="modal_member_trigger" style="cursor: pointer;">xxtest2</span>
										</td>
										<td class="ant-table-cell change_key ant-table-cell-ellipsis" title="가입코드 관리 허용 여부" style="text-align: center;">
											가입코드 관리 허용 여부
										</td>
										<td class="ant-table-cell before_value ant-table-cell-ellipsis" title="차단" style="text-align: center;">
											차단
										</td>
										<td class="ant-table-cell after_value ant-table-cell-ellipsis" title="허용" style="text-align: center;">
											허용
										</td>
										<td class="ant-table-cell result_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell result_date ant-table-cell-ellipsis" title="2024-02-17 20:09:22 " style="text-align: center;">
											2024-02-17 20:09:22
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
							<li title="11" class="ant-pagination-item ant-pagination-item-11" tabindex="0"><a rel="nofollow">11</a></li>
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