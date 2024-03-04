<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_setting_domain">
		<div class="title-area">
			<div class="title">
				도메인설정
			</div>
		</div>
		<div class="content-area">
			<div class="content_button_area">
				<div class="btn_area">
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button" style="cursor: pointer;"><span>추가하기</span></button>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col class="ant-table-selection-col"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell ant-table-selection-column" scope="col">
											<div class="radio_domain_selector_title">
												도메인 별 유저
											</div>
										</th>
										<th class="ant-table-cell domain_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell domain_name ant-table-cell-ellipsis" title="도메인" scope="col" style="text-align: center;">
											도메인
										</th>
										<th class="ant-table-cell is_active ant-table-cell-ellipsis" title="사용여부" scope="col" style="text-align: center;">
											사용여부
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1">
										<td class="ant-table-cell ant-table-selection-column">
											<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio"><span class="ant-radio-inner"></span></span></label>
										</td>
										<td class="ant-table-cell domain_info_no ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
											topclass
										</td>
										<td class="ant-table-cell is_active ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked"></span><span class="ant-switch-inner-unchecked"></span></span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" style="cursor: pointer;"><span>유저등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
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
			<div class="domain_user">
				<div class="title">
					도메인 별 유저
				</div>
				<div class="filter_area">
					<div class="row">
						<input placeholder="검색어를 입력해주세요.(아이디,닉네임,예금주,회원번호)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 300px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
					</div>
				</div>
				<div class="ant-table-wrapper css-1x5bhkn">
					<div class="ant-spin-nested-loading css-1x5bhkn">
						<div class="ant-spin-container">
							<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
								<div class="ant-table-container">
									<div class="ant-table-content" style="overflow: auto hidden;">
										<table style="width: auto; min-width: 100%; table-layout: fixed;">
										<colgroup><col style="width: 60px;"><col style="width: 120px;"><col style="width: 120px;"><col style="width: 60px;"><col style="width: 80px;"><col style="width: 120px;"><col style="width: 120px;"></colgroup>
										<thead class="ant-table-thead">
										<tr>
											<th class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
												No
											</th>
											<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
												아이디
											</th>
											<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
												닉네임
											</th>
											<th class="ant-table-cell user_level ant-table-cell-ellipsis" title="레벨" scope="col" style="text-align: center;">
												레벨
											</th>
											<th class="ant-table-cell user_category ant-table-cell-ellipsis" title="회원구분" scope="col" style="text-align: center;">
												회원구분
											</th>
											<th class="ant-table-cell domain_name ant-table-cell-ellipsis" title="도메인" scope="col" style="text-align: center;">
												도메인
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
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="1">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="k1" style="text-align: center;">
												k1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="k1닉네임" style="text-align: center;">
												k1닉네임
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="2">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="2" style="text-align: center;">
												2
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="imblack" style="text-align: center;">
												imblack
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="블랙위도우" style="text-align: center;">
												블랙위도우
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="3">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="3" style="text-align: center;">
												3
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
												xpfl1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="테리1" style="text-align: center;">
												테리1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="4">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="4" style="text-align: center;">
												4
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="k2" style="text-align: center;">
												k2
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="k2" style="text-align: center;">
												k2
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="2" style="text-align: center;">
												2
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="5">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="5" style="text-align: center;">
												5
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="wontest" style="text-align: center;">
												wontest
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="원테스트" style="text-align: center;">
												원테스트
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="6">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="6" style="text-align: center;">
												6
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl2" style="text-align: center;">
												xpfl2
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="테리2" style="text-align: center;">
												테리2
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="테스트" style="text-align: center;">
												<span class="">테스트</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="7">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="7" style="text-align: center;">
												7
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="stest1" style="text-align: center;">
												stest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="stest1" style="text-align: center;">
												stest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="8">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="8" style="text-align: center;">
												8
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="testH" style="text-align: center;">
												testH
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="testH" style="text-align: center;">
												testH
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="9">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="9" style="text-align: center;">
												9
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="test11" style="text-align: center;">
												test11
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="test11" style="text-align: center;">
												test11
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="10">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="10" style="text-align: center;">
												10
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="test22" style="text-align: center;">
												test22
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="test22" style="text-align: center;">
												test22
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="11">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="11" style="text-align: center;">
												11
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="atest1" style="text-align: center;">
												atest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="atest1" style="text-align: center;">
												atest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="12">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="12" style="text-align: center;">
												12
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="btest1" style="text-align: center;">
												btest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="btest1" style="text-align: center;">
												btest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="13">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="13" style="text-align: center;">
												13
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="ctest1" style="text-align: center;">
												ctest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="ctest1" style="text-align: center;">
												ctest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="14">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="14" style="text-align: center;">
												14
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="dtest1" style="text-align: center;">
												dtest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="dtest1" style="text-align: center;">
												dtest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="15">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="15" style="text-align: center;">
												15
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="atest11" style="text-align: center;">
												atest11
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="atest11" style="text-align: center;">
												atest11
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="16">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="16" style="text-align: center;">
												16
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="btest11" style="text-align: center;">
												btest11
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="btest11" style="text-align: center;">
												btest11
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="17">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="17" style="text-align: center;">
												17
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="ctest11" style="text-align: center;">
												ctest11
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="ctest11" style="text-align: center;">
												ctest11
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="18">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="18" style="text-align: center;">
												18
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="dtest11" style="text-align: center;">
												dtest11
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="dtest11" style="text-align: center;">
												dtest11
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="34">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="34" style="text-align: center;">
												34
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="k6" style="text-align: center;">
												k6
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="k6" style="text-align: center;">
												k6
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="35">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="35" style="text-align: center;">
												35
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="k7" style="text-align: center;">
												k7
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="k7" style="text-align: center;">
												k7
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="36">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="36" style="text-align: center;">
												36
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="dddd111" style="text-align: center;">
												dddd111
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="dddd111" style="text-align: center;">
												dddd111
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="37">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="37" style="text-align: center;">
												37
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="etest1" style="text-align: center;">
												etest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="etest1" style="text-align: center;">
												etest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="38">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="38" style="text-align: center;">
												38
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="etest11" style="text-align: center;">
												etest11
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="etest11" style="text-align: center;">
												etest11
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="39">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="39" style="text-align: center;">
												39
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="ftest1" style="text-align: center;">
												ftest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="ftest1" style="text-align: center;">
												ftest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="40">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="40" style="text-align: center;">
												40
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="gtest1" style="text-align: center;">
												gtest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="gtest1" style="text-align: center;">
												gtest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="41">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="41" style="text-align: center;">
												41
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="htest1" style="text-align: center;">
												htest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="htest1" style="text-align: center;">
												htest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="42">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="42" style="text-align: center;">
												42
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="itest1" style="text-align: center;">
												itest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="itest1" style="text-align: center;">
												itest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="43">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="43" style="text-align: center;">
												43
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="jtest1" style="text-align: center;">
												jtest1
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="jtest1" style="text-align: center;">
												jtest1
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="44">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="44" style="text-align: center;">
												44
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="ftest2" style="text-align: center;">
												ftest2
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="ftest2" style="text-align: center;">
												ftest2
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
											</td>
										</tr>
										<tr class="ant-table-row ant-table-row-level-0" data-row-key="45">
											<td class="ant-table-cell user_domain_no ant-table-cell-ellipsis" title="45" style="text-align: center;">
												45
											</td>
											<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="gtest2" style="text-align: center;">
												gtest2
											</td>
											<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="gtest2" style="text-align: center;">
												gtest2
											</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
												1
											</td>
											<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
												<span class="color_gray">대기</span>
											</td>
											<td class="ant-table-cell domain_name ant-table-cell-ellipsis" title="topclass" style="text-align: center;">
												topclass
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