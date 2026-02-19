<?php
include_once('./admin_head.php');

$sql_common = " from {$g5['member_table']} ";

$sql_search = " where (mb_recommendable = 1) ";
if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        case 'mb_point':
            $sql_search .= " ({$sfl} >= '{$stx}') ";
            break;
        case 'mb_level':
            $sql_search .= " ({$sfl} = '{$stx}') ";
            break;
        case 'mb_tel':
        case 'mb_hp':
            $sql_search .= " ({$sfl} like '%{$stx}') ";
            break;
		case "mb_intercept_date":
            $sql_search .= " ({$sfl} != '') ";
			break;
        default:
            $sql_search .= " ({$sfl} like '{$stx}%') ";
            break;
    }
    $sql_search .= " ) ";
}
if (!$sst) {
    $sst = "mb_datetime";
    $sod = "desc";
}

$sql_order = " order by {$sst} {$sod} ";

$sql = " select count(*) as cnt {$sql_common} {$sql_search} {$reseller_2} {$sql_order} ";
$row = sql_fetch($sql);
$total_count = $row['cnt'];

$rows = $config['cf_page_rows'];
$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
if ($page < 1) {
    $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
}
$from_record = ($page - 1) * $rows; // 시작 열을 구함

// 탈퇴회원수
$sql = " select count(*) as cnt {$sql_common} {$sql_search} {$reseller_2} and mb_leave_date <> '' {$sql_order} ";
$row = sql_fetch($sql);
$leave_count = $row['cnt'];

// 차단회원수
$sql = " select count(*) as cnt {$sql_common} {$sql_search} {$reseller_2} and mb_intercept_date <> '' {$sql_order} ";
$row = sql_fetch($sql);
$intercept_count = $row['cnt'];

$listall = '<a href="' . $_SERVER['SCRIPT_NAME'] . '" class="ov_listall">전체목록</a>';

$sql = " select * {$sql_common} {$sql_search} {$reseller_2} {$sql_order} limit {$from_record}, {$rows} ";
$result = sql_query($sql);
?>
<style>

.title_wrap .label {
    font-size: 1.2rem;
    font-weight: 700
}

.form_summary {
    margin-left: 50px
}

.form_summary .ant-btn {
    border-radius: 4px
}
form.ant-form.ant-form-horizontal.css-1giduey {
    width: 100%;
}
.form_summary .ant-btn.btn_default {
    background-color: #3f3f3f;
    border-color: #3f3f3f;
    padding: 0 7px
}

.big_fee_title {
    font-size: 1.4rem;
    font-weight: 700;
    padding-bottom: 10px;
    padding-left: 10px
}

.big_fee_title,.radio_group_jukjang_type {
    align-items: center;
    display: flex;
    justify-content: normal
}

.radio_group_jukjang_type .radio_types {
    margin-left: 50px
}

.radio_group_jukjang_type .radio_types .ant-radio-wrapper {
    margin: 0
}

.table_fee_box {
    width: 100%
}

.table_fee_box th {
    background-color: #333;
    border: 1px solid;
    border-color: #333 #333 #d1d1d1;
    color: #ddd
}

.table_fee_box tr {
    border: 1px solid #d1d1d1
}

.table_fee_box td {
    border: 1px solid #d1d1d1;
    padding: 5px
}

.table_fee_box td .fee_label {
    font-weight: 700;
    text-align: center
}

.table_fee_box td .ant-input-group-wrapper-disabled .ant-input-wrapper .ant-input-group-addon {
    color: #333
}

.table_fee_box td .ant-input-wrapper .ant-input-group-addon {
    background-color: #f0f0f0;
    font-size: .85rem;
    padding: 0 4px
}

.table_fee_box td .ant-input-wrapper .ant-input {
    width: 40px
}

.item_body_form {
    background-color: hsla(0,0%,100%,.8);
    border: 1px solid rgba(0,0,0,.3);
    border-radius: 4px;
    margin-top: 20px;
    padding: 20px
}

.item_body_form .item_body_title_area {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 10px;
    width: 100%
}

.item_body_form .item_body_content {
    border-bottom: 1px solid rgba(0,0,0,.06);
    margin-bottom: 20px;
    padding: 0 0 20px
}

