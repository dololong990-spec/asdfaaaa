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
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage bu1" style="cursor: pointer;"><span>요율변경</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_manage bu2" style="cursor: pointer;"><span>권한관리</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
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



<div>
	<div class="ant-modal-root css-1x5bhkn">
		<div class="ant-modal-mask">
		</div>
		<div tabindex="-1" class="ant-modal-wrap">
			<div role="dialog" aria-labelledby=":r43:" aria-modal="true" class="ant-modal css-1x5bhkn modal_add_member admin__modal" style="top: 0px; width: 1230px; transform-origin: 1501.5px 326px;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r43:">
						</div>
					</div>
					<div class="ant-modal-body">
						<form class="ant-form ant-form-horizontal css-1x5bhkn">
							<div class="finish_button">
								<button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm form_btn"><span>회원등록</span></button>
							</div>
							<div class="form_modal_wrapper">
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											입금 방식<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 1024 1024" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm32 664c0 4.4-3.6 8-8 8h-48c-4.4 0-8-3.6-8-8V456c0-4.4 3.6-8 8-8h48c4.4 0 8 3.6 8 8v272zm-32-344a48.01 48.01 0 0 1 0-96 48.01 48.01 0 0 1 0 96z"></path></svg>
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="deposit_type" style="width: 100px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_61_list" aria-autocomplete="list" aria-controls="rc_select_61_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_61"></span><span class="ant-select-selection-item" title="기본">기본</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											도메인*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="domain_info_no" style="width: 150px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_62_list" aria-autocomplete="list" aria-controls="rc_select_62_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_62"></span><span class="ant-select-selection-placeholder">도메인을 선택하세요.</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											가입코드
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="join_partner_id" class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											소속
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<div class="ant-radio-group ant-radio-group-outline ant-radio-group-small css-1x5bhkn">
													<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input name="division_type" class="ant-radio-input" type="radio" value="1" checked=""><span class="ant-radio-inner"></span></span><span>본사 소속</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="division_type" class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>파트너 소속</span></label>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											이름*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_name" placeholder="이름을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											닉네임*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_nickname" placeholder="닉네임을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item btn_dup"><span>닉네임 중복 확인</span></button>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											아이디*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_id" placeholder="아이디를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-compact-item btn_dup"><span>아이디 중복 확인</span></button>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											비밀번호*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_passwd" placeholder="비밀번호를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											회원 가입 상태
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="user_status">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_63_list" aria-autocomplete="list" aria-controls="rc_select_63_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_63"></span><span class="ant-select-selection-item" title="대기">대기</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											핸드폰
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_phone" placeholder="핸드폰을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											아이디 가입코드
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="is_member_join_id">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_64_list" aria-autocomplete="list" aria-controls="rc_select_64_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_64"></span><span class="ant-select-selection-item" title="불가">불가</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											회원분류
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="user_category">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_65_list" aria-autocomplete="list" aria-controls="rc_select_65_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_65"></span><span class="ant-select-selection-item" title="대기회원">대기회원</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											레벨
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="user_level">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_66_list" aria-autocomplete="list" aria-controls="rc_select_66_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_66"></span><span class="ant-select-selection-item" title="1">1</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											은행/예금주
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="account_bank" style="width: 160px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_67_list" aria-autocomplete="list" aria-controls="rc_select_67_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_67"></span><span class="ant-select-selection-placeholder">은행을 선택하세요.</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
											<input placeholder="예금주를 입력하세요." class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 160px;">
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											계좌번호/환전비번
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="account_number" placeholder="-제외" class="ant-input css-1x5bhkn ant-input-compact-item" type="text" value="" style="width: 130px;">
											</div>
											<div class="error_wrapper">
												<input name="withdraw_passwd" placeholder="환전 비밀번호" class="ant-input css-1x5bhkn ant-input-compact-item" type="text" value="" style="width: 130px;">
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											정산금 전환 여부
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="is_ac_conversion" style="width: 160px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_68_list" aria-autocomplete="list" aria-controls="rc_select_68_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_68"></span><span class="ant-select-selection-item" title="전환불가능">전환불가능</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											정산금 출금 여부
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="is_ac_exchange" style="width: 160px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_69_list" aria-autocomplete="list" aria-controls="rc_select_69_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_69"></span><span class="ant-select-selection-item" title="출금불가능">출금불가능</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item">
										<div class="form_item_label">
											회원전용<br>
											입금계좌
										</div>
										<div class="form_item_value_area column" style="gap: 3px;">
											<textarea name="personal_account" placeholder="전용 입금계좌정보가 비어있습니다" class="ant-input css-1x5bhkn" style="width: 500px; height: 80px;"></textarea>
											<p style="font-weight: bold;">
												* 즉, 환경설정 - 은행설정 에서 설정된 내용보다 우선합니다.
											</p>
											<p style="font-weight: bold;">
												* 이 칸을 비워놓으시면 은행설정에서 설정한 내용대로 적용됩니다.
											</p>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item">
										<div class="form_item_label">
											메모
										</div>
										<div class="form_item_value_area">
											<textarea name="user_comment" rows="10" class="ant-input css-1x5bhkn" style="width: 600px; height: 200px;"></textarea>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="ant-modal-footer">
					</div>
				</div>
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
			</div>

			 <div role="dialog" aria-labelledby=":r54:" aria-modal="true" class="ant-modal css-1x5bhkn modal_partner_statistics admin__modal" style="top: 0px; width: 900px; transform-origin: 1245px 435px;">
	<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
	</div>
	<div class="ant-modal-content">
		<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
		<div class="close_modal_icon_box">
			<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
		</div>
		</span></button>
		<div class="ant-modal-header">
			<div class="ant-modal-title" id=":r54:">
			</div>
		</div>
		<div class="ant-modal-body">
			<div class="title serif">
				총판 상세 관리 및 통계
			</div>
			<div class="filter_area">
				<div class="row">
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input readonly="" placeholder="시작일" size="12" autocomplete="off" value="2024-02-28">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input readonly="" placeholder="종료일" size="12" autocomplete="off" value="2024-02-28">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 121px; position: absolute;">
						</div>
						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					<div class="part">
						<div class="top_label">
							통계구분
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="1" checked=""><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>본인만</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="3"><span class="ant-radio-inner"></span></span><span>하부만</span></label>
						</div>
					</div>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn" style="margin-bottom: 15px;">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell money_balance ant-table-cell-ellipsis" title="보유머니" scope="col" style="text-align: center;">
											보유머니
										</th>
										<th class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="카지노/슬롯머니" scope="col" style="text-align: center;">
											카지노/슬롯머니
										</th>
										<th class="ant-table-cell point_balance ant-table-cell-ellipsis" title="보유포인트" scope="col" style="text-align: center;">
											보유포인트
										</th>
										<th class="ant-table-cell ac_balance ant-table-cell-ellipsis" title="보유정산금" scope="col" style="text-align: center;">
											보유정산금
										</th>
										<th class="ant-table-cell deposit_amount ant-table-cell-ellipsis" title="충전" scope="col" style="text-align: center;">
											충전
										</th>
										<th class="ant-table-cell withraw_amount ant-table-cell-ellipsis" title="환전" scope="col" style="text-align: center;">
											환전
										</th>
										<th class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="충전-환전" scope="col" style="text-align: center;">
											충전-환전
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="0">
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="9,990,550" style="text-align: center;">
											9,990,550
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="1,600" style="text-align: center;">
											1,600
										</td>
										<td class="ant-table-cell ac_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell deposit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell withraw_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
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
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell game_type ant-table-cell-ellipsis" title="게임타입" scope="col" style="text-align: center;">
											게임타입
										</th>
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="베팅금" scope="col" style="text-align: center;">
											베팅금
										</th>
										<th class="ant-table-cell win_amount ant-table-cell-ellipsis" title="당첨금" scope="col" style="text-align: center;">
											당첨금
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="프리매치">
										<td class="ant-table-cell game_type ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="380,000" style="text-align: center;">
											380,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="370,550" style="text-align: center;">
											370,550
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="9,450" style="text-align: center;">
											9,450
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="인플레이">
										<td class="ant-table-cell game_type ant-table-cell-ellipsis" title="인플레이" style="text-align: center;">
											인플레이
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="미니게임">
										<td class="ant-table-cell game_type ant-table-cell-ellipsis" title="미니게임" style="text-align: center;">
											미니게임
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="카지노">
										<td class="ant-table-cell game_type ant-table-cell-ellipsis" title="카지노" style="text-align: center;">
											카지노
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="슬롯">
										<td class="ant-table-cell game_type ant-table-cell-ellipsis" title="슬롯" style="text-align: center;">
											슬롯
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 total_row" data-row-key="합계">
										<td class="ant-table-cell game_type ant-table-cell-ellipsis" title="합계" style="text-align: center;">
											합계
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="380,000" style="text-align: center;">
											380,000
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="370,550" style="text-align: center;">
											370,550
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="9,450" style="text-align: center;">
											9,450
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
		<div class="ant-modal-footer">
		</div>
	</div>
	<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
	</div>
