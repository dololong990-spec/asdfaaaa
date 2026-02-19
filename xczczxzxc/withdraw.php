<?php
include_once('./admin_head.php');
include_once('./datepicker.php');

$sql_common = " from 환전 ";
$sql_search = " where (disp_adm=1)  ";
if(!$stx2) $stx2 = "전체";
if($stx2){
    switch($stx2){
        case "전체":
            break;
        case "대기중":
        case "처리완료":
        case "취소":
        case "환수":
            $sql_search .= " and 상태 = '{$stx2}' ";
    }
}
if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        case "member":
            if($stx == "all"){

            } else if($stx == "normal") {
                $sql_search .= "아이디 IN (SELECT mb_id FROM g5_member WHERE mb_test  = 0)";

            } else if($stx == "test") {
                $sql_search .= "아이디 IN (SELECT mb_id FROM g5_member WHERE mb_test  = 1)";

            }
            break;
        case "recommend":
            $sql_search .= "아이디 IN (SELECT mb_id FROM g5_member WHERE mb_recommend = '{$stx}')";
            break;
        default:
            $sql_search .= " ({$sfl} like '%{$stx}%') ";
            break;
    }
    $sql_search .= " ) ";
}
if($fr_date && $to_date){
    $sql_search2 = "and 신청일 BETWEEN '{$fr_date}' AND '{$to_date}'";
}
if (!$sst) {
    $sst = "신청일";
    $sod = "DESC";
}
$sql_order = " order by {$sst} {$sod} ";

$sql = " select count(*) as cnt
            {$sql_common}
            {$sql_search}
            {$sql_search2} {$reseller_1}
            {$sql_order} ";
$row = sql_fetch($sql);
$total_count = $row['cnt'];

$rows = $config['cf_page_rows'];
$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
if ($page < 1) {
    $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
}
$from_record = ($page - 1) * $rows; // 시작 열을 구함

$sql = " select *
            {$sql_common}
            {$sql_search} {$reseller_1}
            {$sql_order}
            limit {$from_record}, {$rows} ";
$result = sql_query($sql);
$date = date("Y-m-d",time());
$complete = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전  {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' {$sql_order}");
$approval = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '처리완료'  {$sql_order}");
$request = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '대기중'  {$sql_order}");
$cancel = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '취소' {$sql_order}");
$returnVal = sql_fetch("SELECT SUM(출금액) as amt, count(*) as cnt FROM 환전 {$sql_search} {$reseller_1} and 신청일 LIKE '{$date}%' AND 상태 = '환수' {$sql_order}");
$month_3 = date("Y-m-d",time() - 7776000);
$month_1 = date("Y-m-d",time() - 2592000);
$week_1 =  date("Y-m-d",time() - 604800);
$yesterday =  date("Y-m-d",time() - 86400);
$today = date("Y-m-d");
if(strtotime($fr_date) > strtotime($to_date) && $fr_date && $to_date){
    alert("날짜 기준이 잘못되었습니다");
}
?>


<script>
    $(function() {
        $("#fr_date, #to_date").datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "yy-mm-dd",
            numberOfMonths: 1,
            showButtonPanel: true,
            yearRange: "c-99:c+99",
            maxDate: "+365d"
        });
    });
</script>

