	</div>
	<div class="bottom-nav-container">
		<div class="bottom-nav-item <?=($member['mb_id'])?"cash":"login"?>">
			<div class="img-box">
				<img src="/m/img/foot/cash.png">
			</div>
			 입금
		</div>
		<div class="bottom-nav-item <?=($member['mb_id'])?"excash":"login"?>">
			<div class="img-box">
				<img src="/m/img/foot/exch.png">
			</div>
			 출금
		</div>		
		<div class="bottom-nav-item login">
			<div class="img-box">
				<img src="/m/img/foot/gyga.png">
			</div>
			 계좌요청
		</div>
		<div class="bottom-nav-item nologin">
			<div class="img-box">
                <span class="pi pi-user p-button-icon"></span>
			</div>
			 마이페이지
		</div>
	</div>
</div>
<?php
include_once('../m/side_menu.php'); 
?>
</body>
</html>