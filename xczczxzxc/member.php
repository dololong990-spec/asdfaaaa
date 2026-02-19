<?php
include_once('./admin_head.php');

sql_query("UPDATE live_message_alarm SET new_member_alarm = 0");

$sql_common = " from {$g5['member_table']} ";

$sql_search = " where (1) ";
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
            $sql_search .= " ({$sfl} like '{$stx}%' OR mb_id IN (SELECT mb_id FROM g5_member WHERE mb_nick LIKE '%{$stx}%' OR mb_name LIKE '%{$stx}%')) ";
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
<div class="admin_contents">
	<div class="content__wrapper content_member_manage">
		<div class="title-area">
			<div class="title">
				회원관리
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
                    <?php if($member['mb_level'] == 10){ ?>
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default modal_add_member" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204)); cursor: pointer;"><span>회원등록</span></button>
                    <button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default modal_send_memo" style="width: 200px; background: linear-gradient(rgb(255, 134, 204), rgb(0, 69, 204)); cursor: pointer;"><span>전체 쪽지 보내기</span></button>
					<?php } ?>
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
                                    <col style="width: 170px;">
                                    <col style="width: 100px;">
                                    <col style="width: 120px;">
                                    <col style="width: 100px;">
                                    <col style="width: 80px;">
                                    <col style="width: 80px;">
                                    <col style="width: 160px;">
                                    <col style="width: 140px;">
                                    <col style="width: 170px;">
                                    <col style="width: 300px;">
                                    <col style="width: 160px;">
                                    <col style="width: 160px;">
                                    <col style="width: 280px;">
                                    <col style="width: 170px;">
                                    <col style="width: 180px;">
                                    <col style="width: 166px;">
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
											휴대폰번호
										</th>
										<th class="ant-table-cell user_status ant-table-cell-ellipsis" title="상태" scope="col" style="text-align: center;">
											상태
										</th>
										<th class="ant-table-cell account_owner ant-table-cell-ellipsis" title="예금주" scope="col" style="text-align: center;">
											예금주
										</th>
										<th aria-label="보유머니" class="ant-table-cell money_balance ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="보유머니" scope="col" style="text-align: center;">
											<div class="ant-table-column-sorters">
												<span class="ant-table-column-title">카지노머니</span><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg" style="color: rgb(163, 173, 180); font-size: 20px; opacity: 0.5;"><path d="M40,128a8,8,0,0,1,8-8h72a8,8,0,0,1,0,16H48A8,8,0,0,1,40,128Zm8-56h56a8,8,0,0,0,0-16H48a8,8,0,0,0,0,16ZM184,184H48a8,8,0,0,0,0,16H184a8,8,0,0,0,0-16ZM229.66,82.34l-40-40a8,8,0,0,0-11.32,0l-40,40a8,8,0,0,0,11.32,11.32L176,67.31V144a8,8,0,0,0,16,0V67.31l26.34,26.35a8,8,0,0,0,11.32-11.32Z"></path></svg>
											</div>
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
										<th class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" title="신규코드" scope="col" style="text-align: center;">
											IP
										</th>
										<th class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" title="신규코드" scope="col" style="text-align: center;">
											신규코드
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
											<?=$row['mb_recommend']?>
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
                                            <?=get_member(get_member($row['mb_recommend'])['mb_recommend'])['mb_id']?>
                                        </td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
                                        <?=$row['mb_recommend']?>
                                        </td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: left;">
										
											<div class="user_id_wrap">
											<?php
										if($row['mb_level'] > 8){
											?>
											<span class="ant-tag tag_user_type dark_red css-1giduey">총</span>
											<?php
										}
										?>
												<span title="<?=$row['mb_id']?>" class="modal_member_trigger" data-mbno="<?=$row['mb_no']?>" style="cursor: pointer;"><?=$row['mb_id']?></span>
											</div>
										</td>
										
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="<?=$row['mb_nick']?>" class="modal_member_trigger" data-mbno="<?=$row['mb_no']?>" style="cursor: pointer;"><?=$row['mb_nick']?></span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
                                        <?=$row['mb_hp']?>
										</td>
										
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_gray" style="cursor: pointer;"><?=($row['mb_intercept_date'])?"대기":"승인"?></span>
										</td>
										<td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="" style="text-align: center;">
                                        <?=$row['mb_name']?>
										</td>
										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue"><?php
											
										$data = post_acc("http://api.vendor-khan.com/Balance","username={$row['mb_id']}");
										$data = json_decode($data,true);
										echo number_format($data['total_balance'])."원";
											?></span>
										</td>

										<td class="ant-table-cell money_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue"><?=number_format($row['mb_money'])?></span>
										</td>
										<td class="ant-table-cell point_balance ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_green"><?=number_format($row['mb_point'])?></span>
										</td>
										<td class="ant-table-cell charge_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue">
                                                <?php
                                                $dep_log = sql_fetch("SELECT SUM(충전금액) AS sum FROM 입금 WHERE 아이디 = '{$row['mb_id']}' AND 상태 = '처리완료'");
                                                echo number_format($dep_log['sum']);
                                                ?>
                                            </span>
										</td>
										<td class="ant-table-cell exchange_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue"><?php
                                                $with_log = sql_fetch("SELECT SUM(출금액) AS sum FROM 환전 WHERE 아이디 = '{$row['mb_id']}' AND 상태 = '처리완료'");
                                                echo number_format($with_log['sum']);
                                                ?></span>
										</td>
										<td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue"><?=number_format($dep_log['sum'] - $with_log['sum'])?></span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<?=$row['mb_login_ip']?></span>
										</td>
										<td class="ant-table-cell is_member_join_id ant-table-cell-ellipsis" style="text-align: center;">
											<?=($row['mb_recommendable'] == 1)?'<span class="color_green" style="cursor: pointer;">가능':'<span class="color_red" style="cursor: pointer;">불가'?></span>
										</td>
										<td class="ant-table-cell user_status ant-table-cell-ellipsis" style="text-align: center;">
											<span class="color_green" style="cursor: pointer;">-</span>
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
					<div class="info_wrapper">
						<div class="title_info_box">
							<div class="info">
								<div class="nickname">
									[레벨1] <span></span>
								</div>
								<div class="id">
									아이디 : 
									
								</div>
								<input type="hidden" id="real_mb_id">
								<div class="name">
									이름 : 
								</div>
								<div class="mb123">
									
								</div>
							</div>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/black.php?mb_id='+$('#real_mb_id').val()"><span>블랙 등록/해제</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/intercept.php?mb_id='+$('#real_mb_id').val()"><span>회원승인</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/intercept2.php?mb_id='+$('#real_mb_id').val()"><span>회원거절</span></button>
						</div>
						<div class="info_row_box">
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										휴대폰번호
									</div>
									<span class="value mb_hp"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										회원식별아이디
									</div>
									<span class="value mb_no"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최상위
									</div>
									<span class="value top_top"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										상 위
									</div>
									<span class="value top"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										가입 일시
									</div>
									<span class="value regdate"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최종 로그인 일시
									</div>
									<span class="value lastlogin"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										보유금
									</div>
									<span class="value blue money">0원</span>
								</div>
								<!-- <a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargeMoneyLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a> -->
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										포인트
									</div>
									<span class="value point">0원</span>
								</div>
								<!-- <a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargePointLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a> -->
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										충전
									</div>
									<span class="value blue recharge">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										환전
									</div>
									<span class="value red exchange">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										수익
									</div>
									<span class="value red site_win">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										블랙 등록일자
									</div>
									<span class="value red mb_leave_date"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										회원 레벨
									</div>
									<span class="value red mb_level_2"></span>
								</div>
							</div>

						</div>
						<?php if($member['mb_level'] == 10){ ?>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/betting_total.php?sfl=mb_id&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>베팅 내역</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/deposit.php?sst=신청일&sod=DESC&sfl=아이디&stx2=전체&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>입금 내역</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/withdraw.php?sfl=아이디&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>출금 내역</span></button>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/extract.php?exec=money&mb_id='+$('#real_mb_id').val()"><span>머니 회수</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/extract.php?exec=point&mb_id='+$('#real_mb_id').val()"><span>포인트 회수</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/make_resell.php?mb_id='+$('#real_mb_id').val()"><span>총판으로 전환</span></button>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/levelup.php?mb_id='+$('#real_mb_id').val()"><span>레벨 업</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/leveldown.php?mb_id='+$('#real_mb_id').val()"><span>레벨 다운</span></button>
						</div>
						
						<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/write_memo.php" method="post">
								<input type="hidden" name="mb_id" id="memo_mb_id">
								<textarea placeholder="유저 메모" id="mb_memo" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>메모작성</span></button>
								</div>
							</form>

							
						
						<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/send_memo.php" method="post">
								<input type="hidden" name="mb_id" id="send_memo_mb_id">
								<input type="text" name="subject" id="subject" class="ant-input ant-input-sm" placeholder="쪽지 제목">
								<textarea placeholder="쪽지 발송" id="mb_memo" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>쪽지발송</span></button>
								</div>
							</form>

							<?php } ?>
					</div>
					<div class="tab_wrapper">
						<!-- <div class="ant-btn-group ant-btn-group-sm tab_seg css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block active"><span>전체</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block"><span>지난 일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block"><span>어제~오늘</span></button>
						</div> -->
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
										<div class="value prematch_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value prematch_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value prematch_site_win">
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
										<div class="value minigame_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value minigame_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value minigame_site_win">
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
										<div class="value casino_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value casino_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value casino_site_win">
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
										<div class="value slot_bet">
											0원
										</div>
									</div>
									<div class="detail_item ">
										<div class="label">
											당첨금
										</div>
										<div class="value slot_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value slot_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="total_margin">
								<div class="label">
									총 베팅 수익
								</div>
								<div class="value total_bet_site_win">
									0원
								</div>
							</div>
						</div>
						<?php if($member['mb_level'] == 10){ ?>
						<div class="pay_group">
							<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/insert.php" method="POST">
								<input type="hidden" name="mb_id" id="insert_mb_id">
								<div class="title">
									<div class="ant-radio-group ant-radio-group-outline ant-radio-group-small info_radio_group css-1x5bhkn">
									<input name="exec" class="ant-radio-input" type="radio" value="point"><label>포인트</label>
									<input name="exec" class="ant-radio-input" type="radio" value="money" checked=""><label>머니</label>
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
						<?php } ?>
					</div>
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
				console.log(res);
				$(".mb_leave_date").html(res.member.mb_leave_date);
				$("#real_mb_id").val(res.member.mb_id);
				$("#memo_mb_id").val(res.member.mb_id);
				$("#send_memo_mb_id").val(res.member.mb_id);
				$("#insert_mb_id").val(res.member.mb_id);
				$(".mb_level_2").html(res.member.mb_level_2);
				
				$("#mb_memo").val(res.member.mb_memo);
				$(".info .nickname").html("닉네임: "+res.member.mb_nick);
				$(".info .id").html("아이디: "+res.member.mb_id);
				$(".info .name").html("회원이름: "+res.member.mb_name);
				$(".info .mb123").html("계좌정보: "+res.member.mb_1+"-"+res.member.mb_2+"-"+res.member.mb_3);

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