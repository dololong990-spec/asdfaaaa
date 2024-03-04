<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_member_delete">
		<div class="title-area">
			<div class="title">
				삭제 회원 관리
			</div>
		</div>
		<div class="content-area">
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
									<colgroup><col style="width: 80px;"><col style="width: 100px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 90px;"><col style="width: 90px;"><col style="width: 60px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 60px;"><col style="width: 160px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell access_domain ant-table-cell-ellipsis" title="접속도메인" scope="col" style="text-align: center;">
											접속도메인
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="최상위" scope="col" style="text-align: center;">
											최상위
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="상위" scope="col" style="text-align: center;">
											상위
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell account_owner ant-table-cell-ellipsis" title="예금주" scope="col" style="text-align: center;">
											예금주
										</th>
										<th aria-label="보유머니" class="ant-table-cell money_balance ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="보유머니" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">보유머니</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="포인트" class="ant-table-cell point_balance ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="포인트" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">포인트</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th class="ant-table-cell user_category ant-table-cell-ellipsis" title="등급" scope="col" style="text-align: center;">
											등급
										</th>
										<th class="ant-table-cell user_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
											상태
										</th>
										<th class="ant-table-cell user_level ant-table-cell-ellipsis" title="레벨" scope="col" style="text-align: center;">
											레벨
										</th>
										<th class="ant-table-cell account_bank ant-table-cell-ellipsis" title="계좌정보" scope="col" style="text-align: center;">
											계좌정보
										</th>
										<th class="ant-table-cell user_phone ant-table-cell-ellipsis" title="핸드폰" scope="col" style="text-align: center;">
											핸드폰
										</th>
										<th aria-label="충전" class="ant-table-cell charge_amount ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="충전" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">충전</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="환전" class="ant-table-cell exchange_amount ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="환전" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">환전</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="수익" class="ant-table-cell profit_amount ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="수익" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">수익</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="가입일" class="ant-table-cell reg_date ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="가입일" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">가입일</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="최근활동" class="ant-table-cell last_login_date ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="최근활동" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">최근활동</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="최근충전" class="ant-table-cell last_charge_date ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="최근충전" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">최근충전</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="접속" class="ant-table-cell login_count ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="접속" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">접속</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th class="ant-table-cell manage ant-table-cell-ellipsis" title="기능" scope="col" style="text-align: center;">
											기능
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="172">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="172" style="text-align: center;">
											172
										</td>
										<td class="ant-table-cell access_domain ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="ptest1" style="text-align: center;">
											ptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="ptest111" style="text-align: center;">
											ptest111
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="ptest1111" style="text-align: center;">
											ptest1111
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="ptest1111" style="text-align: center;">
											ptest1111
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="-" style="text-align: center;">
											<span class="color_green">-</span>
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue" title="">
											</div>
											<div title="">
											</div>
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-25" style="text-align: center;">
											24-01-25
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" style="text-align: center;">
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="100">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="100" style="text-align: center;">
											100
										</td>
										<td class="ant-table-cell access_domain ant-table-cell-ellipsis" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="k1" style="text-align: center;">
											k1
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="k1닉네임" style="text-align: center;">
											k1닉네임
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_gray">대기</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" title="-" style="text-align: center;">
											<span class="color_green">-</span>
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue" title="">
											</div>
											<div title="">
											</div>
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-19" style="text-align: center;">
											24-01-19
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" style="text-align: center;">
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