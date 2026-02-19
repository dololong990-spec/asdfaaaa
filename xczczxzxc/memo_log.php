<?php
include_once('./admin_head.php');

$sql_common = " from g5_memo ";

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
        default:
            $sql_search .= " ({$sfl} like '{$stx}%') ";
            break;
    }
    $sql_search .= " ) ";
}
if (!$sst) {
    $sst = "me_send_datetime";
    $sod = "desc";
}

$sql_order = " order by {$sst} {$sod} ";

$sql = " select count(*) as cnt {$sql_common} {$sql_search} {$sql_order} ";
$row = sql_fetch($sql);
$total_count = $row['cnt'];

$rows = $config['cf_page_rows'];
$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
if ($page < 1) {
    $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
}
$from_record = ($page - 1) * $rows; // 시작 열을 구함

// 탈퇴회원수
$sql = " select count(*) as cnt {$sql_common} {$sql_search} and mb_leave_date <> '' {$sql_order} ";
$row = sql_fetch($sql);
$leave_count = $row['cnt'];

// 차단회원수
$sql = " select count(*) as cnt {$sql_common} {$sql_search} and mb_intercept_date <> '' {$sql_order} ";
$row = sql_fetch($sql);
$intercept_count = $row['cnt'];

$listall = '<a href="' . $_SERVER['SCRIPT_NAME'] . '" class="ov_listall">전체목록</a>';

$sql = " select * {$sql_common} {$sql_search} {$sql_order} limit {$from_record}, {$rows} ";
$result = sql_query($sql);
?>
<div class="admin_contents">
	<div class="content__wrapper content_cs_joinNote">
		<div class="title-area">
			<div class="title">
				가입쪽지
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
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell board_title ant-table-cell-ellipsis" title="제목" scope="col" style="text-align: center;">
											제목
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="등록일" scope="col" style="text-align: center;">
											등록일
										</th>
										<th class="ant-table-cell manage ant-table-cell-ellipsis" title="관리" scope="col" style="text-align: center;">
											관리
										</th>
									</tr>
									</thead>
									<tbody class="ant-table-tbody">
									<tr aria-hidden="true" class="ant-table-measure-row" style="height: 0px; font-size: 0px;">
									<?php 
									while($row = sql_fetch_array($result)){
									?>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="8">
										<td class="ant-table-cell board_info_no ant-table-cell-ellipsis" title="8" style="text-align: center;">
											<?=$row['me_id']?>
										</td>
										<td class="ant-table-cell board_title ant-table-cell-ellipsis" style="text-align: center;">
											<?=$row['me_subject']?><br>
											<div style="font-weight:500">--------<br><?=$row['me_memo']?></div>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="" style="text-align: center;">
											<?=$row['me_send_datetime']?>
										</td>
										<td class="ant-table-cell manage ant-table-cell-ellipsis" title="삭제" style="text-align: center;">
											<button type="button" onclick="location.href='/xczczxzxc/delete_memo.php?me_id=<?=$row['me_id']?>'" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(255, 0, 0); border-color: rgb(255, 0, 0); border-radius: 3px; font-weight: bold;"><span>삭제</span></button>
										</td>
									</tr>
									<?php } ?>
									</tbody>
									</table>
								</div>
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