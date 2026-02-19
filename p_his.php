<?php

if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.");
    die();
}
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
					<div class="sub-tab-box" onclick="location.href='/bet_history.php'">
						<img src="/img/mypage/history_clock.png">
						<p>
							배팅내역
						</p>
					</div>
					<div class="sub-tab-box active" onclick="location.href='/point_history.php'">
						<img src="/img/mypage/point_his.png">
						<p>
							포인트내역
						</p>
					</div>
				</div>
				<div class="point-list-container sub-list-container">
					<div class="sub-list-box">
						<?php $sql = sql_query("SELECT * FROM g5_point WHERE mb_id = '{$member['mb_id']}' ORDER BY po_datetime DESC LIMIT 0,100");
						while($row = sql_fetch_array($sql)){ ?>
						<div class="contents-box">
							<div class="title-box">
								<div class="title">
									<?=$row['po_content']?>
								</div>
								<span class="label"><?=$row['po_datetime']?></span>
							</div>
							<div class="amount-box">
								<div class="amount">
									<?=number_format($row['po_point'])?> P
								</div>
								<span class="label">잔여포인트 <?=number_format($row['po_mb_point'])?> </span>
							</div>
						</div>
						<?php } ?>


					</div>

					<!---->
				</div>
				<!---->
			</div>
		</div>
	</div>
</div>