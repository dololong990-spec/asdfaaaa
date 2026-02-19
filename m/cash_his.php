<div class="mob-sub-container">
	<div class="ts-type-select-container">
		<button class="active">입금</button><button class="" onclick="location.href='/m/excash_history.php'">출금</button>
	</div>
	<div class="ts-list-conatiner">
		
	<?php
	$sql = sql_query("SELECT * FROM 입금 WHERE 아이디 = '{$member['mb_id']}' AND display=1");
	
	while($row = sql_fetch_array($sql)){
	?>

		<div class="ts-list-box">
			
			<div class="contents-container">
				
				<div class="date-box">
					<?=date("m.d",strtotime($row['신청일']))?>
				</div>
				<div class="center-box">
					<div>
						<div class="contents">
						<?=$row['충전보너스유형']?>
						</div>
					</div>
					<div class="sub-contents">
					<?=date("H:i",strtotime($row['신청일']))?> | 입금
					</div>
				</div>
				<div class="amount-box">
					<div class="amount-text">
					<?=number_format($row['충전금액'])?> 원
					</div>
					<div class="status-text">
						<span><?=$row['상태']?></span>
					</div>
				</div>
			</div>
			<button class="delete-btn"  onclick="location.href='/api/deposit_nondis.php?idx=<?=$row['idx']?>'">
			<div>
				<img src="/m/img/mypage//m/img/mypage/del.png.png">
			</div>
			 삭제하기 </button>
		</div>
	
		<?php
                  }
                  ?>
		<!---->
	</div>
	<!---->
</div>