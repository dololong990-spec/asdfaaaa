<div class="mob-sub-container">
	<div class="mypage-container">
		<div class="mypage-welcome-box">
			<span><?=$member['mb_nick']?></span>님 <br>
			 안녕하세요!
		</div>
		<div class="mypage-balance-container">
			<div class="mypage-balance-box">
				<div class="label">
					내 지갑
				</div>
				<div class="balance-box">
					<div class="balance-text">
                        <?=number_format($member['mb_money'])?>원
					</div>
					<div>
						<button class="cash_deposit_btn">입금</button><button class="cash_withdraw_btn">출금</button>
					</div>
				</div>
				<div>
                    <?=$member['mb_1']?>은행 - <?=cut_str($member['mb_2'],5,"***")?>
				</div>
			</div>
		</div>
		<div class="mypage-point-container">
			<div class="mypage-point-box">
				<div class="label">
					적립 포인트
				</div>
				<div class="point-text">
                    <?=number_format($member['mb_point'])?>P <i class="pi pi-chevron-right"></i>
				</div>
			</div>
			<div class="mypage-point-swap-box">
				<img src="/m/img/mypage/swap.png">
				<div>
					전환하기
				</div>
			</div>
		</div>
		
		<div class="mypage-balance-container">
			<div class="mypage-balance-box">
				<div class="label">
					내 카지노 잔고
				</div>
				<script>
					
					function getCasinoBalance() {
							$.ajax({
								type: "get",
								url: "/casino/balance.php",
								success: function (response) {
									$(".casino_money").html(response);
								}
							});
						}
						$(function () {
								getCasinoBalance();
							setInterval(() => {
								getCasinoBalance();
							}, 2500);
						});
				</script>
				<div class="balance-box">
					<div class="balance-text casino_money">
                        0
					</div>
					<div>
						<button class="" onclick="location.href='/casino/withdraw.php'">카지노 머니 출금</button>
					</div>
				</div>
			</div>
		</div>
		<div class="mypage-sms-container">
			<!---->
			<button class="telegram-btn"><img src="/m/img/mypage/paper_plane.png">텔레그램 문의</button>
		</div>
		<div class="mypage-menu-container">
			<div class="mypage-menu-box" onclick="location.href='./memo_list.php'">
				<img src="/m/img/mypage/bell.png">
				<div>
					쪽지
				</div>
			</div>
			<div class="mypage-menu-box" onclick="location.href='./pwchange.php'">
				<img src="/m/img/mypage/change_password.png">
				<div>
					비밀번호 변경
				</div>
			</div>
			<div class="mypage-menu-box" onclick="location.href='/m/bet_history.php'">
				<img src="/m/img/mypage/history_clock.png">
				<div onclick="location.href='/m/bet_history.php'">
					배팅내역
				</div>
			</div>
			<div class="mypage-menu-box">
				<img src="/m/img/mypage/signout.png" onclick="location.href='/_/bbs/logout.php?url=%2Fm%2F'">
				<div>
					로그아웃
				</div>
			</div>
		</div>
	</div>
</div>