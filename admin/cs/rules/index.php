<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_cs_rules">
		<div class="title-area">
			<div class="title">
				규정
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
									<colgroup><col style="width: 100px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 600px;"><col style="width: 200px;"><col style="width: 150px;"><col style="width: 300px;"><col style="width: 160px;"><col style="width: 160px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell order_value ant-table-cell-ellipsis" title="출력순서" scope="col" style="text-align: center;">
											출력순서
										</th>
										<th class="ant-table-cell is_public ant-table-cell-ellipsis" title="출력여부" scope="col" style="text-align: center;">
											출력여부
										</th>
										<th class="ant-table-cell board_title ant-table-cell-ellipsis" title="제목" scope="col" style="text-align: center;">
											제목
										</th>
										<th class="ant-table-cell board_sub_title ant-table-cell-ellipsis" title="규정타입" scope="col" style="text-align: center;">
											규정타입
										</th>
										<th class="ant-table-cell user_name ant-table-cell-ellipsis" title="작성자" scope="col" style="text-align: center;">
											작성자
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="11">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="11" style="text-align: center;">
											11
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" disabled="" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.0.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_528_list" aria-autocomplete="list" aria-controls="rc_select_528_list" readonly="" unselectable="on" value="" id="rc_select_528" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">스포츠 - 배팅 및 종목별 배팅규정 설명</span>
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 120px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_529_list" aria-autocomplete="list" aria-controls="rc_select_529_list" readonly="" unselectable="on" value="" id="rc_select_529" style="opacity: 0;"></span><span class="ant-select-selection-item" title="프리매치규정">프리매치규정</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-21 08:41:33 " style="text-align: center;">
											2024-01-21 08:41:33
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="13">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="13" style="text-align: center;">
											13
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.1.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_530_list" aria-autocomplete="list" aria-controls="rc_select_530_list" readonly="" unselectable="on" value="" id="rc_select_530" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">스포츠 - 단폴 및 다폴더 규정안내</span>
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 120px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_531_list" aria-autocomplete="list" aria-controls="rc_select_531_list" readonly="" unselectable="on" value="" id="rc_select_531" style="opacity: 0;"></span><span class="ant-select-selection-item" title="베팅규정">베팅규정</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-21 09:06:44 " style="text-align: center;">
											2024-01-21 09:06:44
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="12">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="12" style="text-align: center;">
											12
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.2.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_532_list" aria-autocomplete="list" aria-controls="rc_select_532_list" readonly="" unselectable="on" value="" id="rc_select_532" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">스포츠 및 실시간 - 축배팅 및 보험배팅, 적중특례 규정 안내</span>
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 120px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_533_list" aria-autocomplete="list" aria-controls="rc_select_533_list" readonly="" unselectable="on" value="" id="rc_select_533" style="opacity: 0;"></span><span class="ant-select-selection-item" title="충전규정">충전규정</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-21 08:56:22 " style="text-align: center;">
											2024-01-21 08:56:22
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="15">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="15" style="text-align: center;">
											15
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.3.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_534_list" aria-autocomplete="list" aria-controls="rc_select_534_list" readonly="" unselectable="on" value="" id="rc_select_534" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">카지노,슬롯 - 게임 이용안내 및 규정</span>
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 120px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_535_list" aria-autocomplete="list" aria-controls="rc_select_535_list" readonly="" unselectable="on" value="" id="rc_select_535" style="opacity: 0;"></span><span class="ant-select-selection-item" title="환전규정">환전규정</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-21 09:36:58 " style="text-align: center;">
											2024-01-21 09:36:58
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="14">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="14" style="text-align: center;">
											14
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" disabled="" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.4.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_536_list" aria-autocomplete="list" aria-controls="rc_select_536_list" readonly="" unselectable="on" value="" id="rc_select_536" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">미니게임- 이용안내 및 규정</span>
										</td>
										<td class="ant-table-cell board_sub_title ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 120px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_537_list" aria-autocomplete="list" aria-controls="rc_select_537_list" readonly="" unselectable="on" value="" id="rc_select_537" style="opacity: 0;"></span><span class="ant-select-selection-item" title="인플레이규정">인플레이규정</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-21 09:32:28 " style="text-align: center;">
											2024-01-21 09:32:28
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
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