</div>

		<div role="dialog" aria-labelledby=":r56:" aria-modal="true" class="ant-modal css-1x5bhkn modal_fee_rate admin__modal" style="top: 0px; width: 1000px;">
	<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
	</div>
	<div class="ant-modal-content">
		<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
		<div class="close_modal_icon_box">
			<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
		</div>
		</span></button>
		<div class="ant-modal-header">
			<div class="ant-modal-title" id=":r56:">
			</div>
		</div>
		<div class="ant-modal-body">
			<form autocomplete="off" class="ant-form ant-form-horizontal css-1x5bhkn">
				<div class="title_wrap">
					<div class="label serif">
						<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span>야구(야구)
					</div>
				</div>
				<div class="big_fee_title">
					롤링
					<div class="form_summary">
						<div class="ant-space-compact css-1x5bhkn">
							<input type="number" class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-first-item" value="0" style="width: 50px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item btn_default"><span>일괄적용</span></button>
						</div>
					</div>
				</div>
				<table class="table_fee_box" style="margin-bottom: 10px;">
				<colgroup><col width="140"><col width="auto"></colgroup>
				<tbody>
				<tr>
					<th>
						프리매치
					</th>
					<td align="center">
						<div class="fee_label">
							1폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch1_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch1_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch1_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							2폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch2_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch2_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch2_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							3폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch3_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch3_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch3_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							4폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch4_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch4_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch4_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							5폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch5_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch5_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch5_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							6폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch6_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch6_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch6_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							7폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch7_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch7_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch7_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							8폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch8_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch8_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch8_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							9폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch9_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch9_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch9_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							10폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="prematch10_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_prematch10_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_prematch10_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
				</tr>
				<tr>
					<th>
						인플레이
					</th>
					<td align="center">
						<div class="fee_label">
							1폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay1_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay1_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay1_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							2폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay2_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay2_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay2_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							3폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay3_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay3_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay3_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							4폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay4_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay4_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay4_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							5폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay5_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay5_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay5_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							6폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay6_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay6_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay6_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							7폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay7_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay7_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay7_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							8폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay8_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay8_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay8_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							9폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay9_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay9_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay9_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							10폴
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="inplay10_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_inplay10_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_inplay10_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
				</tr>
				<tr>
					<th>
						미니게임<br>
						카지노/슬롯/기타
					</th>
					<td align="center">
						<div class="fee_label">
							키노
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="keno_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_keno_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_keno_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							사다리
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="ladder_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_ladder_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_ladder_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							파워볼
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="powerball_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_powerball_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_powerball_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							카지노
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="casino_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_casino_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_casino_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
					<td align="center">
						<div class="fee_label">
							슬롯
						</div>
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="slot_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_slot_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_slot_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
				</tr>
				</tbody>
				</table>
				<div class="text_desc" style="margin-bottom: 30px;">
					* 카지노/슬롯은 롤링 지급이 최대 15분 소요됩니다.<br>
					* 요율은 롤링 지급 시점으로 적용 됩니다
				</div>
				<div class="big_fee_title">
					루징/쉐어
					<div class="radio_group_jukjang_type">
						<div class="ant-radio-group ant-radio-group-outline ant-radio-group-large radio_types css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="1" checked=""><span class="ant-radio-inner"></span></span><span>루징</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>쉐어</span></label>
						</div>
					</div>
				</div>
				<table class="table_fee_box" style="width: 220px; margin-bottom: 10px;">
				<colgroup><col width="140"><col width="70"></colgroup>
				<tbody>
				<tr>
					<th>
						루징
					</th>
					<td align="center">
						<div class="ant-space-compact css-1x5bhkn ant-space-compact-vertical">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">요율</span><input type="number" name="jukjang_fee_rate" class="ant-input ant-input-sm css-1x5bhkn" value="0"></span></span>
							</div>
							<span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최소</span><input type="number" name="min_jukjang_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">최대</span><input type="number" name="max_jukjang_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1x5bhkn" value="100"></span></span>
						</div>
					</td>
				</tr>
				</tbody>
				</table>
				<div class="text_desc">
					* 루징 및 쉐어 정산금은 하부 회원의 입출금 시 즉시 반영됩니다.
				</div>
				<div class="form_center">
					<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary btn_put"><span>수정</span></button>
				</div>
			</form>
		</div>
		<div class="ant-modal-footer">
		</div>
	</div>
	<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
	</div>
