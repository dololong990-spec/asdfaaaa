<div class="p-sidebar p-component p-sidebar-left p-ripple-disabled" role="complementary" aria-modal="true" style="display:none;z-index: 1101;">
<span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>
<div class="p-sidebar-header">
<div class="p-sidebar-header-content">
	<img src="/m/img/head/logo.png" style="width: 165px;">
	<img class="close-img" src="/m/img/side/m_close.png">
</div>
</div>
<div class="p-sidebar-content">
<div class="welcome-container">
	<div>
		<p class="welcome-text">
			BEAR에 오신 것을 환영합니다!
		</p>
		<div class="auth-box">
			<button class="login"><img src="/m/img/side/login.png">로그인</button>
			<button class="join"><img src="/m/img/side/add_group.png">회원가입</button>
		</div>
	</div>
</div>
<div class="game-list-container">
	<div class="game-list-box" onclick="location.href='/m/game_toto.php'">
		<div class="img-box">
			<img src="/m/img/side/sports.png">
		</div>
		<p class="title">
			스포츠
		</p>
	</div>			
	<div class="game-list-box" onclick="location.href='/m/live_casino.php'">
		<div class="img-box">
			<img src="/m/img/side/casino.png">
		</div>
		<p class="title">
			카지노
		</p>
	</div>
	<div class="game-list-box" onclick="location.href='/m/slot.php'">
		<div class="img-box">
			<img src="/m/img/side/slot.png">
		</div>
		<p class="title">
			슬롯
		</p>
	</div>
	<div class="game-list-box" onclick="location.href='/m/mini.php'">
		<div class="img-box">
			<img src="/m/img/side/mini.png">
		</div>
		<p class="title">
			미니게임
		</p>
	</div>
	<div class="game-list-box" onclick="location.href='/m/vr_game.php'">
		<div class="img-box">
			<img src="/m/img/side/vr.png">
		</div>
		<p class="title">
			가상게임
		</p>
	</div>
	<!--<div class="game-list-box">
		<div class="img-box">
			<img src="/m/img/side/racing.png">
		</div>
		<p class="title">
			경마
		</p>
	</div>-->
</div>
<div class="service-line-box">
	<p class="service-text">
		전체 서비스
	</p>
</div>
<div class="service-btn-container">
	<div class="service-btn-box">
		<div class="img-box">
			<img src="/m/img/foot/gyga.png">
		</div>
		<p class="title">
			계좌요청
		</p>
	</div>
	<div class="service-btn-box">
		<div class="img-box">
			<img src="/m/img/foot/cash.png">
		</div>
		<p class="title">
			입금
		</p>
	</div>
	<div class="service-btn-box">
		<div class="img-box">
			<img src="/m/img/foot/exch.png">
		</div>
		<p class="title">
			출금
		</p>
	</div>
	<div class="service-btn-box">
		<div class="img-box">
			<img src="/m/img/side/live_player.png">
		</div>
		<p class="title">
			실시간중계
		</p>
	</div>
	<div class="service-btn-box" onclick="location.href='/m/customer.php'">
		<div class="img-box">
			<img src="/m/img/foot/hed.png">
		</div>
		<p class="title">
			고객문의
		</p>
	</div>
	<div class="service-btn-box" onclick="location.href='/m/bet_history.php'">
		<div class="img-box">
			<img src="/m/img/side/history_clock.png">
		</div>
		<p class="title">
			배팅내역
		</p>
	</div>
	<div class="service-btn-box" onclick="location.href='/m/point_history.php'">
		<div class="img-box">
			<img src="/m/img/side/point.png">
		</div>
		<p class="title">
			포인트내역
		</p>
	</div>
	<div class="service-btn-box">
		<div class="img-box">
			<img src="/m/img/side/result.png">
		</div>
		<p class="title">
			경기결과
		</p>
	</div>
	<div class="service-btn-box" onclick="location.href='/m/board_event.php'">
		<div class="img-box">
			<img src="/m/img/side/event_star.png">
		</div>
		<p class="title">
			이벤트
		</p>
	</div>
	<div class="service-btn-box" onclick="location.href='/m/board_notice.php'">
		<div class="img-box">
			<img src="/m/img/side/warning.png">
		</div>
		<p class="title">
			공지사항
		</p>
	</div>
	<div class="service-btn-box">
		<div class="img-box">
			<img src="/m/img/side/shield_papre.png">
		</div>
		<p class="title">
			배팅규정
		</p>
	</div>