.item_body_form .item_body_content:last-child {
    border: none;
    margin-bottom: 0;
    padding-bottom: 0
}

.item_body_form .item_body_content .content_label {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 10px
}

.item_body_form .item_body_content .content_label .label_all_excute {
    margin-left: 50px
}

.item_body_form .item_body_content .content_label .label_all_excute .ant-btn {
    background-color: #333;
    font-size: .9rem
}

.item_body_form .item_body_content .content_label .radio_losing_share {
    margin-left: 30px
}

.item_body_form .item_body_content .content_label .desc {
    font-size: .9rem;
    font-weight: 400;
    margin-left: 10px;
    margin-top: 4px
}

.item_body_form .item_body_content .content_value_table_area thead {
    background-color: rgba(0,0,0,.1)
}

.item_body_form .item_body_content .content_value_table_area thead th {
    border-left: 1px solid rgba(0,0,0,.1);
    border-right: 1px solid rgba(0,0,0,.1);
    font-weight: 400
}

.item_body_form .item_body_content .content_value_table_area td .ant-input-group-wrapper .ant-input-wrapper .ant-input-group-addon {
    font-size: .9rem;
    padding: 0 4px
}

.form_center {
    align-items: center;
    display: flex;
    justify-content: center;
    width: 100%
}

.form_center .btn_put {
    background-color: #3f7ff7;
    border-color: #3f7ff7;
    font-weight: 700;
    width: 100px
}

