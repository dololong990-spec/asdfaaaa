<div class="mob-sub-container">
	<div class="point-history-container">
		<div class="point-container">
			<div class="label">
				<?=$member['mb_nick']?>님의 적립 포인트
			</div>
			<div class="point-text">
                <?=$member['mb_point']?>P
			</div>
			<button class="point-swap-btn">보유머니로 전환하기</button>
		</div>
		<div class="point-list-container">
	<?php
	$sql = sql_query("SELECT * FROM g5_point WHERE mb_id = '{$member['mb_id']}' LIMIT 0, 100");
	
	while($row = sql_fetch_array($sql)){
	?>
			<div class="point-list-box">
				<div class="contents-container">
					<div class="date-box">
						<?=$row['po_datetime']?>
					</div>
					<div class="center-box">
						<div class="contents">
						<?=$row['po_content']?>
						</div>
					</div>
					<div class="amount-box">
						<div class="amount-text">
							<?=number_format($row['po_point'])?>원
						</div>
						<div class="status-text">
							잔액 <?=number_format($row['po_mb_point'])?>원
						</div>
					</div>
				</div>
			</div>
			<?php } ?>
			<!---->
		</div>
	</div>
	<!---->
</div>