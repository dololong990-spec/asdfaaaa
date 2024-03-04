<?php
include_once('../../../admin/admin_head.php'); 
?> 
<div class="admin_contents">
	<div class="content__wrapper content_cs_template">
		<div class="title-area">
			<div class="title">
				<div class="template_title_wrap">
					템플릿관리
					<div class="ant-radio-group ant-radio-group-outline template_type_wrapper css-1x5bhkn">
						<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>기본<span class="description">펼쳐져서 모든 정보가 보입니다. (템플릿이 적을때 추천)</span></span></label><label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="2" checked=""><span class="ant-radio-inner"></span></span><span>분류<span class="description">셀렉트 박스로 분류가 나뉘는 타입입니다. (템플릿이 많을때 추천)</span></span></label>
					</div>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>저장</span></button>
				</div>
			</div>
		</div>
		<div class="content-area">
			<div class="content_button_area">
				<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button"><span>순서 저장</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button" style="cursor: pointer;"><span>글쓰기</span></button>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 100px;"><col style="width: 100px;"><col style="width: 150px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 160px;"><col style="width: 160px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="종류" scope="col" style="text-align: center;">
											종류
										</th>
										<th class="ant-table-cell is_public ant-table-cell-ellipsis" title="출력여부" scope="col" style="text-align: center;">
											출력여부
										</th>
										<th class="ant-table-cell board_title ant-table-cell-ellipsis" title="제목" scope="col" style="text-align: center;">
											제목
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="등록일" scope="col" style="text-align: center;">
											등록일
										</th>
										<th class="ant-table-cell ip ant-table-cell-ellipsis" title="아이피" scope="col" style="text-align: center;">
											아이피
										</th>
										<th class="ant-table-cell manage ant-table-cell-ellipsis" title="관리" scope="col" style="text-align: center;">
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="125">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="125" style="text-align: center;">
											125
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="개인정보변경" style="text-align: center;">
											개인정보변경
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.0.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_560_list" aria-autocomplete="list" aria-controls="rc_select_560_list" readonly="" unselectable="on" value="" id="rc_select_560" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">개인정보변경2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-02 13:32:40 " style="text-align: center;">
											2024-02-02 13:32:40
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="124">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="124" style="text-align: center;">
											124
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="입/출금 관련" style="text-align: center;">
											입/출금 관련
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.1.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_561_list" aria-autocomplete="list" aria-controls="rc_select_561_list" readonly="" unselectable="on" value="" id="rc_select_561" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">입/출금 관련2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-02 13:32:30 " style="text-align: center;">
											2024-02-02 13:32:30
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="123">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="123" style="text-align: center;">
											123
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="코인계좌" style="text-align: center;">
											코인계좌
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.2.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_562_list" aria-autocomplete="list" aria-controls="rc_select_562_list" readonly="" unselectable="on" value="" id="rc_select_562" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">코인계좌2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-02 13:32:15 " style="text-align: center;">
											2024-02-02 13:32:15
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="122">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="122" style="text-align: center;">
											122
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="베팅/이용제한" style="text-align: center;">
											베팅/이용제한
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.3.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_563_list" aria-autocomplete="list" aria-controls="rc_select_563_list" readonly="" unselectable="on" value="" id="rc_select_563" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">베팅/이용제한2</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-02 13:32:06 " style="text-align: center;">
											2024-02-02 13:32:06
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="121">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="121" style="text-align: center;">
											121
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="베팅/이용제한" style="text-align: center;">
											베팅/이용제한
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.4.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_564_list" aria-autocomplete="list" aria-controls="rc_select_564_list" readonly="" unselectable="on" value="" id="rc_select_564" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">베팅/이용제한</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-02 13:31:40 " style="text-align: center;">
											2024-02-02 13:31:40
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="120">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="120" style="text-align: center;">
											120
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="입/출금 관련" style="text-align: center;">
											입/출금 관련
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.5.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_565_list" aria-autocomplete="list" aria-controls="rc_select_565_list" readonly="" unselectable="on" value="" id="rc_select_565" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">입/출금 관련</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-02 13:31:29 " style="text-align: center;">
											2024-02-02 13:31:29
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="119">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="119" style="text-align: center;">
											119
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="개인정보변경" style="text-align: center;">
											개인정보변경
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.6.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_566_list" aria-autocomplete="list" aria-controls="rc_select_566_list" readonly="" unselectable="on" value="" id="rc_select_566" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">개인정보변경</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-02 13:31:09 " style="text-align: center;">
											2024-02-02 13:31:09
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="118">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="118" style="text-align: center;">
											118
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="코인계좌" style="text-align: center;">
											코인계좌
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.7.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_567_list" aria-autocomplete="list" aria-controls="rc_select_567_list" readonly="" unselectable="on" value="" id="rc_select_567" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">코인계좌</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-02 13:30:58 " style="text-align: center;">
											2024-02-02 13:30:58
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="51">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="51" style="text-align: center;">
											51
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="간편답변" style="text-align: center;">
											간편답변
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.8.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_568_list" aria-autocomplete="list" aria-controls="rc_select_568_list" readonly="" unselectable="on" value="" id="rc_select_568" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">테스트</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-21 22:41:01 " style="text-align: center;">
											2024-01-21 22:41:01
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="103.167.160.201" style="text-align: center;">
											103.167.160.201
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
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