</style>
<div class="admin_contents">
	<div class="content__wrapper content_member_manage">
		<div class="title-area">
			<div class="title">
				총판관리
			</div>
		</div>
		<div class="content-area">
            <?php if(!$iframedata) { ?>
			<div class="filter_area">
				<div class="row">
					<form action="/xczczxzxc/member.php" method="post">
						<input type="hidden" name="sfl" value="mb_id">
						<input placeholder="검색어를 입력해주세요." name="stx" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" value="" style="width: 210px;"><button type="submit" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button>
					</form>
				</div>
				
			</div>
			<div class="content_summary_box">
				<!-- <div class="simple_left_summary_table auto">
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
				</div> -->
				<div class="btn_area">
					<!-- <button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" onclick="alert('준비중입니다')" style="width: 100px; background: linear-gradient(rgb(0, 204, 64), rgb(92, 204, 0));"><span>엑셀출력</span></button> -->
				</div>
			</div>
        <?php } ?>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-ping-right ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: 1920px; min-width: 100%; table-layout: fixed;">
									<colgroup>
                                    <col style="width: 80px;">
                                    <col style="width: 50px;">
                                    <col style="width: 90px;">
                                    <col style="width: 90px;">
                                    <col style="width: 90px;">
                                    <col style="width: 100px;">
                                    <col style="width: 170px;">
                                    <col style="width: 100px;">
                                    <col style="width: 80px;">
                                    <col style="width: 100px;">
                                    <col style="width: 120px;">
                                    <col style="width: 100px;">
                                    <col style="width: 80px;">
                                    <col style="width: 80px;">
                                    <col style="width: 160px;">
                                    <col style="width: 140px;">
                                    <col style="width: 70px;">
                                    <col style="width: 300px;">
                                    <col style="width: 160px;">
                                    <col style="width: 160px;">
                                    <col style="width: 180px;">
                                    <col style="width: 100px;">
                                    <col style="width: 80px;">
                                    <col style="width: 66px;">
                                    <col style="width: 100px;">
                                    <col style="width: 160px;">
                                    <col style="width: 57px;"></colgroup>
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
										<th class="ant-table-cell account_owner ant-table-cell-ellipsis" title="회원수" scope="col" style="text-align: center;">
											회원수
										</th>
										<th aria-label="보유머니" class="ant-table-cell money_balance ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="보유머니" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">보유머니</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="포인트" class="ant-table-cell point_balance ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="포인트" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">포인트</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<?php if($member['mb_level'] == 9) { ?>
										<th aria-label="충전" class="ant-table-cell charge_amount ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="충전" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">충전</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="환전" class="ant-table-cell exchange_amount ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="환전" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">환전</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="수익" class="ant-table-cell profit_amount ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="수익" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">수익</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<?php } ?>
										<th class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" title="신규코드" scope="col" style="text-align: center;">
											신규코드
										</th>
										<th class="ant-table-cell user_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
											상태
										</th>
										<th class="ant-table-cell user_category ant-table-cell-ellipsis" title="구분" scope="col" style="text-align: center;">
											구분
										</th>
										<th class="ant-table-cell account_bank ant-table-cell-ellipsis" title="계좌정보" scope="col" style="text-align: center;">
											계좌정보
										</th>
										<th class="ant-table-cell user_phone ant-table-cell-ellipsis" title="핸드폰" scope="col" style="text-align: center;">
											핸드폰
										</th>
										<th aria-label="가입일" class="ant-table-cell reg_date ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="가입일" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">가입일</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th aria-label="최근활동" class="ant-table-cell last_login_date ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="최근활동" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">최근활동</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
										</th>
										<th class="ant-table-cell last_access_ip ant-table-cell-ellipsis" title="접속IP" scope="col" style="text-align: center;">
											접속IP
										</th>
										<th class="ant-table-cell is_all_game ant-table-cell-ellipsis" title="전체" scope="col" style="text-align: center;">
											전체
										</th>
										<th class="ant-table-cell is_free_match_game ant-table-cell-ellipsis" title="프리매치" scope="col" style="text-align: center;">
											프리매치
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
                                    <?php while($row = sql_fetch_array($result)){ ?>
                                   
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="264">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="264" style="text-align: center;">
											<?=$row['mb_no']?>
										</td>
										<td class="ant-table-cell user_level ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"><?=$row['mb_level_2']?></span>
										</td>
										<td class="ant-table-cell join_code ant-table-cell-ellipsis" title="-" style="text-align: center;">
											<?=$row['mb_id']?>
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
                                            <?=get_member(get_member($row['mb_recommend'])['mb_recommend'])['mb_id']?>
                                        </td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
                                        <?=$row['mb_recommend']?>
                                        </td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
											<div class="user_id_wrap">
												<span title="<?=$row['mb_id']?>" class="modal_member_trigger" data-mbno="<?=$row['mb_no']?>" style="cursor: pointer;"><?=$row['mb_id']?></span>
											</div>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="<?=$row['mb_nick']?>" class="modal_member_trigger" data-mbno="<?=$row['mb_no']?>" style="cursor: pointer;"><?=$row['mb_nick']?></span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
                                        <?=$row['mb_name']?>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
                                        <?php 
										$cnt_mem = sql_fetch("SELECT count(*) as cnt FROM g5_member WHERE mb_recommend = '{$row['mb_id']}'");
										echo $cnt_mem['cnt'];?>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue"><?=number_format($row['mb_money'])?></span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green"><?=number_format($row['mb_point'])?></span>
										</td>
										<?php if($member['mb_level'] == 9) { ?>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">
                                                <?php
                                                if($row['mb_recommend'] == $member['mb_id']){
													$reseller_2_str = '';
													$firstopt = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$row['mb_id']}'");
													$tmpmemopt = explode(",",$firstopt['grp']);
													foreach($tmpmemopt as $grp_str){
														if(!$grp_str) continue;
														if($reseller_2_str) $reseller_2_str .= ",";
														$reseller_2_str .= "'".$grp_str."'";
														$sec = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str}'");
														if($sec){
															$tmpmem2 = explode(",",$sec['grp']);
															foreach($tmpmem2 as $grp_str2){
																if(!$grp_str2) continue;
																if($reseller_2_str) $reseller_2_str .= ",";
																$reseller_2_str .= "'".$grp_str2."'";
																$third = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str2}'");
																if($third){
																	$tmpmem3 = explode(",",$third['grp']);
																	foreach($tmpmem3 as $grp_str3){
																		if(!$grp_str3) continue;
																		if($reseller_2_str) $reseller_2_str .= ",";
																		$reseller_2_str .= "'".$grp_str3."'";
																	}

																}
															}
														}
													}

													$reseller_1_2 = " AND 아이디 IN ({$reseller_2_str})";
													$reseller_2_2 = " AND mb_id IN ({$reseller_2_str})";
													$reseller_3_2 = " AND username IN ({$reseller_2_str})";
													$dep_log = sql_fetch("SELECT SUM(충전금액) AS sum FROM 입금 WHERE (disp_adm = 1 AND 상태 = '처리완료') $reseller_1_2");
													echo number_format($dep_log['sum']);
												} else {
													echo "계산불가";
												}
                                                ?>
                                            </span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue"><?php
												if($row['mb_recommend'] == $member['mb_id']){
													$reseller_2_str = '';
													$firstopt = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$row['mb_id']}'");
													$tmpmemopt = explode(",",$firstopt['grp']);
													foreach($tmpmemopt as $grp_str){
														if(!$grp_str) continue;
														if($reseller_2_str) $reseller_2_str .= ",";
														$reseller_2_str .= "'".$grp_str."'";
														$sec = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str}'");
														if($sec){
															$tmpmem2 = explode(",",$sec['grp']);
															foreach($tmpmem2 as $grp_str2){
																if(!$grp_str2) continue;
																if($reseller_2_str) $reseller_2_str .= ",";
																$reseller_2_str .= "'".$grp_str2."'";
																$third = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str2}'");
																if($third){
																	$tmpmem3 = explode(",",$third['grp']);
																	foreach($tmpmem3 as $grp_str3){
																		if(!$grp_str3) continue;
																		if($reseller_2_str) $reseller_2_str .= ",";
																		$reseller_2_str .= "'".$grp_str3."'";
																	}

																}
															}
														}
													}

													$reseller_1_2 = " AND 아이디 IN ({$reseller_2_str})";
													$reseller_2_2 = " AND mb_id IN ({$reseller_2_str})";
													$reseller_3_2 = " AND username IN ({$reseller_2_str})";
													$with_log = sql_fetch("SELECT SUM(출금액) AS sum FROM 환전 WHERE (disp_adm = 1 AND 상태 = '처리완료') $reseller_1_2 ");
													echo number_format($with_log['sum']);
												} else {
													echo "계산불가";
												}

                                                ?></span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue"><?php
												if($row['mb_recommend'] == $member['mb_id']){
													echo number_format($dep_log['sum'] - $with_log['sum']);
												}else {
													echo "계산불가";
													
												}?></span>
										</td>
										<?php } ?>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<?=($row['mb_recommendable'] == 1)?'<span class="color_green" style="cursor: pointer;">가능':'<span class="color_red" style="cursor: pointer;">불가'?></span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;"><?=($row['mb_intercept_date'])?"대기":"승인"?></span>
										</td>
										<td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
											<?=$row['mb_1']."-".$row['mb_2']."-".$row['mb_3']?>
										</td>
										<td class="ant-table-cell user_phone ant-table-cell-ellipsis" style="text-align: center;">
											<?=$row['mb_hp']?>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-26" style="text-align: center;">
											<?=$row['mb_open_date']?>
										</td>
										<td class="ant-table-cell last_login_date ant-table-cell-ellipsis" title="-" style="text-align: center;">
											<?=$row['mb_today_login']?>
										</td>
										<td class="ant-table-cell last_access_ip ant-table-cell-ellipsis" style="text-align: center;">
											<span style="cursor: pointer;"></span>
										</td>
										<td class="ant-table-cell is_all_game ant-table-cell-ellipsis" style="text-align: center;">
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
									
									<?php } ?>
									</tbody>
									</table>
								</div>
							</div>
						</div>
                        
						
