<?php
include_once('./admin_head.php');

$sql_common = " from g5_money ";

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
    $sst = "po_datetime";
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
			<div class="filter_area">
				<div class="row">
					<form action="/xczczxzxc/money_log.php" method="post">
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
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" onclick="alert('준비중입니다')" style="width: 100px; background: linear-gradient(rgb(0, 204, 64), rgb(92, 204, 0));"><span>엑셀출력</span></button>
                    <button type="button" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default modal_add_member" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204)); cursor: pointer;"><span>회원등록</span></button>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 80px;"><col style="width: 90px;"><col style="width: 90px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 70px;"><col style="width: 100px;"><col style="width: 110px;"><col style="width: 110px;"><col style="width: 140px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="최상위" scope="col" style="text-align: center;">
											최상위
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="상위" scope="col" style="text-align: center;">
											상위
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell user_name ant-table-cell-ellipsis" title="이름" scope="col" style="text-align: center;">
											이름
										</th>
										<th class="ant-table-cell money_type ant-table-cell-ellipsis" title="로그구분" scope="col" style="text-align: center;">
											로그구분
										</th>
										<th class="ant-table-cell amount ant-table-cell-ellipsis" title="요청 금액" scope="col" style="text-align: center;">
											요청 금액
										</th>
										<th class="ant-table-cell after_amount ant-table-cell-ellipsis" title="현재 금액" scope="col" style="text-align: center;">
											현재 금액
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="일시" scope="col" style="text-align: center;">
											일시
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

									<?php while($row = sql_fetch_array($result)){ ?>
										
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3710">
										<td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="3710" style="text-align: center;">
											<?=$row['po_id']?>
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
											<?=get_member(get_member($row['mb_id'])['mb_recommend'])['mb_recommend']?>
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="" style="text-align: center;">
											<?=get_member($row['mb_id'])['mb_recommend']?>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;"><?=get_member($row['mb_id'])['mb_id']?></span>
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" style="text-align: center;">
											<span title="pptest1" class="modal_member_trigger" style="cursor: pointer;"><?=get_member($row['mb_id'])['mb_nick']?></span>
										</td>
										<td class="ant-table-cell user_name ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
										<?=get_member($row['mb_id'])['mb_name']?>
										</td>
										<td class="ant-table-cell money_type ant-table-cell-ellipsis" title="당첨" style="text-align: center;">
											<span class="color_dark_gray"><?=$row['po_content']?></span>
										</td>
										<td class="ant-table-cell amount ant-table-cell-ellipsis" title="73,700" style="text-align: center;">
											<span class="color_blue"><?=number_format($row['po_point'])?></span>
										</td>
										<td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="1,021,945" style="text-align: center;">
											<span class="color_blue"><?=number_format($row['po_mb_point'])?></span>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="2024-02-26 14:06:42 " style="text-align: center;">
											<?=$row['po_datetime']?>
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

</div>
<script>
	
	$('.modal_member_trigger').on("click", function(e){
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
				$("#insert_mb_id").val(res.member.mb_id);
				$(".mb_level_2").html(res.member.mb_level_2);
				
				$("#mb_memo").val(res.member.mb_memo);
				$(".info .nickname").html("닉네임: "+res.member.mb_nick);
				$(".info .id").html("아이디: "+res.member.mb_id);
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
				
			}
		});
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_about_member.admin__modal').css('display', 'block');
	});
</script>