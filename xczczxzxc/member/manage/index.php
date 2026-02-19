<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_member_manage">
		<div class="title-area">
			<div class="title">
				회원관리
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="easy_filter_group">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>3달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>1달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>어제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>오늘</span></button>
					</div>
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input readonly="" placeholder="시작일" size="12" autocomplete="off" value="">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input readonly="" placeholder="종료일" size="12" autocomplete="off" value="">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 121px; position: absolute;">
						</div>
						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_569_list" aria-autocomplete="list" aria-controls="rc_select_569_list" readonly="" unselectable="on" value="" id="rc_select_569" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">레벨</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select select_interested css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_570_list" aria-autocomplete="list" aria-controls="rc_select_570_list" readonly="" unselectable="on" value="" id="rc_select_570" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">관심회원선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_571_list" aria-autocomplete="list" aria-controls="rc_select_571_list" value="" id="rc_select_571"></span><span class="ant-select-selection-placeholder">총판/가맹점 검색 및 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;">
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 200px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_572_list" aria-autocomplete="list" aria-controls="rc_select_572_list" readonly="" unselectable="on" value="" id="rc_select_572" style="opacity: 0;"></span><span class="ant-select-selection-item" title="닉네임">닉네임</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="검색어를 입력해주세요." class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 210px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							개인입금전용계좌
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="" checked=""><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>설정</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="0"><span class="ant-radio-inner"></span></span><span>미설정</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							회원상태
						</div>
						<div class="filter_area_checkbox_group_flex_wrap">
							<label class="ant-checkbox-wrapper admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="0"><span class="ant-checkbox-inner"></span></span><span>전체</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>대기(신규)</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>정상</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>차단</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>보류</span></label><label class="ant-checkbox-wrapper admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox"><span class="ant-checkbox-inner"></span></span><span>미입금회원</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							회원구분
						</div>
						<div class="filter_area_checkbox_group_flex_wrap">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="0" checked=""><span class="ant-checkbox-inner"></span></span><span>전체회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>대기회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>무료회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>유료회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>VIP회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked admin_filter_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" checked=""><span class="ant-checkbox-inner"></span></span><span>테스트</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							소속구분
						</div>
						<div class="ant-checkbox-group filter_area_checkbox_group css-1x5bhkn">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span><span>본사소속</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="2" checked=""><span class="ant-checkbox-inner"></span></span><span>파트너소속</span></label>
						</div>
					</div>
				</div>
			</div>
			<div class="content_summary_box">
				<div class="simple_left_summary_table auto">
					<div class="summary_item">
						<div class="label">
							전체
						</div>
						<div class="value">
							123명
						</div>
					</div>
					<div class="summary_item">
						<div class="label">
							정상
						</div>
						<div class="value">
							122명
						</div>
					</div>
					<div class="summary_item">
						<div class="label">
							차단
						</div>
						<div class="value">
							1명
						</div>
					</div>
					<div class="summary_item">
						<div class="label">
							미입금
						</div>
						<div class="value">
							0명
						</div>
					</div>
					<div class="summary_item">
						<div class="label">
							블랙
						</div>
						<div class="value">
							0명
						</div>
					</div>
				</div>
				<div class="btn_area">
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 70px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_573_list" aria-autocomplete="list" aria-controls="rc_select_573_list" readonly="" unselectable="on" value="" id="rc_select_573" style="opacity: 0;"></span><span class="ant-select-selection-item" title="30개">30개</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 204, 64), rgb(92, 204, 0));"><span>엑셀출력</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204)); cursor: pointer;"><span>회원등록</span></button>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-ping-right ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: 1920px; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 80px;"><col style="width: 50px;"><col style="width: 90px;"><col style="width: 90px;"><col style="width: 90px;"><col style="width: 170px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 120px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 60px;"><col style="width: 140px;"><col style="width: 70px;"><col style="width: 90px;"><col style="width: 160px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 66px;"><col style="width: 100px;"><col style="width: 160px;"><col style="width: 57px;"><col style="width: 57px;"><col style="width: 57px;"><col style="width: 57px;"><col style="width: 57px;"><col style="width: 57px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_level ant-table-cell-ellipsis" title="레벨" scope="col" style="text-align: center;">
											레벨
										</th>
										<th class="ant-table-cell join_code ant-table-cell-ellipsis" title="가입코드" scope="col" style="text-align: center;">
											가입코드
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="최상위" scope="col" style="text-align: center;">
											최상위
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="상위" scope="col" style="text-align: center;">
											상위
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: left;">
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
										<th aria-label="카지노/슬롯머니" class="ant-table-cell egg_balance ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="카지노/슬롯머니" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">카지노/슬롯머니</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="포인트" class="ant-table-cell point_balance ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="포인트" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">포인트</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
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
										<th class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" title="신규코드" scope="col" style="text-align: center;">
											신규코드
										</th>
										<th class="ant-table-cell user_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
											상태
										</th>
										<th class="ant-table-cell user_category ant-table-cell-ellipsis" title="구분" scope="col" style="text-align: center;">
											구분
										</th>
										<th class="ant-table-cell division_type ant-table-cell-ellipsis" title="소속" scope="col" style="text-align: center;">
											소속
										</th>
										<th class="ant-table-cell account_bank ant-table-cell-ellipsis" title="계좌정보" scope="col" style="text-align: center;">
											계좌정보
										</th>
										<th class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="환전비번" scope="col" style="text-align: center;">
											환전비번
										</th>
										<th class="ant-table-cell user_phone ant-table-cell-ellipsis" title="핸드폰" scope="col" style="text-align: center;">
											핸드폰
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
										<th aria-label="접속수" class="ant-table-cell login_count ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="접속수" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">접속수</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th class="ant-table-cell last_access_ip ant-table-cell-ellipsis" title="접속IP" scope="col" style="text-align: center;">
											접속IP
										</th>
										<th class="ant-table-cell domain_list ant-table-cell-ellipsis" title="도메인" scope="col" style="text-align: center;">
											도메인
										</th>
										<th class="ant-table-cell is_all_game ant-table-cell-ellipsis" title="전체" scope="col" style="text-align: center;">
											전체
										</th>
										<th class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" title="프리매치" scope="col" style="text-align: center;">
											프리매치
										</th>
										<th class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" title="인플레이" scope="col" style="text-align: center;">
											인플레이
										</th>
										<th class="ant-table-cell is_mini_game ant-table-cell-ellipsis" title="미니게임" scope="col" style="text-align: center;">
											미니게임
										</th>
										<th class="ant-table-cell is_casino_game ant-table-cell-ellipsis" title="카지노" scope="col" style="text-align: center;">
											카지노
										</th>
										<th class="ant-table-cell is_slot_game ant-table-cell-ellipsis" title="슬롯" scope="col" style="text-align: center;">
											슬롯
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="264">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="264" style="text-align: center;">
											264
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="test123" class="modal_member_trigger" style="cursor: pointer;">test123</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="test123" class="modal_member_trigger" style="cursor: pointer;">test123</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-26" style="text-align: center;">
											24-02-26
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="263">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="263" style="text-align: center;">
											263
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="rytest1" style="text-align: center;">
											rytest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="rytest1" style="text-align: center;">
											rytest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="rytest2" class="modal_member_trigger" style="cursor: pointer;">rytest2</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest2" class="modal_member_trigger" style="cursor: pointer;">rytest2</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-23" style="text-align: center;">
											24-02-23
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="262">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="262" style="text-align: center;">
											262
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="rytest1" class="modal_member_trigger" style="cursor: pointer;">rytest1</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-23" style="text-align: center;">
											24-02-23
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="260">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="260" style="text-align: center;">
											260
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xxtest1" style="text-align: center;">
											xxtest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xxtest1" style="text-align: center;">
											xxtest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="xxtest2" class="modal_member_trigger" style="cursor: pointer;">xxtest2</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest2" class="modal_member_trigger" style="cursor: pointer;">xxtest2</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span class="color_blue">100,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-17" style="text-align: center;">
											24-02-17
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-17 20:11" style="text-align: center;">
											24-02-17 20:11
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">2001:2d8:e734:af96:64c6:7509:3d8c:c464</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="259">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="259" style="text-align: center;">
											259
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="xxtest1" class="modal_member_trigger" style="cursor: pointer;">xxtest1</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="xxtest1" class="modal_member_trigger" style="cursor: pointer;">xxtest1</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span class="color_blue">100,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-17" style="text-align: center;">
											24-02-17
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="257">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="257" style="text-align: center;">
											257
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">20</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe12" class="modal_member_trigger" style="cursor: pointer;">qwe12</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="497,349" style="text-align: center;">
											<span class="color_blue">497,349</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="10,050" style="text-align: center;">
											<span class="color_green">10,050</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="500,000" style="text-align: center;">
											<span class="color_blue">500,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="500,000" style="text-align: center;">
											<span class="color_blue">500,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">0101002322</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-16" style="text-align: center;">
											24-02-16
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-21 10:47" style="text-align: center;">
											24-02-21 10:47
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-16" style="text-align: center;">
											24-02-16
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="4" style="text-align: center;">
											4
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">175.198.81.237</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="256">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="256" style="text-align: center;">
											256
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">20</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="qwe1" class="modal_member_trigger" style="cursor: pointer;">qwe1</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="qwe123" class="modal_member_trigger" style="cursor: pointer;">qwe123</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="30,000" style="text-align: center;">
											<span class="color_green">30,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01012312342</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-16" style="text-align: center;">
											24-02-16
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-16 20:51" style="text-align: center;">
											24-02-16 20:51
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-16" style="text-align: center;">
											24-02-16
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">175.198.81.237</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="253">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="253" style="text-align: center;">
											253
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="pptest4" class="modal_member_trigger" style="cursor: pointer;">pptest4</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest4" class="modal_member_trigger" style="cursor: pointer;">pptest4</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span class="color_blue">100,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											<span class="color_green">10,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="450,000" style="text-align: center;">
											<span class="color_blue">450,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="450,000" style="text-align: center;">
											<span class="color_blue">450,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-15" style="text-align: center;">
											24-02-15
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-16 15:38" style="text-align: center;">
											24-02-16 15:38
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-16" style="text-align: center;">
											24-02-16
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="7" style="text-align: center;">
											7
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">183.109.127.35</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="252">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="252" style="text-align: center;">
											252
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest3" class="modal_member_trigger" style="cursor: pointer;">pptest3</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="3,337,200" style="text-align: center;">
											<span class="color_blue">3,337,200</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="10,000" style="text-align: center;">
											<span class="color_blue">10,000</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="37,250" style="text-align: center;">
											<span class="color_green">37,250</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="3,550,000" style="text-align: center;">
											<span class="color_blue">3,550,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="3,550,000" style="text-align: center;">
											<span class="color_blue">3,550,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-15" style="text-align: center;">
											24-02-15
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-25 06:22" style="text-align: center;">
											24-02-25 06:22
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-25" style="text-align: center;">
											24-02-25
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="6" style="text-align: center;">
											6
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">223.28.192.213</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="251">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="251" style="text-align: center;">
											251
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis ant-table-cell-row-hover" title="zkfk" style="text-align: center;">
											zkfk
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis ant-table-cell-row-hover" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis ant-table-cell-row-hover" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="skfk" class="modal_member_trigger" style="cursor: pointer;">skfk</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span title="나라" class="modal_member_trigger" style="cursor: pointer;">나라</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis ant-table-cell-row-hover" title="나나나라" style="text-align: center;">
											나나나라
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis ant-table-cell-row-hover" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis ant-table-cell-row-hover" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis ant-table-cell-row-hover" title="100,000" style="text-align: center;">
											<span class="color_green">100,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis ant-table-cell-row-hover" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis ant-table-cell-row-hover" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="24-02-14 18:52" style="text-align: center;">
											24-02-14 18:52
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis ant-table-cell-row-hover" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span style="cursor: pointer;">183.109.127.35</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="250">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="250" style="text-align: center;">
											250
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="zkfk" style="text-align: center;">
											zkfk
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="zkfk90" class="modal_member_trigger" style="cursor: pointer;">zkfk90</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카칼" class="modal_member_trigger" style="cursor: pointer;">카칼</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="칼칼칼" style="text-align: center;">
											칼칼칼
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="50,000" style="text-align: center;">
											<span class="color_green">50,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-14 18:14" style="text-align: center;">
											24-02-14 18:14
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">183.109.127.35</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="249">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="249" style="text-align: center;">
											249
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="zkfk" style="text-align: center;">
											zkfk
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="zkfk7979" class="modal_member_trigger" style="cursor: pointer;">zkfk7979</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠구칠구" class="modal_member_trigger" style="cursor: pointer;">카라칠구칠구</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="카카라라라라" style="text-align: center;">
											카카라라라라
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
											<span class="color_blue">5,000,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="650,000" style="text-align: center;">
											<span class="color_green">650,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
											<span class="color_blue">5,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="5,000,000" style="text-align: center;">
											<span class="color_blue">5,000,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-15 10:33" style="text-align: center;">
											24-02-15 10:33
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-15" style="text-align: center;">
											24-02-15
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">183.109.127.35</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="248">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="248" style="text-align: center;">
											248
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="zkfk" style="text-align: center;">
											zkfk
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="zkfk7878" class="modal_member_trigger" style="cursor: pointer;">zkfk7878</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라칠팔칠팔" class="modal_member_trigger" style="cursor: pointer;">카라칠팔칠팔</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="카카카라라라" style="text-align: center;">
											카카카라라라
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="3,000,000" style="text-align: center;">
											<span class="color_blue">3,000,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="450,000" style="text-align: center;">
											<span class="color_green">450,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="3,000,000" style="text-align: center;">
											<span class="color_blue">3,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="3,000,000" style="text-align: center;">
											<span class="color_blue">3,000,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												SC제일
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-15 10:32" style="text-align: center;">
											24-02-15 10:32
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-15" style="text-align: center;">
											24-02-15
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">183.109.127.35</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="247">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="247" style="text-align: center;">
											247
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">2</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="pptest2" class="modal_member_trigger" style="cursor: pointer;">pptest2</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2" class="modal_member_trigger" style="cursor: pointer;">pptest2</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,045,000" style="text-align: center;">
											<span class="color_blue">1,045,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="102,550" style="text-align: center;">
											<span class="color_green">102,550</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="1,150,000" style="text-align: center;">
											<span class="color_blue">1,150,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="1,150,000" style="text-align: center;">
											<span class="color_blue">1,150,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-25 06:15" style="text-align: center;">
											24-02-25 06:15
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-25" style="text-align: center;">
											24-02-25
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="10" style="text-align: center;">
											10
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">223.28.192.213</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="246">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="246" style="text-align: center;">
											246
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;">pptest1</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,021,945" style="text-align: center;">
											<span class="color_blue">1,021,945</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="1,350" style="text-align: center;">
											<span class="color_green">1,350</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="1,500,000" style="text-align: center;">
											<span class="color_blue">1,500,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="-300,000" style="text-align: center;">
											<span class="color_blue">-300,000</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="1,200,000" style="text-align: center;">
											<span class="color_blue">1,200,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-26 01:27" style="text-align: center;">
											24-02-26 01:27
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-25" style="text-align: center;">
											24-02-25
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="10" style="text-align: center;">
											10
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">183.109.127.35</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="244">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="244" style="text-align: center;">
											244
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="kntest1" style="text-align: center;">
											kntest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="kntest1" style="text-align: center;">
											kntest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="kntest2" class="modal_member_trigger" style="cursor: pointer;">kntest2</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="kntest2" class="modal_member_trigger" style="cursor: pointer;">kntest2</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span class="color_blue">100,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="243">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="243" style="text-align: center;">
											243
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="kntest1" class="modal_member_trigger" style="cursor: pointer;">kntest1</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="kntest1" class="modal_member_trigger" style="cursor: pointer;">kntest1</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span class="color_blue">100,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="241">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="241" style="text-align: center;">
											241
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="zkfk" style="text-align: center;">
											zkfk
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="zkfk555" class="modal_member_trigger" style="cursor: pointer;">zkfk555</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라555" class="modal_member_trigger" style="cursor: pointer;">카라555</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="카라오오오" style="text-align: center;">
											카라오오오
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="2,495,800" style="text-align: center;">
											<span class="color_blue">2,495,800</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="150,250" style="text-align: center;">
											<span class="color_green">150,250</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="15,110,000" style="text-align: center;">
											<span class="color_blue">15,110,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="-11,000,000" style="text-align: center;">
											<span class="color_blue">-11,000,000</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="4,110,000" style="text-align: center;">
											<span class="color_blue">4,110,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-09" style="text-align: center;">
											24-02-09
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-11 16:07" style="text-align: center;">
											24-02-11 16:07
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-14" style="text-align: center;">
											24-02-14
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="3" style="text-align: center;">
											3
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">183.109.127.35</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="240">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="240" style="text-align: center;">
											240
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest2" style="text-align: center;">
											wontest2
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest4" style="text-align: center;">
											wontest4
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type yellow css-1x5bhkn">회</span><span title="wontest5" class="modal_member_trigger" style="cursor: pointer;">wontest5</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="원테스트오" class="modal_member_trigger" style="cursor: pointer;">원테스트오</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="19,675,750" style="text-align: center;">
											<span class="color_blue">19,675,750</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-07" style="text-align: center;">
											24-02-07
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-07 14:57" style="text-align: center;">
											24-02-07 14:57
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">175.198.81.237</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="239">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="239" style="text-align: center;">
											239
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest2" style="text-align: center;">
											wontest2
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest3" style="text-align: center;">
											wontest3
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type green css-1x5bhkn">가</span><span title="wontest4" class="modal_member_trigger" style="cursor: pointer;">wontest4</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="원테스트사" class="modal_member_trigger" style="cursor: pointer;">원테스트사</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-07" style="text-align: center;">
											24-02-07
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="238">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="238" style="text-align: center;">
											238
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest2" style="text-align: center;">
											wontest2
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wontest2" style="text-align: center;">
											wontest2
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="wontest3" class="modal_member_trigger" style="cursor: pointer;">wontest3</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="원테스트삼" class="modal_member_trigger" style="cursor: pointer;">원테스트삼</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-07" style="text-align: center;">
											24-02-07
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="237">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="237" style="text-align: center;">
											237
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="1234" style="text-align: center;">
											1234
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
											xpfl1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="xpfl1" style="text-align: center;">
											xpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="xpfl1234" class="modal_member_trigger" style="cursor: pointer;">xpfl1234</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="테리1234" class="modal_member_trigger" style="cursor: pointer;">테리1234</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="카라이" style="text-align: center;">
											카라이
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-06" style="text-align: center;">
											24-02-06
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
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="235">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="235" style="text-align: center;">
											235
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="ZKFK" style="text-align: center;">
											ZKFK
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="zkfk999" class="modal_member_trigger" style="cursor: pointer;">zkfk999</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라구구구" class="modal_member_trigger" style="cursor: pointer;">카라구구구</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="구구구카라" style="text-align: center;">
											구구구카라
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,130,000" style="text-align: center;">
											<span class="color_blue">1,130,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="300,010" style="text-align: center;">
											<span class="color_green">300,010</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="1,130,000" style="text-align: center;">
											<span class="color_blue">1,130,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="1,130,000" style="text-align: center;">
											<span class="color_blue">1,130,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												SC제일
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-04" style="text-align: center;">
											24-02-04
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-06 09:47" style="text-align: center;">
											24-02-06 09:47
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-06" style="text-align: center;">
											24-02-06
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">223.28.192.213</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="234">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="234" style="text-align: center;">
											234
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="testp1" style="text-align: center;">
											testp1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="testp1" style="text-align: center;">
											testp1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="testp11" class="modal_member_trigger" style="cursor: pointer;">testp11</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testp11" class="modal_member_trigger" style="cursor: pointer;">testp11</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="2,300,000" style="text-align: center;">
											<span class="color_blue">2,300,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="2,000,000" style="text-align: center;">
											<span class="color_blue">2,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="2,000,000" style="text-align: center;">
											<span class="color_blue">2,000,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-04" style="text-align: center;">
											24-02-04
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-04 09:35" style="text-align: center;">
											24-02-04 09:35
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-04" style="text-align: center;">
											24-02-04
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="3" style="text-align: center;">
											3
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">223.28.192.213</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="233">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="233" style="text-align: center;">
											233
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="testp1" class="modal_member_trigger" style="cursor: pointer;">testp1</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="testp1" class="modal_member_trigger" style="cursor: pointer;">testp1</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-04" style="text-align: center;">
											24-02-04
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-04 09:34" style="text-align: center;">
											24-02-04 09:34
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="3" style="text-align: center;">
											3
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">223.28.192.213</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="231">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="231" style="text-align: center;">
											231
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="zkfk" style="text-align: center;">
											zkfk
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="zkfk1" style="text-align: center;">
											zkfk1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="zkfk12" class="modal_member_trigger" style="cursor: pointer;">zkfk12</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="카라십이" class="modal_member_trigger" style="cursor: pointer;">카라십이</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="십이카라" style="text-align: center;">
											십이카라
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,302,350" style="text-align: center;">
											<span class="color_blue">1,302,350</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-01" style="text-align: center;">
											24-02-01
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-01 17:04" style="text-align: center;">
											24-02-01 17:04
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-02-01" style="text-align: center;">
											24-02-01
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">223.28.192.213</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="230">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="230" style="text-align: center;">
											230
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="wpfl" style="text-align: center;">
											wpfl
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wpfl1" style="text-align: center;">
											wpfl1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wpfl1" style="text-align: center;">
											wpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="wpfl4" class="modal_member_trigger" style="cursor: pointer;">wpfl4</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="제리사" class="modal_member_trigger" style="cursor: pointer;">제리사</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="사제리" style="text-align: center;">
											사제리
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="1,006,900" style="text-align: center;">
											<span class="color_blue">1,006,900</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="335,000" style="text-align: center;">
											<span class="color_green">335,000</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="1,000,000" style="text-align: center;">
											<span class="color_blue">1,000,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-31" style="text-align: center;">
											24-01-31
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-01 01:28" style="text-align: center;">
											24-02-01 01:28
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-01-31" style="text-align: center;">
											24-01-31
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="2" style="text-align: center;">
											2
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">223.28.192.213</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="229">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="229" style="text-align: center;">
											229
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="testj1" style="text-align: center;">
											testj1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="testj1" style="text-align: center;">
											testj1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="testj2" class="modal_member_trigger" style="cursor: pointer;">testj2</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="제이이" class="modal_member_trigger" style="cursor: pointer;">제이이</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span class="color_blue">100,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
											</div>
											<div style="cursor: pointer;">
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-31" style="text-align: center;">
											24-01-31
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-08 15:45" style="text-align: center;">
											24-02-08 15:45
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="4" style="text-align: center;">
											4
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">175.120.99.120</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="228">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="228" style="text-align: center;">
											228
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_blue css-1x5bhkn">부</span><span title="testj1" class="modal_member_trigger" style="cursor: pointer;">testj1</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="제이" class="modal_member_trigger" style="cursor: pointer;">제이</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="제이" style="text-align: center;">
											제이
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="100,000" style="text-align: center;">
											<span class="color_blue">100,000</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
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
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="본사 소속" style="text-align: center;">
											본사 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="" style="text-align: center;">
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-31" style="text-align: center;">
											24-01-31
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-02-05 13:10" style="text-align: center;">
											24-02-05 13:10
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="5" style="text-align: center;">
											5
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">2001:2d8:e613:c48e:f1ca:27fa:6640:dd2</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="226">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="226" style="text-align: center;">
											226
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">1</span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="wpfl" style="text-align: center;">
											wpfl
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wpfl1" style="text-align: center;">
											wpfl1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="wpfl1" style="text-align: center;">
											wpfl1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span class="ant-tag tag_user_type dark_red css-1x5bhkn">총</span><span title="wpfl3" class="modal_member_trigger" style="cursor: pointer;">wpfl3</span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="제리삼" class="modal_member_trigger" style="cursor: pointer;">제리삼</span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="삼제리" style="text-align: center;">
											삼제리
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="18,512,500" style="text-align: center;">
											<span class="color_blue">18,512,500</span>
										</td>
										<td class="ant-table-cell egg_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green">0</span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="29,000,000" style="text-align: center;">
											<span class="color_blue">29,000,000</span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="-12,030,000" style="text-align: center;">
											<span class="color_blue">-12,030,000</span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="16,970,000" style="text-align: center;">
											<span class="color_blue">16,970,000</span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_red" style="cursor: pointer;">불가</span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;">대기</span>
										</td>
										<td class="ant-table-cell division_type ant-table-cell-ellipsis" title="파트너 소속" style="text-align: center;">
											파트너 소속
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<div class="color_blue">
												KEB하나
											</div>
											<div style="cursor: pointer;">
												333344445555
											</div>
										</td>
										<td class="ant-table-cell withdraw_passwd ant-table-cell-ellipsis" title="123456" style="text-align: center;">
											123456
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">01000000000</span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-31" style="text-align: center;">
											24-01-31
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="24-01-31 18:16" style="text-align: center;">
											24-01-31 18:16
										</td>
										<td class="ant-table-cell last_charge_date ant-table-cell-ellipsis" title="24-01-31" style="text-align: center;">
											24-01-31
										</td>
										<td class="ant-table-cell login_count ant-table-cell-ellipsis" title="3" style="text-align: center;">
											3
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;">223.28.192.213</span>
										</td>
										<td class="ant-table-cell domain_list ant-table-cell-ellipsis" style="text-align: center;">
											<div style="display: flex; align-items: center; gap: 4px;">
												topclass
											</div>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_inplay_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_mini_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_casino_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
										</td>
										<td class="ant-table-cell is_slot_game ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">허용</span>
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
							<li title="5" class="ant-pagination-item ant-pagination-item-5" tabindex="0"><a rel="nofollow">5</a></li>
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