<?php echo get_paging2(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, "{$_SERVER['SCRIPT_NAME']}?$qstr&amp;page="); ?>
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
					<button type="button" aria-label="Close" class="ant-modal-close" onclick="location.reload()"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r32:">
						</div>
					</div>
					<div class="ant-modal-body">
						<form class="ant-form ant-form-horizontal css-1x5bhkn" action="/xczczxzxc/regmember.php" method="POST">
							<div class="finish_button">
								<button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm form_btn"><span>회원등록</span></button>
							</div>
							<div class="form_modal_wrapper">
								
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											가입코드
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_recommend" class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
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
												<input name="mb_name" placeholder="이름을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											닉네임*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_nick" placeholder="닉네임을 입력하세요." id="reg_mb_nick" class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
											<button type="button" onclick="reg_mb_nick_check()" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item btn_dup"><span>닉네임 중복 확인</span></button>
										</div>
									</div>
									<script>
										var reg_mb_nick_check = function() {
												var result = "";
												$.ajax({
													type: "POST",
													url: "/_/bbs/ajax.mb_nick.php",
													data: {
														"reg_mb_nick": ($("#reg_mb_nick").val()),
														"reg_mb_id": encodeURIComponent($("#reg_mb_id").val())
													},
													cache: false,
													async: false,
													success: function(data) {
														result = data;
														if(!result){
															alert("중복되지 않습니다.");
														} else {
															alert(result);
														}
													}
												});
												return result;
											}
																					
											var reg_mb_id_check = function() {
												var result = "";
												$.ajax({
													type: "POST",
													url: "/_/bbs/ajax.mb_id.php",
													data: {
														"reg_mb_id": encodeURIComponent($("#reg_mb_id").val())
													},
													cache: false,
													async: false,
													success: function(data) {
														result = data;
														if(!result){
															alert("중복되지 않습니다.");
														} else {
															alert(result);
														}
													}
												});
												return result;
											}
									</script>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											아이디*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_id" id="reg_mb_id" placeholder="아이디를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
											<button type="button" onclick="reg_mb_id_check()" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-compact-item btn_dup"><span>아이디 중복 확인</span></button>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											비밀번호*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_password" placeholder="비밀번호를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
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
											은행/예금주
										</div>
										<div class="form_item_value_area">
											<input placeholder="은행명을 입력하세요." name="mb_1" class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 160px;">
											<input placeholder="예금주를 입력하세요." name="mb_2" class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 160px;">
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
												<input name="account_number" name="mb_1" placeholder="-제외" class="ant-input css-1x5bhkn ant-input-compact-item" type="text" value="" style="width: 130px;">
											</div>
										</div>
									</div>
									
								</div>
								
								
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item">
										<div class="form_item_label">
											메모
										</div>
										<div class="form_item_value_area">
											<textarea name="mb_memo" rows="10" class="ant-input css-1x5bhkn" style="width: 600px; height: 200px;"></textarea>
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
					<button type="button" aria-label="Close" class="ant-modal-close" onclick="location.reload()"><span class="ant-modal-close-x">
				<div class="close_modal_icon_box">
					<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
				</div>
				</span></button>
				<div class="ant-modal-header">
					<div class="ant-modal-title" id=":r2v:">
					</div>
				</div>
				<div class="ant-modal-body">
   <form autocomplete="off" class="ant-form ant-form-horizontal css-1giduey"  action="/xczczxzxc/update_cp.php">
	<input type="hidden" name="mb_id" id="real_mb_id">
      <div class="title_wrap">
         <div class="label serif mb_id"><span class="ant-tag tag_user_type dark_blue css-1giduey"></span></div>
      </div>
      <div class="big_fee_title">
         롤링
         <div class="form_summary">
            <div class="ant-space-compact css-1giduey"><input type="text" name="total" class="ant-input ant-input-sm css-1giduey ant-input-compact-item ant-input-compact-first-item" value="0" style="width: 50px;"><button type="button" class="ant-btn css-1giduey ant-btn-primary ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item btn_default" onclick="updateTotal()"><span>일괄적용</span></button></div>
         </div>
      </div>
      <table class="table_fee_box" style="margin-bottom: 10px;">
         <colgroup>
            <col width="140">
            <col width="auto">
         </colgroup>
         <tbody>
            <tr>
               <th>미니게임<br>카지노/슬롯/기타</th>
               <td align="center">
                  <div class="fee_label">스포츠</div>
                  <div class="ant-space-compact css-1giduey ant-space-compact-vertical">
                     <div class="error_wrapper"><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">요율</span><input type="text" name="mb_5" class="ant-input ant-input-sm css-1giduey" value="0"></span></span></div>
                     <span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최소</span><input type="text" name="min_keno_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최대</span><input type="text" name="max_keno_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="100"></span></span>
                  </div>
               </td>
               <td align="center">
                  <div class="fee_label">카지노</div>
                  <div class="ant-space-compact css-1giduey ant-space-compact-vertical">
                     <div class="error_wrapper"><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">요율</span><input type="text" name="mb_6" class="ant-input ant-input-sm css-1giduey" value="0"></span></span></div>
                     <span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최소</span><input type="text" name="min_ladder_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최대</span><input type="text" name="max_ladder_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="100"></span></span>
                  </div>
               </td>
               <td align="center">
                  <div class="fee_label">슬롯</div>
                  <div class="ant-space-compact css-1giduey ant-space-compact-vertical">
                     <div class="error_wrapper"><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">요율</span><input type="text" name="mb_7" class="ant-input ant-input-sm css-1giduey" value="0"></span></span></div>
                     <span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최소</span><input type="text" name="min_powerball_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최대</span><input type="text" name="max_powerball_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="100"></span></span>
                  </div>
               </td>
               <td align="center">
                  <div class="fee_label">미니게임</div>
                  <div class="ant-space-compact css-1giduey ant-space-compact-vertical">
                     <div class="error_wrapper"><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">요율</span><input type="text" name="mb_8" class="ant-input ant-input-sm css-1giduey" value="0"></span></span></div>
                     <span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최소</span><input type="text" name="min_casino_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최대</span><input type="text" name="max_casino_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="100"></span></span>
                  </div>
               </td>
            </tr>
         </tbody>
      </table>
      <div class="text_desc" style="margin-bottom: 30px;">* 카지노/슬롯은 롤링 지급이 최대 15분 소요됩니다.<br>* 요율은 롤링 지급 시점으로 적용 됩니다</div>
      <div class="big_fee_title">
         루징
      </div>
      <table class="table_fee_box" style="width: 220px; margin-bottom: 10px;">
         <colgroup>
            <col width="140">
            <col width="70">
         </colgroup>
         <tbody>
            <tr>
               <th>루징</th>
               <td align="center">
                  <div class="ant-space-compact css-1giduey ant-space-compact-vertical">
                     <div class="error_wrapper"><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-first-item ant-input-group-wrapper-sm css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">요율</span><input type="text" name="mb_9" class="ant-input ant-input-sm css-1giduey" value="0"></span></span></div>
                     <span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최소</span><input type="text" name="min_jukjang_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="0"></span></span><span class="ant-input-group-wrapper ant-input-compact-vertical-item ant-input-compact-vertical-last-item ant-input-group-wrapper-sm ant-input-group-wrapper-disabled css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><span class="ant-input-group-addon">최대</span><input type="text" name="max_jukjang_fee_rate" disabled="" class="ant-input ant-input-disabled ant-input-sm css-1giduey" value="100"></span></span>
                  </div>
               </td>
            </tr>
         </tbody>
      </table>
      <div class="text_desc">* 루징 및 쉐어 정산금은 하부 회원의 입출금 시 즉시 반영됩니다.</div>x
      <div class="form_center"><button type="submit" class="ant-btn css-1giduey ant-btn-primary btn_put"><span>수정</span></button></div>
   </form>
