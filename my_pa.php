<?php

if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/");
    die();
}
?>
<div class="main-container-wrap">
	<div class="main-container">
		<div class="main-content">
			<div class="sub-container">
				<div class="sub-tab-container">
					<div class="sub-tab-box active">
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
					<div class="sub-tab-box" onclick="location.href='/point_history.php'">
						<img src="/img/mypage/point_his.png">
						<p>
							포인트내역
						</p>
					</div>
				</div>
				<div class="mypage-form-box">
					<div class="welcome-text-box">
						<span>
							<?=$member['mb_id']?>
						</span> 님 안녕하세요!
					</div>
					<div class="wallet-container">
						<div class="wallet-box">
							<div class="label">
								보유머니
							</div>
							<div class="balance-text">
								<?=number_format($member['mb_money'])?>원
							</div>
							<div>
							<?=$member['mb_1']?> <?=cut_str($member['mb_2'],7,"***")?>
							</div>
						</div>
						<div class="wallet-box ">
							<div class="label">
								적립 포인트
							</div>
							<div class="balance-text">
								<?=number_format($member['mb_point'])?>P <button onclick="location.href='/api/changepoint.php'">전환하기</button>
							</div>
						</div>
					</div>
					<div class="pw-line-box">
						<div>
							비밀번호 변경
						</div>
						<div class="line">
						</div>
					</div>
					<form action="/passchange.php" method="post">
					<div class="pw-change-container">
						<div>
							<div class="label">
								현재 비밀번호
							</div>
							<div>
								<input placeholder="현재 비밀번호를 입력해주세요" name="prev" type="password">
							</div>
							
							<div class="label">
								비밀번호 변경 
							</div>
							<div>
								<input placeholder="변경하실 비밀번호를 입력해주세요" name="change_1" type="password">
							</div>
							<div class="label">
								비밀번호 확인 
							</div>
							<div>
								<input placeholder="비밀번호를 확인 해 주세요" name="change_2" type="password">
							</div>
							<button>비밀번호 변경하기</button>
						</div>
					</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>