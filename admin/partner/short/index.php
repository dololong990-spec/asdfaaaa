<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_partner_short">
		<div class="title-area">
			<div class="title">
				총판간소화
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<input placeholder="검색어를 입력해주세요.(아이디,닉네임,예금주,회원번호)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 300px; margin-right: 5px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
			</div>
			<div class="content_button_area">
				<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button green" style="cursor: pointer;"><span>최상위 총판 등록</span></button>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 180px;"><col style="width: 180px;"><col style="width: 90px;"><col style="width: 100px;"><col style="width: 180px;"><col style="width: 180px;"><col style="width: 180px;"><col style="width: 140px;"><col style="width: 200px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell division_type ant-table-cell-ellipsis" title="소속" scope="col" style="text-align: center;">
											소속
										</th>
										<th class="ant-table-cell user_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
											상태
										</th>
										<th class="ant-table-cell money ant-table-cell-ellipsis" title="보유머니" scope="col" style="text-align: center;">
											보유머니
										</th>
										<th class="ant-table-cell point ant-table-cell-ellipsis" title="포인트" scope="col" style="text-align: center;">
											포인트
										</th>
										<th class="ant-table-cell ac ant-table-cell-ellipsis" title="총판 정산금" scope="col" style="text-align: center;">
											총판 정산금
										</th>
										<th class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="최종 로그인" scope="col" style="text-align: center;">
											최종 로그인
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
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="imblack" class="modal_member_trigger" style="cursor: pointer;">imblack</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="블랙위도우" class="modal_member_trigger" style="cursor: pointer;">블랙위도우</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="26,400" style="text-align: center;">
											26,400
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-19 18:43:32 " style="text-align: center;">
											2024-01-19 18:43:32
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="103">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1" class="modal_member_trigger" style="cursor: pointer;">xpfl1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1" class="modal_member_trigger" style="cursor: pointer;">테리1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="901,800" style="text-align: center;">
											901,800
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="1,091,000" style="text-align: center;">
											1,091,000
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-26 18:39:14 " style="text-align: center;">
											2024-02-26 18:39:14
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="104">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k2" class="modal_member_trigger" style="cursor: pointer;">k2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k2" class="modal_member_trigger" style="cursor: pointer;">k2</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="210,000" style="text-align: center;">
											210,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="18,550" style="text-align: center;">
											18,550
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-25 17:00:39 " style="text-align: center;">
											2024-02-25 17:00:39
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="105">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wontest" class="modal_member_trigger" style="cursor: pointer;">wontest</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="원테스트" class="modal_member_trigger" style="cursor: pointer;">원테스트</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="403,653" style="text-align: center;">
											403,653
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="1,000" style="text-align: center;">
											1,000
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-26 17:17:17 " style="text-align: center;">
											2024-02-26 17:17:17
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="107">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="stest1" class="modal_member_trigger" style="cursor: pointer;">stest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="stest1" class="modal_member_trigger" style="cursor: pointer;">stest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-26 14:44:15 " style="text-align: center;">
											2024-01-26 14:44:15
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="109">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testH" class="modal_member_trigger" style="cursor: pointer;">testH</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testH" class="modal_member_trigger" style="cursor: pointer;">testH</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="2,579,397" style="text-align: center;">
											2,579,397
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="17,030" style="text-align: center;">
											17,030
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-03 08:04:37 " style="text-align: center;">
											2024-02-03 08:04:37
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="111">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test11" class="modal_member_trigger" style="cursor: pointer;">test11</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test11" class="modal_member_trigger" style="cursor: pointer;">test11</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											50,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-06 17:09:17 " style="text-align: center;">
											2024-02-06 17:09:17
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="113">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="atest1" class="modal_member_trigger" style="cursor: pointer;">atest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="atest1" class="modal_member_trigger" style="cursor: pointer;">atest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-23 15:24:32 " style="text-align: center;">
											2024-01-23 15:24:32
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="114">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="btest1" class="modal_member_trigger" style="cursor: pointer;">btest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="btest1" class="modal_member_trigger" style="cursor: pointer;">btest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-23 13:43:35 " style="text-align: center;">
											2024-01-23 13:43:35
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="115">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ctest1" class="modal_member_trigger" style="cursor: pointer;">ctest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ctest1" class="modal_member_trigger" style="cursor: pointer;">ctest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-21 22:20:15 " style="text-align: center;">
											2024-01-21 22:20:15
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="116">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="dtest1" class="modal_member_trigger" style="cursor: pointer;">dtest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="dtest1" class="modal_member_trigger" style="cursor: pointer;">dtest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-21 22:20:20 " style="text-align: center;">
											2024-01-21 22:20:20
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="145">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k6" class="modal_member_trigger" style="cursor: pointer;">k6</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k6" class="modal_member_trigger" style="cursor: pointer;">k6</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="146">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k7" class="modal_member_trigger" style="cursor: pointer;">k7</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="k7" class="modal_member_trigger" style="cursor: pointer;">k7</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											100,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-16 19:15:34 " style="text-align: center;">
											2024-02-16 19:15:34
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="147">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="dddd111" class="modal_member_trigger" style="cursor: pointer;">dddd111</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="dddd111" class="modal_member_trigger" style="cursor: pointer;">dddd111</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="149">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="etest1" class="modal_member_trigger" style="cursor: pointer;">etest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="etest1" class="modal_member_trigger" style="cursor: pointer;">etest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="150">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="etest11" class="modal_member_trigger" style="cursor: pointer;">etest11</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="etest11" class="modal_member_trigger" style="cursor: pointer;">etest11</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											50,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="151">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ftest1" class="modal_member_trigger" style="cursor: pointer;">ftest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ftest1" class="modal_member_trigger" style="cursor: pointer;">ftest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-25 19:10:15 " style="text-align: center;">
											2024-01-25 19:10:15
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="152">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="gtest1" class="modal_member_trigger" style="cursor: pointer;">gtest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="gtest1" class="modal_member_trigger" style="cursor: pointer;">gtest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-18 14:21:28 " style="text-align: center;">
											2024-02-18 14:21:28
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="153">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="htest1" class="modal_member_trigger" style="cursor: pointer;">htest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="htest1" class="modal_member_trigger" style="cursor: pointer;">htest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="154">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="itest1" class="modal_member_trigger" style="cursor: pointer;">itest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="itest1" class="modal_member_trigger" style="cursor: pointer;">itest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="155">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="jtest1" class="modal_member_trigger" style="cursor: pointer;">jtest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="jtest1" class="modal_member_trigger" style="cursor: pointer;">jtest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-25 22:44:00 " style="text-align: center;">
											2024-01-25 22:44:00
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="156">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ftest2" class="modal_member_trigger" style="cursor: pointer;">ftest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ftest2" class="modal_member_trigger" style="cursor: pointer;">ftest2</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											50,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-29 17:51:52 " style="text-align: center;">
											2024-01-29 17:51:52
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="157">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="gtest2" class="modal_member_trigger" style="cursor: pointer;">gtest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="gtest2" class="modal_member_trigger" style="cursor: pointer;">gtest2</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											50,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-18 14:23:39 " style="text-align: center;">
											2024-02-18 14:23:39
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="158">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="htest2" class="modal_member_trigger" style="cursor: pointer;">htest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="htest2" class="modal_member_trigger" style="cursor: pointer;">htest2</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											50,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="159">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="itest2" class="modal_member_trigger" style="cursor: pointer;">itest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="itest2" class="modal_member_trigger" style="cursor: pointer;">itest2</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											50,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="160">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="jtest2" class="modal_member_trigger" style="cursor: pointer;">jtest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="jtest2" class="modal_member_trigger" style="cursor: pointer;">jtest2</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="37,230" style="text-align: center;">
											37,230
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="1,000" style="text-align: center;">
											1,000
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-06 21:32:00 " style="text-align: center;">
											2024-02-06 21:32:00
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="165">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="del" class="modal_member_trigger" style="cursor: pointer;">del</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="del" class="modal_member_trigger" style="cursor: pointer;">del</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="169">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ptest1" class="modal_member_trigger" style="cursor: pointer;">ptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="ptest1" class="modal_member_trigger" style="cursor: pointer;">ptest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="180,000" style="text-align: center;">
											180,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="20,000" style="text-align: center;">
											20,000
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="438,560" style="text-align: center;">
											438,560
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-16 15:48:11 " style="text-align: center;">
											2024-02-16 15:48:11
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="185">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="toptest" class="modal_member_trigger" style="cursor: pointer;">toptest</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="toptest" class="modal_member_trigger" style="cursor: pointer;">toptest</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-23 02:01:08 " style="text-align: center;">
											2024-02-23 02:01:08
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="186">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testgd" class="modal_member_trigger" style="cursor: pointer;">testgd</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testgd" class="modal_member_trigger" style="cursor: pointer;">testgd</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="37,056" style="text-align: center;">
											37,056
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="-300,000" style="text-align: center;">
											-300,000
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-01 15:12:59 " style="text-align: center;">
											2024-02-01 15:12:59
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="187">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testh1" class="modal_member_trigger" style="cursor: pointer;">testh1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testh1" class="modal_member_trigger" style="cursor: pointer;">testh1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="1,092,500" style="text-align: center;">
											1,092,500
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="300,000" style="text-align: center;">
											300,000
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-28 18:47:24 " style="text-align: center;">
											2024-01-28 18:47:24
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="189">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="gntest1" class="modal_member_trigger" style="cursor: pointer;">gntest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="쥐엔" class="modal_member_trigger" style="cursor: pointer;">쥐엔</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											100,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-03 09:24:38 " style="text-align: center;">
											2024-02-03 09:24:38
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="191">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="zkfk1" class="modal_member_trigger" style="cursor: pointer;">zkfk1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라1" class="modal_member_trigger" style="cursor: pointer;">카라1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="1,029,910" style="text-align: center;">
											1,029,910
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="400,050" style="text-align: center;">
											400,050
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-24 13:36:10 " style="text-align: center;">
											2024-02-24 13:36:10
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="201">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="미니게임" class="modal_member_trigger" style="cursor: pointer;">미니게임</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="미니게임" class="modal_member_trigger" style="cursor: pointer;">미니게임</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="221">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wontest2" class="modal_member_trigger" style="cursor: pointer;">wontest2</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wontest2" class="modal_member_trigger" style="cursor: pointer;">wontest2</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="500,000" style="text-align: center;">
											500,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="300,000" style="text-align: center;">
											300,000
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-01-30 20:41:47 " style="text-align: center;">
											2024-01-30 20:41:47
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="224">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="wpfl1" class="modal_member_trigger" style="cursor: pointer;">wpfl1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="제리1" class="modal_member_trigger" style="cursor: pointer;">제리1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="미입금" style="text-align: center;">
											미입금
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="228">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testj1" class="modal_member_trigger" style="cursor: pointer;">testj1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="제이" class="modal_member_trigger" style="cursor: pointer;">제이</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											100,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-05 13:10:56 " style="text-align: center;">
											2024-02-05 13:10:56
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="233">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testp1" class="modal_member_trigger" style="cursor: pointer;">testp1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testp1" class="modal_member_trigger" style="cursor: pointer;">testp1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="800,000" style="text-align: center;">
											800,000
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-04 09:34:32 " style="text-align: center;">
											2024-02-04 09:34:32
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="243">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="kntest1" class="modal_member_trigger" style="cursor: pointer;">kntest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="kntest1" class="modal_member_trigger" style="cursor: pointer;">kntest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											100,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="246">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="1,021,945" style="text-align: center;">
											1,021,945
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="1,350" style="text-align: center;">
											1,350
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="7,865" style="text-align: center;">
											7,865
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-26 01:27:21 " style="text-align: center;">
											2024-02-26 01:27:21
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="256">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe1" class="modal_member_trigger" style="cursor: pointer;">qwe1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe123" class="modal_member_trigger" style="cursor: pointer;">qwe123</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											1,000,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="30,000" style="text-align: center;">
											30,000
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-16 20:51:45 " style="text-align: center;">
											2024-02-16 20:51:45
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="257">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="497,349" style="text-align: center;">
											497,349
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="10,050" style="text-align: center;">
											10,050
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="2024-02-21 10:47:03 " style="text-align: center;">
											2024-02-21 10:47:03
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="259">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest1" class="modal_member_trigger" style="cursor: pointer;">xxtest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest1" class="modal_member_trigger" style="cursor: pointer;">xxtest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											100,000
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="262">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>하부추가</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="264">
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test123" class="modal_member_trigger" style="cursor: pointer;">test123</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test123" class="modal_member_trigger" style="cursor: pointer;">test123</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="정상" style="text-align: center;">
											정상
										</td>
										<td class="ant-table-cell money ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell ac ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="manage_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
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