</div>
				<div class="ant-modal-footer">
				</div>
			</div>
			<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
			</div>
		</div>
		
		<div role="dialog" aria-labelledby=":r59:" aria-modal="true" class="ant-modal css-1giduey modal_note_big admin__modal" style="top: 0px; width: 1200px; transform-origin: -283px 270px; display:none;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close" onclick="location.reload()"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r59:">
						</div>
					</div>
					<div class="ant-modal-body">
						<div class="title">
							쪽지발송
						</div>
						<form class="ant-form ant-form-horizontal css-1giduey" action="/xczczxzxc/send_all_memo.php" method="post">
							<div class="finish_button">
								<button type="submit" class="ant-btn css-1giduey ant-btn-default ant-btn-sm form_btn"><span>쪽지발송</span></button>
							</div>
							<div class="form_modal_wrapper">
								
								<div class="ant-space-compact css-1giduey ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1giduey form_item_row_item">
										<div class="form_item_label">
											쪽지제목
										</div>
										<div class="form_item_value_area column">
											<div class="error_wrapper">
												<input name="title" placeholder="제목" class="ant-input css-1giduey ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 100%;">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1giduey ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1giduey form_item_row_item">
										<div class="form_item_label column">
											쪽지내용
											
										</div>
										<div class="form_item_value_area column">
											<div class="error_wrapper">
												<textarea name="content" placeholder="내용" class="ant-input css-1giduey" style="width: 100%; height: 212px; overflow-y: hidden; resize: none; min-height: 212px; max-height: 212px;"></textarea>
											</div>
										</div>
									</div>
								</div>
								
								
								
								
								
								<div class="ant-space-compact css-1giduey ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1giduey form_item_row_item">
										<div class="form_item_label">
											특정 회원들에게만 전송<br>
											(아이디 입력)
										</div>
										<div class="form_item_value_area column">
											<div>
												* 회원 아이디를 콤마(,)로 구분하여 입력합니다.<br>
												* 여기 아이디를 넣으시면 위에 여기 입력된 아이디에 대해서만 전송됩니다.<br><br>
												* 존재하지 않는 아이디는 쪽지발송시 자동으로 제외됩니다.<br>
											</div>
											<div class="error_wrapper">
												<input placeholder="회원 아이디를 콤마로(,)로 구분하여 입력" name="user_id" class="ant-input css-1giduey ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 100%;">
											</div>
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
<script>
	function updateTotal(){
		var total = $('input[name="total"]').val();	
				$("input[name='mb_5']").val(total);
				$("input[name='mb_6']").val(total);
				$("input[name='mb_7']").val(total);
				$("input[name='mb_8']").val(total);
	}
	$('.modal_send_memo').on("click", function(e){
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_about_member.admin__modal').css('display', 'none');
		$(".modal_note_big").show();
	});
	$('.modal_member_trigger').on("click", function(e){
		<?php if(!$iframedata) { ?>
		$(".modal_note_big").hide();
		var mb_no = $(this).data("mbno");
		$.ajax({
			type: "GET",
			url: "/xczczxzxc/ajax.member.php",
			async: false,
			data: {"mb_no":mb_no},
			success: function (res) {
				$("#real_mb_id").val(res.member.mb_id);
				$("#memo_mb_id").val(res.member.mb_id);
				$("#send_memo_mb_id").val(res.member.mb_id);
				$("#insert_mb_id").val(res.member.mb_id);
				$(".mb_level_2").html(res.member.mb_level_2);
				
				$("#mb_memo").val(res.member.mb_memo);
				$(".info .nickname").html("닉네임: "+res.member.mb_nick);
				$(".mb_id").html("아이디/코드: "+res.member.mb_id);
				$(".info .name").html("회원이름: "+res.member.mb_name);
				$(".mb_no").html(res.member.mb_no);
				$(".mb_hp").html(res.member.mb_hp);
				$(".top_top").html(res.top_top);
				$(".top").html(res.top);
				$(".site_win").html(res.site_win+"원");
				$(".regdate").html(res.member.mb_datetime);
				$(".lastlogin").html(res.member.mb_today_login);
				$(".money").html(res.member.mb_money+"원");
				$(".point").html(res.member.mb_point+"원");
				$(".recharge").html(res.dep_log+"원");
				$(".exchange").html(res.with_log+"원");
				$(".prematch_bet").html(res.prematch_bet+"원");
				$(".prematch_user_win").html(res.prematch_user_win+"원");
				$(".prematch_site_win").html(res.prematch_site_win+"원");
				
				$(".minigame_bet").html(res.minigame_bet+"원");
				$(".minigame_user_win").html(res.minigame_user_win+"원");
				$(".minigame_site_win").html(res.minigame_site_win+"원");
				
				$(".slot_bet").html(res.slot_bet+"원");
				$(".slot_user_win").html(res.slot_user_win+"원");
				$(".slot_site_win").html(res.slot_site_win+"원");

				
				$(".casino_bet").html(res.casino_bet+"원");
				$(".casino_user_win").html(res.casino_win+"원");
				$(".casino_site_win").html(res.casino_site_win+"원");
				$(".total_bet_site_win").html(res.total_bet_site_win+"원");

				$("input[name='mb_5']").val(res.member.mb_5);
				$("input[name='mb_6']").val(res.member.mb_6);
				$("input[name='mb_7']").val(res.member.mb_7);
				$("input[name='mb_8']").val(res.member.mb_8);
				$("input[name='mb_9']").val(res.member.mb_9);
				
			}
		});
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_about_member.admin__modal').css('display', 'block');
		<?php } else { ?>
			parent.location.href='/xczczxzxc/member.php'
		<?php } ?>
	});
</script>