<div class="admin_contents">
    <div class="content__wrapper content_recharge_charge">
		<div class="title-area">
			<div class="title">
				환전내역
			</div>
		</div>
		<div class="content-area">
            <?php if(!$iframedata) { ?>
			<div class="filter_area">
				<div class="row">
					
					
					

					<input placeholder="아이디를 입력해주세요." class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" id="stx" onchange="changeLocSearch()" value="" style="width: 210px;">
				</div>
				
			</div>


            <div class="summary_head">
                <div class="summary_item">
                    [전체 : <?=$complete['cnt']?>건 (<?=number_format($complete['amt'])?>원)]
                </div>
                <div class="summary_item complete">
                    [승인 : <?=$approval['cnt']?>건 (<?=number_format($approval['amt'])?>원)]
                </div>
                <div class="summary_item confirm">
                    [신청 : <?=$request['cnt']?>건 (<?=number_format($request['amt'])?>원)]
                </div>
                <div class="summary_item cancel">
                    [취소 : <?=$cancel['cnt']?>건 (<?=number_format($cancel['amt'])?>원)]
                </div>
				<div style="right: 0;position: absolute;padding-right: 15px;">
                   <a href="./excash_excel.php"  style="background-color: #3fadf7;border-color: #3fadf7;border-radius: 3px;font-size: 15px;">엑셀 다운</a>
                </div>

            </div>
        <?php } ?>
            <div class="ant-table-wrapper css-1x5bhkn">
                <div class="ant-spin-nested-loading css-1x5bhkn">
                    <div class="ant-spin-container">
                        <div class="ant-table ant-table-small ant-table-empty ant-table-ping-right ant-table-layout-fixed ant-table-scroll-horizontal">
                            <div class="ant-table-container">
                                <div class="ant-table-content" style="overflow: auto hidden;">
                                    <table style="width: auto; min-width: 100%; table-layout: fixed;">
                                        
                                        <thead class="ant-table-thead">
                                        <tr>
                                            <th class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="No" scope="col" rowspan="2" style="text-align: center;">No</th>
                                            <th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" rowspan="2" style="text-align: center;">아이디</th>
											<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="최상위" scope="col" rowspan="2" style="text-align: center;">최상위</th>
											<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="상위" scope="col" rowspan="2" style="text-align: center;">상위</th>
                                            <th class="ant-table-cell user_category ant-table-cell-ellipsis" title="등급" scope="col" rowspan="2" style="text-align: center;">등급</th>
                                            <th class="ant-table-cell user_level ant-table-cell-ellipsis" title="레벨" scope="col" rowspan="2" style="text-align: center;">레벨</th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="마지막 충전 대비 롤링%" scope="colgroup" colspan="5" style="text-align: center;">마지막 충전 대비 롤링%</th>
                                            <th class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="수익" scope="col" rowspan="2" style="text-align: center;">수익</th>
                                            <th class="ant-table-cell after_amount ant-table-cell-ellipsis" title="출금후" scope="col" rowspan="2" style="text-align: center;">출금후</th>
                                            <th class="ant-table-cell before_amount ant-table-cell-ellipsis" title="출금전" scope="col" rowspan="2" style="text-align: center;">출금전</th>
                                            <th class="ant-table-cell account_bank ant-table-cell-ellipsis" title="은행명" scope="col" rowspan="2" style="text-align: center;">은행명</th>
                                            <th class="ant-table-cell amount ant-table-cell-ellipsis" title="출금액" scope="col" rowspan="2" style="text-align: center;">출금액</th>
                                            <th class="ant-table-cell account_owner ant-table-cell-ellipsis" title="예금주" scope="col" rowspan="2" style="text-align: center;">예금주</th>
                                            <th class="ant-table-cell ip ant-table-cell-ellipsis" title="IP" scope="col" rowspan="2" style="text-align: center;">IP</th>
                                            <th class="ant-table-cell request_date ant-table-cell-ellipsis" title="신청일시" scope="col" rowspan="2" style="text-align: center;">신청일시</th>
                                            <th class="ant-table-cell result_date ant-table-cell-ellipsis" title="처리일시" scope="col" rowspan="2" style="text-align: center;">처리일시</th>
                                            <th class="ant-table-cell money_status ant-table-cell-ellipsis" title="상태" scope="col" rowspan="2" style="text-align: center;">상태</th>
                                            <th class="ant-table-cell message ant-table-cell-ellipsis" title="쪽지" scope="col" rowspan="2" style="text-align: center;">쪽지</th>
                                        </tr>
                                        <tr>
                                            
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="전체" scope="col" style="text-align: center;">전체</th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">스포츠<br>(단폴)</th>
                                            
                                            <th class="ant-table-cell ant-table-cell-ellipsis" scope="col" style="text-align: center;">미니<br>게임</th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="카지노" scope="col" style="text-align: center;">카지노</th>
                                            <th class="ant-table-cell ant-table-cell-ellipsis" title="슬롯" scope="col" style="text-align: center;">슬롯</th>
                                        </tr>
                                        </thead>
                                        <tbody class="ant-table-tbody">
                                        <?php while($row = sql_fetch_array($result)) { 
                                            $mb = get_member($row['아이디']);
                                            $today = date("Y-m-d");
                                            $dep_tod_log = sql_fetch("SELECT SUM(충전금액) AS sum,count(*) as cnt FROM 입금 WHERE 신청일 LIKE '$today%' AND 상태 = '처리완료'");
                                            $with_tod_log = sql_fetch("SELECT SUM(출금액) AS sum,count(*) as cnt FROM 환전 WHERE 신청일 LIKE '$today%' AND 상태 = '처리완료' ");
                                            $latest_dep  = sql_fetch("SELECT * FROM 입금 WHERE 아이디 = '{$row['아이디']}' AND 상태 = '처리완료' ORDER BY idx DESC limit 0,1");
                                            $sports_betting = sql_fetch("SELECT sum(betting_amt) as sum FROM betting_log WHERE sport_type = 'sports' AND mb_id = '{$mb['mb_id']}' AND bet_date > '{$latest_dep['신청일']}'");
                                            $minigame_betting = sql_fetch("SELECT sum(betting_amt) as sum FROM betting_log WHERE sport_type = 'minigame' AND mb_id = '{$mb['mb_id']}' AND bet_date > '{$latest_dep['신청일']}'");
                                            $sports_betting_run = sql_fetch("SELECT sum(betting_amt) as sum FROM betting_log WHERE sport_type = 'sports' AND mb_id = '{$mb['mb_id']}' AND bet_date > '{$latest_dep['신청일']}'");
                                            $minigame_betting_run = sql_fetch("SELECT sum(betting_amt) as sum FROM betting_log WHERE sport_type = 'minigame' AND mb_id = '{$mb['mb_id']}' AND bet_date > '{$latest_dep['신청일']}'");
											$casino_betting = sql_fetch("SELECT sum(amount) as sum FROM `casino_bet_info` WHERE category != 'slot' AND username = '{$mb['mb_id']}' AND processed_at > '{$latest_dep['신청일']}'");
											$slot_betting = sql_fetch("SELECT sum(amount) as sum FROM `casino_bet_info` WHERE category = 'slot' AND username = '{$mb['mb_id']}' AND processed_at > '{$latest_dep['신청일']}'");
                                            if(!$minigame_betting['sum']) $minigame_betting['sum'] = 0; 
                                            if(!$sports_betting['sum']) $sports_betting['sum'] = 0; 
                                            if(!$casino_betting['sum']) $casino_betting['sum'] = 0; 
                                            if(!$slot_betting['sum']) $slot_betting['sum'] = 0; 
                                            if($sports_betting['sum'] != 0){
                                                $sport_rol = round(($sports_betting['sum'] / $latest_dep['충전금액']) * 100);
                                            } else {
                                                $sport_rol = 0;
                                            }
                                            if($minigame_betting['sum'] != 0){
                                                $mini_rol = round(($minigame_betting['sum'] / $latest_dep['충전금액']) * 100);
                                            } else {
                                                $mini_rol = 0;
                                            }
                                            if($casino_betting['sum'] != 0){
                                                $casino_rol = round(($casino_betting['sum'] / $latest_dep['충전금액']) * 100);
                                            } else {
                                                $casino_rol = 0;
                                            }
                                            if($slot_betting['sum'] != 0){
                                                $slot_rol = round(($slot_betting['sum'] / $latest_dep['충전금액']) * 100);
                                            } else {
                                                $slot_rol = 0;
                                            }
                                            $total = $sport_rol + $mini_rol + $casino_rol + $slot_rol;
                                            $total_dep = sql_fetch("SELECT sum(충전금액) as sum FROM 입금 WHERE 아이디 = '{$row['아이디']}' AND 상태 = '처리완료'");
                                            $total_with = sql_fetch("SELECT sum(출금액) as sum FROM 환전 WHERE 아이디 = '{$row['아이디']}' AND 상태 = '처리완료'");
                                            $total_win = $total_dep['sum'] - $total_with['sum'];
                                            $total_run = $sports_betting_run['sum'] + $minigame_betting_run['sum'] + $casino_betting['sum'];
                                            $신청일 = explode(" ",$row['신청일']);
                                            $처리일 = explode(" ",$row['처리일']);
                                            ?>
                                        <tr class="ant-table-row ant-table-row-level-0 bg_blue" data-row-key="9911">
                                            <td class="ant-table-cell money_history_no ant-table-cell-ellipsis" title="9911" style="text-align: center;"><?=$row['idx']?></td>
                                            <td class="ant-table-cell user_id ant-table-cell-ellipsis modal_member_trigger" data-mbno="<?=$mb['mb_no']?>" style="text-align: center;cursor:pointer;"><?=$mb['mb_id']?>(<?=$mb['mb_nick']?>)</td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="최상위" style="text-align: center;"><?=get_member(get_member($mb['mb_recommend'])['mb_recommend'])['mb_id']?></td>
											<td class="ant-table-cell user_level ant-table-cell-ellipsis" title="상위" style="text-align: center;"><?=$mb['mb_recommend']?></td>
                                            <td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;"><span class="color_gray"><?=($mb['mb_intercept_date'])?"대기":"승인"?></span></td>
                                            <td class="ant-table-cell user_level ant-table-cell-ellipsis" title="1" style="text-align: center;"><?=$mb['mb_level_2']?></td>
                                            
                                            
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;"><span class="color_dark_blue"><?=$total?>%</span></td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue"><?=$sport_rol?>%</div>
                                                </div>
                                            </td>
                                            
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue"><?=$mini_rol?>%</div>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue"><?=$casino_rol?>%</div>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
                                                <div class="bonus_rate_wrap">
                                                    <div class="color_dark_blue"><?=$slot_rol?>%</div>
                                                </div>
                                            </td>
                                            <td class="ant-table-cell profit_amount ant-table-cell-ellipsis" title="880,000" style="text-align: center;"><span class="color_blue"><?=number_format( $total_win)?></span></td>
                                            <td class="ant-table-cell after_amount ant-table-cell-ellipsis" title="1,019,910" style="text-align: center;"><span class="color_blue"><?=number_format($row['출금후'])?></span></td>
                                            <td class="ant-table-cell before_amount ant-table-cell-ellipsis" title="1,029,910" style="text-align: center;"><span class="color_blue"><?=number_format($row['출금전'])?></span></td>
                                            <!-- <td class="ant-table-cell current_bet_amount ant-table-cell-ellipsis" title="0" style="text-align: center;"><?=$total_run?></td> -->
                                            <td class="ant-table-cell account_bank ant-table-cell-ellipsis" style="text-align: center;">
                                                <div><?=$mb['mb_1']?></div>
                                                <div><?=$mb['mb_2']?></div>
                                            </td>
                                            <td class="ant-table-cell amount ant-table-cell-ellipsis" title="-10,000" style="text-align: center;"><span class="color_red" style="font-size: 15px;"><?=number_format($row['출금액'] * -1)?></span></td>
                                            <td class="ant-table-cell account_owner ant-table-cell-ellipsis" title="카라" style="text-align: center;"><?=$mb['mb_name']?></td>
                                            <td class="ant-table-cell ip ant-table-cell-ellipsis" title="183.109.127.35" style="text-align: center;"><span class="color_blue"><?=$mb['mb_ip']?></span></td>
                                            <td class="ant-table-cell request_date ant-table-cell-ellipsis" style="text-align: center;">
                                                <div><?=$신청일[0]?></div>
                                                <div><?=$신청일[1]?></div>
                                            </td>
                                            <td class="ant-table-cell result_date ant-table-cell-ellipsis" style="text-align: center;">
                                                <div><?=$처리일[0]?></div>
                                                <div><?=$처리일[1]?></div>
                                            </td>
                                            <td class="ant-table-cell money_status ant-table-cell-ellipsis" style="text-align: center;">
                                            <?php
                                            if($member['mb_level'] == 10){
                                                if($row['상태'] == "신청완료"){?>
                                                    <div class="btn_group">
                                                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="acceptReqFirst('<?=$row['idx']?>')" style="border-radius: 4px;"><span>대기처리</span></button>
                                                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="cancelReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>취소</span></button>
                                                    </div>
                                                    <?php
                                                } else if($row['상태'] == "대기중"){?>
                                                    <div class="btn_group">
                                                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="acceptReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>승인</span></button>
                                                        <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="cancelReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>취소</span></button>
                                                    </div>
                                                    <?php
                                                } else if($row['상태'] == "처리완료"){?>

                                                    <div class="btn_group">
                                                        처리완료<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="hideReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>숨기기</span>
                                                    </div>
                                                    <?php
                                                } else if($row['상태'] == "취소"){?>
                                                    <div class="btn_group">
                                                        취소<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="hideReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>숨기기</span></button>
                                                    </div>
                                                <?php
                                                } else {?>
                                                    <div class="btn_group">
                                                        환수<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_red" onclick="hideReq('<?=$row['idx']?>')" style="border-radius: 4px;"><span>숨기기</span></button>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <?php
                                            if($member['mb_level'] == 9){
                                                if($row['상태'] == "대기중"){?>
                                                    대기중
                                                    <?php
                                                } else if($row['상태'] == "처리완료"){?>
                                                    처리완료
                                                    <?php
                                                } else if($row['상태'] == "취소"){?>
                                                    취소
                                                <?php
                                                } else {?>
                                                    환수
                                                    <?php
                                                }
                                            }
                                            ?>
                                            </td>
                                            <td class="ant-table-cell message ant-table-cell-ellipsis" style="text-align: center;"><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_note" style="cursor: pointer;"><span>쪽지</span></button></td>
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
		
	</div>
</div>

<script>
	
    function changeLocSearch(){
        var stx = $("#stx").val();
        location.href=`withdraw.php?sfl=아이디&stx=${stx}`;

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
<script>
    function acceptReq(idx){
        if(confirm("정말 승인하시겠습니까?")){
            $.ajax({
                url:"./api/withdraw.php",
                method: "POST",
                data: {exec:"accept", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
    function acceptReqFirst(idx){
        if(confirm("정말 승인하시겠습니까?")){
            $.ajax({
                url:"./api/withdraw.php",
                method: "POST",
                data: {exec:"처리대기", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
	

    function cancelReq(idx){
        if(confirm("정말 취소하시겠습니까?")){
            $.ajax({
                url:"./api/withdraw.php",
                method: "POST",
                data: {exec:"cancel", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
    function returnReq(idx){
        if(confirm("정말 회수하시겠습니까?")){
            $.ajax({
                url:"./api/withdraw.php",
                method: "POST",
                data: {exec:"return", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
    function hideReq(idx){
        if(confirm("정말 숨기시겠습니까?")){
            $.ajax({
                url:"./api/withdraw.php",
                method: "POST",
                data: {exec:"hide", idx: idx},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
</script>
</body>
</html>
