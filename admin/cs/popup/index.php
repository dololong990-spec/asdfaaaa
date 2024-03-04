<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_cs_popup">
		<div class="title-area">
			<div class="title">
				공지팝업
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
									<colgroup><col style="width: 100px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 600px;"><col style="width: 150px;"><col style="width: 300px;"><col style="width: 160px;"><col style="width: 160px;"></colgroup>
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="114">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="114" style="text-align: center;">
											114
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" disabled="" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.0.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_538_list" aria-autocomplete="list" aria-controls="rc_select_538_list" readonly="" unselectable="on" value="" id="rc_select_538" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span style="cursor: pointer;">TEST</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="2024-01-30 11:43:45 " style="text-align: center;">
											2024-01-30 11:43:45
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis ant-table-cell-row-hover" title="173.245.219.235" style="text-align: center;">
											173.245.219.235
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis ant-table-cell-row-hover" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="113">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="113" style="text-align: center;">
											113
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.1.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_539_list" aria-autocomplete="list" aria-controls="rc_select_539_list" readonly="" unselectable="on" value="" id="rc_select_539" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">TEST3</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-29 17:41:56 " style="text-align: center;">
											2024-01-29 17:41:56
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.241" style="text-align: center;">
											173.245.219.241
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="104">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="104" style="text-align: center;">
											104
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.2.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_540_list" aria-autocomplete="list" aria-controls="rc_select_540_list" readonly="" unselectable="on" value="" id="rc_select_540" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">TEST</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-27 12:47:56 " style="text-align: center;">
											2024-01-27 12:47:56
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="103">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="103" style="text-align: center;">
											103
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.3.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_541_list" aria-autocomplete="list" aria-controls="rc_select_541_list" readonly="" unselectable="on" value="" id="rc_select_541" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">TEST</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-27 12:44:27 " style="text-align: center;">
											2024-01-27 12:44:27
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="102">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="102" style="text-align: center;">
											102
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.4.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_542_list" aria-autocomplete="list" aria-controls="rc_select_542_list" readonly="" unselectable="on" value="" id="rc_select_542" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">10</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:07:15 " style="text-align: center;">
											2024-01-26 17:07:15
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="101">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="101" style="text-align: center;">
											101
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.5.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_543_list" aria-autocomplete="list" aria-controls="rc_select_543_list" readonly="" unselectable="on" value="" id="rc_select_543" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">9</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:07:08 " style="text-align: center;">
											2024-01-26 17:07:08
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="100">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="100" style="text-align: center;">
											100
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.6.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_544_list" aria-autocomplete="list" aria-controls="rc_select_544_list" readonly="" unselectable="on" value="" id="rc_select_544" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">8</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:07:00 " style="text-align: center;">
											2024-01-26 17:07:00
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="99">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="99" style="text-align: center;">
											99
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.7.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_545_list" aria-autocomplete="list" aria-controls="rc_select_545_list" readonly="" unselectable="on" value="" id="rc_select_545" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">7</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:06:52 " style="text-align: center;">
											2024-01-26 17:06:52
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="98">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="98" style="text-align: center;">
											98
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.8.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_546_list" aria-autocomplete="list" aria-controls="rc_select_546_list" readonly="" unselectable="on" value="" id="rc_select_546" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">6</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:06:45 " style="text-align: center;">
											2024-01-26 17:06:45
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="97">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="97" style="text-align: center;">
											97
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.9.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_547_list" aria-autocomplete="list" aria-controls="rc_select_547_list" readonly="" unselectable="on" value="" id="rc_select_547" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">5</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:06:35 " style="text-align: center;">
											2024-01-26 17:06:35
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="96">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="96" style="text-align: center;">
											96
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.10.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_548_list" aria-autocomplete="list" aria-controls="rc_select_548_list" readonly="" unselectable="on" value="" id="rc_select_548" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">4</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:06:27 " style="text-align: center;">
											2024-01-26 17:06:27
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="95">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="95" style="text-align: center;">
											95
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.11.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_549_list" aria-autocomplete="list" aria-controls="rc_select_549_list" readonly="" unselectable="on" value="" id="rc_select_549" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">3</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:06:20 " style="text-align: center;">
											2024-01-26 17:06:20
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="94">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="94" style="text-align: center;">
											94
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.12.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_550_list" aria-autocomplete="list" aria-controls="rc_select_550_list" readonly="" unselectable="on" value="" id="rc_select_550" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">2</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:06:13 " style="text-align: center;">
											2024-01-26 17:06:13
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="93">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="93" style="text-align: center;">
											93
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" disabled="" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.13.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_551_list" aria-autocomplete="list" aria-controls="rc_select_551_list" readonly="" unselectable="on" value="" id="rc_select_551" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="관리자" style="text-align: center;">
											관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-26 17:06:06 " style="text-align: center;">
											2024-01-26 17:06:06
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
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
