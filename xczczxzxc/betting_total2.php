<?php
include_once('./admin_head.php');
include_once('./datepicker.php');

$sql_common = " from betting_log ";

$sql_search = " where (1) ";
if($type == 'minigame'){
	$sql_search .= " and match_id LIKE '%$code%'";
} else if($type == 'sports'){
	$sql_search .= " and sport_type = 'sports'";
}

if($fr_date){
	$sql_search .= " AND bet_date > '{$fr_date}'";
}
if($to_date){
	$sql_search .= " AND bet_date <= '{$to_date}'";
}
if($reseller){
	$sql_search .= " AND  mb_id IN (SELECT mb_id FROM g5_member WHERE mb_recommend = '$reseller')";
}
if($reseller2){
	$sql_search .= " AND  mb_id IN (SELECT mb_id FROM g5_member WHERE mb_recommend = '$reseller2')";
}
if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        default:
            $sql_search .= "( ({$sfl} like '%{$stx}%') )";
            break;
    }
    $sql_search .= " ) ";
}

if (!$sst) {
    $sst = "idx";
    $sod = "desc";
}
$sql_order = " order by {$sst} {$sod} ";

$sql = " select count(*) as cnt
            {$sql_common}
            {$sql_search} {$reseller_2} 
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
            {$sql_search} {$reseller_2} 
            {$sql_order}
            limit {$from_record}, {$rows} ";