</div>
</div>
</div>


<div class="p-dialog-mask p-component-overlay p-component-overlay-enter p-dialog-bottom" style="display:none;z-index: 1101;">
	<div class="p-dialog p-component p-ripple-disabled auth-modal" role="dialog" aria-labelledby="pv_id_4_header" aria-modal="true" pv_id_5="" style="width: 100%;">
		<span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>

		<!---->
		<div class="p-dialog-content login" style="display:none">
			<div class="header-box">
				<p>
					로그인
				</p>
				<img class="close-img" src="/m/img/side/close.png">
			</div>
			<div class="login-container">
                <form name="foutlogin" action="/_/bbs/login_check.php" onsubmit="return fhead_submit(this);" method="post" autocomplete="off">
				<div class="field-group">
					<input class="auth-field" name="mb_id" placeholder="아이디를 입력해주세요">
				</div>
				<div class="field-group">
					<input class="auth-field" type="password" name="mb_password" placeholder="비밀번호를 입력해주세요">
				</div>
				<div class="login-btn-container">
					<button class="submit-btn-type1" type="submit">
					<div>
						<p class="text-ko">
							로그인
						</p>
					</div>
					</button><button class="submit-btn-type2" type="button" onclick="regShow();">
					<p class="text-ko">
						회원가입
					</p>
					</button>
				</div>

                    <script>
                        function regShow(){
                            $('.p-dialog-bottom').show();
                            $('.p-dialog-bottom .p-dialog .login').hide();
                            $('.p-dialog-bottom .p-dialog .nologin').hide();
                            $('.p-dialog-bottom .p-dialog .join').show();
                            $('.p-betting').hide();
                        }
                        function fhead_submit(f)
                        {
                            var mb_id = $.trim($(f).find("input[name=mb_id]").val());
                            var mb_password = $.trim($(f).find("input[name=mb_password]").val());
                            var result = true;

                            $.ajax({
                                url: '/login.php',
                                type: 'POST',
                                async: false,
                                cache: false,
                                dataType: 'json',
                                data: {
                                    mb_id: mb_id,
                                    mb_password, mb_password
                                },
                                success: function(data) {
                                    if (data.error) {
                                        alert(data.error);
                                        result = false;
                                    }
                                }
                            });

                            return result;
                        }
                    </script>
                </form>
			</div>
		</div>
		<!---->

		<div class="p-dialog-content nologin" style="display:none">
			<div class="header-box">
				<p>
					비회원문의
				</p>
				<img class="close-img" src="/m/img/side/close.png">
			</div>
			<div class="cs-modal-container">
				<div class="field-group">
					<div class="input-box">
						<input class="auth-field" name="name" placeholder="문의하실 분의 이름을 입력해주세요">
					</div>
				</div>
				<div class="field-group">
					<div class="input-box">
						<input class="auth-field" name="phone" placeholder="안내받으실 휴대폰번호를 입력해주세요">
					</div>
				</div>
				<div class="field-group">
					<div class="input-box">
						<input class="auth-field" name="telegram" placeholder="안내받으실 텔레그램 아이디를 입력해주세요">
					</div>
				</div>
				<div class="field-group">
					<textarea placeholder="문의내용을 남겨주시면 입력하신 연락처를 통해 문자 혹은 전화를 통해 안내드리도록 하겠습니다" rows="8"></textarea>
				</div>
				<button class="submit-btn-type1">
				<p class="text-ko">
					문의요청
				</p>
				</button>
			</div>
		</div>

		<div class="p-dialog-content join" style="display:none;">
		<div class="header-box">
			<p>
				회원가입
			</p>
			<img class="close-img" src="/m/img/side/close.png">
		</div>
		<div class="stepper-wrapper">
			<div class="stepper-item">
				<div class="step-counter">
					1
				</div>
				<div class="step-name">
					가입코드
				</div>
			</div>
			<!---->
			<div class="stepper-item active">
				<div class="step-counter">
					2
				</div>
				<div class="step-name">
					회원가입
				</div>
			</div>
		</div>
		<div class="signup-container">
			<div class="signup-code-box">
				<div class="field-group">
					<input class="auth-field" name="signupCode" placeholder="가입코드 입력">
				</div>
				<button class="submit-btn-type1">
				<div>
					<p class="text-ko">
						다음
					</p>
				</div>
				</button>
			</div>
		</div>
	</div>

	<div class="p-dialog-content cash" style="display:none">
	<div class="header-box">
		<p>
			입금신청
		</p>
		<img class="close-img" src="/m/img/game/toto/bet_close.png">
	</div>
	<div>
		<div class="ts-info-container">
			<div class="type-select-container">
				<button class="active">머니</button><button class="">코인</button>
			</div>
			<div class="info-container">
				<div class="info-box">
					<div>
						<span class="name-text">김지창</span>님의 보유머니
					</div>
					<div class="balance-text">
						<span>0원</span><span class="history-text"> 입금내역 <i class="pi pi-chevron-right"></i></span>
					</div>
				</div>
				<button class="account-btn">계좌요청</button>
				<!---->
			</div>
			<div class="type-select-container">
				<button class="active">카지노</button><button class="">슬롯</button><button class="">스포츠</button><button class="">미니게임</button><button class="">가상게임</button><button class="">선택안함</button>
			</div>
			<div class="amount-box">
						<span>
						<input type="text" pattern="[0-9]+([,][0-9]+)*" inputmode="numeric" maxlength="10" name="price" id="price" value="0" size="10" class="Ipt CartIpt" onfocus="this.select()" onkeyup="Account2(this.value)" onkeydown="javascript: if(event.keyCode == 13) { CheckForm(&#39;bett&#39;); return false;}" style="width:175px;font-size: 30px;padding: 20px;border: none;background: #f5f5f5 !important;" readonly="">원	
						</span>
						<img src="/m/img/game/toto/delete_circle.png" onclick="resetCoin();">
					</div>
					<div class="amount-btn-box">
						<button onclick="selChk(5000)">+5천</button>
						<button onclick="selChk(10000)">+1만</button>
						<button onclick="selChk(30000)">+3만</button>
						<button onclick="selChk(50000)">+5만</button>
						<button onclick="selChk(100000)">+10만</button>
						<button onclick="selChk(500000)">+50만</button>
						<button onclick="selChk(1000000)">+100만</button>
						<button onclick="maxBet(2000000,10000000);">MAX</button>
					</div>
				</div>
				<div class="keypad-container">
					<div class="keypad-box" onClick="number(1)">
						1
					</div>
					<div class="keypad-box" onClick="number(2)">
						2
					</div>
					<div class="keypad-box" onClick="number(3)">
						3
					</div>
					<div class="keypad-box" onClick="number(4)">
						4
					</div>
					<div class="keypad-box" onClick="number(5)">
						5
					</div>
					<div class="keypad-box" onClick="number(6)">
						6
					</div>
					<div class="keypad-box"onClick="number(7)">
						7
					</div>
					<div class="keypad-box" onClick="number(8)">
						8
					</div>
					<div class="keypad-box" onClick="number(9)">
						9
					</div>
					<div class="keypad-box" onClick="calc()">
						<img src="/m/img/game/toto/left_c.png">
					</div>
					<div class="keypad-box" onClick="number(0)">
						0
					</div>
					<div class="keypad-box submit">
						완료
					</div>
				</div>
			</div>
		</div>
		<script src="/m/js/calc.js"></script>

	<span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>
	</div>
</div>