<?php
include_once('../../../admin/admin_head.php'); 
?>
			<div class="admin_contents">
				<div class="content__wrapper content_game_league">
					<div class="title-area">
						<div class="title">
							리그관리
						</div>
					</div>
					<div class="content-area">
						<div class="filter_area">
							<div class="row">
								<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
									<div class="ant-select-selector">
										<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_105_list" aria-autocomplete="list" aria-controls="rc_select_105_list" readonly="" unselectable="on" value="" id="rc_select_105" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">종목선택</span>
									</div>
									<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
								</div>
								<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
									<div class="ant-select-selector">
										<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_106_list" aria-autocomplete="list" aria-controls="rc_select_106_list" readonly="" unselectable="on" value="" id="rc_select_106" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">프리매치</span>
									</div>
									<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
								</div>
								<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
									<div class="ant-select-selector">
										<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_107_list" aria-autocomplete="list" aria-controls="rc_select_107_list" readonly="" unselectable="on" value="" id="rc_select_107" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">인플레이</span>
									</div>
									<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
								</div>
								<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
									<div class="ant-select-selector">
										<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_108_list" aria-autocomplete="list" aria-controls="rc_select_108_list" readonly="" unselectable="on" value="" id="rc_select_108" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">등록유형</span>
									</div>
									<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
								</div>
								<input placeholder="검색어를 입력해주세요.(리그명)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
							</div>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" style="cursor: pointer;"><span>리그 등록</span></button>
						</div>
						<div class="ant-table-wrapper css-1x5bhkn">
							<div class="ant-spin-nested-loading css-1x5bhkn">
								<div class="ant-spin-container">
									<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
										<div class="ant-table-container">
											<div class="ant-table-content" style="overflow: auto hidden;">
												<table style="width: auto; min-width: 100%; table-layout: fixed;">
												<colgroup><col style="width: 80px;"><col style="width: 50px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 200px;"><col style="width: 100px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
												<thead class="ant-table-thead">
												<tr>
													<th class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
														No
													</th>
													<th class="ant-table-cell add_type ant-table-cell-ellipsis" title="등록유형" scope="col" style="text-align: center;">
														등록유형
													</th>
													<th class="ant-table-cell nation_info_no ant-table-cell-ellipsis" title="이미지" scope="col" style="text-align: center;">
														이미지
													</th>
													<th class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="종목" scope="col" style="text-align: center;">
														종목
													</th>
													<th class="ant-table-cell nation_name ant-table-cell-ellipsis" title="국가명" scope="col" style="text-align: center;">
														국가명
													</th>
													<th class="ant-table-cell legue_public_name ant-table-cell-ellipsis" title="리그명" scope="col" style="text-align: center;">
														리그명
													</th>
													<th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
														인기도<br>
														<div class="ant-space-compact css-1x5bhkn">
															<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-first-item css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 70px; margin-right: 4px;">
																<div class="ant-select-selector">
																	<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_109_list" aria-autocomplete="list" aria-controls="rc_select_109_list" readonly="" unselectable="on" value="" id="rc_select_109" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">인기도</span>
																</div>
																<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
															</div>
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item"><span>일괄적용</span></button>
														</div>
													</th>
													<th class="ant-table-cell is_prematch ant-table-cell-ellipsis" scope="col" style="text-align: center;">
														프리매치등록<br>
														<div class="ant-space-compact css-1x5bhkn">
															<label class="ant-checkbox-wrapper css-1x5bhkn" style="margin-right: 4px;"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item"><span>일괄적용</span></button>
														</div>
													</th>
													<th class="ant-table-cell is_inplay ant-table-cell-ellipsis" scope="col" style="text-align: center;">
														인플레이등록<br>
														<div class="ant-space-compact css-1x5bhkn">
															<label class="ant-checkbox-wrapper css-1x5bhkn" style="margin-right: 4px;"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span></label><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item"><span>일괄적용</span></button>
														</div>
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
													<td style="padding: 0px; border: 0px; height: 0px;">
														<div style="height: 0px; overflow: hidden;">
															&nbsp;
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2492022">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="2492022" style="text-align: center;">
														2492022
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/101.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="e스포츠 - 도타2" style="text-align: center;">
														e스포츠 - 도타2
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="유럽" style="text-align: center;">
														유럽
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.0.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="프로 서킷 시즌 1 (EEU)" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.0.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_110_list" aria-autocomplete="list" aria-controls="rc_select_110_list" readonly="" unselectable="on" value="" id="rc_select_110" style="opacity: 0;"></span><span class="ant-select-selection-item" title="높음">높음</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2545320">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="2545320" style="text-align: center;">
														2545320
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/106.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="e스포츠 - 도타2" style="text-align: center;">
														e스포츠 - 도타2
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="남미" style="text-align: center;">
														남미
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.1.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="프로 서킷 시즌 3 (SA)" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.1.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_111_list" aria-autocomplete="list" aria-controls="rc_select_111_list" readonly="" unselectable="on" value="" id="rc_select_111" style="opacity: 0;"></span><span class="ant-select-selection-item" title="높음">높음</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="1305059">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="1305059" style="text-align: center;">
														1305059
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/100.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="e스포츠 - 카스" style="text-align: center;">
														e스포츠 - 카스
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="세계" style="text-align: center;">
														세계
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.2.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="ESL 프로리그 시즌 17" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.2.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_112_list" aria-autocomplete="list" aria-controls="rc_select_112_list" readonly="" unselectable="on" value="" id="rc_select_112" style="opacity: 0;"></span><span class="ant-select-selection-item" title="높음">높음</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2526259">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="2526259" style="text-align: center;">
														2526259
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/279.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="e스포츠 - 카스" style="text-align: center;">
														e스포츠 - 카스
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="프랑스" style="text-align: center;">
														프랑스
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.3.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="블라스트.tv 파리 메이저" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.3.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_113_list" aria-autocomplete="list" aria-controls="rc_select_113_list" readonly="" unselectable="on" value="" id="rc_select_113" style="opacity: 0;"></span><span class="ant-select-selection-item" title="높음">높음</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="2779">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="2779" style="text-align: center;">
														2779
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/101.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="유럽" style="text-align: center;">
														유럽
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.4.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="UEFA 슈퍼컵" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.4.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_114_list" aria-autocomplete="list" aria-controls="rc_select_114_list" readonly="" unselectable="on" value="" id="rc_select_114" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="3776">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="3776" style="text-align: center;">
														3776
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/102.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="아시아" style="text-align: center;">
														아시아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.5.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="AFC 컵" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.5.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_115_list" aria-autocomplete="list" aria-controls="rc_select_115_list" readonly="" unselectable="on" value="" id="rc_select_115" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="4929">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="4929" style="text-align: center;">
														4929
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/442.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="아랍에미리트" style="text-align: center;">
														아랍에미리트
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.6.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="프레지던트 컵" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.6.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_116_list" aria-autocomplete="list" aria-controls="rc_select_116_list" readonly="" unselectable="on" value="" id="rc_select_116" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="6364">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="6364" style="text-align: center;">
														6364
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/415.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="남아공" style="text-align: center;">
														남아공
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.7.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="칼링 녹아웃" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.7.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_117_list" aria-autocomplete="list" aria-controls="rc_select_117_list" readonly="" unselectable="on" value="" id="rc_select_117" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="7006">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="7006" style="text-align: center;">
														7006
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/412.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="슬로베니아" style="text-align: center;">
														슬로베니아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.8.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="슬로베니안컵" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.8.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_118_list" aria-autocomplete="list" aria-controls="rc_select_118_list" readonly="" unselectable="on" value="" id="rc_select_118" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="7067">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="7067" style="text-align: center;">
														7067
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/313.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="이탈리아" style="text-align: center;">
														이탈리아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.9.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="세리에 B" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.9.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_119_list" aria-autocomplete="list" aria-controls="rc_select_119_list" readonly="" unselectable="on" value="" id="rc_select_119" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="8299">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="8299" style="text-align: center;">
														8299
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/419.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="스페인" style="text-align: center;">
														스페인
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.10.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="코파 페데라시온" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.10.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_120_list" aria-autocomplete="list" aria-controls="rc_select_120_list" readonly="" unselectable="on" value="" id="rc_select_120" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="8773">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="8773" style="text-align: center;">
														8773
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/262.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="덴마크" style="text-align: center;">
														덴마크
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.11.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="슈퍼리가" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.11.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_121_list" aria-autocomplete="list" aria-controls="rc_select_121_list" readonly="" unselectable="on" value="" id="rc_select_121" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="8777">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="8777" style="text-align: center;">
														8777
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/290.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="그리스" style="text-align: center;">
														그리스
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.12.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="슈퍼리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.12.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_122_list" aria-autocomplete="list" aria-controls="rc_select_122_list" readonly="" unselectable="on" value="" id="rc_select_122" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="9337">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="9337" style="text-align: center;">
														9337
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/427.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="스위스" style="text-align: center;">
														스위스
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.13.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="스위스컵" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.13.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_123_list" aria-autocomplete="list" aria-controls="rc_select_123_list" readonly="" unselectable="on" value="" id="rc_select_123" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="10471">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="10471" style="text-align: center;">
														10471
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/102.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="아시아" style="text-align: center;">
														아시아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.14.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="SAFF 챔피언쉽" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.14.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_124_list" aria-autocomplete="list" aria-controls="rc_select_124_list" readonly="" unselectable="on" value="" id="rc_select_124" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="11113">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="11113" style="text-align: center;">
														11113
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/436.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="터키" style="text-align: center;">
														터키
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.15.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="쉬페르리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.15.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_125_list" aria-autocomplete="list" aria-controls="rc_select_125_list" readonly="" unselectable="on" value="" id="rc_select_125" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="11121">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="11121" style="text-align: center;">
														11121
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/390.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="루마니아" style="text-align: center;">
														루마니아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.16.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리가 I" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.16.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_126_list" aria-autocomplete="list" aria-controls="rc_select_126_list" readonly="" unselectable="on" value="" id="rc_select_126" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="11463">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="11463" style="text-align: center;">
														11463
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/371.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="북아일랜드" style="text-align: center;">
														북아일랜드
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.17.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="NIFL 프리미어쉽" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.17.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_127_list" aria-autocomplete="list" aria-controls="rc_select_127_list" readonly="" unselectable="on" value="" id="rc_select_127" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="12505">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="12505" style="text-align: center;">
														12505
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/259.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="키프로스" style="text-align: center;">
														키프로스
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.18.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="퍼스트 디비전" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.18.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_128_list" aria-autocomplete="list" aria-controls="rc_select_128_list" readonly="" unselectable="on" value="" id="rc_select_128" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="12821">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="12821" style="text-align: center;">
														12821
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/279.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="프랑스" style="text-align: center;">
														프랑스
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.19.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리그 1" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.19.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_129_list" aria-autocomplete="list" aria-controls="rc_select_129_list" readonly="" unselectable="on" value="" id="rc_select_129" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="12829">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="12829" style="text-align: center;">
														12829
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/279.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="프랑스" style="text-align: center;">
														프랑스
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.20.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리그 2" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.20.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_130_list" aria-autocomplete="list" aria-controls="rc_select_130_list" readonly="" unselectable="on" value="" id="rc_select_130" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="13521">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="13521" style="text-align: center;">
														13521
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/404.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="스코틀랜드" style="text-align: center;">
														스코틀랜드
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.21.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="프리미어쉽" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.21.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_131_list" aria-autocomplete="list" aria-controls="rc_select_131_list" readonly="" unselectable="on" value="" id="rc_select_131" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="13709">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="13709" style="text-align: center;">
														13709
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/270.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="잉글랜드" style="text-align: center;">
														잉글랜드
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.22.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리그 1" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.22.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_132_list" aria-autocomplete="list" aria-controls="rc_select_132_list" readonly="" unselectable="on" value="" id="rc_select_132" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="13721">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="13721" style="text-align: center;">
														13721
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/454.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="웨일즈" style="text-align: center;">
														웨일즈
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.23.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="웨일스 프리미어" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.23.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_133_list" aria-autocomplete="list" aria-controls="rc_select_133_list" readonly="" unselectable="on" value="" id="rc_select_133" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="14003">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="14003" style="text-align: center;">
														14003
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/323.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="쿠웨이트" style="text-align: center;">
														쿠웨이트
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.24.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="프리미어 리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.24.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_134_list" aria-autocomplete="list" aria-controls="rc_select_134_list" readonly="" unselectable="on" value="" id="rc_select_134" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="16323">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="16323" style="text-align: center;">
														16323
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/338.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="말레이시아" style="text-align: center;">
														말레이시아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.25.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="슈퍼리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.25.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_135_list" aria-autocomplete="list" aria-controls="rc_select_135_list" readonly="" unselectable="on" value="" id="rc_select_135" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="16655">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="16655" style="text-align: center;">
														16655
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/303.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="홍콩" style="text-align: center;">
														홍콩
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.26.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="프리미어리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.26.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_136_list" aria-autocomplete="list" aria-controls="rc_select_136_list" readonly="" unselectable="on" value="" id="rc_select_136" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="16819">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="16819" style="text-align: center;">
														16819
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/403.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="사우디아라비아" style="text-align: center;">
														사우디아라비아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.27.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="사우디 프로페셔널리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.27.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_137_list" aria-autocomplete="list" aria-controls="rc_select_137_list" readonly="" unselectable="on" value="" id="rc_select_137" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="17555">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="17555" style="text-align: center;">
														17555
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/385.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="포르투갈" style="text-align: center;">
														포르투갈
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.28.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리가 포르투갈 2" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.28.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_138_list" aria-autocomplete="list" aria-controls="rc_select_138_list" readonly="" unselectable="on" value="" id="rc_select_138" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="21317">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="21317" style="text-align: center;">
														21317
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/104.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="아프리카" style="text-align: center;">
														아프리카
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.29.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="아프리카 네이션스컵" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.29.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_139_list" aria-autocomplete="list" aria-controls="rc_select_139_list" readonly="" unselectable="on" value="" id="rc_select_139" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="21481">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="21481" style="text-align: center;">
														21481
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/312.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="이스라엘" style="text-align: center;">
														이스라엘
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.30.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리가 알레프 (남)" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.30.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_140_list" aria-autocomplete="list" aria-controls="rc_select_140_list" readonly="" unselectable="on" value="" id="rc_select_140" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="21505">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="21505" style="text-align: center;">
														21505
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/204.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="알제리" style="text-align: center;">
														알제리
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.31.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리그 2" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.31.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_141_list" aria-autocomplete="list" aria-controls="rc_select_141_list" readonly="" unselectable="on" value="" id="rc_select_141" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="24581">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="24581" style="text-align: center;">
														24581
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/102.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="아시아" style="text-align: center;">
														아시아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.32.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="AFC 챔피언스리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.32.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_142_list" aria-autocomplete="list" aria-controls="rc_select_142_list" readonly="" unselectable="on" value="" id="rc_select_142" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="24637">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="24637" style="text-align: center;">
														24637
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/270.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="잉글랜드" style="text-align: center;">
														잉글랜드
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.33.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리그 2" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.33.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_143_list" aria-autocomplete="list" aria-controls="rc_select_143_list" readonly="" unselectable="on" value="" id="rc_select_143" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="25689">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="25689" style="text-align: center;">
														25689
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/305.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="아이슬란드" style="text-align: center;">
														아이슬란드
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.34.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="리그컵" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.34.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_144_list" aria-autocomplete="list" aria-controls="rc_select_144_list" readonly="" unselectable="on" value="" id="rc_select_144" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="26031">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="26031" style="text-align: center;">
														26031
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/215.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="오스트리아" style="text-align: center;">
														오스트리아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.35.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="분데스리가" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.35.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_145_list" aria-autocomplete="list" aria-controls="rc_select_145_list" readonly="" unselectable="on" value="" id="rc_select_145" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27145">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27145" style="text-align: center;">
														27145
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/313.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="이탈리아" style="text-align: center;">
														이탈리아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.36.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="세리에 A (여자)" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.36.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_146_list" aria-autocomplete="list" aria-controls="rc_select_146_list" readonly="" unselectable="on" value="" id="rc_select_146" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27323">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27323" style="text-align: center;">
														27323
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/286.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="독일" style="text-align: center;">
														독일
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.37.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="분데스리가 (여)" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.37.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_147_list" aria-autocomplete="list" aria-controls="rc_select_147_list" readonly="" unselectable="on" value="" id="rc_select_147" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27411">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27411" style="text-align: center;">
														27411
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/285.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="조지아" style="text-align: center;">
														조지아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.38.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="크리스탈벳 에로브눌리 리가" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.38.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_148_list" aria-autocomplete="list" aria-controls="rc_select_148_list" readonly="" unselectable="on" value="" id="rc_select_148" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27647">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27647" style="text-align: center;">
														27647
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/347.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="멕시코" style="text-align: center;">
														멕시코
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.39.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="U20 리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.39.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_149_list" aria-autocomplete="list" aria-controls="rc_select_149_list" readonly="" unselectable="on" value="" id="rc_select_149" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27687">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27687" style="text-align: center;">
														27687
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/419.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="스페인" style="text-align: center;">
														스페인
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.40.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="라리가2" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.40.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_150_list" aria-autocomplete="list" aria-controls="rc_select_150_list" readonly="" unselectable="on" value="" id="rc_select_150" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27695">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27695" style="text-align: center;">
														27695
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/427.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="스위스" style="text-align: center;">
														스위스
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.41.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="슈퍼리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.41.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_151_list" aria-autocomplete="list" aria-controls="rc_select_151_list" readonly="" unselectable="on" value="" id="rc_select_151" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27701">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27701" style="text-align: center;">
														27701
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/411.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="슬로바키아" style="text-align: center;">
														슬로바키아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.42.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="포르투나 리가" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.42.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_152_list" aria-autocomplete="list" aria-controls="rc_select_152_list" readonly="" unselectable="on" value="" id="rc_select_152" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27707">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27707" style="text-align: center;">
														27707
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/260.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="체코" style="text-align: center;">
														체코
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.43.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="1. 리가" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.43.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_153_list" aria-autocomplete="list" aria-controls="rc_select_153_list" readonly="" unselectable="on" value="" id="rc_select_153" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27731">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27731" style="text-align: center;">
														27731
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/384.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="폴란드" style="text-align: center;">
														폴란드
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.44.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="엑스트라클라사" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.44.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_154_list" aria-autocomplete="list" aria-controls="rc_select_154_list" readonly="" unselectable="on" value="" id="rc_select_154" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27735">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27735" style="text-align: center;">
														27735
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/255.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="크로아티아" style="text-align: center;">
														크로아티아
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.45.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="HNL" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.45.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_155_list" aria-autocomplete="list" aria-controls="rc_select_155_list" readonly="" unselectable="on" value="" id="rc_select_155" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27895">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27895" style="text-align: center;">
														27895
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/222.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="벨기에" style="text-align: center;">
														벨기에
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.46.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="챌린저 프로리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.46.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_156_list" aria-autocomplete="list" aria-controls="rc_select_156_list" readonly="" unselectable="on" value="" id="rc_select_156" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="27921">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="27921" style="text-align: center;">
														27921
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/312.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="이스라엘" style="text-align: center;">
														이스라엘
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.47.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="레우밋 리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.47.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_157_list" aria-autocomplete="list" aria-controls="rc_select_157_list" readonly="" unselectable="on" value="" id="rc_select_157" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="28041">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="28041" style="text-align: center;">
														28041
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/286.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="독일" style="text-align: center;">
														독일
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.48.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="함부르크 오벨리가" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.48.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_158_list" aria-autocomplete="list" aria-controls="rc_select_158_list" readonly="" unselectable="on" value="" id="rc_select_158" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
													</td>
												</tr>
												<tr class="ant-table-row ant-table-row-level-0" data-row-key="28077">
													<td class="ant-table-cell legue_info_no ant-table-cell-ellipsis" title="28077" style="text-align: center;">
														28077
													</td>
													<td class="ant-table-cell add_type ant-table-cell-ellipsis" title="기본 API" style="text-align: center;">
														기본 API
													</td>
													<td class="ant-table-cell nation_info_no ant-table-cell-ellipsis" style="text-align: center;">
														<img class="img" src="./img/453.png">
													</td>
													<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
														축구
													</td>
													<td class="ant-table-cell nation_name ant-table-cell-ellipsis" title="베트남" style="text-align: center;">
														베트남
													</td>
													<td class="ant-table-cell legue_public_name ant-table-cell-ellipsis" style="text-align: center;">
														<input name="data.49.legue_public_name" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="V-리그" style="width: 200px;">
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.49.popularity">
															<div class="ant-select-selector">
																<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_159_list" aria-autocomplete="list" aria-controls="rc_select_159_list" readonly="" unselectable="on" value="" id="rc_select_159" style="opacity: 0;"></span><span class="ant-select-selection-item" title="보통">보통</span>
															</div>
															<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
														</div>
													</td>
													<td class="ant-table-cell is_prematch ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell is_inplay ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
														<div class="manage_wrap">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red"><span>삭제</span></button>
														</div>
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
										<li title="28" class="ant-pagination-item ant-pagination-item-28" tabindex="0"><a rel="nofollow">28</a></li>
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
	<div class="ant-modal-root css-1x5bhkn">
		<div class="ant-modal-mask">
		</div>
		<div tabindex="-1" class="ant-modal-wrap">
			<div role="dialog" aria-labelledby=":r3q:" aria-modal="true" class="ant-modal css-1x5bhkn modal_add_league admin__modal" style="top: 0px; width: 500px; transform-origin: 1127px 236px;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r3q:">
						</div>
					</div>
					<div class="ant-modal-body">
						<form class="ant-form ant-form-horizontal css-1x5bhkn">
							<div class="finish_button">
								<button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm form_btn"><span>리그등록</span></button>
							</div>
							<div class="form_modal_wrapper">
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										종목 선택
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="sports_category_no" style="width: 150px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_55_list" aria-autocomplete="list" aria-controls="rc_select_55_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_55"></span><span class="ant-select-selection-placeholder">종목 선택</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										리그명
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<input name="legue_name" placeholder="리그명" class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 150px;">
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										국가
									</div>
									<div class="form_item_value_area">
										<div class="error_wrapper">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow ant-select-show-search" name="nation_info_no" style="width: 150px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_56_list" aria-autocomplete="list" aria-controls="rc_select_56_list" value="" id="rc_select_56"></span><span class="ant-select-selection-placeholder">국가</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										프리매치 사용여부
									</div>
									<div class="form_item_value_area">
										<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked border_blue css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										인플레이 사용여부
									</div>
									<div class="form_item_value_area">
										<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked border_blue css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span></label>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="form_item_label">
										인기도
									</div>
									<div class="form_item_value_area">
										<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="popularity" style="width: 150px;">
											<div class="ant-select-selector">
												<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_57_list" aria-autocomplete="list" aria-controls="rc_select_57_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_57"></span><span class="ant-select-selection-item" title="높음">높음</span>
											</div>
											<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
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
		</div>
	</div>
</div>
</body>
</html>