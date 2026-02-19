<style>
.memobox {
    background: #ddd;
    padding: 10px;
}
</style>
<div class="main-container-wrap">
	<div class="main-container">
		<div class="main-content">
			<div class="sub-container">
				<div class="sub-tab-container">
					<div class="sub-tab-box"  onclick="location.href='/mypage.php'">
						<img src="/img/mypage/user.png">
						<p>
							마이페이지
						</p>
					</div>
					<div class="sub-tab-box active">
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
					<div class="sub-tab-box" onclick="location.href='/point_history.php'">
						<img src="/img/mypage/point_his.png">
						<p>
							포인트내역
						</p>
					</div>			
				</div>
				<div class="message-list-container sub-list-container">
					<div class="top-box">
						<button class="all-read-btn" onclick="location.href='/api/read_all_memo.php'">전체읽기</button><button class="all-delete-btn" onclick="location.href='/api/delete_all_memo.php'">전체삭제</button>
					</div>
					<div class="sub-list-box">
						<?php 
						$sql = sql_query("SELECT * FROM g5_memo WHERE me_recv_mb_id = '{$member['mb_id']}' AND (me_nondisp = 0 OR me_nondisp = '') ORDER BY me_send_datetime DESC LIMIT 0,50");
						while($row = sql_fetch_array($sql)){
						?>
						<div class="contents-box" style="cursor: pointer;" onclick="showmemo(<?=$row['me_id']?>)">
							<div class="read-status-box">
								
								<?php if($row['me_read_datetime'] != '0000-00-00 00:00:00'){ ?><img src="/img/memo/check_blue.png" width="30"><?php } ?>
							</div>
							<div class="title-box">
								<div class="title">
									<?=$row['me_subject']?>
								</div>
								<span class="label"><?=$row['me_send_datetime']?></span>
							</div>
							<div class="delete-btn-box" onclick="location.href='/memo_del.php?me_id=<?=$row['me_id']?>'">
								<div class="delete-btn">
									<span>삭제</span>
								</div>
							</div>
						</div>
						<div class="read-status-box memobox id_<?=$row['me_id']?>" style="display:none">
							<?=$row['me_memo']?>
						</div>
						<?php } ?>
						<!---->
						<script>
							function showmemo(idx){
								$.ajax({
									type: "get",
									url: "/memo_chk.php",
									data: {"me_id":idx},
									success: function (response) {
									}
								});
								if($(`.id_${idx}`).css("display") == "block"){

									$(`.id_${idx}`).hide();
								} else {

									$(`.id_${idx}`).show();
								}
							}
						</script>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="p-dialog-mask p-component-overlay p-component-overlay-enter" style="display:none;z-index: 1101;">
	<div class="p-dialog p-component p-ripple-disabled message-modal" role="dialog" aria-labelledby="pv_id_60_header" aria-modal="true" pv_id_61="" style="width: 700px;">
		<!---->
		<div class="p-dialog-content">
			<div class="message-container">
				<div class="title-container">
					쪽지
				</div>
				<div class="close-btn-box">
					<img src="/img/memo/close.png">
				</div>
				<div class="label-box">
					<div>
						제목
					</div>
					<div class="right-item">
						2024-03-07 11:30
					</div>
				</div>
				<div class="title-box">
					타임이벤트 안내 입니다
				</div>
				<div class="label-box">
					<div>
						내용
					</div>
				</div>
				<div class="contents-box">
					<div>
						회원님 벨리곰 운영진 입니다 <br>
						<br>
						타임이벤트 안내입니다 <br>
						아침 : 07:00 ~ 09:00시<br>
						점심 : 12:00 ~ 14:00시<br>
						저녁 : 17:00 ~ 19:00시<br>
						새벽 : 00:30 ~ 02:00시<br>
						<br>
						- 10만원 이상 충전시 + 포인트10% + 10,000p<br>
						- 30만원 이상 충전시 + 포인트10% + 20,000p<br>
						- 50만원 이상 충전시 + 포인트10% + 30,000p<br>
						- 100만원 이상 충전시 + 포인트10% + 100,000p<br>
						- 300만원 이상 충전시 + 포인트10% + 200,000p<br>
						<br>
						※ 타임이벤트 참여 시 롤링은 상향될 수 있습니다 <br>
						※ 당일 환전내역이 없을 경우 중복 참여가 가능합니다 <br>
						※ 충전 후 고객센터로 문의 시 포인트가 지급됩니다 <br>
						<br>
						벨리곰 한글주소 : 벨리곰주소.com<br>
						24시간 텔레그램 고객센터 : @BellyGom365
					</div>
				</div>
			</div>
		</div>
		<!---->
	</div>
</div>