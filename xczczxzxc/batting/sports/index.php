<?php
include_once('../../../xczczxzxc/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_batting_sports">
		<div class="title-area">
			<div class="title">
				스포츠/미니게임 베팅내역
			</div>
		</div>
		<div class="content-area">
			<div class="filter_area">
				<div class="row">
					<div class="easy_filter_group">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>3달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>2달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>1달</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>어제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm"><span>오늘</span></button>
					</div>
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input readonly="" placeholder="시작일" size="21" autocomplete="off" value="2024-02-28 00:00:00">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input readonly="" placeholder="종료일" size="21" autocomplete="off" value="2024-02-28 23:59:59">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 184px; position: absolute;">
						</div>
						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewbox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select unique css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow" style="width: 200px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_150_list" aria-autocomplete="list" aria-controls="rc_select_150_list" readonly="" unselectable="on" value="" id="rc_select_150" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">위험 베팅 확인</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_151_list" aria-autocomplete="list" aria-controls="rc_select_151_list" readonly="" unselectable="on" value="" id="rc_select_151" style="opacity: 0;"></span><span class="ant-select-selection-placeholder">레벨</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 70px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_152_list" aria-autocomplete="list" aria-controls="rc_select_152_list" readonly="" unselectable="on" value="" id="rc_select_152" style="opacity: 0;"></span><span class="ant-select-selection-item" title="20개">20개</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<div class="ant-select-selector">
							<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_153_list" aria-autocomplete="list" aria-controls="rc_select_153_list" value="" id="rc_select_153"></span><span class="ant-select-selection-placeholder">총판/가맹점 검색 및 선택</span>
						</div>
						<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 200px;"><input placeholder="검색어를 입력해주세요.(아이디,닉네임,예금주,회원번호)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 300px;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							베팅상태
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="null" checked=""><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="-1"><span class="ant-radio-inner"></span></span><span>오류</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="0"><span class="ant-radio-inner"></span></span><span>대기</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>당첨</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>낙첨</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="3"><span class="ant-radio-inner"></span></span><span>적특</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="4"><span class="ant-radio-inner"></span></span><span>관리자 취소</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="5"><span class="ant-radio-inner"></span></span><span>유저 취소</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							폴더갯수
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="null" checked=""><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>1폴</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>2폴</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="3"><span class="ant-radio-inner"></span></span><span>3폴</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="4"><span class="ant-radio-inner"></span></span><span>4폴</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="5"><span class="ant-radio-inner"></span></span><span>5폴</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="6"><span class="ant-radio-inner"></span></span><span>6폴이상</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							정렬
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;BH.reg_date&quot;}" checked=""><span class="ant-radio-inner"></span></span><span>베팅 최근 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;BH.reg_date&quot;}"><span class="ant-radio-inner"></span></span><span>베팅 과거 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;settlement_date&quot;}"><span class="ant-radio-inner"></span></span><span>결과처리 최근 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;ascend&quot;,&quot;columnKey&quot;:&quot;settlement_date&quot;}"><span class="ant-radio-inner"></span></span><span>결과처리 과거 우선</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;bet_odds&quot;}"><span class="ant-radio-inner"></span></span><span>배당률 큰 순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;bet_amount&quot;}"><span class="ant-radio-inner"></span></span><span>베팅금 큰 순</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="{&quot;order&quot;:&quot;descend&quot;,&quot;columnKey&quot;:&quot;expected_amount&quot;}"><span class="ant-radio-inner"></span></span><span>예상당첨금 큰 순</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							회원구분
						</div>
						<div class="ant-checkbox-group filter_area_checkbox_group css-1x5bhkn">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span><span>대기회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="2" checked=""><span class="ant-checkbox-inner"></span></span><span>무료회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="3" checked=""><span class="ant-checkbox-inner"></span></span><span>유료회원</span></label><label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input class="ant-checkbox-input" type="checkbox" value="4" checked=""><span class="ant-checkbox-inner"></span></span><span>VIP회원</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="5"><span class="ant-checkbox-inner"></span></span><span>테스트회원</span></label>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="part">
						<div class="top_label">
							베팅선택
						</div>
						<div class="ant-radio-group ant-radio-group-outline filter_area_radio_normal css-1x5bhkn">
							<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="null"><span class="ant-radio-inner"></span></span><span>전체</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>홈</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>무</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input class="ant-radio-input" type="radio" value="3"><span class="ant-radio-inner"></span></span><span>원정</span></label>
						</div>
					</div>
					<div class="part">
						<div class="top_label">
							게임종류
						</div>
						<div class="ant-checkbox-group filter_area_checkbox_group css-1x5bhkn">
							<label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="승패"><span class="ant-checkbox-inner"></span></span><span>승패</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="승무패"><span class="ant-checkbox-inner"></span></span><span>승무패</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="핸디캡"><span class="ant-checkbox-inner"></span></span><span>핸디캡</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="오버언더"><span class="ant-checkbox-inner"></span></span><span>오버언더</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="1팀 오버언더"><span class="ant-checkbox-inner"></span></span><span>1팀 오버언더</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="2팀 오버언더"><span class="ant-checkbox-inner"></span></span><span>2팀 오버언더</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="짝홀"><span class="ant-checkbox-inner"></span></span><span>짝홀</span></label><label class="ant-checkbox-wrapper css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn"><input class="ant-checkbox-input" type="checkbox" value="양팀 모두 득점"><span class="ant-checkbox-inner"></span></span><span>양팀 모두 득점</span></label>
						</div>
					</div>
				</div>
				<div class="row part">
					<div class="top_label">
						게임구분
					</div>
					<div class="tab_tag_group">
						<span class="ant-tag css-1x5bhkn" style="background: rgb(0, 0, 0); cursor: pointer;"><span class="check"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 512 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z"></path></svg></span>전체</span><span class="ant-tag css-1x5bhkn" style="background: rgb(81, 114, 233); cursor: pointer;">프리매치</span><span class="ant-tag css-1x5bhkn" style="background: rgb(81, 163, 233); cursor: pointer;">인플레이</span><span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;">미니게임</span><span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;">파워볼</span><span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;">사다리</span><span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;">키노</span>
					</div>
				</div>
			</div>
			<div class="ant-table-wrapper total_top_summary_table css-1x5bhkn" style="margin-bottom: 17px;">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell ing_bet_amount ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											현재 진행중인<br>
											베팅금/수
										</th>
										<th class="ant-table-cell ing_expected_amount ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											현재 진행중인<br>
											예상당첨금
										</th>
										<th class="ant-table-cell bet_count ant-table-cell-ellipsis" title="취소 제외 베팅 건수" scope="col" style="text-align: center;">
											취소 제외 베팅 건수
										</th>
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="베팅금" scope="col" style="text-align: center;">
											베팅금
										</th>
										<th class="ant-table-cell avg_bet_amount ant-table-cell-ellipsis" title="베팅금 평균" scope="col" style="text-align: center;">
											베팅금 평균
										</th>
										<th class="ant-table-cell win_amount ant-table-cell-ellipsis" title="당첨금" scope="col" style="text-align: center;">
											당첨금
										</th>
										<th class="ant-table-cell avg_win_amount ant-table-cell-ellipsis" title="당첨금 평균" scope="col" style="text-align: center;">
											당첨금 평균
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="단순수익" scope="col" style="text-align: center;">
											단순수익
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="당첨수 / 낙첨수" scope="col" style="text-align: center;">
											당첨수 / 낙첨수
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">
											베팅금 대비<br>
											당첨금 비율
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
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;all_count&quot;:29,&quot;ing_bet_amount&quot;:145000,&quot;ing_bet_count&quot;:29,&quot;ing_expected_amount&quot;:370998,&quot;bet_count&quot;:29,&quot;bet_amount&quot;:145000,&quot;avg_bet_amount&quot;:5000,&quot;win_amount&quot;:0,&quot;avg_win_amount&quot;:0,&quot;win_count&quot;:0,&quot;lose_count&quot;:0}">
										<td class="ant-table-cell ing_bet_amount ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue"><span>145,000</span> / <span>29</span></span>
										</td>
										<td class="ant-table-cell ing_expected_amount ant-table-cell-ellipsis" title="370,998" style="text-align: center;">
											<span class="color_blue">370,998</span>
										</td>
										<td class="ant-table-cell bet_count ant-table-cell-ellipsis" title="29" style="text-align: center;">
											<span class="color_blue">29</span>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="145,000" style="text-align: center;">
											<span class="color_blue">145,000</span>
										</td>
										<td class="ant-table-cell avg_bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell avg_win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red">0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="145,000" style="text-align: center;">
											<span class="color_blue">145,000</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_blue">0 / 0</span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="-" style="text-align: center;">
											-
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
			<div class="row_all_expand_wrap">
				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_expand"><span class="all_text">전체 펼치기</span><span role="img" aria-label="arrow-down" class="anticon anticon-arrow-down"><svg viewbox="64 64 896 896" focusable="false" data-icon="arrow-down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M862 465.3h-81c-4.6 0-9 2-12.1 5.5L550 723.1V160c0-4.4-3.6-8-8-8h-60c-4.4 0-8 3.6-8 8v563.1L255.1 470.8c-3-3.5-7.4-5.5-12.1-5.5h-81c-6.8 0-10.5 8.1-6 13.2L487.9 861a31.96 31.96 0 0048.3 0L868 478.5c4.5-5.2.8-13.2-6-13.2z"></path></svg></span></button>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: 1720px; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 60px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 140px;"><col style="width: 120px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 150px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 80px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 100px;"><col style="width: 70px;"><col style="width: 150px;"><col style="width: 60px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="최상위" scope="col" style="text-align: center;">
											최상위
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="상위" scope="col" style="text-align: center;">
											상위
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디(닉네임)" scope="col" style="text-align: center;">
											아이디(닉네임)
										</th>
										<th class="ant-table-cell ip ant-table-cell-ellipsis" title="아이피" scope="col" style="text-align: center;">
											아이피
										</th>
										<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="게임구분" scope="col" style="text-align: center;">
											게임구분
										</th>
										<th class="ant-table-cell count ant-table-cell-ellipsis" title="적중/조합" scope="col" style="text-align: center;">
											적중/조합
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="베팅일자" scope="col" style="text-align: center;">
											베팅일자
										</th>
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="베팅액" scope="col" style="text-align: center;">
											베팅액
										</th>
										<th class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="보너스 배당" scope="col" style="text-align: center;">
											보너스 배당
										</th>
										<th class="ant-table-cell bet_odds ant-table-cell-ellipsis" title="배당률(차감)" scope="col" style="text-align: center;">
											배당률(차감)
										</th>
										<th class="ant-table-cell win_amount ant-table-cell-ellipsis" title="당첨금" scope="col" style="text-align: center;">
											당첨금
										</th>
										<th class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="예상당첨금" scope="col" style="text-align: center;">
											예상당첨금
										</th>
										<th class="ant-table-cell bet_result ant-table-cell-ellipsis" title="베팅상태" scope="col" style="text-align: center;">
											베팅상태
										</th>
										<th class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="주문비율" scope="col" style="text-align: center;">
											주문비율
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="사용자 삭제여부" scope="col" style="text-align: center;">
											사용자 삭제여부
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
											처리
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2297">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2297" style="text-align: center;">
											2297
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:49 " style="text-align: center;">
											2024-02-28 00:04:49
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.83(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,150" style="text-align: center;">
											9,150
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2297,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;2팀 짝홀 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2369,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.85,&quot;name&quot;:&quot;짝&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="2팀 짝홀 - 3쿼터" style="text-align: center;">
																				2팀 짝홀 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="짝" style="text-align: center;">
																				짝
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.85" style="text-align: center;">
																				1.85
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2296">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="2296" style="text-align: center;">
											2296
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis ant-table-cell-row-hover" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis ant-table-cell-row-hover" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis ant-table-cell-row-hover" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="2024-02-28 00:04:47 " style="text-align: center;">
											2024-02-28 00:04:47
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis ant-table-cell-row-hover" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											1.83(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis ant-table-cell-row-hover" title="9,150" style="text-align: center;">
											9,150
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis ant-table-cell-row-hover" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis ant-table-cell-row-hover" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2296,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;1팀 짝홀 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2368,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.85,&quot;name&quot;:&quot;짝&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="1팀 짝홀 - 3쿼터" style="text-align: center;">
																				1팀 짝홀 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="짝" style="text-align: center;">
																				짝
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.85" style="text-align: center;">
																				1.85
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2295">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2295" style="text-align: center;">
											2295
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:44 " style="text-align: center;">
											2024-02-28 00:04:44
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.85(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,250" style="text-align: center;">
											9,250
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2295,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;짝홀 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2367,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.87,&quot;name&quot;:&quot;짝&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="짝홀 - 3쿼터" style="text-align: center;">
																				짝홀 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="짝" style="text-align: center;">
																				짝
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.87" style="text-align: center;">
																				1.87
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2294">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2294" style="text-align: center;">
											2294
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:41 " style="text-align: center;">
											2024-02-28 00:04:41
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.77(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="8,850" style="text-align: center;">
											8,850
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2294,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;1팀 오버언더 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2366,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:20,&quot;odds&quot;:1.79,&quot;name&quot;:&quot;오버&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="1팀 오버언더 - 3쿼터" style="text-align: center;">
																				1팀 오버언더 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="오버" style="text-align: center;">
																				오버
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="20" style="text-align: center;">
																				20
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.79" style="text-align: center;">
																				1.79
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2293">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2293" style="text-align: center;">
											2293
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:37 " style="text-align: center;">
											2024-02-28 00:04:37
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.98(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,900" style="text-align: center;">
											9,900
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2293,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;핸디캡 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2365,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-1.5,&quot;odds&quot;:2,&quot;name&quot;:&quot;Konyaspor&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="핸디캡 - 3쿼터" style="text-align: center;">
																				핸디캡 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="Konyaspor" style="text-align: center;">
																				Konyaspor
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-1.5" style="text-align: center;">
																				-1.5
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="2" style="text-align: center;">
																				2
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2292">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2292" style="text-align: center;">
											2292
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:34 " style="text-align: center;">
											2024-02-28 00:04:34
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											2.24(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="11,199" style="text-align: center;">
											11,199
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2292,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;핸디캡 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2364,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-2.5,&quot;odds&quot;:2.26,&quot;name&quot;:&quot;Konyaspor&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="핸디캡 - 3쿼터" style="text-align: center;">
																				핸디캡 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="Konyaspor" style="text-align: center;">
																				Konyaspor
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-2.5" style="text-align: center;">
																				-2.5
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="2.26" style="text-align: center;">
																				2.26
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2291">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2291" style="text-align: center;">
											2291
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:29 " style="text-align: center;">
											2024-02-28 00:04:29
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.91(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,550" style="text-align: center;">
											9,550
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2291,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;오버언더 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2363,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:40,&quot;odds&quot;:1.93,&quot;name&quot;:&quot;오버&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="오버언더 - 3쿼터" style="text-align: center;">
																				오버언더 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="오버" style="text-align: center;">
																				오버
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="40" style="text-align: center;">
																				40
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.93" style="text-align: center;">
																				1.93
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2290">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2290" style="text-align: center;">
											2290
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:27 " style="text-align: center;">
											2024-02-28 00:04:27
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.83(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,150" style="text-align: center;">
											9,150
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2290,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;오버언더 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2362,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:39.5,&quot;odds&quot;:1.85,&quot;name&quot;:&quot;오버&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="오버언더 - 3쿼터" style="text-align: center;">
																				오버언더 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="오버" style="text-align: center;">
																				오버
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="39.5" style="text-align: center;">
																				39.5
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.85" style="text-align: center;">
																				1.85
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2289">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2289" style="text-align: center;">
											2289
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:25 " style="text-align: center;">
											2024-02-28 00:04:25
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.71(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="8,550" style="text-align: center;">
											8,550
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2289,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;오버언더 - 3쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2361,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:39,&quot;odds&quot;:1.73,&quot;name&quot;:&quot;오버&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="오버언더 - 3쿼터" style="text-align: center;">
																				오버언더 - 3쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="오버" style="text-align: center;">
																				오버
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="39" style="text-align: center;">
																				39
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.73" style="text-align: center;">
																				1.73
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2288">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2288" style="text-align: center;">
											2288
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:09 " style="text-align: center;">
											2024-02-28 00:04:09
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											2.18(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="10,900" style="text-align: center;">
											10,900
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2288,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;승무패 - 2쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2360,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:2.2,&quot;name&quot;:&quot;OGM 오르만스포르&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="승무패 - 2쿼터" style="text-align: center;">
																				승무패 - 2쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="OGM 오르만스포르" style="text-align: center;">
																				OGM 오르만스포르
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="2.2" style="text-align: center;">
																				2.2
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2287">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2287" style="text-align: center;">
											2287
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:06 " style="text-align: center;">
											2024-02-28 00:04:06
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											7.94(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="39,700" style="text-align: center;">
											39,700
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2287,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;승무패 - 2쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2359,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:7.96,&quot;name&quot;:&quot;무승부&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="승무패 - 2쿼터" style="text-align: center;">
																				승무패 - 2쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="무승부" style="text-align: center;">
																				무승부
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="7.96" style="text-align: center;">
																				7.96
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2286">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2286" style="text-align: center;">
											2286
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:04 " style="text-align: center;">
											2024-02-28 00:04:04
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.88(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,400" style="text-align: center;">
											9,400
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2286,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;승무패 - 2쿼터&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2358,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.9,&quot;name&quot;:&quot;Konyaspor&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="승무패 - 2쿼터" style="text-align: center;">
																				승무패 - 2쿼터
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="Konyaspor" style="text-align: center;">
																				Konyaspor
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.9" style="text-align: center;">
																				1.9
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2285">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2285" style="text-align: center;">
											2285
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:04:00 " style="text-align: center;">
											2024-02-28 00:04:00
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.84(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,200" style="text-align: center;">
											9,200
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2285,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;오버언더&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2357,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:157,&quot;odds&quot;:1.86,&quot;name&quot;:&quot;오버&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="오버언더" style="text-align: center;">
																				오버언더
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="오버" style="text-align: center;">
																				오버
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="157" style="text-align: center;">
																				157
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.86" style="text-align: center;">
																				1.86
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2284">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2284" style="text-align: center;">
											2284
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:57 " style="text-align: center;">
											2024-02-28 00:03:57
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.92(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,600" style="text-align: center;">
											9,600
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2284,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;핸디캡&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2356,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-1.5,&quot;odds&quot;:1.94,&quot;name&quot;:&quot;Konyaspor&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="핸디캡" style="text-align: center;">
																				핸디캡
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="Konyaspor" style="text-align: center;">
																				Konyaspor
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-1.5" style="text-align: center;">
																				-1.5
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.94" style="text-align: center;">
																				1.94
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2283">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2283" style="text-align: center;">
											2283
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:55 " style="text-align: center;">
											2024-02-28 00:03:55
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.72(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="8,600" style="text-align: center;">
											8,600
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2283,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;2팀 오버언더&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2355,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:78,&quot;odds&quot;:1.74,&quot;name&quot;:&quot;오버&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="2팀 오버언더" style="text-align: center;">
																				2팀 오버언더
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="오버" style="text-align: center;">
																				오버
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="78" style="text-align: center;">
																				78
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.74" style="text-align: center;">
																				1.74
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2282">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2282" style="text-align: center;">
											2282
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:53 " style="text-align: center;">
											2024-02-28 00:03:53
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.83(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,150" style="text-align: center;">
											9,150
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2282,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;2팀 짝홀&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2354,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.85,&quot;name&quot;:&quot;홀&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="2팀 짝홀" style="text-align: center;">
																				2팀 짝홀
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="홀" style="text-align: center;">
																				홀
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.85" style="text-align: center;">
																				1.85
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2281">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2281" style="text-align: center;">
											2281
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:51 " style="text-align: center;">
											2024-02-28 00:03:51
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.83(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,150" style="text-align: center;">
											9,150
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2281,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;1팀 짝홀&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2353,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.85,&quot;name&quot;:&quot;홀&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="1팀 짝홀" style="text-align: center;">
																				1팀 짝홀
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="홀" style="text-align: center;">
																				홀
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.85" style="text-align: center;">
																				1.85
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2280">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2280" style="text-align: center;">
											2280
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:49 " style="text-align: center;">
											2024-02-28 00:03:49
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.85(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,250" style="text-align: center;">
											9,250
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2280,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;짝홀&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2352,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.87,&quot;name&quot;:&quot;홀&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="짝홀" style="text-align: center;">
																				짝홀
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="홀" style="text-align: center;">
																				홀
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.87" style="text-align: center;">
																				1.87
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2279">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2279" style="text-align: center;">
											2279
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:46 " style="text-align: center;">
											2024-02-28 00:03:46
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.83(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,150" style="text-align: center;">
											9,150
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2279,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;2팀 짝홀&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2351,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.85,&quot;name&quot;:&quot;짝&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="2팀 짝홀" style="text-align: center;">
																				2팀 짝홀
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="짝" style="text-align: center;">
																				짝
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.85" style="text-align: center;">
																				1.85
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0 pointer" data-row-key="2278">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2278" style="text-align: center;">
											2278
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
											pptest1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest2(pptest2)" class="modal_member_trigger" style="cursor: pointer;">pptest2(pptest2)</span>
										</td>
										<td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;">
											183.109.127.35
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" style="text-align: center;">
											 스포츠INPLAY
										</td>
										<td class="ant-table-cell count ant-table-cell-ellipsis" style="text-align: center;">
											<div class="count_wrapper">
												<div class="bg_result">
													<span class="color_gray"></span>
												</div>
												<div class="count">
													0 / 1
												</div>
												<div class="expand_trigger">
													<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" class="active"><path fill="none" d="M0 0h24v24H0z"></path><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"></path></svg>
												</div>
											</div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-28 00:03:44 " style="text-align: center;">
											2024-02-28 00:03:44
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="5,000" style="text-align: center;">
											<span class="color_blue">5,000</span>
										</td>
										<td class="ant-table-cell bonus_odds ant-table-cell-ellipsis" title="0" style="text-align: center;">
											0
										</td>
										<td class="ant-table-cell bet_odds ant-table-cell-ellipsis" style="text-align: center;">
											1.83(0.02)
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">0</span>
										</td>
										<td class="ant-table-cell expected_amount ant-table-cell-ellipsis" title="9,150" style="text-align: center;">
											9,150
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray">대기</span>
										</td>
										<td class="ant-table-cell upload_rate ant-table-cell-ellipsis" title="0%" style="text-align: center;">
											0%
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="베팅 숨기기" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>베팅 숨기기</span></button>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="취소" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" style="border-radius: 4px;"><span>취소</span></button>
										</td>
									</tr>
									<tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell">
										<td class="ant-table-cell" colspan="17">
											<div class="expand_bet_box">
												<div class="ant-table-wrapper expand_bet_table css-1x5bhkn">
													<div class="ant-spin-nested-loading css-1x5bhkn">
														<div class="ant-spin-container">
															<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
																<div class="ant-table-container">
																	<div class="ant-table-content" style="overflow: auto hidden;">
																		<table style="width: auto; min-width: 100%; table-layout: fixed;">
																		<colgroup><col style="width: 80px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 150px;"><col style="width: 200px;"><col style="width: 300px;"><col style="width: 200px;"><col style="width: 80px;"><col style="width: 80px;"><col style="width: 160px;"><col style="width: 160px;"><col style="width: 150px;"><col style="width: 100px;"></colgroup>
																		<thead class="ant-table-thead">
																		<tr>
																			<th class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="게임번호" scope="col" style="text-align: center;">
																				게임번호
																			</th>
																			<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="경기" scope="col" style="text-align: center;">
																				경기
																			</th>
																			<th class="ant-table-cell play_date ant-table-cell-ellipsis" title="경기일자" scope="col" style="text-align: center;">
																				경기일자
																			</th>
																			<th class="ant-table-cell category ant-table-cell-ellipsis" title="게임종류" scope="col" style="text-align: center;">
																				게임종류
																			</th>
																			<th class="ant-table-cell league ant-table-cell-ellipsis" title="리그" scope="col" style="text-align: center;">
																				리그
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="홈 vs 원정" scope="col" style="text-align: center;">
																				홈 vs 원정
																			</th>
																			<th class="ant-table-cell name ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
																				베팅
																			</th>
																			<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
																				기준점
																			</th>
																			<th class="ant-table-cell odds ant-table-cell-ellipsis" title="배당률" scope="col" style="text-align: center;">
																				배당률
																			</th>
																			<th class="ant-table-cell score ant-table-cell-ellipsis" title="스코어" scope="col" style="text-align: center;">
																				스코어
																			</th>
																			<th class="ant-table-cell folder_result ant-table-cell-ellipsis" title="결과" scope="col" style="text-align: center;">
																				결과
																			</th>
																			<th class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="정산시간" scope="col" style="text-align: center;">
																				정산시간
																			</th>
																			<th class="ant-table-cell ant-table-cell-ellipsis" title="처리" scope="col" style="text-align: center;">
																				처리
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
																		</tr>
																		<tr class="ant-table-row ant-table-row-level-0" data-row-key="{&quot;game_name&quot;:&quot;스포츠&quot;,&quot;game_history_no&quot;:9411662,&quot;bet_history_no&quot;:2278,&quot;home_name&quot;:&quot;Konyaspor&quot;,&quot;away_name&quot;:&quot;OGM 오르만스포르&quot;,&quot;category&quot;:&quot;1팀 짝홀&quot;,&quot;sports_category_no&quot;:3,&quot;game_type&quot;:1,&quot;play_date&quot;:&quot;2024-02-27T14:30:00+00:00&quot;,&quot;folder_history_no&quot;:2350,&quot;settlement_date&quot;:null,&quot;folder_result&quot;:0,&quot;score&quot;:&quot;&quot;,&quot;base&quot;:-200,&quot;odds&quot;:1.85,&quot;name&quot;:&quot;짝&quot;,&quot;league&quot;:&quot;TBL&quot;}">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				9411662
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="2024-02-27 23:30:00 " style="text-align: center;">
																				2024-02-27 23:30:00
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="1팀 짝홀" style="text-align: center;">
																				1팀 짝홀
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
																				<span class="league_wrap"><img src="./sdfsdsfsdfs_files/menu3.png" class="img_sports"><span class="ellipsis">TBL</span></span>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span>Konyaspor</span>VS<span>OGM 오르만스포르</span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="짝" style="text-align: center;">
																				짝
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="1.85" style="text-align: center;">
																				1.85
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
																				<span class="color_dark_gray">대기</span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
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
							<li title="다음 페이지" class="ant-pagination-next" aria-disabled="false" tabindex="0"><button class="ant-pagination-item-link" type="button" tabindex="-1"><span role="img" aria-label="right" class="anticon anticon-right"><svg viewbox="64 64 896 896" focusable="false" data-icon="right" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path></svg></span></button></li>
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