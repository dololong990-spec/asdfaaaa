<?php
include_once('../admin/admin_head.php'); 
?>
			<div class="admin_contents">
				<div class="content__wrapper intro_wrap content_intro_intro">
					<div class="table_box half">
						<div class="title">
							회원 머니 현황<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1.1rem" width="1.1rem" xmlns="http://www.w3.org/2000/svg" style="margin-left: 10px; cursor: pointer;"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
						</div>
						<div class="table_content">
							<div class="ant-row row_cont css-1x5bhkn" style="border-bottom: 1px solid rgb(0, 0, 0);">
								<div class="ant-col ant-col-12 css-1x5bhkn" style="border-right: 1px solid rgb(0, 0, 0);">
									<span class="label">보유머니</span><span class="value blue">130,974,113</span>
								</div>
								<div class="ant-col ant-col-12 css-1x5bhkn">
									<span class="label">포인트</span><span class="value">3,766,052</span>
								</div>
							</div>
							<div class="ant-row row_cont css-1x5bhkn">
								<div class="ant-col ant-col-12 css-1x5bhkn" style="border-right: 1px solid rgb(0, 0, 0);">
									<span class="label blue">오늘의 충전</span><span class="value"><span class="blue bold">5,000,000</span><span class="blue"> / 3</span>건</span>
								</div>
								<div class="ant-col ant-col-12 css-1x5bhkn">
									<span class="label red">오늘의 환전</span><span class="value"><span class="red">0</span><span class="blue"> / 0</span>건</span>
								</div>
							</div>
						</div>
					</div>
					<div class="table_box half">
						<div class="title">
							남은 베팅 현황<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1.1rem" width="1.1rem" xmlns="http://www.w3.org/2000/svg" style="margin-left: 10px; cursor: pointer;"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
						</div>
						<div class="table_content">
							<div class="ant-row row_cont css-1x5bhkn" style="border-bottom: 1px solid rgb(0, 0, 0);">
								<div class="ant-col ant-col-12 css-1x5bhkn" style="border-right: 1px solid rgb(0, 0, 0);">
									<span class="label">스포츠 베팅</span><span class="value"><span class="blue">70,000</span><span class="blue"> / 9</span>건</span>
								</div>
								<div class="ant-col ant-col-12 css-1x5bhkn">
									<span class="label">미니게임 베팅</span><span class="value"><span class="blue">5,000</span><span class="blue"> / 1</span>건</span>
								</div>
							</div>
							<div class="ant-row row_cont css-1x5bhkn">
								<div class="ant-col ant-col-12 css-1x5bhkn" style="border-right: 1px solid rgb(0, 0, 0);">
									<span class="label">진행중인 베팅</span><span class="value"><span class="blue">75,000</span><span class="blue"> / 10</span>건</span>
								</div>
							</div>
						</div>
					</div>
					<div class="table_box half">
						<div class="title">
							미확인 회원 충전 현황 <svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1.1rem" width="1.1rem" xmlns="http://www.w3.org/2000/svg" style="margin-left: 10px; cursor: pointer;"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
						</div>
						<div class="table_content">
							<div class="ant-table-wrapper summary_table_wrapper css-1x5bhkn">
								<div class="ant-spin-nested-loading css-1x5bhkn">
									<div class="ant-spin-container">
										<div class="ant-table ant-table-small ant-table-empty ant-table-layout-fixed ant-table-fixed-header">
											<div class="ant-table-container">
												<div class="ant-table-header" style="overflow: hidden;">
													<table style="table-layout: fixed;">
													<colgroup><col style="width: 111.828px;"><col style="width: 111.828px;"><col style="width: 111.828px;"><col style="width: 111.828px;"><col style="width: 447.328px;"><col style="width: 5px;"></colgroup>
													<thead class="ant-table-thead">
													<tr>
														<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: left;">
															닉네임
														</th>
														<th class="ant-table-cell money_type ant-table-cell-ellipsis" title="구분" scope="col" style="text-align: left;">
															구분
														</th>
														<th class="ant-table-cell amount ant-table-cell-ellipsis" title="금액" scope="col" style="text-align: left;">
															금액
														</th>
														<th class="ant-table-cell request_date ant-table-cell-ellipsis" title="시간" scope="col" style="text-align: left;">
															시간
														</th>
														<th class="ant-table-cell money_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: left;">
															상태
														</th>
														<td class="ant-table-cell ant-table-cell-scrollbar">
														</td>
													</tr>
													</thead>
													</table>
												</div>
												<div class="ant-table-body" style="overflow-y: scroll; max-height: 150px;">
													<table style="table-layout: fixed;">
													<colgroup><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 400px;"></colgroup>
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
													<tr class="ant-table-placeholder">
														<td class="ant-table-cell" colspan="5">
															<div class="css-1x5bhkn ant-empty ant-empty-normal">
																<div class="ant-empty-image">
																	<svg width="64" height="41" viewbox="0 0 64 41" xmlns="http://www.w3.org/2000/svg"><g transform="translate(0 1)" fill="none" fill-rule="evenodd"><ellipse fill="#f5f5f5" cx="32" cy="33" rx="32" ry="7"></ellipse><g fill-rule="nonzero" stroke="#d9d9d9"><path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"></path><path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" fill="#fafafa"></path></g></g></svg>
																</div>
																<div class="ant-empty-description">
																	데이터 없음
																</div>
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
					<div class="table_box half">
						<div class="title">
							미확인 고객 문의 현황 <svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1.1rem" width="1.1rem" xmlns="http://www.w3.org/2000/svg" style="margin-left: 10px; cursor: pointer;"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
						</div>
						<div class="table_content">
							<div class="ant-table-wrapper summary_table_wrapper css-1x5bhkn">
								<div class="ant-spin-nested-loading css-1x5bhkn">
									<div class="ant-spin-container">
										<div class="ant-table ant-table-small ant-table-empty ant-table-layout-fixed ant-table-fixed-header">
											<div class="ant-table-container">
												<div class="ant-table-header" style="overflow: hidden;">
													<table style="table-layout: fixed;">
													<colgroup><col style="width: 150px;"><col style="width: 250px;"><col style="width: 150px;"><col style="width: 344.641px;"><col style="width: 5px;"></colgroup>
													<thead class="ant-table-thead">
													<tr>
														<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: left;">
															닉네임
														</th>
														<th class="ant-table-cell customer_service_content ant-table-cell-ellipsis" title="내용" scope="col" style="text-align: left;">
															내용
														</th>
														<th class="ant-table-cell user_level ant-table-cell-ellipsis" title="레벨" scope="col" style="text-align: left;">
															레벨
														</th>
														<th class="ant-table-cell user_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: left;">
															상태
														</th>
														<td class="ant-table-cell ant-table-cell-scrollbar">
														</td>
													</tr>
													</thead>
													</table>
												</div>
												<div class="ant-table-body" style="overflow-y: scroll; max-height: 150px;">
													<table style="table-layout: fixed;">
													<colgroup><col style="width: 150px;"><col style="width: 250px;"><col style="width: 150px;"></colgroup>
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
													<tr class="ant-table-placeholder">
														<td class="ant-table-cell" colspan="4">
															<div class="css-1x5bhkn ant-empty ant-empty-normal">
																<div class="ant-empty-image">
																	<svg width="64" height="41" viewbox="0 0 64 41" xmlns="http://www.w3.org/2000/svg"><g transform="translate(0 1)" fill="none" fill-rule="evenodd"><ellipse fill="#f5f5f5" cx="32" cy="33" rx="32" ry="7"></ellipse><g fill-rule="nonzero" stroke="#d9d9d9"><path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"></path><path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" fill="#fafafa"></path></g></g></svg>
																</div>
																<div class="ant-empty-description">
																	데이터 없음
																</div>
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
					<div class="intro_control_game_wrapper">
						<div class="tab_box">
							<div class="ant-btn-group tab_area css-1x5bhkn">
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-text tab_item active"><span>전체</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-text tab_item minigame"><span>미니게임</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-text tab_item casino"><span>카지노</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-text tab_item slot"><span>슬롯</span></button>
							</div>
						</div>
						<div class="games_box">
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									에볼루션
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									프라그마틱 슬롯
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									프라그마틱 라이브
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									부운고
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									마이크로게이밍 플러스
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									하바네로
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									에보플레이
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									플레이슨
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									플레이스타
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									두윈
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									릴렉스 게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									와즈단
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									드림 게임
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									트리플 프로핏 게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									뱃게임즈TV
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									Vir2al
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									게임 아트
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									CQ9
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									원터치 라이브
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									블루프린트 게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									앱솔루트
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									넷 엔트
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									7 모조스
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									리우
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									레드 타이거
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									빅탕림 게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									비보
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									썬더킥
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									노리밋 시티
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									모빌로츠
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									비트빌
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									플레이펄스
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									드라군 소프트
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									갤럭시스
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									1x2게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									아시아 게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									엘크 스튜디오
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item casino">
								<span class="ant-tag tag_type css-1x5bhkn">카지노</span>
								<div class="item_title">
									TV벳
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									마이크로게이밍 플러스 슬롯
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									인터치 게임즈
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									BF 게임즈
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									포포크
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									원터치
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									엔도르피나
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									칼레타 게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									7 모조스 슬롯
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									플래티퍼스
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									만칼라
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									레트로 게임즈
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									스피노멀
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									필스
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									스마트 소프트
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									플레이팅 게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									7777
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item slot">
								<span class="ant-tag tag_type css-1x5bhkn">슬롯</span>
								<div class="item_title">
									EA 게이밍
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									파워볼
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									파워사다리
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									EOS3분
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									EOS5분
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									스피드키노
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									PBG파워볼
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing is_not_public"><span>중지</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									N파워볼5분
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									N파워사다리5분
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									N파워볼3분
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									N파워사다리3분
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
							<div class="games_item minigame">
								<span class="ant-tag tag_type css-1x5bhkn">미니게임</span>
								<div class="item_title">
									동행스피드키노
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_ing"><span>가동중</span></button>
							</div>
						</div>
					</div>
					<div class="total_table_box">
						<div class="filter_area">
							<div class="row">
								<div class="easy_filter_group">
									<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>지난달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>이번달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>1~10</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>1~15</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>11~20</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>16~말</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>21~말</span></button>
								</div>
								<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
									<div class="ant-picker-input ant-picker-input-active">
										<input readonly="" placeholder="시작일" size="12" autocomplete="off" value="2024-02-16">
									</div>
									<div class="ant-picker-range-separator">
										~
									</div>
									<div class="ant-picker-input">
										<input readonly="" placeholder="종료일" size="12" autocomplete="off" value="2024-02-25">
									</div>
									<div class="ant-picker-active-bar" style="left: 0px; width: 121px; position: absolute;">
									</div>
									<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
								</div>
								<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
							</div>
						</div>
						<div class="title_member_log">
							충전 현황
						</div>
						<div class="ant-table-wrapper table_member_log css-1x5bhkn">
							<div class="ant-spin-nested-loading css-1x5bhkn">
								<div class="ant-spin-container">
									<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
										<div class="ant-table-container">
											<div class="ant-table-content" style="overflow: auto hidden;">
												<table style="width: auto; min-width: 100%; table-layout: fixed;">
												<colgroup><col style="width: 100px;"><col style="width: 130px;"><col style="width: 50px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 130px;"><col style="width: 50px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 130px;"><col style="width: 50px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"></colgroup>
												<thead class="ant-table-thead">
												<tr>
													<th aria-label="날짜" class="ant-table-cell target_date ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="날짜" scope="col" rowspan="2" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">날짜</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
														</div>
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="본사" scope="colgroup" colspan="5" style="text-align: center;">
														본사
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="파트너" scope="colgroup" colspan="5" style="text-align: center;">
														파트너
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="토탈" scope="colgroup" colspan="5" style="text-align: center;">
														토탈
													</th>
												</tr>
												<tr>
													<th class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" title="일일 베팅유저" scope="col" style="text-align: center;">
														일일 베팅유저
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="신규회원" scope="col" style="text-align: center;">
														신규회원
													</th>
													<th aria-label="충전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="충전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">충전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="환전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="환전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">환전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="입출금 수익" class="ant-table-cell bg_yellow ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="입출금 수익" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">입출금 수익</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" title="일일 베팅유저" scope="col" style="text-align: center;">
														일일 베팅유저
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="신규회원" scope="col" style="text-align: center;">
														신규회원
													</th>
													<th aria-label="충전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="충전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">충전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="환전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="환전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">환전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="입출금 수익" class="ant-table-cell bg_yellow ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="입출금 수익" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">입출금 수익</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" title="일일 베팅유저" scope="col" style="text-align: center;">
														일일 베팅유저
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="신규회원" scope="col" style="text-align: center;">
														신규회원
													</th>
													<th aria-label="충전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="충전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">충전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="환전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="환전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">환전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="입출금 수익(A)" class="ant-table-cell bg_yellow ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="입출금 수익(A)" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">입출금 수익(A)</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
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
												</tr>
												<tr class="ant-table-row ant-table-row-level-0 bg_gray" data-row-key="1999-12-31T15:00:00+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="합계" style="text-align: center;">
														합계
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 18</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 15</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 3</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="10" style="text-align: center;">
														<span>10</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="8,900,000" style="text-align: center;">
														<span class="color_blue">8,900,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="-300,000" style="text-align: center;">
														<span class="color_red">-300,000</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="8,600,000" style="text-align: center;">
														<span class="color_blue">8,600,000</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 3</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 3</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,580,000" style="text-align: center;">
														<span class="color_blue">2,580,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="-160,000" style="text-align: center;">
														<span class="color_red">-160,000</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="2,420,000" style="text-align: center;">
														<span class="color_blue">2,420,000</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 21</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 18</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 3</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="10" style="text-align: center;">
														<span>10</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="11,480,000" style="text-align: center;">
														<span class="color_blue">11,480,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="-460,000" style="text-align: center;">
														<span class="color_red">-460,000</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="11,020,000" style="text-align: center;">
														<span class="color_blue">11,020,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-25T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-25" style="text-align: center;">
														2024-02-25
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 3</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 3</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
														<span class="color_blue">5,000,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
														<span class="color_blue">5,000,000</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 2</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 2</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 5</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 5</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
														<span class="color_blue">5,000,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
														<span class="color_blue">5,000,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-24T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-24" style="text-align: center;">
														2024-02-24
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 2</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 2</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 1</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 1</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 3</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 3</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-23T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-23" style="text-align: center;">
														2024-02-23
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="3" style="text-align: center;">
														<span>3</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,580,000" style="text-align: center;">
														<span class="color_blue">2,580,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="-160,000" style="text-align: center;">
														<span class="color_red">-160,000</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="2,420,000" style="text-align: center;">
														<span class="color_blue">2,420,000</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="3" style="text-align: center;">
														<span>3</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,580,000" style="text-align: center;">
														<span class="color_blue">2,580,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="-160,000" style="text-align: center;">
														<span class="color_red">-160,000</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="2,420,000" style="text-align: center;">
														<span class="color_blue">2,420,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-22T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-22" style="text-align: center;">
														2024-02-22
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 2</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 1</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 1</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="400,000" style="text-align: center;">
														<span class="color_blue">400,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="-300,000" style="text-align: center;">
														<span class="color_red">-300,000</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
														<span class="color_blue">100,000</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 2</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 1</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 1</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="400,000" style="text-align: center;">
														<span class="color_blue">400,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="-300,000" style="text-align: center;">
														<span class="color_red">-300,000</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
														<span class="color_blue">100,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-21T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-21" style="text-align: center;">
														2024-02-21
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 4</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 3</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 1</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
														<span class="color_blue">1,000,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
														<span class="color_blue">1,000,000</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 4</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 3</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 1</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
														<span class="color_blue">1,000,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
														<span class="color_blue">1,000,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-20T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-20" style="text-align: center;">
														2024-02-20
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 2</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 2</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 2</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 2</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-19T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-19" style="text-align: center;">
														2024-02-19
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-18T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-18" style="text-align: center;">
														2024-02-18
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-17T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-17" style="text-align: center;">
														2024-02-17
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 1</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 1</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="3" style="text-align: center;">
														<span>3</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 1</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 1</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="3" style="text-align: center;">
														<span>3</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-16T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-16" style="text-align: center;">
														2024-02-16
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 4</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 4</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="4" style="text-align: center;">
														<span>4</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,500,000" style="text-align: center;">
														<span class="color_blue">2,500,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="2,500,000" style="text-align: center;">
														<span class="color_blue">2,500,000</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 0</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 0</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_blue">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
														<div class="tag_wrapper">
															<span class="ant-tag ant-tag-blue bet_count css-1x5bhkn" style="margin: 0px;">전체 4</span><span class="ant-tag ant-tag-geekblue bet_count css-1x5bhkn" style="margin: 0px;">스포츠 4</span><span class="ant-tag ant-tag-gold bet_count css-1x5bhkn" style="margin: 0px;">카지노 0</span>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="4" style="text-align: center;">
														<span>4</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,500,000" style="text-align: center;">
														<span class="color_blue">2,500,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="2,500,000" style="text-align: center;">
														<span class="color_blue">2,500,000</span>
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
						<div class="title_member_log">
							베팅 현황
						</div>
						<div class="ant-table-wrapper table_member_log css-1x5bhkn">
							<div class="ant-spin-nested-loading css-1x5bhkn">
								<div class="ant-spin-container">
									<div class="ant-table ant-table-small ant-table-ping-right ant-table-layout-fixed ant-table-scroll-horizontal">
										<div class="ant-table-container">
											<div class="ant-table-content" style="overflow: auto hidden;">
												<table style="width: 1920px; min-width: 100%; table-layout: fixed;">
												<colgroup><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 130px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 130px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 130px;"></colgroup>
												<thead class="ant-table-thead">
												<tr>
													<th aria-label="날짜" class="ant-table-cell target_date ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="날짜" scope="col" rowspan="2" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">날짜</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
														</div>
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="본사" scope="colgroup" colspan="7" style="text-align: center;">
														본사
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="파트너" scope="colgroup" colspan="7" style="text-align: center;">
														파트너
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" title="토탈" scope="colgroup" colspan="7" style="text-align: center;">
														토탈
													</th>
												</tr>
												<tr>
													<th aria-label="포인트" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="포인트" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">포인트</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="베팅금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="베팅금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">베팅금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="당첨금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="당첨금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">당첨금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="롤링정산금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="롤링정산금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">롤링정산금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="루징정산금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="루징정산금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">루징정산금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="총판환전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="총판환전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">총판환전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="일자별 수익" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="일자별 수익" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">일자별 수익</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="포인트" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="포인트" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">포인트</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="베팅금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="베팅금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">베팅금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="당첨금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="당첨금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">당첨금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="롤링정산금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="롤링정산금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">롤링정산금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="루징정산금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="루징정산금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">루징정산금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="총판환전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="총판환전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">총판환전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="일자별 수익" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="일자별 수익" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">일자별 수익</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="포인트" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="포인트" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">포인트</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="베팅금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="베팅금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">베팅금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="당첨금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="당첨금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">당첨금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="롤링정산금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="롤링정산금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">롤링정산금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="루징정산금" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="루징정산금" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">루징정산금</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="총판환전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="총판환전" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">총판환전</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
													</th>
													<th aria-label="일자별 수익" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="일자별 수익" scope="col" style="text-align: center;">
														<div class="ant-table-column-sorters">
															<span class="ant-table-column-title">일자별 수익</span><span class="ant-table-column-sorter ant-table-column-sorter-full"><span class="ant-table-column-sorter-inner" aria-hidden="true"><span role="img" aria-label="caret-up" class="anticon anticon-caret-up ant-table-column-sorter-up"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-up" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path></svg></span><span role="img" aria-label="caret-down" class="anticon anticon-caret-down ant-table-column-sorter-down"><svg viewbox="0 0 1024 1024" focusable="false" data-icon="caret-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path></svg></span></span></span>
														</div>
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
												<tr class="ant-table-row ant-table-row-level-0 bg_gray" data-row-key="1999-12-31T15:00:00+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="합계" style="text-align: center;">
														합계
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="680,010" style="text-align: center;">
														<span>680,010</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,326,000" style="text-align: center;">
														<span>2,326,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,073,044" style="text-align: center;">
														<span>2,073,044</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="23,912" style="text-align: center;">
														<span>23,912</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="20,000" style="text-align: center;">
														<span>20,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="8,600,000" style="text-align: center;">
														<span class="color_blue">8,600,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="185,000" style="text-align: center;">
														<span>185,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="635,499" style="text-align: center;">
														<span>635,499</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,420,000" style="text-align: center;">
														<span class="color_blue">2,420,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="680,010" style="text-align: center;">
														<span>680,010</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,511,000" style="text-align: center;">
														<span>2,511,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,708,543" style="text-align: center;">
														<span>2,708,543</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="23,912" style="text-align: center;">
														<span>23,912</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="20,000" style="text-align: center;">
														<span>20,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="11,020,000" style="text-align: center;">
														<span class="color_blue">11,020,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-25T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-25" style="text-align: center;">
														2024-02-25
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
														<span>100,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="1,955,000" style="text-align: center;">
														<span>1,955,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="1,847,895" style="text-align: center;">
														<span>1,847,895</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="19,415" style="text-align: center;">
														<span>19,415</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
														<span class="color_blue">5,000,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="165,000" style="text-align: center;">
														<span>165,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="635,499" style="text-align: center;">
														<span>635,499</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
														<span>100,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,120,000" style="text-align: center;">
														<span>2,120,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,483,394" style="text-align: center;">
														<span>2,483,394</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="19,415" style="text-align: center;">
														<span>19,415</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
														<span class="color_blue">5,000,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-24T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-24" style="text-align: center;">
														2024-02-24
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="15,000" style="text-align: center;">
														<span>15,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="8,600" style="text-align: center;">
														<span>8,600</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="20,000" style="text-align: center;">
														<span>20,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="35,000" style="text-align: center;">
														<span>35,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="8,600" style="text-align: center;">
														<span>8,600</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-23T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-23" style="text-align: center;">
														2024-02-23
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,420,000" style="text-align: center;">
														<span class="color_blue">2,420,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,420,000" style="text-align: center;">
														<span class="color_blue">2,420,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-22T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-22" style="text-align: center;">
														2024-02-22
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="103,800" style="text-align: center;">
														<span>103,800</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="200" style="text-align: center;">
														<span>200</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="1,100" style="text-align: center;">
														<span>1,100</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
														<span class="color_blue">100,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="103,800" style="text-align: center;">
														<span>103,800</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="200" style="text-align: center;">
														<span>200</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="1,100" style="text-align: center;">
														<span>1,100</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
														<span class="color_blue">100,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-21T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-21" style="text-align: center;">
														2024-02-21
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="400,000" style="text-align: center;">
														<span>400,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="95,200" style="text-align: center;">
														<span>95,200</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="113,800" style="text-align: center;">
														<span>113,800</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="550" style="text-align: center;">
														<span>550</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
														<span class="color_blue">1,000,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="400,000" style="text-align: center;">
														<span>400,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="95,200" style="text-align: center;">
														<span>95,200</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="113,800" style="text-align: center;">
														<span>113,800</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="550" style="text-align: center;">
														<span>550</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
														<span class="color_blue">1,000,000</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-20T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-20" style="text-align: center;">
														2024-02-20
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="105,000" style="text-align: center;">
														<span>105,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="90,799" style="text-align: center;">
														<span>90,799</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="605" style="text-align: center;">
														<span>605</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="105,000" style="text-align: center;">
														<span>105,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="90,799" style="text-align: center;">
														<span>90,799</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="605" style="text-align: center;">
														<span>605</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-19T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-19" style="text-align: center;">
														2024-02-19
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-18T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-18" style="text-align: center;">
														2024-02-18
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-17T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-17" style="text-align: center;">
														2024-02-17
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,000" style="text-align: center;">
														<span>2,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,000" style="text-align: center;">
														<span>2,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="22" style="text-align: center;">
														<span>22</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,000" style="text-align: center;">
														<span>2,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,000" style="text-align: center;">
														<span>2,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="22" style="text-align: center;">
														<span>22</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2024-02-16T14:59:59.999000+00:00">
													<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="2024-02-16" style="text-align: center;">
														2024-02-16
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="180,010" style="text-align: center;">
														<span>180,010</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
														<span>50,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="9,750" style="text-align: center;">
														<span>9,750</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,220" style="text-align: center;">
														<span>2,220</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="20,000" style="text-align: center;">
														<span>20,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,500,000" style="text-align: center;">
														<span class="color_blue">2,500,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span>0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="180,010" style="text-align: center;">
														<span>180,010</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
														<span>50,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="9,750" style="text-align: center;">
														<span>9,750</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,220" style="text-align: center;">
														<span>2,220</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="20,000" style="text-align: center;">
														<span>20,000</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="0" style="text-align: center;">
														<span class="color_red">0</span>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" title="2,500,000" style="text-align: center;">
														<span class="color_blue">2,500,000</span>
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
</body>
</html>