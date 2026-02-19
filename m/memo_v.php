<?php
$row = sql_fetch("SELECT * FROM g5_memo WHERE me_id = '{$me_id}'");
$now = date("Y-m-d H:i:s");
sql_query("UPDATE g5_memo SET me_read_datetime = '$now' WHERE me_id = '{$me_id}' AND me_recv_mb_id = '{$member['mb_id']}'");
?>
<div class="mob-sub-container">
	<div class="cs-view-container">
		<div class="cs-view-box">
			<div class="date-box">
			<?=$row['me_send_datetime']?>
			</div>
			<div class="title-box">
				<div class="label">
					쪽지 제목
				</div>
				<div class="contents">
				<?=$row['me_subject']?>
				</div>
			</div>
			<div class="contents-box">
				<div class="label">
					쪽지 내용
				</div>
				<div class="contents">
				<?=$row['me_memo']?>
				</div>
			</div>
		</div>
		<div class="bottom-btn-box">
			<button class="back">돌아가기</button><button class="delete" onclick="location.href='/memo_del_m.php?me_id=<?=$row['me_id']?>'">삭제하기</button>
		</div>
	</div>
</div>