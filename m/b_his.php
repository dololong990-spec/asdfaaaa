<?php
$sql_common = " from betting_log ";

$sql_search = " where (1) and mb_id = '{$member['mb_id']}' ";
if ($stx) {
    $sql_search .= " and ( ";
    switch ($sfl) {
        default:
            $sql_search .= "( ({$sfl} like '%{$stx}%') OR mb_id IN (SELECT mb_id FROM g5_member WHERE mb_nick LIKE '%{$stx}%') OR mb_id IN (SELECT mb_id FROM g5_member WHERE mb_name LIKE '%{$stx}%') )";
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
            {$sql_search}
            {$sql_order} ";
$row = sql_fetch($sql);
$total_count = $row['cnt'];

$rows = 100;
$total_page  = ceil($total_count / $rows);  // 전체 페이지 계산
if ($page < 1) {
    $page = 1; // 페이지가 없으면 첫 페이지 (1 페이지)
}
$from_record = ($page - 1) * $rows; // 시작 열을 구함

$sql = " select *
            {$sql_common}
            {$sql_search}
            {$sql_order}
            limit {$from_record}, {$rows} ";
$result = sql_query($sql);
?>

<div class="mob-sub-container">
	<!--<div class="title-container">
		<img class="prev-img" src="/m/img/back.png"> 배팅내역
	</div>-->
	<div class="bet-history-wrap">
		<div class="game-type-container">
			<button class="active" onclick="">스포츠</button><button class="">미니게임</button>
		</div>
		<div class="mob-history-container">
			<div>
				<div class="mob-bet-history-wrap">
					<!---->
					<div class="mob-sports-history-list-container">
						
					<?php
							while($row = sql_fetch_array($result)){
								
								?>

						<div class="mob-sports-history-list-box"  onclick="multi_game_toggle('tr_<?=$row['unique']?>')">
							<div class="date-box">
								<div>
									<?=date("Y.m.d H:i",strtotime($row['bet_date']))?>
								</div>
								<div>
									<?php if($row['is_cancel'] == 0) { ?>
									<button onclick="location.href='/api/cancel_bet.php?unique=<?=$row['unique']?>'">취소</button>
									<?php } ?>
									<!-- <button class="delete">삭제</button> -->
								</div>
							</div>
							<div class="win-amount-box">
								<div>
								<?php 
                                                    $cntrow = sql_fetch("SELECT count(*) as cnt FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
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
                                                    echo $wait.number_format(round($total_odds,2) * $row['betting_amt']).$waitend;
                                                } else {
                                                    echo 0;
                                                }
                                            ?>원
									<div class="label">
										당첨금액
									</div>
								</div>
								<div class="status-box">
									<!---->
									<!---->
									<span class="status-text">
												
									<?php
												if($row['is_cancel'] == 1){

													echo "<span style='color:red !important'>취소</span>";
												} else if($row['bet_status'] == '낙첨'){
													echo "<span style='color:red !important'>낙첨</span>";
												} else {
													echo $row['bet_status'];
												}
												?></span>
									<!---->
								</div>
							</div>
							<div class="bet-info-line-box">
								<div class="bet-info-box">
									<div class="folder-box">
										
									<?=$cntrow['cnt']?>폴
										<div class="label">
											폴더수
										</div>
									</div>
									<div class="bet-amount-box">
													<?=number_format($row['betting_amt'])?>원
										<div class="label">
											배팅금액
										</div>
									</div>
									<div class="odds-box">
													<?=round($total_odds,2)?>
										<div class="label">
											총 배당
										</div>
									</div>
								</div>								
							</div>
						</div>
						<div class="mob-sports-history-inner-container tr_<?=$row['unique']?>" style="display:none">
							<?php
									$subsql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
                                    while($odds = sql_fetch_array($subsql)){
                                        if($row['sport_type'] == "minigame"){
                                            $data = sql_fetch("SELECT * FROM minigame_odds WHERE idx = '{$odds['odds_id']}'");
									?>
							<div class="mob-sports-history-inner-box">
								<div class="match-top-box">
									<div>
										<div class="date-text">
											<?=date("Y.m.d H:i",strtotime($data['latest']))?>
										</div>
												<?=$data['league_name']?>
									</div>
									<div class="score-box">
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
									</div>
								</div>
								<div class="team-name-box">
									<div class="home-name">
													 <?=$data['home_name']?>
									</div>
									<div class="vs-name">
									<?=($data['draw_name'])?$data['draw_name']:"VS"?>
									</div>
									<div class="away-name">
												<?=$data['away_name']?>
									</div>
								</div>
								<div class="odds-line-box">
									<div class="odds-box <?=($odds['bet_where'] == "w")?"active":""?>">
										<?=$data['home']?>
									</div>
									<div class="odds-box <?=($odds['bet_where'] == "t")?"active":""?>">
										<span><?=($data['draw'])?$data['draw']:"VS"?></span>
									</div>
									<div class="odds-box <?=($odds['bet_where'] == "l")?"active":""?>">
									<?=$data['away']?>
									</div>
									<div class="odds-box">
										<span class="fail"><?=$odds['status']?></span>
									</div>
								</div>
							</div>
							<?php } else {
								
								$data = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$odds['odds_id']}'");
								$market = sql_fetch("SELECT * FROM sports_data WHERE match_id = '{$data['match_id']}'");
								if($odds['marketname']){
									
									?>
									
							<div class="mob-sports-history-inner-box">
								<div class="match-top-box">
									<div>
										<div class="date-text">
											<?=date("Y.m.d H:i",strtotime($market['time']))?>
										</div>
										<?=$market['home_name']?> VS <?=$market['away_name']?> - <?=$data['market_name']?>
									</div>
									<div class="score-box">
									
									<?php
									switch($odds['bet_where']){
										case "w":
											echo getBetName($odds['home_name']);
											break;
										case "t":
											echo getBetName($odds['draw_name']);
											break;
										case "l":
											echo getBetName($odds['away_name']);
											break;
									}
									?>
									</div>
								</div>
								<div class="team-name-box">
									<div class="home-name">
													 <?=getBetName($odds['home_name'])?>
									</div>
									<div class="vs-name">
									VS
									</div>
									<div class="away-name">
												
									<?=getBetName($odds['away_name'])?>
									</div>
								</div>
								<div class="odds-line-box">
									<div class="odds-box <?=($odds['bet_where'] == "w")?"active":""?>">
										<?=$odds['home_odds']?>
									</div>
									<div class="odds-box <?=($odds['bet_where'] == "t")?"active":""?>">
									<span><?php 
												if($data['draw_name']) {
													echo getBetName($odds['draw_name'])."-".$odds['draw_odds'];
												} else if($data['point']){
													echo $data['point'];
												} else {
													echo "VS";
												}?></span>
									</div>
									<div class="odds-box <?=($odds['bet_where'] == "l")?"active":""?>">
									<?=$odds['away_odds']?>
									</div>
									<div class="odds-box">
										<span class="fail"><?php 
												if($row['is_cancel'] == 1){
													echo "취소";
												} else {

													echo $odds['status'];
												}
												
												?></span>
									</div>
								</div>
							</div>
									<?php } else { ?>
										
							<div class="mob-sports-history-inner-box">
								<div class="match-top-box">
									<div>
										<div class="date-text">
											<?=date("Y.m.d H:i",strtotime($market['time']))?>
										</div>
										<?=$market['home_name']?> VS <?=$market['away_name']?> - <?=$data['market_name']?>
									</div>
									<div class="score-box">
									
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
									</div>
								</div>
								<div class="team-name-box">
									<div class="home-name">
													 <?=getBetName($data['home_name'])?>
									</div>
									<div class="vs-name">
									VS
									</div>
									<div class="away-name">
												
									<?=getBetName($data['away_name'])?>
									</div>
								</div>
								<div class="odds-line-box">
									<div class="odds-box <?=($odds['bet_where'] == "w")?"active":""?>">
										<?=$data['home']?>
									</div>
									<div class="odds-box <?=($odds['bet_where'] == "t")?"active":""?>">
									<span><?php 
												if($data['draw_name']) {
													echo getBetName($data['draw_name'])."-".$data['draw'];
												} else if($data['point']){
													echo $data['point'];
												} else {
													echo "VS";
												}?></span>
									</div>
									<div class="odds-box <?=($odds['bet_where'] == "l")?"active":""?>">
									<?=$data['away']?>
									</div>
									<div class="odds-box">
										<span class="fail"><?php 
												if($row['is_cancel'] == 1){
													echo "취소";
												} else {

													echo $odds['status'];
												}
												
												?></span>
									</div>
								</div>
							</div>
										<?php } ?>
								
								<?php
							}?>
							
						
							<?php
									}?>
									
							</div>
							<?php	}?>
						</div>
					</div>
				</div>
			</div>
			<!---->
		</div>
		<!---->
	</div>
</div>
<script>
	
function multi_game_toggle(fi){
	
		if($('.'+fi).css('display')== "block"){
			$('.'+fi).css('display', 'none');

			$('.'+fi).delClass("open");
		} else {
			$('.'+fi).css('display', 'block');
			$('.'+fi).addClass("open");

		}
}
</script>