<div>
	<div class="ant-modal-root css-1x5bhkn">
		<div class="ant-modal-mask">
		</div>
		<div tabindex="-1" class="ant-modal-wrap">
			<div role="dialog" aria-labelledby=":r32:" aria-modal="true" class="ant-modal css-1x5bhkn modal_add_member admin__modal" style="top: 0px; width: 1230px; transform-origin: 1513.5px 342px;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r32:">
						</div>
					</div>
					<div class="ant-modal-body">
						<form class="ant-form ant-form-horizontal css-1x5bhkn">
							<div class="finish_button">
								<button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm form_btn"><span>회원등록</span></button>
							</div>
							<div class="form_modal_wrapper">
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											입금 방식<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 1024 1024" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M512 64C264.6 64 64 264.6 64 512s200.6 448 448 448 448-200.6 448-448S759.4 64 512 64zm32 664c0 4.4-3.6 8-8 8h-48c-4.4 0-8-3.6-8-8V456c0-4.4 3.6-8 8-8h48c4.4 0 8 3.6 8 8v272zm-32-344a48.01 48.01 0 0 1 0-96 48.01 48.01 0 0 1 0 96z"></path></svg>
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="deposit_type" style="width: 100px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_39_list" aria-autocomplete="list" aria-controls="rc_select_39_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_39"></span><span class="ant-select-selection-item" title="기본">기본</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											도메인*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="domain_info_no" style="width: 150px;">
													<div class="ant-select-selector">
														<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_40_list" aria-autocomplete="list" aria-controls="rc_select_40_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_40"></span><span class="ant-select-selection-placeholder">도메인을 선택하세요.</span>
													</div>
													<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											가입코드
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="join_partner_id" class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											소속
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<div class="ant-radio-group ant-radio-group-outline ant-radio-group-small css-1x5bhkn">
													<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input name="division_type" class="ant-radio-input" type="radio" value="1" checked=""><span class="ant-radio-inner"></span></span><span>본사 소속</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="division_type" class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>파트너 소속</span></label>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											이름*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_name" placeholder="이름을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											닉네임*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_nickname" placeholder="닉네임을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item btn_dup"><span>닉네임 중복 확인</span></button>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											아이디*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_id" placeholder="아이디를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-compact-item btn_dup"><span>아이디 중복 확인</span></button>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											비밀번호*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_passwd" placeholder="비밀번호를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											회원 가입 상태
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="user_status">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_41_list" aria-autocomplete="list" aria-controls="rc_select_41_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_41"></span><span class="ant-select-selection-item" title="대기">대기</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											핸드폰
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_phone" placeholder="핸드폰을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											아이디 가입코드
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="is_member_join_id">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_42_list" aria-autocomplete="list" aria-controls="rc_select_42_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_42"></span><span class="ant-select-selection-item" title="불가">불가</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											회원분류
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="user_category">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_43_list" aria-autocomplete="list" aria-controls="rc_select_43_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_43"></span><span class="ant-select-selection-item" title="대기회원">대기회원</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											레벨
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="user_level">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_44_list" aria-autocomplete="list" aria-controls="rc_select_44_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_44"></span><span class="ant-select-selection-item" title="1">1</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											은행/예금주
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="account_bank" style="width: 160px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_45_list" aria-autocomplete="list" aria-controls="rc_select_45_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_45"></span><span class="ant-select-selection-placeholder">은행을 선택하세요.</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
											<input placeholder="예금주를 입력하세요." class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 160px;">
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											계좌번호/환전비번
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="account_number" placeholder="-제외" class="ant-input css-1x5bhkn ant-input-compact-item" type="text" value="" style="width: 130px;">
											</div>
											<div class="error_wrapper">
												<input name="withdraw_passwd" placeholder="환전 비밀번호" class="ant-input css-1x5bhkn ant-input-compact-item" type="text" value="" style="width: 130px;">
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											정산금 전환 여부
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="is_ac_conversion" style="width: 160px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_46_list" aria-autocomplete="list" aria-controls="rc_select_46_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_46"></span><span class="ant-select-selection-item" title="전환불가능">전환불가능</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											정산금 출금 여부
										</div>
										<div class="form_item_value_area">
											<div class="ant-select ant-select-sm ant-select-compact-item ant-select-compact-last-item css-1x5bhkn ant-select-single ant-select-show-arrow" name="is_ac_exchange" style="width: 160px;">
												<div class="ant-select-selector">
													<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_47_list" aria-autocomplete="list" aria-controls="rc_select_47_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_47"></span><span class="ant-select-selection-item" title="출금불가능">출금불가능</span>
												</div>
												<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item">
										<div class="form_item_label">
											회원전용<br>
											입금계좌
										</div>
										<div class="form_item_value_area column" style="gap: 3px;">
											<textarea name="personal_account" placeholder="전용 입금계좌정보가 비어있습니다" class="ant-input css-1x5bhkn" style="width: 500px; height: 80px;"></textarea>
											<p style="font-weight: bold;">
												* 즉, 환경설정 - 은행설정 에서 설정된 내용보다 우선합니다.
											</p>
											<p style="font-weight: bold;">
												* 이 칸을 비워놓으시면 은행설정에서 설정한 내용대로 적용됩니다.
											</p>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item">
										<div class="form_item_label">
											메모
										</div>
										<div class="form_item_value_area">
											<textarea name="user_comment" rows="10" class="ant-input css-1x5bhkn" style="width: 600px; height: 200px;"></textarea>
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


			<div role="dialog" aria-labelledby=":r2v:" aria-modal="true" class="ant-modal css-1x5bhkn modal_about_member admin__modal" style="top: 0px; width: 1000px; transform-origin: 181px 368.594px;">
			<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
			</div>
			<div class="ant-modal-content">
				<button type="button" aria-label="Close" class="ant-modal-close"><span class="ant-modal-close-x">
				<div class="close_modal_icon_box">
					<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
				</div>
				</span></button>
				<div class="ant-modal-header">
					<div class="ant-modal-title" id=":r2v:">
					</div>
				</div>
				<div class="ant-modal-body">
					<div class="info_wrapper">
						<div class="title_info_box">
							<div class="info">
								<div class="domain">
									소속 도메인 :<span>
									<div style="display: flex; align-items: center; gap: 4px;">
										topclass
									</div>
									</span>
								</div>
								<div class="nickname">
									[레벨1] <span>test123</span>
								</div>
								<div class="id">
									아이디 : test123
								</div>
								<div class="id">
									이름 : test123
								</div>
							</div>
							<div class="ant-select ant-select-sm info_select select_interested css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
								<div class="ant-select-selector">
									<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_38_list" aria-autocomplete="list" aria-controls="rc_select_38_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_38"></span><span class="ant-select-selection-placeholder">관심회원선택</span>
								</div>
								<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
							</div>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 49%;"><span>블랙 등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="width: 49%; background: rgb(178, 35, 31); border-color: rgb(178, 35, 31);"><span>삭제</span></button>
						</div>
						<div class="info_row_box">
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										회원식별아이디
									</div>
									<span class="value">264_5exy6qnlhsxr</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										소속
									</div>
									<span class="value">본사 소속</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										입금방식
									</div>
									<span class="value">기본</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최상위
									</div>
									<span class="value"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										상 위
									</div>
									<span class="value"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최종 접속 도메인
									</div>
									<span class="value link"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										가입 일시
									</div>
									<span class="value">2024-02-26 17:15:44 </span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최종 로그인 일시
									</div>
									<span class="value">-</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										보유금
									</div>
									<span class="value blue">0원</span>
								</div>
								<a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargeMoneyLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										카지노/슬롯 머니
									</div>
									<span class="value blue">0원</span>
								</div>
								<a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargeMoneyLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										포인트
									</div>
									<span class="value">0원</span>
								</div>
								<a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargePointLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										정산금
									</div>
									<span class="value">0원</span>
								</div>
								<a class="log" href="https://to-adm.topclass.site/userInfo/264/settlementPaymentLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										충전
									</div>
									<span class="value blue">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										환전
									</div>
									<span class="value red">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										수익
									</div>
									<span class="value red">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										메모
									</div>
									<span class="value"></span>
								</div>
							</div>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues"><span>머니 회수</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues"><span>포인트 회수</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues"><span>정산금 회수</span></button>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group css-1x5bhkn">
							<a class="btn_link" href="https://to-adm.topclass.site/userInfo/264/info?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">회원정보</a><a class="btn_link" href="https://to-adm.topclass.site/userInfo/264/rechargeMoneyLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">머니내역</a><a class="btn_link" href="https://to-adm.topclass.site/userInfo/264/rechargePointLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">포인트내역</a><a class="btn_link" href="https://to-adm.topclass.site/userInfo/264/csCustomer?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">고객센터</a><a class="btn_link" href="https://to-adm.topclass.site/userInfo/264/battingTotal?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">베팅내역</a>
							<div class="btn_link" style="cursor: pointer;">
								쪽지
							</div>
						</div>
						<div class="ant-btn-group ant-btn-group-sm red_button_group css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block"><span>강제 로그아웃</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block"><span>차단</span></button>
						</div>
					</div>
					<div class="tab_wrapper">
						<div class="ant-btn-group ant-btn-group-sm tab_seg css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block active"><span>전체</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block"><span>지난 일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block"><span>어제~오늘</span></button>
						</div>
						<div class="short_money_log">
							<div class="log_detail">
								<div class="title">
									프리매치
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									인플레이
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									미니게임
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									카지노
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									슬롯
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="total_margin">
								<div class="label">
									총 베팅 수익
								</div>
								<div class="value">
									0원
								</div>
							</div>
						</div>
						<div class="pay_group">
							<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item">
								<div class="title">
									<div class="ant-radio-group ant-radio-group-outline ant-radio-group-small info_radio_group css-1x5bhkn">
										<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input name="money_category" class="ant-radio-input" type="radio" value="2" checked=""><span class="ant-radio-inner"></span></span><span>포인트</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="money_category" class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>보유머니</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="money_category" class="ant-radio-input" type="radio" value="3"><span class="ant-radio-inner"></span></span><span>정산금</span></label>
									</div>
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper input_money ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" placeholder="-입력시 차감" name="amount" class="ant-input ant-input-sm css-1x5bhkn" value=""><span class="ant-input-group-addon">원</span></span></span>
									</div>
								</div>
								<textarea placeholder="메모" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="overflow-y: hidden; resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>지급</span></button>
								</div>
							</form>
						</div>
					</div>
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