$result = sql_query($sql);
$win = sql_fetch("SELECT sum(betting_amt) as sum, count(*) as cnt 
{$sql_common}
{$sql_search} AND bet_status = '낙첨' {$reseller_2} 
{$sql_order}");

$lose = sql_fetch("SELECT sum(betting_amt) as sum, count(*) as cnt 
{$sql_common}
{$sql_search} AND bet_status = '당첨' {$reseller_2} 
{$sql_order}");
$total = sql_fetch("SELECT sum(betting_amt) as sum, count(*) as cnt 
{$sql_common}
{$sql_search} {$reseller_2} 
{$sql_order}");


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
	<div class="content__wrapper content_batting_total">
		<div class="title-area">
			<div class="title">
				전체 베팅내역
			</div>
		</div>
		<div class="content-area">
		<div class="filter_area">
					<form method="get" action="./betting_total2.php">
						<input type="hidden" name="type" value="<?=$type?>">
						<input type="hidden" name="code" value="<?=$code?>">
						<input type="hidden" name="sfl" value="mb_id">
				<div class="row">
					<div class="ant-picker ant-picker-range ant-picker-small css-1x5bhkn filter_area_range_picker">
						<div class="ant-picker-input ant-picker-input-active">
							<input readonly="" id="fr_date" name="fr_date" placeholder="시작일" size="21" autocomplete="off" value="<?=$fr_date?>">
						</div>
						<div class="ant-picker-range-separator">
							~
						</div>
						<div class="ant-picker-input">
							<input readonly="" id="to_date" name="to_date" placeholder="종료일" size="21" autocomplete="off" value="<?=$to_date?>">
						</div>
						<div class="ant-picker-active-bar" style="left: 0px; width: 184px; position: absolute;">
						</div>
						<span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span><span class="ant-picker-clear" role="button"><span role="img" aria-label="close-circle" class="anticon anticon-close-circle"><svg fill-rule="evenodd" viewBox="64 64 896 896" focusable="false" data-icon="close-circle" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M512 64c247.4 0 448 200.6 448 448S759.4 960 512 960 64 759.4 64 512 264.6 64 512 64zm127.98 274.82h-.04l-.08.06L512 466.75 384.14 338.88c-.04-.05-.06-.06-.08-.06a.12.12 0 00-.07 0c-.03 0-.05.01-.09.05l-45.02 45.02a.2.2 0 00-.05.09.12.12 0 000 .07v.02a.27.27 0 00.06.06L466.75 512 338.88 639.86c-.05.04-.06.06-.06.08a.12.12 0 000 .07c0 .03.01.05.05.09l45.02 45.02a.2.2 0 00.09.05.12.12 0 00.07 0c.02 0 .04-.01.08-.05L512 557.25l127.86 127.87c.04.04.06.05.08.05a.12.12 0 00.07 0c.03 0 .05-.01.09-.05l45.02-45.02a.2.2 0 00.05-.09.12.12 0 000-.07v-.02a.27.27 0 00-.05-.06L557.25 512l127.87-127.86c.04-.04.05-.06.05-.08a.12.12 0 000-.07c0-.03-.01-.05-.05-.09l-45.02-45.02a.2.2 0 00-.09-.05.12.12 0 00-.07 0z"></path></svg></span></span>
					</div>
					
					<!-- <div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow">
						레벨					
					</div> -->
					
					<div class="ant-select ant-select-sm filter_area_select css-1x5bhkn ant-select-single ant-select-allow-clear ant-select-show-arrow ant-select-show-search" style="width: 180px;">
						<select style="width:100%;height: 25px;" name="reseller">
							<option value="">총판검색</option>
							<?php
							$tmpsql = sql_query("SELECT * FROM g5_member WHERE mb_recommendable = 1");
							while($tmprow = sql_fetch_array($tmpsql)){
								echo "<option value='{$tmprow['mb_id']}'>{$tmprow['mb_id']}</option>";
							}
							?>
						</select>
					</div>
					<input placeholder="총판/가맹점 아이디 완전일치 검색" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" name="reseller2" type="text" value="" style="width: 200px;"><input placeholder="검색어를 입력해주세요.(아이디,닉네임,예금주,회원번호)" class="ant-input ant-input-sm css-1x5bhkn filter_area_search_input" type="text" name="stx" value="" style="width: 300px;"><button type="submit" class="ant-btn css-1x5bhkn ant-btn-default filter_area_btn_default" style="width: 100px; background: linear-gradient(rgb(0, 134, 204), rgb(0, 69, 204));"><span>검색</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh"><span>새로고침</span></button>
					
				</div>
				</form>
				
				<div class="row part">
					<div class="top_label">
						게임구분
					</div>
					<div class="tab_tag_group">
						<span class="ant-tag css-1x5bhkn" style="background: rgb(0, 0, 0); cursor: pointer;"><a href="./betting_total2.php?type=sports" style="color:#fff">전체</a></span>
						<span class="ant-tag css-1x5bhkn" style="background: rgb(81, 114, 233); cursor: pointer;"><a href="./betting_total2.php?type=sports" style="color:#fff">프리매치</a></span>
						<span class="ant-tag css-1x5bhkn" style="background: rgb(81, 163, 233); cursor: pointer;"><a href="./betting_total2.php?type=minigame&code=001">EOS 1분</a></span>
						<span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;"><a href="./betting_total2.php?type=minigame&code=003">EOS 3분</a></span>
						<span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;"><a href="./betting_total2.php?type=minigame&code=005">EOS 5분</a></span>
						<span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;"><a href="./betting_total2.php?type=minigame&code=021">별다리 1분</a></span>
						<span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;"><a href="./betting_total2.php?type=minigame&code=022">별다리 2분</a></span>
						<span class="ant-tag css-1x5bhkn" style="background: rgb(90, 201, 236); cursor: pointer;"><a href="./betting_total2.php?type=minigame&code=023">별다리 3분</a></span>
					</div>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn" style="margin-bottom: 20px;">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="총베팅" scope="col" style="text-align: center;">
											총베팅
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="총베팅수익" scope="col" style="text-align: center;">
											총베팅수익
										</th>
										<th class="ant-table-cell bet_count ant-table-cell-ellipsis" title="베팅건" scope="col" style="text-align: center;">
											총 베팅건
										</th>
										<th class="ant-table-cell win_count ant-table-cell-ellipsis" title="적중건" scope="col" style="text-align: center;">
											적중건
										</th>
										<th class="ant-table-cell lose_count ant-table-cell-ellipsis" title="낙첨건" scope="col" style="text-align: center;">
											낙첨건
										</th>
									</tr>
									</thead>
									<tbody class="ant-table-tbody">
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="7">
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="35,000" style="text-align: center;">
											<span class="color_blue"><?=number_format($total['sum'])?></span>
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="35,000" style="text-align: center;">
											<span class="color_blue"><?=number_format($win['sum'] - $lose['sum']);?></span>
										</td>
										<td class="ant-table-cell bet_count ant-table-cell-ellipsis" title="7" style="text-align: center;">
											<span class="color_blue"><?=number_format($total['cnt'])?></span>
										</td>
										<td class="ant-table-cell win_count ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_blue"><?=number_format($lose['cnt'])?></span>
										</td>
										<td class="ant-table-cell lose_count ant-table-cell-ellipsis" title="0" style="text-align: center;">
											<span class="color_red"><?=number_format($win['cnt'])?></span>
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
			
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: 100%; min-width: 100%; table-layout: fixed;">
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="상위" scope="col" style="text-align: center;">
											상위
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디(닉네임)" scope="col" style="text-align: center;">
											아이디(닉네임)
										</th>
										<th class="ant-table-cell user_category ant-table-cell-ellipsis" title="회원구분" scope="col" style="text-align: center;">
											회원구분
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="베팅일시" scope="col" style="text-align: center;">
											베팅일시
										</th>
										<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="게임구분" scope="col" style="text-align: center;">
											게임구분
										</th>
										<th class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="베팅액" scope="col" style="text-align: center;">
											베팅액
										</th>
										<th class="ant-table-cell win_amount ant-table-cell-ellipsis" title="당첨금" scope="col" style="text-align: center;">
											당첨금
										</th>
										<th class="ant-table-cell bet_result ant-table-cell-ellipsis" title="베팅상태" scope="col" style="text-align: center;">
											베팅상태
										</th>
									</tr>
									</thead>
									<tbody class="ant-table-tbody">
                                        <?php
                                        while($row = sql_fetch_array($result)){
                                            ?>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2275">
										<td class="ant-table-cell bet_history_no ant-table-cell-ellipsis" title="2275" style="text-align: center;">
											<?=$row['idx']?>
										</td>
										<td class="ant-table-cell user_id_array ant-table-cell-ellipsis" title="pptest1" style="text-align: center;">
                                            <?=get_member($row['mb_id'])['mb_recommend']?>
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis modal_member_trigger" data-mbno='<?=get_member($row['mb_id'])['mb_no']?>' style="text-align: center; cursor:pointer">
											<?=$row['mb_id']?>
										</td>
										<td class="ant-table-cell user_category ant-table-cell-ellipsis" title="대기" style="text-align: center;">
                                            <?=$row['bet_status']?>
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="<?=$row['bet_date']?>" style="text-align: center;">
                                        <?=$row['bet_date']?>
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis open_bet_panel" style="text-align: center;cursor:pointer;" data-idx="<?=$row['idx']?>">
											<div class="game_name_flex">
												<div class="name">
													<?php
                                                    switch($row['sport_type']){
                                                        case "sports":
                                                            echo "스포츠 프리매치";
                                                            break;
                                                        case "minigame":
                                                            echo "미니게임";
                                                            break;
                                                    }
                                                    ?>
												</div>
											</div>
										</td>
										<td class="ant-table-cell bet_amount ant-table-cell-ellipsis" title="<?=number_format($row['betting_amt'])?>" style="text-align: center;">
											<?=number_format($row['betting_amt'])?>
										</td>
										<td class="ant-table-cell win_amount ant-table-cell-ellipsis" title="0" style="text-align: center;">
											
                                                <?php 
                                                if($row['bet_status'] == '대기' || $row['bet_status'] == '당첨'){

                                                    $tmprow = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
                                                    $total_odds = 1;
                                                    while($tmparr = sql_fetch_array($tmprow)){
                                                        $total_odds = $total_odds * $tmparr['odds']; 
                                                    }
                                                    if($row['bet_status'] == '대기') {
                                                        $wait = '<span class="color_blue">(';
                                                        $waitend = ')</span>';
                                                    } else {
                                                        $wait = "";
                                                        $waitend = "";
                                                    }
                                                    echo $wait.round($total_odds,2)." // ".round($total_odds,2) * $row['betting_amt'].$waitend;
                                                } else {
                                                    echo 0;
                                                }
                                            ?>
										</td>
										<td class="ant-table-cell bet_result ant-table-cell-ellipsis" title="대기" style="text-align: center;">
											<span class="color_dark_gray"><?=$row['bet_status']?></span>
										</td>
									</tr>
                                    <tr class="ant-table-expanded-row ant-table-expanded-row-level-1 expand_cell tr_<?=$row['idx']?>" style="display:none">
										<td class="ant-table-cell" colspan="9">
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
                                    <?php 
                                    $subsql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
                                    while($odds = sql_fetch_array($subsql)){
                                        if($row['sport_type'] == "minigame"){
                                            $data = sql_fetch("SELECT * FROM minigame_odds WHERE idx = '{$odds['odds_id']}'");
                                        ?>
                                        
									
																		<tr class="ant-table-row ant-table-row-level-0 tr2_<?=$row['idx']?>" style="display:none">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				<?=$data['idx']?>
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				미니게임
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="<?=$data['latest']?>" style="text-align: center;">
                                                                            <?=$data['latest']?>
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="<?=$data['league_name']?>" style="text-align: center;">
                                                                            <?=$data['league_name']?>
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
                                                                            <?=$data['market_name']?>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span><?=$data['home_name']?></span>VS<span><?=$data['away_name']?></span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="무승부" style="text-align: center;">
																				<?php
                                                                                switch($odds['bet_where']){
                                                                                    case "w":
                                                                                        echo $data['home_name'];
                                                                                        break;
                                                                                    case "t":
                                                                                        echo $data['draw_name'];
                                                                                        break;
                                                                                    case "l":
                                                                                        echo $data['away_name'];
                                                                                        break;
                                                                                }
                                                                                ?>
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				-
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="13" style="text-align: center;">
																				<?php
                                                                                
                                                                                switch($row['bet_where']){
                                                                                    case "w":
                                                                                        echo $data['home'];
                                                                                        break;
                                                                                    case "t":
                                                                                        echo $data['draw'];
                                                                                        break;
                                                                                    case "l":
                                                                                        echo $data['away'];
                                                                                        break;
                                                                                }
                                                                                ?>
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="<?=$odds['status']?>" style="text-align: center;">
																				<span class="color_dark_gray"><?php
                                                                                if($odds['status'] == '패배'){
                                                                                    echo "<span style='color:red'>{$odds['status']}</span>";
                                                                                } else {
                                                                                    echo $odds['status'];
                                                                                }
                                                                                ?></span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;" colspan="2">
                                                                            <?=$odds['latest']?>
																			</td>
																			<!-- <td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td> -->
																		</tr>
																		
                                        <?php
                                        } else {
                                            $data = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$odds['odds_id']}'");
                                            $market = sql_fetch("SELECT * FROM sports_data WHERE match_id = '{$data['match_id']}'");
                                            ?>
                                            
									
																		<tr class="ant-table-row ant-table-row-level-0 tr3_<?=$row['idx']?>" style="display:none">
																			<td class="ant-table-cell game_history_no ant-table-cell-ellipsis" title="9411662" style="text-align: center;">
																				<?=$data['idx']?>
																			</td>
																			<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="스포츠" style="text-align: center;">
																				스포츠
																			</td>
																			<td class="ant-table-cell play_date ant-table-cell-ellipsis" title="<?=$market['time']?>" style="text-align: center;">
                                                                            <?=$market['time']?>
																			</td>
																			<td class="ant-table-cell category ant-table-cell-ellipsis" title="<?=$data['league_name']?>" style="text-align: center;">
                                                                            <?=$market['league_name']?>
																			</td>
																			<td class="ant-table-cell league ant-table-cell-ellipsis" style="text-align: center;">
                                                                            <?=$data['market_name']?>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
																				<div class="minigame_wrap">
																					<span><?=$market['home_name']?></span>VS<span><?=$market['away_name']?></span>
																				</div>
																			</td>
																			<td class="ant-table-cell name ant-table-cell-ellipsis" title="무승부" style="text-align: center;">
																				<?php
                                                                                switch($odds['bet_where']){
                                                                                    case "w":
                                                                                        echo getBetName($data['home_name']);
                                                                                        break;
                                                                                    case "t":
                                                                                        echo getBetName($data['draw_name']);
                                                                                        break;
                                                                                    case "l":
                                                                                        echo getBetName($data['away_name']);
                                                                                        break;
                                                                                }
                                                                                ?>
																			</td>
																			<td class="ant-table-cell base ant-table-cell-ellipsis" title="-" style="text-align: center;">
																				<?=$data['point']?>
																			</td>
																			<td class="ant-table-cell odds ant-table-cell-ellipsis" title="13" style="text-align: center;">
																				<?php
                                                                                
                                                                                switch($odds['bet_where']){
                                                                                    case "w":
                                                                                        echo $odds['home_odds'];
                                                                                        break;
                                                                                    case "t":
                                                                                        echo $odds['draw_odds'];
                                                                                        break;
                                                                                    case "l":
                                                                                        echo $odds['away_odds'];
                                                                                        break;
                                                                                    case "return":
                                                                                        echo "적특";
                                                                                        break;
                                                                                }
                                                                                ?>
																			</td>
																			<td class="ant-table-cell score ant-table-cell-ellipsis" title="" style="text-align: center;">
                                                                            <?=$data['home_score']?>-<?=$data['away_score']?> : <?=$data['win']?>
																			</td>
																			<td class="ant-table-cell folder_result ant-table-cell-ellipsis" title="<?=$odds['status']?>" style="text-align: center;">
																				<span class="color_dark_gray"><?php
                                                                                if($odds['status'] == '패배'){
                                                                                    echo "<span style='color:red'>{$odds['status']}</span>";
                                                                                } else {
                                                                                    echo $odds['status'];
                                                                                }
                                                                                ?></span>
																			</td>
																			<td class="ant-table-cell settlement_date ant-table-cell-ellipsis" title="-" style="text-align: center;" colspan="1">
                                                                            <?=$odds['latest']?>
																			</td>
																			<td class="ant-table-cell ant-table-cell-ellipsis" title="적특처리" style="text-align: center;">
																				<button type="button" onclick="location.href='/xczczxzxc/makeReturn.php?bet_log_odds_idx=<?=$odds['idx']?>'" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>적특처리</span></button>
																			</td> 
																		</tr>
                                            <?php
                                        }
                                    }
                                            ?>
                                            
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
                                            <?php
                                } ?>
									</tbody>
									</table>
								</div>
							</div>
						</div>
						
<?php echo get_paging2(G5_IS_MOBILE ? $config['cf_mobile_pages'] : $config['cf_write_pages'], $page, $total_page, "betting_total2.php?$qstr&amp;page="); ?>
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
	$(function () {
		$(".open_bet_panel").on("click", function () {
			var idx = $(this).data("idx");
			$(`.tr_${idx}`).toggle();
			$(`.tr2_${idx}`).toggle();
			$(`.tr3_${idx}`).toggle();
		});
	});
</script>
<script>
    function reqpoint(idx,percent){
        
        if(confirm("정말 지급하시겠습니까?")){
            $.ajax({
                url:"./api/addpoint.php",
                method: "POST",
                data: {idx: idx,per: percent},
                success: function (res) {
                    alert(res);
                    location.reload();
                }
            });
        }
    }
    function acceptReq(idx){
        if(confirm("정말 승인하시겠습니까?")){
            $.ajax({
                url:"./api/deposit.php",
                method: "POST",
                data: {exec:"accept", idx: idx},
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
                url:"./api/deposit.php",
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
                url:"./api/deposit.php",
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
                url:"./api/deposit.php",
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
</body>
</html>