<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_monitoring_adminActivity">
		<div class="title-area">
			<div class="title">
				관리자 활동
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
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
					<input placeholder="검색어를 입력해주세요.(아이디)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 80px;"><col style="width: 140px;"><col style="width: 160px;"><col style="width: 120px;"><col style="width: 140px;"><col style="width: 295px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell log_title ant-table-cell-ellipsis" title="위치" scope="col" style="text-align: center;">
											위치
										</th>
										<th class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="아이피" scope="col" style="text-align: center;">
											아이피
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="활동시각" scope="col" style="text-align: center;">
											활동시각
										</th>
										<th class="ant-table-cell log_detail ant-table-cell-ellipsis" title="로그" scope="col" style="text-align: center;">
											로그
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7204">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7204" style="text-align: center;">
											7204
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="시스템_설정_수정" style="text-align: center;">
											시스템_설정_수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:47:41 " style="text-align: center;">
											2024-02-26 18:47:41
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":[{"key":"config_site","value":"{\"site_name\":\"TOPCLASS \",\"is_payback\":\"1\",\"telegram_id\":\"eggs777com\",\"deposit_unit\":\"1000\",\"kakaotalk_id\":\"kakaotest\",\"is_line_notice\":\"1\",\"is_site_acitve\":\"1\",\"withdrawal_unit\":\"1000\",\"payback_end_date\":\"2024-01-31\",\"min_deposit_amount\":\"10000\",\"payback_start_date\":\"2024-01-01\",\"line_notice_content\":\"안녕하세요 TOPCLASS 데모사이트 입니다. (수정금지)\",\"manager_free_member\":\"1\",\"min_withdraw_amount\":\"10000\",\"site_disable_notice\":\"안녕하세요 현재 시스템 점검중입니다. \\n잠시만 기다려주세요.\\n\\n\",\"telegram_banner_type\":\"1\",\"withdrawal_time_limit\":\"0\",\"manager_free_member_date\":\"2023-11-03\",\"today_exchange_max_count\":\"0\",\"deposit_money_check_bonus\":\"0\",\"today_exchange_max_amount\":\"0\",\"is_convert_currency_exchange\":\"0\",\"one_time_exchange_max_amount\":\"0\",\"is_deposit_betting_check_bonus\":\"0\",\"is_every_charge_exchange_check_bonus\":\"0\",\"is_first_charge_exchange_check_bonus\":\"0\",\"telegram_banner_image\":\"&lt;p&gt;&lt;br&gt;&lt;/p&gt;\",\"telegram_notice_id\":\"notice_test1\",\"telegram_notice_banner_type\":\"1\"}"},{"key":"is_partner_button","value":"1"},{"key":"default_deposit_type","value":"1"}],"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7203">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7203" style="text-align: center;">
											7203
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:45:30 " style="text-align: center;">
											2024-02-26 18:45:30
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"xpfl777","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7202">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7202" style="text-align: center;">
											7202
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="고객센터_문의답변_보류처리" style="text-align: center;">
											고객센터_문의답변_보류처리
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:40:53 " style="text-align: center;">
											2024-02-26 18:40:53
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"reply_content":"2"},"path":{},"query":{"customer_service_no":"44"}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7201">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7201" style="text-align: center;">
											7201
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="고객센터_문의답변_보류처리" style="text-align: center;">
											고객센터_문의답변_보류처리
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:40:49 " style="text-align: center;">
											2024-02-26 18:40:49
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"reply_content":"1"},"path":{},"query":{"customer_service_no":"43"}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7197">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7197" style="text-align: center;">
											7197
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="회원수정" style="text-align: center;">
											회원수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:39:08 " style="text-align: center;">
											2024-02-26 18:39:08
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"deposit_type":1},"path":{},"query":{"user_info_no":"103"}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7196">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7196" style="text-align: center;">
											7196
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="시스템_설정_수정" style="text-align: center;">
											시스템_설정_수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:38:29 " style="text-align: center;">
											2024-02-26 18:38:29
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":[{"key":"config_bank","value":"[{\"user_level\":\"1\",\"content\":\"계좌번호 :1123123\",\"user_info_no\":2008,\"id\":\"bc13eedc-95c7-43af-8a3b-c54d78154fd3\"},{\"user_level\":\"1\",\"content\":\"계좌번호 :111\",\"user_info_no\":2154,\"id\":\"1a3a13f6-b2c1-4fe4-b0b2-3392d9e4a0af\"},{\"user_level\":1,\"content\":\"계좌번호 : 1111\",\"user_info_no\":224,\"id\":\"f8cd4046-d117-4128-b83c-fee82ca9d3d6\"},{\"user_level\":\"1\",\"content\":\"계좌번호 : 11\",\"user_info_no\":103,\"id\":\"d6d6a87c-fe6d-4699-8bb3-422591f86eb0\"}]"}],"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7195">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7195" style="text-align: center;">
											7195
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="104.234.140.89" style="text-align: center;">
											104.234.140.89
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:32:52 " style="text-align: center;">
											2024-02-26 18:32:52
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"admin","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/edge.93bd9f7a918bbb14296c.png" alt="Edge" style="width: 15px; height: 15px;">
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7194">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7194" style="text-align: center;">
											7194
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 18:31:55 " style="text-align: center;">
											2024-02-26 18:31:55
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"admin","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7186">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7186" style="text-align: center;">
											7186
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="시스템_설정_수정" style="text-align: center;">
											시스템_설정_수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="104.234.140.136" style="text-align: center;">
											104.234.140.136
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:34:52 " style="text-align: center;">
											2024-02-26 17:34:52
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":[{"key":"config_site","value":"{\"site_name\":\"TOPCLASS \",\"is_payback\":\"1\",\"telegram_id\":\"eggs777com\",\"deposit_unit\":\"1000\",\"kakaotalk_id\":\"kakaotest\",\"is_line_notice\":\"1\",\"is_site_acitve\":\"1\",\"withdrawal_unit\":\"1000\",\"payback_end_date\":\"2024-01-31\",\"min_deposit_amount\":\"10000\",\"payback_start_date\":\"2024-01-01\",\"line_notice_content\":\"안녕하세요 TOPCLASS 데모사이트 입니다. (수정금지)\",\"manager_free_member\":\"1\",\"min_withdraw_amount\":\"10000\",\"site_disable_notice\":\"안녕하세요 현재 시스템 점검중입니다. \\n잠시만 기다려주세요.\\n\\n\",\"telegram_banner_type\":\"1\",\"withdrawal_time_limit\":\"0\",\"manager_free_member_date\":\"2023-11-03\",\"today_exchange_max_count\":\"0\",\"deposit_money_check_bonus\":\"0\",\"today_exchange_max_amount\":\"0\",\"is_convert_currency_exchange\":\"0\",\"one_time_exchange_max_amount\":\"0\",\"is_deposit_betting_check_bonus\":\"0\",\"is_every_charge_exchange_check_bonus\":\"0\",\"is_first_charge_exchange_check_bonus\":\"0\",\"telegram_banner_image\":\"&lt;p&gt;&lt;br&gt;&lt;/p&gt;\",\"telegram_notice_id\":\"notice_test\",\"telegram_notice_banner_type\":\"1\"}"},{"key":"is_partner_button","value":"1"},{"key":"default_deposit_type","value":"1"}],"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/edge.93bd9f7a918bbb14296c.png" alt="Edge" style="width: 15px; height: 15px;">
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7185">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7185" style="text-align: center;">
											7185
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="104.234.140.108" style="text-align: center;">
											104.234.140.108
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:17:34 " style="text-align: center;">
											2024-02-26 17:17:34
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"admin","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/edge.93bd9f7a918bbb14296c.png" alt="Edge" style="width: 15px; height: 15px;">
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7183">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7183" style="text-align: center;">
											7183
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="104.234.140.103" style="text-align: center;">
											104.234.140.103
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:17:28 " style="text-align: center;">
											2024-02-26 17:17:28
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"admin","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/edge.93bd9f7a918bbb14296c.png" alt="Edge" style="width: 15px; height: 15px;">
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7181">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7181" style="text-align: center;">
											7181
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="104.234.140.103" style="text-align: center;">
											104.234.140.103
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:17:27 " style="text-align: center;">
											2024-02-26 17:17:27
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"admin","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/edge.93bd9f7a918bbb14296c.png" alt="Edge" style="width: 15px; height: 15px;">
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7179">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7179" style="text-align: center;">
											7179
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="104.234.140.103" style="text-align: center;">
											104.234.140.103
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:17:22 " style="text-align: center;">
											2024-02-26 17:17:22
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"admin","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/edge.93bd9f7a918bbb14296c.png" alt="Edge" style="width: 15px; height: 15px;">
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7175">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7175" style="text-align: center;">
											7175
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="회원등록" style="text-align: center;">
											회원등록
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:15:44 " style="text-align: center;">
											2024-02-26 17:15:44
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"user_id":"test123","user_name":"test123","user_level":1,"user_phone":"","user_passwd":"1","user_status":10,"account_bank":"","deposit_link":"","deposit_type":1,"user_comment":"","account_owner":"","division_type":1,"user_category":1,"user_nickname":"test123","account_number":"","domain_info_no":1,"is_ac_exchange":0,"join_partner_id":"","withdraw_passwd":"","is_ac_conversion":0,"personal_account":"","is_member_join_id":0},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
										</td>
										<td class="ant-table-cell country_code ant-table-cell-ellipsis" style="text-align: center;">
											<span class="fi fi-xx" style="width: 20px; height: 15px; min-width: 20px;"></span>(알 수 없음)
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/microsoft.63fc85efa9ef13156d1551b55101717e.svg" alt="Search" style="width: 15px; height: 15px;">
										</td>
										<td class="ant-table-cell user_agent ant-table-cell-ellipsis" style="text-align: center;">
											<img src="./ADMINISTRATOR_files/browser_etc.b4be748b561d3f736c33.png" alt="Whale" style="width: 15px; height: 15px;">
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7174">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7174" style="text-align: center;">
											7174
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="시스템_설정_수정" style="text-align: center;">
											시스템_설정_수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:12:38 " style="text-align: center;">
											2024-02-26 17:12:38
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":[{"key":"config_site","value":"{\"site_name\":\"TOPCLASS \",\"is_payback\":\"1\",\"telegram_id\":\"eggs777com\",\"deposit_unit\":\"1000\",\"kakaotalk_id\":\"kakaotest\",\"is_line_notice\":\"1\",\"is_site_acitve\":\"1\",\"withdrawal_unit\":\"1000\",\"payback_end_date\":\"2024-01-31\",\"min_deposit_amount\":\"10000\",\"payback_start_date\":\"2024-01-01\",\"line_notice_content\":\"안녕하세요 TOPCLASS 데모사이트 입니다. (수정금지)\",\"manager_free_member\":\"1\",\"min_withdraw_amount\":\"10000\",\"site_disable_notice\":\"안녕하세요 현재 시스템 점검중입니다. \\n잠시만 기다려주세요.\\n\\n\",\"telegram_banner_type\":\"1\",\"withdrawal_time_limit\":\"0\",\"manager_free_member_date\":\"2023-11-03\",\"today_exchange_max_count\":\"0\",\"deposit_money_check_bonus\":\"0\",\"today_exchange_max_amount\":\"0\",\"is_convert_currency_exchange\":\"0\",\"one_time_exchange_max_amount\":\"0\",\"is_deposit_betting_check_bonus\":\"0\",\"is_every_charge_exchange_check_bonus\":\"0\",\"is_first_charge_exchange_check_bonus\":\"0\",\"telegram_banner_image\":\"&lt;p&gt;&lt;br&gt;&lt;/p&gt;\",\"telegram_notice_id\":\"notice_test\",\"telegram_notice_banner_type\":\"1\"}"},{"key":"is_partner_button","value":"0"},{"key":"default_deposit_type","value":"1"}],"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7173">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7173" style="text-align: center;">
											7173
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="시스템_설정_수정" style="text-align: center;">
											시스템_설정_수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:09:11 " style="text-align: center;">
											2024-02-26 17:09:11
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":[{"key":"config_site","value":"{\"site_name\":\"TOPCLASS \",\"is_payback\":\"1\",\"telegram_id\":\"eggs777com\",\"deposit_unit\":\"1000\",\"kakaotalk_id\":\"kakaotest\",\"is_line_notice\":\"1\",\"is_site_acitve\":\"1\",\"withdrawal_unit\":\"1000\",\"payback_end_date\":\"2024-01-31\",\"min_deposit_amount\":\"10000\",\"payback_start_date\":\"2024-01-01\",\"line_notice_content\":\"안녕하세요 TOPCLASS 데모사이트 입니다. (수정금지)\",\"manager_free_member\":\"1\",\"min_withdraw_amount\":\"10000\",\"site_disable_notice\":\"안녕하세요 현재 시스템 점검중입니다. \\n잠시만 기다려주세요.\\n\\n\",\"telegram_banner_type\":\"1\",\"withdrawal_time_limit\":\"0\",\"manager_free_member_date\":\"2023-11-03\",\"today_exchange_max_count\":\"0\",\"deposit_money_check_bonus\":\"0\",\"today_exchange_max_amount\":\"0\",\"is_convert_currency_exchange\":\"0\",\"one_time_exchange_max_amount\":\"0\",\"is_deposit_betting_check_bonus\":\"0\",\"is_every_charge_exchange_check_bonus\":\"0\",\"is_first_charge_exchange_check_bonus\":\"0\",\"telegram_banner_image\":\"&lt;p&gt;&lt;br&gt;&lt;/p&gt;\",\"telegram_notice_id\":\"test\",\"telegram_notice_banner_type\":\"1\"}"},{"key":"is_partner_button","value":"0"},{"key":"default_deposit_type","value":"1"}],"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7172">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7172" style="text-align: center;">
											7172
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="시스템_설정_수정" style="text-align: center;">
											시스템_설정_수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 17:08:53 " style="text-align: center;">
											2024-02-26 17:08:53
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":[{"key":"config_site","value":"{\"site_name\":\"TOPCLASS \",\"is_payback\":\"1\",\"telegram_id\":\"eggs777com\",\"deposit_unit\":\"1000\",\"kakaotalk_id\":\"\",\"is_line_notice\":\"1\",\"is_site_acitve\":\"1\",\"withdrawal_unit\":\"1000\",\"payback_end_date\":\"2024-01-31\",\"min_deposit_amount\":\"10000\",\"payback_start_date\":\"2024-01-01\",\"line_notice_content\":\"안녕하세요 TOPCLASS 데모사이트 입니다. (수정금지)\",\"manager_free_member\":\"1\",\"min_withdraw_amount\":\"10000\",\"site_disable_notice\":\"안녕하세요 현재 시스템 점검중입니다. \\n잠시만 기다려주세요.\\n\\n\",\"telegram_banner_type\":\"1\",\"withdrawal_time_limit\":\"0\",\"manager_free_member_date\":\"2023-11-03\",\"today_exchange_max_count\":\"0\",\"deposit_money_check_bonus\":\"0\",\"today_exchange_max_amount\":\"0\",\"is_convert_currency_exchange\":\"0\",\"one_time_exchange_max_amount\":\"0\",\"is_deposit_betting_check_bonus\":\"0\",\"is_every_charge_exchange_check_bonus\":\"0\",\"is_first_charge_exchange_check_bonus\":\"0\",\"telegram_banner_image\":\"&lt;p&gt;&lt;br&gt;&lt;/p&gt;\",\"telegram_notice_id\":\"test\",\"telegram_notice_banner_type\":\"1\"}"},{"key":"is_partner_button","value":"0"},{"key":"default_deposit_type","value":"1"}],"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7171">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7171" style="text-align: center;">
											7171
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="22test" style="text-align: center;">
											22test
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="로그인" style="text-align: center;">
											로그인
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="111.171.106.117" style="text-align: center;">
											111.171.106.117
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 16:44:02 " style="text-align: center;">
											2024-02-26 16:44:02
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":{"username":"22test","client_id":"63915f46-0e75-4cb2-b229-1fd1c8d370a5"},"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7170">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7170" style="text-align: center;">
											7170
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="시스템_설정_수정" style="text-align: center;">
											시스템_설정_수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 16:10:05 " style="text-align: center;">
											2024-02-26 16:10:05
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":[{"key":"config_site","value":"{\"site_name\":\"TOPCLASS \",\"is_payback\":\"1\",\"telegram_id\":\"eggs777com\",\"deposit_unit\":\"1000\",\"kakaotalk_id\":\"\",\"is_line_notice\":\"1\",\"is_site_acitve\":\"1\",\"withdrawal_unit\":\"1000\",\"payback_end_date\":\"2024-01-31\",\"min_deposit_amount\":\"10000\",\"payback_start_date\":\"2024-01-01\",\"line_notice_content\":\"안녕하세요 TOPCLASS 데모사이트 입니다. (수정금지)\",\"manager_free_member\":\"1\",\"min_withdraw_amount\":\"10000\",\"site_disable_notice\":\"안녕하세요 현재 시스템 점검중입니다. \\n잠시만 기다려주세요.\\n\\n\",\"telegram_banner_type\":\"1\",\"withdrawal_time_limit\":\"0\",\"manager_free_member_date\":\"2023-11-03\",\"today_exchange_max_count\":\"0\",\"deposit_money_check_bonus\":\"0\",\"today_exchange_max_amount\":\"0\",\"is_convert_currency_exchange\":\"0\",\"one_time_exchange_max_amount\":\"0\",\"is_deposit_betting_check_bonus\":\"0\",\"is_every_charge_exchange_check_bonus\":\"0\",\"is_first_charge_exchange_check_bonus\":\"0\",\"telegram_banner_image\":\"&lt;p&gt;&lt;br&gt;&lt;/p&gt;\"}"},{"key":"is_partner_button","value":"0"},{"key":"default_deposit_type","value":"1"}],"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7169">
										<td class="ant-table-cell activity_log_no ant-table-cell-ellipsis" title="7169" style="text-align: center;">
											7169
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell log_title ant-table-cell-ellipsis" title="시스템_설정_수정" style="text-align: center;">
											시스템_설정_수정
										</td>
										<td class="ant-table-cell remote_ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 16:09:37 " style="text-align: center;">
											2024-02-26 16:09:37
										</td>
										<td class="ant-table-cell log_detail ant-table-cell-ellipsis" style="text-align: center;">
											<div class="log_detail_wrap">
												<div class="value">
													{"body":[{"key":"config_site","value":"{\"site_name\":\"TOPCLASS \",\"is_payback\":\"1\",\"telegram_id\":\"eggs777com\",\"deposit_unit\":\"1000\",\"kakaotalk_id\":\"\",\"is_line_notice\":\"1\",\"is_site_acitve\":\"1\",\"withdrawal_unit\":\"1000\",\"payback_end_date\":\"2024-01-31\",\"min_deposit_amount\":\"10000\",\"payback_start_date\":\"2024-01-01\",\"line_notice_content\":\"안녕하세요 TOPCLASS 데모사이트 입니다. (수정금지)\",\"manager_free_member\":\"1\",\"min_withdraw_amount\":\"10000\",\"site_disable_notice\":\"안녕하세요 현재 시스템 점검중입니다. \\n잠시만 기다려주세요.\\n\\n\",\"telegram_banner_type\":\"1\",\"withdrawal_time_limit\":\"0\",\"manager_free_member_date\":\"2023-11-03\",\"today_exchange_max_count\":\"0\",\"deposit_money_check_bonus\":\"0\",\"today_exchange_max_amount\":\"0\",\"is_convert_currency_exchange\":\"0\",\"one_time_exchange_max_amount\":\"0\",\"is_deposit_betting_check_bonus\":\"0\",\"is_every_charge_exchange_check_bonus\":\"0\",\"is_first_charge_exchange_check_bonus\":\"0\",\"telegram_banner_image\":\"&lt;p&gt;1&lt;/p&gt;\"}"},{"key":"is_partner_button","value":"0"},{"key":"default_deposit_type","value":"1"}],"path":{},"query":{}}
												</div>
												<div class="more">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="cursor: pointer;"><span>더보기</span></button>
												</div>
											</div>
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