</div>

		<div role="dialog" aria-labelledby=":r57:" aria-modal="true" class="ant-modal css-1x5bhkn modal_authority admin__modal" style="top: 0px; width: 500px; transform-origin: 1130px 436px;">
	<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
	</div>
	<div class="ant-modal-content">
		<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
		<div class="close_modal_icon_box">
			<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
		</div>
		</span></button>
		<div class="ant-modal-header">
			<div class="ant-modal-title" id=":r57:">
			</div>
		</div>
		<div class="ant-modal-body">
			<form class="ant-form ant-form-horizontal css-1x5bhkn">
				<div class="finish_button">
					<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
				</div>
				<div class="form_modal_wrapper">
					<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
						<div class="form_item_label">
							파트너 페이지 접속 가능 여부
						</div>
						<div class="form_item_value_area">
							<button name="is_partner_page" value="0" type="button" role="switch" aria-checked="false" class="ant-switch css-1x5bhkn">
							<div class="ant-switch-handle">
							</div>
							<span class="ant-switch-inner"><span class="ant-switch-inner-checked">가능</span><span class="ant-switch-inner-unchecked">불가능</span></span></button>
						</div>
					</div>
					<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
						<div class="form_item_label">
							하부 요율 변경 가능 여부
						</div>
						<div class="form_item_value_area">
							<button name="is_set_rate" value="0" type="button" role="switch" aria-checked="false" class="ant-switch css-1x5bhkn">
							<div class="ant-switch-handle">
							</div>
							<span class="ant-switch-inner"><span class="ant-switch-inner-checked">가능</span><span class="ant-switch-inner-unchecked">불가능</span></span></button>
						</div>
					</div>
					<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
						<div class="form_item_label">
							하부 연락처 보기 가능 여부
						</div>
						<div class="form_item_value_area">
							<button name="is_view_contact" value="0" type="button" role="switch" aria-checked="false" class="ant-switch css-1x5bhkn">
							<div class="ant-switch-handle">
							</div>
							<span class="ant-switch-inner"><span class="ant-switch-inner-checked">가능</span><span class="ant-switch-inner-unchecked">불가능</span></span></button>
						</div>
					</div>
					<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
						<div class="form_item_label">
							가입코드 관리 가능 여부
						</div>
						<div class="form_item_value_area">
							<button name="is_manage_joincode" value="0" type="button" role="switch" aria-checked="false" class="ant-switch css-1x5bhkn">
							<div class="ant-switch-handle">
							</div>
							<span class="ant-switch-inner"><span class="ant-switch-inner-checked">가능</span><span class="ant-switch-inner-unchecked">불가능</span></span></button>
						</div>
					</div>
				</div>
			</form>
		</div>
		<div class="ant-modal-footer">
		</div>
	</div>
	<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
	</div>
</div>

		</div>
	</div>
</div>

</body>
</html>
