<?php
$sql_common = " from betting_log ";

$sql_search = " where (1) and mb_id = '{$member['mb_id']}' ";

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
<div class="main-container-wrap">
	<div class="main-container">
		<div class="main-content">
			<div class="sub-container">
				<div class="sub-tab-container">
					<div class="sub-tab-box" onclick="location.href='/mypage.php'">
						<img src="/img/mypage/user.png">
						<p>
							마이페이지
						</p>
					</div>
					<div class="sub-tab-box" onclick="location.href='/memo_list.php'">
						<img src="/img/mypage/bell2.png">
						<p>
							쪽지함
						</p>
					</div>
					<div class="sub-tab-box" onclick="location.href='/_/bbs/qalist.php'">
						<img src="/img/mypage/hed.png">
						<p>
							고객센터
						</p>
					</div>
					<div class="sub-tab-box active">
						<img src="/img/mypage/history_clock.png">
						<p>
							배팅내역
						</p>
					</div>
					<div class="sub-tab-box" onclick="location.href='/point_history.php'">
						<img src="/img/mypage/point_his.png">
						<p>
							포인트내역
						</p>
					</div>
				</div>
				<div class="bet-history-container">
					<div class="game-type-box">
						<div class="game-btn-box <?=($_GET['type'] == "sports")?"active":""?>">
							스포츠
						</div>
						<div class="game-btn-box <?=($_GET['type'] == "casino")?"active":""?>">
							카지노
						</div>
						<div class="game-btn-box <?=($_GET['type'] == "minigame")?"active":""?>">
							미니게임
						</div>
					</div>
					<div>
						<div class="history-list-box">
							<!---->
							<div class="sports-history-box">

							<?php
							while($row = sql_fetch_array($result)){
								
								?>
								<div class="sports-history-header-container" style="border-bottom:1px solid #000" onclick="multi_game_toggle('tr_<?=$row['unique']?>')">
									<div class="date-box">
										<?=date("Y.m.d H:i",strtotime($row['bet_date']))?>
									</div>
									<div class="betting-info-container">
										<div class="left-box">
											<div>
												<p class="contents win-amount">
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
												</p>
												<p class="label">
													당첨금액
												</p>
											</div>
											<div class="amount-box">
												<p class="contents">
													<?=number_format($row['betting_amt'])?>원
												</p>
												<p class="label">
													배팅금액
												</p>
											</div>
											<div>
												<p class="contents">
													<?=round($total_odds,2)?>
												</p>
												<p class="label">
													총배당
												</p>
											</div>
											<div>
												<div class="contents">
													<?=$cntrow['cnt']?>폴
												</div>
												<p class="label">
													폴더수
												</p>
											</div>
											<div>
												<div class="contents">
												<?php
												
												if($row['is_cancel'] == 1){

													echo "<span style='color:red !important'>취소</span>";
												} else if($row['bet_status'] == '낙첨'){
													echo "<span style='color:red !important'>낙첨</span>";
												} else {
													echo $row['bet_status'];
												}
												?>
												</div>
												<p class="label">
													상태
												</p>
											</div>
										</div>
										<div class="right-box">
											<?php if($row['is_cancel'] == 0) { ?>
											<div class="btn-box" onclick="location.href='/api/cancel_bet.php?unique=<?=$row['unique']?>'">
												취소
											</div>
											<?php } ?>
										</div>
									</div>
								</div>
								<div class="match-box tr_<?=$row['unique']?>" style="display:none" >
									<?php
									$subsql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
                                    while($odds = sql_fetch_array($subsql)){
                                        if($row['sport_type'] == "minigame"){
                                            $data = sql_fetch("SELECT * FROM minigame_odds WHERE idx = '{$odds['odds_id']}'");
									?>
									<div class="match-list-box">
										<div class="start-time-box">
											<?=date("Y.m.d H:i",strtotime($data['latest']))?>
										</div>
										<div class="league-box">
											<div>
												<?=$data['league_name']?>
											</div>
											<div>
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
										<div class="match-list">
											<div class="team-box <?=($odds['bet_where'] == "w")?"active":""?>">
												<div class="team-name home">
													<!---->
													 <?=$data['home_name']?>
												</div>
												<div class="odds-box">
													<!---->
													<span><?=$data['home']?></span>
												</div>
											</div>
											<div class="team-box vs-box <?=($odds['bet_where'] == "t")?"active":""?>">
												<span><?=($data['draw_name'])?$data['draw_name']:"VS"?></span>
											</div>
											<div class="team-box <?=($odds['bet_where'] == "l")?"active":""?>">
												<div class="odds-box">
													<span><?=$data['away']?></span>
													<!---->
												</div>
												<div class="team-name away">
												<?=$data['away_name']?>
													<!---->
												</div>
											</div>
											<div class="status-box">
												<span class="fail"><?=$odds['status']?></span>
											</div>
										</div>
									</div>
									<?php } else if($row['sport_type'] == 'sports'){ 
										
										$data = sql_fetch("SELECT * FROM sport_odds WHERE idx = '{$odds['odds_id']}'");
										$market = sql_fetch("SELECT * FROM sports_data WHERE match_id = '{$data['match_id']}'");
										if($odds['marketname']) { ?>

<div class="match-list-box">
										<div class="start-time-box">
											<?=date("Y.m.d H:i",strtotime($market['time']))?>
										</div>
										<div class="league-box">
											<div>
												<?=$market['league_name']?> - <?=$market['home_name']?> VS <?=$market['away_name']?> - <?=$data['market_name']?>
											</div>
											<div>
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
										<div class="match-list">
											<div class="team-box <?=($odds['bet_where'] == "w")?"active":""?>">
												<div class="team-name ">
													<!---->
													 <?=getBetName($odds['home_name'])?>
												</div>
												<div class="odds-box">
													<!---->
													<span><?=$odds['home_odds']?></span>
												</div>
											</div>
											<div class="team-box vs-box <?=($odds['bet_where'] == "t")?"active":""?>">
												<span><?php 
												if($data['draw_name']) {
													echo getBetName($odds['draw_name'])."-".$odds['draw_odds'];
												} else if($data['point']){
													echo $data['point'];
												} else {
													echo "VS";
												}?></span>
											</div>
											<div class="team-box <?=($odds['bet_where'] == "l")?"active":""?>">
												<div class="odds-box">
													<span><?=$odds['away_odds']?></span>
													<!---->
												</div>
												<div class="team-name away">
												<?=getBetName($odds['away_name'])?>
													<!---->
												</div>
											</div>
											<div class="status-box">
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
										
									<div class="match-list-box">
										<div class="start-time-box">
											<?=date("Y.m.d H:i",strtotime($market['time']))?>
										</div>
										<div class="league-box">
											<div>
												<?=$market['league_name']?> - <?=$market['home_name']?> VS <?=$market['away_name']?> - <?=$data['market_name']?>
											</div>
											<div>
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
										<div class="match-list">
											<div class="team-box <?=($odds['bet_where'] == "w")?"active":""?>">
												<div class="team-name ">
													<!---->
													 <?=getBetName($data['home_name'])?>
												</div>
												<div class="odds-box">
													<!---->
													<span><?=$data['home']?></span>
												</div>
											</div>
											<div class="team-box vs-box <?=($odds['bet_where'] == "t")?"active":""?>">
												<span><?php 
												if($data['draw_name']) {
													echo getBetName($data['draw_name'])."-".$data['draw'];
												} else if($data['point']){
													echo $data['point'];
												} else {
													echo "VS";
												}?></span>
											</div>
											<div class="team-box <?=($odds['bet_where'] == "l")?"active":""?>">
												<div class="odds-box">
													<span><?=$data['away']?></span>
													<!---->
												</div>
												<div class="team-name away">
												<?=getBetName($data['away_name'])?>
													<!---->
												</div>
											</div>
											<div class="status-box">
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
										
									
								<?php }
									}
								?>
								
								</div>
								<?php			}?>
								
							</div>
						</div>
					</div>
					<!---->
					<!---->
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	
function multi_game_toggle(fi){
	
		if($('.'+fi).css('display')== "block"){
			$('.'+fi).css('display', 'none');
		} else {
			$('.'+fi).css('display', 'block');

		}
}
</script>