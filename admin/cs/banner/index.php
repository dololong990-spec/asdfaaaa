<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_cs_banner">
		<div class="title-area">
			<div class="title">
				배너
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
									<colgroup><col style="width: 100px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 140px;"><col style="width: 140px;"><col style="width: 160px;"><col style="width: 160px;"></colgroup>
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="105">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="105" style="text-align: center;">
											105
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" disabled="" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.0.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_553_list" aria-autocomplete="list" aria-controls="rc_select_553_list" readonly="" unselectable="on" value="" id="rc_select_553" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">TEST</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-27 13:50:46 " style="text-align: center;">
											2024-01-27 13:50:46
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="86">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="86" style="text-align: center;">
											86
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.1.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_554_list" aria-autocomplete="list" aria-controls="rc_select_554_list" readonly="" unselectable="on" value="" id="rc_select_554" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">TEST</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-24 17:02:37 " style="text-align: center;">
											2024-01-24 17:02:37
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="85">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="85" style="text-align: center;">
											85
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.2.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_555_list" aria-autocomplete="list" aria-controls="rc_select_555_list" readonly="" unselectable="on" value="" id="rc_select_555" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">TEST</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-24 16:58:35 " style="text-align: center;">
											2024-01-24 16:58:35
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="73">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="73" style="text-align: center;">
											73
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.3.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_556_list" aria-autocomplete="list" aria-controls="rc_select_556_list" readonly="" unselectable="on" value="" id="rc_select_556" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">배너중간본</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-24 11:28:50 " style="text-align: center;">
											2024-01-24 11:28:50
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="70">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="70" style="text-align: center;">
											70
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.4.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_557_list" aria-autocomplete="list" aria-controls="rc_select_557_list" readonly="" unselectable="on" value="" id="rc_select_557" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">.</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-23 19:26:28 " style="text-align: center;">
											2024-01-23 19:26:28
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="173.245.219.245" style="text-align: center;">
											173.245.219.245
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="5">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="5" style="text-align: center;">
											5
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.5.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_558_list" aria-autocomplete="list" aria-controls="rc_select_558_list" readonly="" unselectable="on" value="" id="rc_select_558" style="opacity: 0;"></span><span class="ant-select-selection-item" title="공개">공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">배너5</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-19 17:23:59 " style="text-align: center;">
											2024-01-19 17:23:59
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="175.198.81.237" style="text-align: center;">
											175.198.81.237
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell order_value ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; justify-content: center; gap: 10px;">
												<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M3 19h18a1.002 1.002 0 0 0 .823-1.569l-9-13c-.373-.539-1.271-.539-1.645 0l-9 13A.999.999 0 0 0 3 19z"></path></svg></span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-icon-only" disabled="" style="background: rgb(245, 245, 245); border-color: rgb(245, 245, 245); height: 24px;"><span class="ant-btn-icon"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#333" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(51, 51, 51);"><path d="M11.178 19.569a.998.998 0 0 0 1.644 0l9-13A.999.999 0 0 0 21 5H3a1.002 1.002 0 0 0-.822 1.569l9 13z"></path></svg></span></button>
											</div>
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="list.6.is_public">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_559_list" aria-autocomplete="list" aria-controls="rc_select_559_list" readonly="" unselectable="on" value="" id="rc_select_559" style="opacity: 0;"></span><span class="ant-select-selection-item" title="비공개">비공개</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">배너1</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-01-19 17:16:49 " style="text-align: center;">
											2024-01-19 17:16:49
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