<style>
	.title-text {
    color: #000;
}
</style>
<div class="mob-sub-container">
	<div class="message-cotainer">
		<div class="message-list-top-container">
			읽지 않은 쪽지를<br>
			확인해보세요!
		</div>
		<div class="all-delete-btn-box">
			<button class="all-read-btn"><img src="/img/memo/check_blue.png" onclick="location.href='/api/read_all_memo.php'">전체읽기</button><button><img src="/img/memo/del.png" onclick="location.href='/api/delete_all_memo.php'">전체삭제</button>
		</div>
		<div>
			<div class="mob-message-list-container">
				<?php 
					$sql = sql_query("SELECT * FROM g5_memo WHERE me_recv_mb_id = '{$member['mb_id']}' AND (me_nondisp = 0 OR me_nondisp = '') ORDER BY me_send_datetime DESC LIMIT 0,50");
					while($row = sql_fetch_array($sql)){
					?>
				<div class="message-list-box">
					<span class="contents-container">
					<div class="title-box" onclick="location.href='/m/memo_view.php?me_id=<?=$row['me_id']?>'">
						<div class="title-text">
						<?=$row['me_subject']?>
						</div>
						<div class="date-text">
						<?=$row['me_send_datetime']?>
						</div>
					</div>
					<div class="status-box">
						<div class="read-status-box">
						<?php if($row['me_read_datetime'] != '0000-00-00 00:00:00'){ ?><img src="/img/memo/check_blue.png" ><?php } ?>
						</div>
					</div>
					</span><button class="delete-btn" onclick="location.href='/memo_del.php?me_id=<?=$row['me_id']?>'">
					 삭제하기 </button>
				</div>		
						<?php } ?>		
			</div>
		</div>
		<div class="more-btn-box">
			<button>목록 더보기</button>
		</div>
	</div>
</div>