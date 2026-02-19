<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_game_category">
		<div class="title-area">
			<div class="title">
				종목관리(배당마진설정)
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="part">
						<div class="top_label">
							수익률 계산기(승무패 배당입력)
						</div>
						<div class="calculate_box">
							<div class="ant-space-compact css-1x5bhkn">
								<span class="ant-input-group-wrapper ant-input-compact-item ant-input-compact-first-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span><span>-</span><span class="ant-input-group-wrapper ant-input-compact-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span><span>-</span><span class="ant-input-group-wrapper ant-input-compact-item ant-input-compact-last-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
							</div>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>계산하기</span></button>
							<div class="ant-space-compact css-1x5bhkn">
								<span class="ant-input-group-wrapper ant-input-compact-item ant-input-compact-first-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 130px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">마진율</span><input type="number" readonly="" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span><span class="ant-input-group-wrapper ant-input-compact-item ant-input-compact-last-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 130px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">환수율</span><input type="number" readonly="" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							수익률 계산기(그외 배당입력)
						</div>
						<div class="calculate_box">
							<div class="ant-space-compact css-1x5bhkn">
								<span class="ant-input-group-wrapper ant-input-compact-item ant-input-compact-first-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span><span>vs</span><span class="ant-input-group-wrapper ant-input-compact-item ant-input-compact-last-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
							</div>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>계산하기</span></button>
							<div class="ant-space-compact css-1x5bhkn">
								<span class="ant-input-group-wrapper ant-input-compact-item ant-input-compact-first-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 130px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">마진율</span><input type="number" readonly="" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span><span class="ant-input-group-wrapper ant-input-compact-item ant-input-compact-last-item ant-input-group-wrapper-sm css-1x5bhkn" style="width: 130px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">환수율</span><input type="number" readonly="" step="0.001" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							스포츠종목
						</div>
						<div class="ant-checkbox-group filter_area_checkbox_group css-1x5bhkn">
							<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="1"><span class="ant-checkbox-inner"></span></span><span>축구</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="2"><span class="ant-checkbox-inner"></span></span><span>야구</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="3"><span class="ant-checkbox-inner"></span></span><span>농구</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="4"><span class="ant-checkbox-inner"></span></span><span>배구</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="5"><span class="ant-checkbox-inner"></span></span><span>하키</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="6"><span class="ant-checkbox-inner"></span></span><span>미식축구</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="7"><span class="ant-checkbox-inner"></span></span><span>테니스</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="11"><span class="ant-checkbox-inner"></span></span><span>e스포츠 롤</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="12"><span class="ant-checkbox-inner"></span></span><span>e스포츠 도타2</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="13"><span class="ant-checkbox-inner"></span></span><span>e스포츠 카스</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="14"><span class="ant-checkbox-inner"></span></span><span>e스포츠 스타</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							종류
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="[]" checked=""><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="[10,20]"><span class="ant-radio-inner"></span></span><span>프리매치</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="[30]"><span class="ant-radio-inner"></span></span><span>인플레이</span></label>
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
									<colgroup><col style="width: 150px;"><col style="width: 100px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 150px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="스포츠 정보" scope="col" style="text-align: center;">
											스포츠 정보
										</th>
										<th class="ant-table-cell plan_name ant-table-cell-ellipsis" title="구분" scope="col" style="text-align: center;">
											구분
										</th>
										<th class="ant-table-cell market_name ant-table-cell-ellipsis" title="게임 정보" scope="col" style="text-align: center;">
											게임 정보
										</th>
										<th class="ant-table-cell margin ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<div class="th_all_wrapper">
												마진 (사이트 이익율)<input type="number" class="ant-input ant-input-sm css-1x5bhkn" value="" style="width: 50px; text-align: center;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>일괄적용</span></button>
											</div>
										</th>
										<th class="ant-table-cell min_odds ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<div class="th_all_wrapper">
												최소배당<input type="number" class="ant-input ant-input-sm css-1x5bhkn" value="" style="width: 50px; text-align: center;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>일괄적용</span></button>
											</div>
										</th>
										<th class="ant-table-cell max_odds ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<div class="th_all_wrapper">
												최대배당<input type="number" class="ant-input ant-input-sm css-1x5bhkn" value="" style="width: 50px; text-align: center;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>일괄적용</span></button>
											</div>
										</th>
										<th class="ant-table-cell select_base ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<div class="th_all_wrapper">
												선택 기준점
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 70px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_210_list" aria-autocomplete="list" aria-controls="rc_select_210_list" readonly="" unselectable="on" value="" id="rc_select_210" style="opacity: 0;"></span><span class="ant-select-selection-placeholder"></span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>일괄적용</span></button>
											</div>
										</th>
										<th class="ant-table-cell max_base ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<div class="th_all_wrapper">
												사용 기준점 개수
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 70px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_211_list" aria-autocomplete="list" aria-controls="rc_select_211_list" readonly="" unselectable="on" value="" id="rc_select_211" style="opacity: 0;"></span><span class="ant-select-selection-placeholder"></span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>일괄적용</span></button>
											</div>
										</th>
										<th class="ant-table-cell extensio_type ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											<div class="th_all_wrapper">
												연장 여부
												<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 100px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_212_list" aria-autocomplete="list" aria-controls="rc_select_212_list" readonly="" unselectable="on" value="" id="rc_select_212" style="opacity: 0;"></span><span class="ant-select-selection-placeholder"></span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>일괄적용</span></button>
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1101">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="승무패" style="text-align: center;">
											승무패
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.0.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.0.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.0.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.0.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_213_list" aria-autocomplete="list" aria-controls="rc_select_213_list" readonly="" unselectable="on" value="" id="rc_select_213" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.0.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_214_list" aria-autocomplete="list" aria-controls="rc_select_214_list" readonly="" unselectable="on" value="" id="rc_select_214" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1102">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
											핸디캡
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.1.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.1.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.1.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.1.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_215_list" aria-autocomplete="list" aria-controls="rc_select_215_list" readonly="" unselectable="on" value="" id="rc_select_215" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.1.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_216_list" aria-autocomplete="list" aria-controls="rc_select_216_list" readonly="" unselectable="on" value="" id="rc_select_216" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1103">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
											오버언더
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.2.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.2.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.2.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.2.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_217_list" aria-autocomplete="list" aria-controls="rc_select_217_list" readonly="" unselectable="on" value="" id="rc_select_217" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.2.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_218_list" aria-autocomplete="list" aria-controls="rc_select_218_list" readonly="" unselectable="on" value="" id="rc_select_218" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1104">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더" style="text-align: center;">
											1팀 오버언더
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.3.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.3.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.3.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.3.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_219_list" aria-autocomplete="list" aria-controls="rc_select_219_list" readonly="" unselectable="on" value="" id="rc_select_219" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.3.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_220_list" aria-autocomplete="list" aria-controls="rc_select_220_list" readonly="" unselectable="on" value="" id="rc_select_220" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1105">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="2팀 오버언더" style="text-align: center;">
											2팀 오버언더
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.4.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.4.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.4.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.4.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_221_list" aria-autocomplete="list" aria-controls="rc_select_221_list" readonly="" unselectable="on" value="" id="rc_select_221" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.4.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_222_list" aria-autocomplete="list" aria-controls="rc_select_222_list" readonly="" unselectable="on" value="" id="rc_select_222" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1106">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="짝홀" style="text-align: center;">
											짝홀
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.5.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.5.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.5.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.5.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_223_list" aria-autocomplete="list" aria-controls="rc_select_223_list" readonly="" unselectable="on" value="" id="rc_select_223" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.5.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_224_list" aria-autocomplete="list" aria-controls="rc_select_224_list" readonly="" unselectable="on" value="" id="rc_select_224" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1107">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="승무패 - 전반" style="text-align: center;">
											승무패 - 전반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.6.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.6.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.6.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.6.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_225_list" aria-autocomplete="list" aria-controls="rc_select_225_list" readonly="" unselectable="on" value="" id="rc_select_225" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.6.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_226_list" aria-autocomplete="list" aria-controls="rc_select_226_list" readonly="" unselectable="on" value="" id="rc_select_226" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1108">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="핸디캡 - 전반" style="text-align: center;">
											핸디캡 - 전반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.7.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.7.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.7.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.7.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_227_list" aria-autocomplete="list" aria-controls="rc_select_227_list" readonly="" unselectable="on" value="" id="rc_select_227" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.7.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_228_list" aria-autocomplete="list" aria-controls="rc_select_228_list" readonly="" unselectable="on" value="" id="rc_select_228" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1109">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더 - 전반" style="text-align: center;">
											오버언더 - 전반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.8.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.8.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.8.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.8.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_229_list" aria-autocomplete="list" aria-controls="rc_select_229_list" readonly="" unselectable="on" value="" id="rc_select_229" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.8.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_230_list" aria-autocomplete="list" aria-controls="rc_select_230_list" readonly="" unselectable="on" value="" id="rc_select_230" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1110">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 오버언더 - 전반" style="text-align: center;">
											1팀 오버언더 - 전반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.9.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.9.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.9.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.9.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_231_list" aria-autocomplete="list" aria-controls="rc_select_231_list" readonly="" unselectable="on" value="" id="rc_select_231" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.9.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_232_list" aria-autocomplete="list" aria-controls="rc_select_232_list" readonly="" unselectable="on" value="" id="rc_select_232" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1111">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="2팀 오버언더 - 전반" style="text-align: center;">
											2팀 오버언더 - 전반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.10.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.10.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.10.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.10.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_233_list" aria-autocomplete="list" aria-controls="rc_select_233_list" readonly="" unselectable="on" value="" id="rc_select_233" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.10.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_234_list" aria-autocomplete="list" aria-controls="rc_select_234_list" readonly="" unselectable="on" value="" id="rc_select_234" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1112">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="짝홀 - 전반" style="text-align: center;">
											짝홀 - 전반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.11.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.11.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.11.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.11.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_235_list" aria-autocomplete="list" aria-controls="rc_select_235_list" readonly="" unselectable="on" value="" id="rc_select_235" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.11.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_236_list" aria-autocomplete="list" aria-controls="rc_select_236_list" readonly="" unselectable="on" value="" id="rc_select_236" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1113">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 짝홀" style="text-align: center;">
											1팀 짝홀
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.12.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.12.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.12.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.12.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_237_list" aria-autocomplete="list" aria-controls="rc_select_237_list" readonly="" unselectable="on" value="" id="rc_select_237" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.12.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_238_list" aria-autocomplete="list" aria-controls="rc_select_238_list" readonly="" unselectable="on" value="" id="rc_select_238" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1114">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="2팀 짝홀" style="text-align: center;">
											2팀 짝홀
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.13.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.13.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.13.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.13.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_239_list" aria-autocomplete="list" aria-controls="rc_select_239_list" readonly="" unselectable="on" value="" id="rc_select_239" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.13.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_240_list" aria-autocomplete="list" aria-controls="rc_select_240_list" readonly="" unselectable="on" value="" id="rc_select_240" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1115">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="정확한 스코어" style="text-align: center;">
											정확한 스코어
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.14.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.14.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.14.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.14.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_241_list" aria-autocomplete="list" aria-controls="rc_select_241_list" readonly="" unselectable="on" value="" id="rc_select_241" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.14.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_242_list" aria-autocomplete="list" aria-controls="rc_select_242_list" readonly="" unselectable="on" value="" id="rc_select_242" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1116">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="양팀 모두 득점" style="text-align: center;">
											양팀 모두 득점
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.15.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.15.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.15.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.15.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_243_list" aria-autocomplete="list" aria-controls="rc_select_243_list" readonly="" unselectable="on" value="" id="rc_select_243" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.15.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_244_list" aria-autocomplete="list" aria-controls="rc_select_244_list" readonly="" unselectable="on" value="" id="rc_select_244" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1117">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="더블 찬스" style="text-align: center;">
											더블 찬스
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.16.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.16.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.16.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.16.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_245_list" aria-autocomplete="list" aria-controls="rc_select_245_list" readonly="" unselectable="on" value="" id="rc_select_245" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.16.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_246_list" aria-autocomplete="list" aria-controls="rc_select_246_list" readonly="" unselectable="on" value="" id="rc_select_246" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1118">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="유럽 핸디캡" style="text-align: center;">
											유럽 핸디캡
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.17.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.17.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.17.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.17.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_247_list" aria-autocomplete="list" aria-controls="rc_select_247_list" readonly="" unselectable="on" value="" id="rc_select_247" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.17.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_248_list" aria-autocomplete="list" aria-controls="rc_select_248_list" readonly="" unselectable="on" value="" id="rc_select_248" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1119">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="오버언더 3Way" style="text-align: center;">
											오버언더 3Way
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.18.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.18.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.18.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.18.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_249_list" aria-autocomplete="list" aria-controls="rc_select_249_list" readonly="" unselectable="on" value="" id="rc_select_249" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.18.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_250_list" aria-autocomplete="list" aria-controls="rc_select_250_list" readonly="" unselectable="on" value="" id="rc_select_250" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1120">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="클린시트 유지" style="text-align: center;">
											클린시트 유지
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.19.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.19.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.19.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.19.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_251_list" aria-autocomplete="list" aria-controls="rc_select_251_list" readonly="" unselectable="on" value="" id="rc_select_251" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.19.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_252_list" aria-autocomplete="list" aria-controls="rc_select_252_list" readonly="" unselectable="on" value="" id="rc_select_252" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1121">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="전반/후반" style="text-align: center;">
											전반/후반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.20.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.20.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.20.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.20.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_253_list" aria-autocomplete="list" aria-controls="rc_select_253_list" readonly="" unselectable="on" value="" id="rc_select_253" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.20.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_254_list" aria-autocomplete="list" aria-controls="rc_select_254_list" readonly="" unselectable="on" value="" id="rc_select_254" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1122">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="하프타임/풀타임" style="text-align: center;">
											하프타임/풀타임
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.21.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.21.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.21.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.21.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_255_list" aria-autocomplete="list" aria-controls="rc_select_255_list" readonly="" unselectable="on" value="" id="rc_select_255" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.21.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_256_list" aria-autocomplete="list" aria-controls="rc_select_256_list" readonly="" unselectable="on" value="" id="rc_select_256" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1123">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="전, 후반 중 점수가 높은 하프" style="text-align: center;">
											전, 후반 중 점수가 높은 하프
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.22.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.22.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.22.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.22.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_257_list" aria-autocomplete="list" aria-controls="rc_select_257_list" readonly="" unselectable="on" value="" id="rc_select_257" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.22.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_258_list" aria-autocomplete="list" aria-controls="rc_select_258_list" readonly="" unselectable="on" value="" id="rc_select_258" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1124">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="전, 후반 모두에서 골" style="text-align: center;">
											전, 후반 모두에서 골
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.23.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.23.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.23.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.23.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_259_list" aria-autocomplete="list" aria-controls="rc_select_259_list" readonly="" unselectable="on" value="" id="rc_select_259" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.23.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_260_list" aria-autocomplete="list" aria-controls="rc_select_260_list" readonly="" unselectable="on" value="" id="rc_select_260" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1125">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="전, 후반 아무 하프에서 1팀 승" style="text-align: center;">
											전, 후반 아무 하프에서 1팀 승
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.24.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.24.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.24.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.24.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_261_list" aria-autocomplete="list" aria-controls="rc_select_261_list" readonly="" unselectable="on" value="" id="rc_select_261" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.24.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_262_list" aria-autocomplete="list" aria-controls="rc_select_262_list" readonly="" unselectable="on" value="" id="rc_select_262" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1126">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="전, 후반 아무 하프에서 2팀 승" style="text-align: center;">
											전, 후반 아무 하프에서 2팀 승
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.25.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.25.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="8"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.25.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.25.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_263_list" aria-autocomplete="list" aria-controls="rc_select_263_list" readonly="" unselectable="on" value="" id="rc_select_263" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.25.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_264_list" aria-autocomplete="list" aria-controls="rc_select_264_list" readonly="" unselectable="on" value="" id="rc_select_264" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1127">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="전, 후반 아무 하프에서 무승부" style="text-align: center;">
											전, 후반 아무 하프에서 무승부
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.26.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.26.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.26.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.26.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_265_list" aria-autocomplete="list" aria-controls="rc_select_265_list" readonly="" unselectable="on" value="" id="rc_select_265" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.26.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_266_list" aria-autocomplete="list" aria-controls="rc_select_266_list" readonly="" unselectable="on" value="" id="rc_select_266" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1128">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="전, 후반 아무 하프에서 양팀 모두 득점" style="text-align: center;">
											전, 후반 아무 하프에서 양팀 모두 득점
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.27.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.27.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.27.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.27.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_267_list" aria-autocomplete="list" aria-controls="rc_select_267_list" readonly="" unselectable="on" value="" id="rc_select_267" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.27.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_268_list" aria-autocomplete="list" aria-controls="rc_select_268_list" readonly="" unselectable="on" value="" id="rc_select_268" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1129">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="1팀 짝홀 - 전반" style="text-align: center;">
											1팀 짝홀 - 전반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.28.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.28.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.28.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.28.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_269_list" aria-autocomplete="list" aria-controls="rc_select_269_list" readonly="" unselectable="on" value="" id="rc_select_269" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.28.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_270_list" aria-autocomplete="list" aria-controls="rc_select_270_list" readonly="" unselectable="on" value="" id="rc_select_270" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1130">
										<td class="ant-table-cell sports_category_name ant-table-cell-ellipsis" title="축구" style="text-align: center;">
											축구
										</td>
										<td class="ant-table-cell plan_name ant-table-cell-ellipsis" title="프리매치" style="text-align: center;">
											프리매치
										</td>
										<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="2팀 짝홀 - 전반" style="text-align: center;">
											2팀 짝홀 - 전반
										</td>
										<td class="ant-table-cell margin ant-table-cell-ellipsis" style="text-align: center;">
											<div class="flex_wrap">
												<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.29.margin" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
											</div>
										</td>
										<td class="ant-table-cell min_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.29.min_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="1.01"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell max_odds ant-table-cell-ellipsis" style="text-align: center;">
											<span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 100px; text-align: center;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="data.29.max_odds" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="15"><span class="ant-input-group-addon">배당</span></span></span>
										</td>
										<td class="ant-table-cell select_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.29.select_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_271_list" aria-autocomplete="list" aria-controls="rc_select_271_list" readonly="" unselectable="on" value="" id="rc_select_271" style="opacity: 0;"></span><span class="ant-select-selection-item" title="전체">전체</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell max_base ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="data.29.max_base" style="width: 70px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_272_list" aria-autocomplete="list" aria-controls="rc_select_272_list" readonly="" unselectable="on" value="" id="rc_select_272" style="opacity: 0;"></span><span class="ant-select-selection-item" title="3개">3개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell extensio_type ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="수정" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue"><span>수정</span></button>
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
							<li title="20" class="ant-pagination-item ant-pagination-item-20" tabindex="0"><a rel="nofollow">20</a></li>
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
</body>
</html>