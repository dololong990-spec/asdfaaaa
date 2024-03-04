<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_monitoring_memberActivity">
		<div class="title-area">
			<div class="title">
				회원(총판) 활동
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_611_list" aria-autocomplete="list" aria-controls="rc_select_611_list" value="" id="rc_select_611"></span><span class="ant-select-selection-placeholder">총판/가맹점 검색 및 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;">
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 200px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_612_list" aria-autocomplete="list" aria-controls="rc_select_612_list" readonly="" unselectable="on" value="" id="rc_select_612" style="opacity: 0;"></span><span class="ant-select-selection-item" title="닉네임">닉네임</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="검색어를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 210px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							회원분류
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="&quot;all&quot;" checked=""><span class="ant-radio-inner"></span></span><span>전체회원</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="&quot;loggedIn&quot;"><span class="ant-radio-inner"></span></span><span>현재 로그인 회원</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							최근활동
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;reg_date&quot;}"><span class="ant-radio-inner"></span></span><span>과거 우선</span></label><label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;reg_date&quot;}" checked=""><span class="ant-radio-inner"></span></span><span>최근 우선</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							회원상태
						</div>
						<div class="ant-checkbox-group filter_area_checkbox_group css-1x5bhkn">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="0" checked=""><span class="ant-checkbox-inner"></span></span><span>대기</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="10" checked=""><span class="ant-checkbox-inner"></span></span><span>정상</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="11" checked=""><span class="ant-checkbox-inner"></span></span><span>차단</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="12" checked=""><span class="ant-checkbox-inner"></span></span><span>보류</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							회원구분
						</div>
						<div class="ant-checkbox-group filter_area_checkbox_group css-1x5bhkn">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span><span>대기회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="2" checked=""><span class="ant-checkbox-inner"></span></span><span>무료회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="3" checked=""><span class="ant-checkbox-inner"></span></span><span>유료회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="4" checked=""><span class="ant-checkbox-inner"></span></span><span>VIP회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="5" checked=""><span class="ant-checkbox-inner"></span></span><span>테스트</span></label>
						</div>
					</div>
				</div>
				<div class="btn_logout_wrapper">
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>접속 회원 강제 로그아웃</span></button>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-ping-right ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 80px;"><col style="width: 100px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 160px;"><col style="width: 295px;"><col style="width: 140px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 110px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell domain_list ant-table-cell-ellipsis" title="소속 도메인" scope="col" style="text-align: center;">
											소속 도메인
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell user_name ant-table-cell-ellipsis" title="이름" scope="col" style="text-align: center;">
											이름
										</th>
										<th class="ant-table-cell log_title ant-table-cell-ellipsis" title="위치" scope="col" style="text-align: center;">
											위치
										</th>
										<th class="ant-table-cell log_detail ant-table-cell-ellipsis" title="로그" scope="col" style="text-align: center;">
											로그
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="최근활동" scope="col" style="text-align: center;">
											최근활동
										</th>
										<th class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="아이피" scope="col" style="text-align: center;">
											아이피
										</th>
										<th class="ant-table-cell country_code ant-table-cell-ellipsis" title="접속지역" scope="col" style="text-align: center;">
											접속지역
										</th>
										<th class="ant-table-cell user_agent ant-table-cell-ellipsis" title="OS" scope="col" style="text-align: center;">
											OS
										</th>
										<th class="ant-table-cell user_agent ant-table-cell-ellipsis" title="브라우저" scope="col" style="text-align: center;">
											브라우저
										</th>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7200">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7200" style="text-align: center;">
											7200
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1" class="modal_member_trigger" style="cursor: pointer;">xpfl1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1" class="modal_member_trigger" style="cursor: pointer;">테리1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="테리일" style="text-align: center;">
											테리일
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="고객센터_문의" style="text-align: center;">
											고객센터_문의
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"customer_service_content":"입금 계좌 문의"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:40:34 " style="text-align: center;">
											2024-02-26 18:40:34
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7199">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7199" style="text-align: center;">
											7199
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1" class="modal_member_trigger" style="cursor: pointer;">xpfl1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1" class="modal_member_trigger" style="cursor: pointer;">테리1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="테리일" style="text-align: center;">
											테리일
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="고객센터_문의" style="text-align: center;">
											고객센터_문의
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"customer_service_content":"입금 계좌 문의"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:39:18 " style="text-align: center;">
											2024-02-26 18:39:18
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7198">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7198" style="text-align: center;">
											7198
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1" class="modal_member_trigger" style="cursor: pointer;">xpfl1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1" class="modal_member_trigger" style="cursor: pointer;">테리1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="테리일" style="text-align: center;">
											테리일
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"xpfl1","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:39:14 " style="text-align: center;">
											2024-02-26 18:39:14
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7178">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7178" style="text-align: center;">
											7178
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="color: rgb(40, 30, 11); background: rgb(255, 165, 0); text-align: center;">
											<span title="wontest" class="modal_member_trigger" style="cursor: pointer;">wontest</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="color: rgb(40, 30, 11); background: rgb(255, 165, 0); text-align: center;">
											<span title="원테스트" class="modal_member_trigger" style="cursor: pointer;">원테스트</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="원테" style="text-align: center;">
											원테
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"wontest","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:17:17 " style="text-align: center;">
											2024-02-26 17:17:17
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/android.e5e5ed7e75faccda92c9a145aff3a91c.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7147">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7147" style="text-align: center;">
											7147
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1" class="modal_member_trigger" style="cursor: pointer;">xpfl1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1" class="modal_member_trigger" style="cursor: pointer;">테리1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="테리일" style="text-align: center;">
											테리일
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="머니_충환전_신청" style="text-align: center;">
											머니_충환전_신청
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"amount":10000},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 13:21:45 " style="text-align: center;">
											2024-02-26 13:21:45
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7146">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7146" style="text-align: center;">
											7146
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xpfl1" class="modal_member_trigger" style="cursor: pointer;">xpfl1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1" class="modal_member_trigger" style="cursor: pointer;">테리1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="테리일" style="text-align: center;">
											테리일
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"xpfl1","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 13:21:28 " style="text-align: center;">
											2024-02-26 13:21:28
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7131">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7131" style="text-align: center;">
											7131
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":5000,"folder_list":[{"base":"56.5","name":"오버","odds":1.85,"market_info_no":3245,"game_history_id":"203187610","game_history_no":8783409,"sports_category_no":3,"game_option_history_no":1112155526}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 09:31:04 " style="text-align: center;">
											2024-02-26 09:31:04
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7130">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7130" style="text-align: center;">
											7130
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":10000,"folder_list":[{"base":"24.0","name":"오버","odds":1.64,"market_info_no":3246,"game_history_id":"203187610","game_history_no":8783409,"sports_category_no":3,"game_option_history_no":1113722188}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 09:30:15 " style="text-align: center;">
											2024-02-26 09:30:15
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7129">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7129" style="text-align: center;">
											7129
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":5000,"folder_list":[{"base":"4.5","name":"오버","odds":1.06,"market_info_no":7220,"game_history_id":"203427180","game_history_no":9097462,"sports_category_no":7,"game_option_history_no":1109020320}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:58 " style="text-align: center;">
											2024-02-26 07:44:58
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7128">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7128" style="text-align: center;">
											7128
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":5000,"folder_list":[{"base":"13.5","name":"오버","odds":1.23,"market_info_no":7205,"game_history_id":"203427180","game_history_no":9097462,"sports_category_no":7,"game_option_history_no":1105826470}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:52 " style="text-align: center;">
											2024-02-26 07:44:52
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7127">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7127" style="text-align: center;">
											7127
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":5000,"folder_list":[{"base":"-200.0","name":"Marina Melnikova","odds":2.23,"market_info_no":7201,"game_history_id":"203427180","game_history_no":9097462,"sports_category_no":7,"game_option_history_no":1105636049}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:41 " style="text-align: center;">
											2024-02-26 07:44:41
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7126">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7126" style="text-align: center;">
											7126
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":5000,"folder_list":[{"base":"-200.0","name":"Rebecca Sramkova","odds":1.42,"market_info_no":7201,"game_history_id":"203427180","game_history_no":9097462,"sports_category_no":7,"game_option_history_no":1105636050}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:37 " style="text-align: center;">
											2024-02-26 07:44:37
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7125">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7125" style="text-align: center;">
											7125
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":5000,"folder_list":[{"base":"-200.0","name":"Rebecca Sramkova","odds":1.66,"market_info_no":7201,"game_history_id":"203427180","game_history_no":9097462,"sports_category_no":7,"game_option_history_no":1105636050}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:34 " style="text-align: center;">
											2024-02-26 07:44:34
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7123">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7123" style="text-align: center;">
											7123
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":10,"bet_amount":5000,"folder_list":[{"base":-200,"name":"Sebastian Korda","odds":1.34,"market_info_no":7101,"game_history_no":8783447,"sports_category_no":7,"game_option_history_no":1031944090}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:07 " style="text-align: center;">
											2024-02-26 07:44:07
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7122">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7122" style="text-align: center;">
											7122
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":10,"bet_amount":5000,"folder_list":[{"base":-200,"name":"Pavel Kotov","odds":3.29,"market_info_no":7101,"game_history_no":8783447,"sports_category_no":7,"game_option_history_no":1031944089}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:44:03 " style="text-align: center;">
											2024-02-26 07:44:03
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7116">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7116" style="text-align: center;">
											7116
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":5000,"folder_list":[{"base":"-1.5","name":"필라델피아 플라이어스","odds":1.24,"market_info_no":5203,"game_history_id":"203076230","game_history_no":8783175,"sports_category_no":5,"game_option_history_no":1105680761}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:42:47 " style="text-align: center;">
											2024-02-26 07:42:47
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7115">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7115" style="text-align: center;">
											7115
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":5000,"folder_list":[{"base":"-200.0","name":"피츠버그 펭귄즈","odds":2.47,"market_info_no":5202,"game_history_id":"203076230","game_history_no":8783175,"sports_category_no":5,"game_option_history_no":1105672010}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:42:39 " style="text-align: center;">
											2024-02-26 07:42:39
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7113">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7113" style="text-align: center;">
											7113
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":50000,"folder_list":[{"base":"-6.5","name":"시카고 컵스","odds":2.54,"market_info_no":2202,"game_history_id":"203368930","game_history_no":8851299,"sports_category_no":2,"game_option_history_no":1110173409}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:41:45 " style="text-align: center;">
											2024-02-26 07:41:45
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7112">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7112" style="text-align: center;">
											7112
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":55000,"folder_list":[{"base":"-4.5","name":"시애틀","odds":1.34,"market_info_no":2202,"game_history_id":"203368931","game_history_no":8851304,"sports_category_no":2,"game_option_history_no":1108986219}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:41:41 " style="text-align: center;">
											2024-02-26 07:41:41
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7111">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7111" style="text-align: center;">
											7111
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="배팅_실행" style="text-align: center;">
											배팅_실행
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"game_type":1,"plan_type":30,"bet_amount":10000,"folder_list":[{"base":"-4.5","name":"클리블랜드 가디언스","odds":3.27,"market_info_no":2202,"game_history_id":"203368931","game_history_no":8851304,"sports_category_no":2,"game_option_history_no":1108986220}],"game_info_no":1},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 07:41:32 " style="text-align: center;">
											2024-02-26 07:41:32
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/chrome.e49fac630f2fb3b5f428.png" alt="Chrome" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="강제 로그아웃" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>강제 로그아웃</span></button>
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
							<li title="161" class="ant-pagination-item ant-pagination-item-161" tabindex="0"><a rel="nofollow">161</a></li>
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