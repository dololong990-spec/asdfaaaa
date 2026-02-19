<div class="p-sidebar p-component p-sidebar-left p-ripple-disabled" role="complementary" aria-modal="true" style="display:none;z-index: 1101;">
<span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>
<div class="p-sidebar-header">
<div class="p-sidebar-header-content">
	<img src="/m/img/head/logo.png" style="width: 165px;">
	<img class="close-img" src="/m/img/side/m_close.png">
</div>
</div>
<div class="p-sidebar-content">
    <?php if($member['mb_id']) { ?>
        <div class="welcome-container">
            <div>
                <div class="nickname-box">
                    <span class="nickname-text"><?=$member['mb_id']?>님</span> 환영합니다 <i class="pi pi-chevron-right"></i>
                </div>
                <div class="balance-container">
                    <div>
                        <div class="balance-box">
                            <span><?=number_format($member['mb_money'])?>원</span>
                        </div>
                        <p class="balance-text">
                            보유머니
                        </p>
                    </div>
                    <div>
                        <div class="balance-box">
                            <span><?=number_format($member['mb_point'])?>P</span>
                        </div>
                        <p class="balance-text">
                            <span>포인트</span><span class="point-translate-btn" onclick="location.href='/api/changepoint.php'"><img src="/m/img/service/swap.png">전환</span>
                        </p>
                    </div>
                </div>
                <div class="info-btn-box item2">
                    <button class="mypage" onclick="location.href='/m/mypage.php'"><img src="/m/img/service/user.png">마이페이지</button>
                    <button class="telegram-btn"  onclick="location.href='https://t.me/bear0104'"><img src="/m/img/service/paper.png">텔레그램 문의</button>
                </div>
                <!---->
            </div>
        </div>
    <?php } else { ?>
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
    <?php } ?>
<div class="game-list-container">
    <?php if($member['mb_id']) { ?>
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
	<div class="game-list-box" onclick="location.href='/m/mini_game_g.php?sn=001'">
		<div class="img-box">
			<img src="/m/img/side/mini.png">
		</div>
		<p class="title">
			미니게임
		</p>
	</div>
    <?php } else { ?>
	<div class="game-list-box" onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/side/sports.png">
		</div>
		<p class="title">
			스포츠
		</p>
	</div>			
	<div class="game-list-box" onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/side/casino.png">
		</div>
		<p class="title">
			카지노
		</p>
	</div>
	<div class="game-list-box" onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/side/slot.png">
		</div>
		<p class="title">
			슬롯
		</p>
	</div>
	<div class="game-list-box" onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/side/mini.png">
		</div>
		<p class="title">
			미니게임
		</p>
	</div>
        <?php } ?>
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
    <?php if(!$member['mb_id']) { ?>
	<div class="service-btn-box">
		<div class="img-box">
			<img src="/m/img/foot/gyga.png"  onclick="alert('로그인 후 이용가능합니다');">
		</div>
		<p class="title">
			계좌요청
		</p>
	</div>
	<div class="service-btn-box" onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/foot/cash.png">
		</div>
		<p class="title">
			입금
		</p>
	</div>
	<div class="service-btn-box"  onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/foot/exch.png">
		</div>
		<p class="title">
			출금
		</p>
	</div>
	<div class="service-btn-box"  onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/foot/hed.png">
		</div>
		<p class="title">
			고객문의
		</p>
	</div>
	<div class="service-btn-box"  onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/side/history_clock.png">
		</div>
		<p class="title">
			배팅내역
		</p>
	</div>
	<div class="service-btn-box"  onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/side/point.png">
		</div>
		<p class="title">
			포인트내역
		</p>
	</div>
	<div class="service-btn-box"  onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/side/event_star.png">
		</div>
		<p class="title">
			이벤트
		</p>
	</div>
	<div class="service-btn-box"  onclick="alert('로그인 후 이용가능합니다');">
		<div class="img-box">
			<img src="/m/img/side/warning.png">
		</div>
		<p class="title">
			공지사항
		</p>
	</div>
    <?php } else { ?>
	<div class="service-btn-box" onclick="location.href='/_/bbs/qawrite_update.php?qa_subject=자동%20계좌문의&qa_category=회원&qa_content=계좌%20문의합니다'">
		<div class="img-box">
			<img src="/m/img/foot/gyga.png" >
		</div>
		<p class="title">
			계좌요청
		</p>
	</div>
	<div class="service-btn-box cash_deposit_btn">
		<div class="img-box">
			<img src="/m/img/foot/cash.png">
		</div>
		<p class="title">
			입금
		</p>
	</div>
	<div class="service-btn-box cash_withdraw_btn">
		<div class="img-box">
			<img src="/m/img/foot/exch.png">
		</div>
		<p class="title">
			출금
		</p>
	</div>
	<div class="service-btn-box" onclick="location.href='/_/bbs/qalist.php'">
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
	<div class="service-btn-box" onclick="location.href='/_/bbs/board.php?bo_table=event'">
		<div class="img-box">
			<img src="/m/img/side/event_star.png">
		</div>
		<p class="title">
			이벤트
		</p>
	</div>
	<div class="service-btn-box" onclick="location.href='/_/bbs/board.php?bo_table=notice'">
		<div class="img-box">
			<img src="/m/img/side/warning.png">
		</div>
		<p class="title">
			공지사항
		</p>
	</div>
        <?php } ?>
</div>
</div>
</div>


<div class="p-dialog-mask p-component-overlay p-component-overlay-enter p-dialog-bottom" style="display:none;z-index: 1101;">
	<div class="p-dialog p-component p-ripple-disabled auth-modal" role="dialog" aria-labelledby="pv_id_4_header" aria-modal="true" pv_id_5="" style="width: 100%;">
		<span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>

        <div class="p-dialog-content register">

            <div class="auth-cotainer">
                <div class="right-contents-box">
            <div class="header-box">
                <p>회원가입</p>
                <img class="close-img" src="data:image/png;base64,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">
            </div>
            <div class="stepper-wrapper">
                <div class="stepper-item completed">
                    <div class="step-counter">1</div>
                    <div class="step-name">가입코드</div>
                </div>
                <!---->
                <div class="stepper-item active">
                    <div class="step-counter">2</div>
                    <div class="step-name">회원가입</div>
                </div>
            </div>
            <!----><!---->
            <form id="fregisterform" name="fregisterform" action="/_/bbs/register_form_update.php" onsubmit="return fregisterform_submit(this);" method="post" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="w" value="">
                <input type="hidden" name="url" value="<?php echo $_SERVER['REQUEST_URI'] ?>">
                <input type="hidden" name="agree" value="Y">
                <input type="hidden" name="agree2" value="Y">
                <input type="hidden" name="cert_type" value="">
                <input type="hidden" name="cert_no" value="">
                <input type="hidden" name="mb_email" id="reg_mb_email"  value="tmp<?=time()?><?=mt_rand(0,100)?>@tempmail.com">

                <input type="hidden" name="mb_recommend" id="reg_mb_recommend" value="">

                <div class="auth-input-box"><input class="auth-input" required name="mb_id" id="reg_mb_id"  minlength="4" placeholder="아이디를 입력해주세요"></div>
                <div class="auth-input-box"><input class="auth-input" required name="mb_password" id="reg_mb_password" type="password" placeholder="비밀번호를 입력해주세요"></div>
                <div class="auth-input-box"><input class="auth-input" required name="mb_password_re" type="password" placeholder="비밀번호 확인"></div>
                <div class="auth-input-box"><input class="auth-input" required name="mb_name" id="reg_mb_password_re" placeholder="이름을 입력해주세요"></div>
                <div class="auth-input-box"><input class="auth-input" required name="mb_nick" id="reg_mb_nick"  placeholder="닉네임을 입력해주세요"></div>
                <div class="auth-input-box"><input class="auth-input" required name="mb_hp" placeholder="휴대폰번호"></div>
                <div class="auth-input-box">
                    <select class="bank-select" required name="mb_1">
                        <option value="">은행을 선택해주세요</option>
                        <option value="광주">광주</option>
                        <option value="KB국민">KB국민</option>
                        <option value="NH농협">NH농협</option>
                        <option value="대구">대구</option>
                        <option value="부산">부산</option>
                        <option value="새마을금고">새마을금고</option>
                        <option value="신한">신한</option>
                        <option value="우리">우리</option>
                        <option value="우체국">우체국</option>
                        <option value="제주">제주</option>
                        <option value="전북">전북</option>
                        <option value="SC제일">SC제일</option>
                        <option value="카카오뱅크">카카오뱅크</option>
                        <option value="가상">가상</option>
                        <option value="KEB하나">KEB하나</option>
                        <option value="IBK기업">IBK기업</option>
                        <option value="농축협조합(지역농협)">농축협조합(지역농협)</option>
                        <option value="씨티">씨티</option>
                        <option value="수협">수협</option>
                        <option value="신협">신협</option>
                        <option value="경남">경남</option>
                        <option value="토스뱅크">토스뱅크</option>
                        <option value="케이뱅크">케이뱅크</option>
                    </select>
                </div>
                <div class="auth-input-box"><input class="auth-input" required name="mb_2" placeholder="계좌번호를 입력해주세요 ('-' 하이픈 제외)"></div>
                <div class="auth-input-box"><input class="auth-input"  required name="mb_3" placeholder="예금주를 입력해주세요"></div>
                <div class="auth-btn-box"><button type="submit">회원가입</button></div>
            </form>

                </div>
            </div>
        </div>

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
                    <input type="hidden" name="url" value="<?=$_SERVER['REQUEST_URI']?>">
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
		                    $('.slot').hide();
                            $('.p-dialog-bottom .p-dialog .login').hide();
                            $('.p-dialog-bottom .p-dialog .nologin').hide();
                            $('.p-dialog-bottom .p-dialog .join').show();
                            $('.p-betting').hide();
                        }
                        function reg2Show(){
                            $.ajax({
                                type: "post",
                                url: "/api/resellcheck.php",
                                data: {"recom":$("#signupCode").val()},
                                success: function (response) {
                                    if(response == 'success'){
                                        $("#reg_mb_recommend").val($("#signupCode").val());
                                        $('.p-dialog-bottom').show();
		                                $('.slot').hide();
                                        $('.p-dialog-bottom .p-dialog .login').hide();
                                        $('.p-dialog-bottom .p-dialog .nologin').hide();
                                        $('.p-dialog-bottom .p-dialog .join').hide();
                                        $('.p-dialog-bottom .p-dialog .register').show();
                                        $('.p-betting').hide();
                                    } else {
                                        alert(response);
                                    }
                                }
                            });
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
					<input class="auth-field" name="signupCode" id="signupCode" value="<?=$key?>" placeholder="가입코드 입력">
				</div>
				<button class="submit-btn-type1" onclick="reg2Show()">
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
			<div class="type-select-container" style="grid-template-columns: none;">
				<button style="width: 100%">머니</button>
			</div>
			<div class="info-container">
				<div class="info-box">
					<div>
						<span class="name-text"><?=$member['mb_id']?></span>님의 보유머니
					</div>
					<div class="balance-text">
						<span><?=number_format($member['mb_money'])?>원</span><span class="history-text"><a href="/m/cash_history.php" style="color:#fff"> 입금내역 <i class="pi pi-chevron-right"></i></a></span>
					</div>
				</div>
				<button class="account-btn"  onclick="location.href='/_/bbs/qawrite_update.php?qa_subject=자동%20계좌문의&qa_category=회원&qa_content=계좌%20문의합니다'">계좌요청</button>
				<!---->
			</div>
			<div class="type-select-container">
                <input type="hidden" name="deposit_type" id="deposit_type" value="카지노"><button class="active">카지노</button><button class="">슬롯</button><button class="">스포츠</button><button class="">미니게임</button><button class="">선택안함</button>
			</div>
			<div class="amount-box">
						<span>
						<input type="text" pattern="[0-9]+([,][0-9]+)*" id="amount_dep" inputmode="numeric" maxlength="10" name="price" value="" size="10" class="Ipt CartIpt" onfocus="this.select()" onkeyup="Account2(this.value)" onkeydown="javascript: if(event.keyCode == 13) { CheckForm(&#39;bett&#39;); return false;}" style="width:175px;font-size: 30px;padding: 20px;border: none;background: #f5f5f5 !important;" readonly="">원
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
						<button onclick="selChk(5000000);">+500만</button>
					</div>
                    <script>

                        $(".type-select-container button").on("click",function(){
							$(".type-select-container button").removeClass("active");
                            $("#deposit_type").val($(this).html());
                            $(this).addClass("active");
                        });

                        function resetCoin(){
                            $("#amount_dep").val(0);
                        }
                        function selChk(val){
                            var value = parseInt(val);
                            if(!$("#amount_dep").val()) $("#amount_dep").val(0);
                            var prevVal = parseInt($("#amount_dep").val());
                            var newVal = value + prevVal;
                            $("#amount_dep").val(newVal);
                        }
                        function addNumber(v){
                            v = String(v);
                            $("#amount_dep").val($("#amount_dep").val()+v);
                        }
                        function delNumber(){
                            $("#amount_dep").val($("#amount_dep").val().slice(0, -1));

                        }

                        $(function () {

                            $(".submit-deposit").on("click",function(){
                                if(!$("#amount_dep").val()) $("#amount_dep").val(0);
                                if(!$("#amount_dep").val() || $("#amount_dep").val() == 0){
                                    alert("입금금액을 확인해주세요");
                                    return;
                                }

                                $.ajax({
                                    type: "post",
                                    url: "/api/deposit.php",
                                    data: {deposit_type:$("#deposit_type").val(), amount:$("#amount_dep").val()},
                                    success: function (response) {
                                        alert(response);
                                        location.reload();
                                    }
                                });
                            })
                        });
                    </script>
				</div>
                <script>

                </script>
				<div class="keypad-container">
					<div class="keypad-box" onClick="addNumber(1)">
						1
					</div>
					<div class="keypad-box" onClick="addNumber(2)">
						2
					</div>
					<div class="keypad-box" onClick="addNumber(3)">
						3
					</div>
					<div class="keypad-box" onClick="addNumber(4)">
						4
					</div>
					<div class="keypad-box" onClick="addNumber(5)">
						5
					</div>
					<div class="keypad-box" onClick="addNumber(6)">
						6
					</div>
					<div class="keypad-box" onClick="addNumber(7)">
						7
					</div>
					<div class="keypad-box" onClick="addNumber(8)">
						8
					</div>
					<div class="keypad-box" onClick="addNumber(9)">
						9
					</div>
					<div class="keypad-box" onClick="delNumber()">
						<img src="/m/img/game/toto/left_c.png">
					</div>
					<div class="keypad-box" onClick="addNumber(0)">
						0
					</div>
					<div class="keypad-box submit-deposit">
						완료
					</div>
				</div>
			</div>
		</div>

        <div class="p-dialog-content excash" style="display:none">
            <div class="header-box">
                <p>
                    출금신청
                </p>
                <img class="close-img" src="/m/img/game/toto/bet_close.png">
            </div>
            <div>
                <div class="ts-info-container">
                    <div class="type-select-container" style="grid-template-columns: none;">
                        <button class="active" style="width: 100%">머니</button>
                    </div>
                    <div class="info-container">
                        <div class="info-box">
                            <div>
                                <span class="name-text"><?=$member['mb_id']?></span>님의 보유머니
                            </div>
                            <div class="balance-text">
                                <span><?=number_format($member['mb_money'])?>원</span><span class="history-text"><a href="/m/excash_history.php" style="color:#fff"> 출금내역 <i class="pi pi-chevron-right"></i></a></span>
                            </div>
                        </div>
                    </div>
                    <div class="amount-box">
						<span>
						<input type="text" pattern="[0-9]+([,][0-9]+)*" id="amount_with" inputmode="numeric" maxlength="10" name="price" value="" size="10" class="Ipt CartIpt" onfocus="this.select()" onkeyup="Account2(this.value)" onkeydown="javascript: if(event.keyCode == 13) { CheckForm(&#39;bett&#39;); return false;}" style="width:175px;font-size: 30px;padding: 20px;border: none;background: #f5f5f5 !important;" readonly="">원
						</span>
                        <img src="/m/img/game/toto/delete_circle.png" onclick="resetCoin2();">
                    </div>
                    <div class="amount-btn-box">
                        <button onclick="selChk2(5000)">+5천</button>
                        <button onclick="selChk2(10000)">+1만</button>
                        <button onclick="selChk2(30000)">+3만</button>
                        <button onclick="selChk2(50000)">+5만</button>
                        <button onclick="selChk2(100000)">+10만</button>
                        <button onclick="selChk2(500000)">+50만</button>
                        <button onclick="selChk2(1000000)">+100만</button>
                        <button onclick="selChk2(5000000);">+500만</button>
                    </div>
                    <script>


                        function resetCoin2(){
                            $("#amount_with").val(0);
                        }
                        function selChk2(val){
                            var value = parseInt(val);
                            if(!$("#amount_with").val()) $("#amount_with").val(0);
                            var prevVal = parseInt($("#amount_with").val());
                            var newVal = value + prevVal;
                            $("#amount_with").val(newVal);
                        }
                        function addNumber2(v){
                            v = String(v);
                            $("#amount_with").val($("#amount_with").val()+v);
                        }
                        function delNumber2(){
                            $("#amount_with").val($("#amount_with").val().slice(0, -1));

                        }

                        $(function () {

                            $(".submit-withdraw").on("click",function(){
                                if(!$("#amount_with").val()) $("#amount_with").val(0);
                                if(!$("#amount_with").val() || $("#amount_with").val() == 0){
                                    alert("출금금액을 확인해주세요");
                                    return;
                                }

                                $.ajax({
                                    type: "post",
                                    url: "/api/withdraw.php",
                                    data: {amount:$("#amount_with").val()},
                                    success: function (response) {
                                        alert(response);
                                        location.reload();
                                    }
                                });
                            })
                        });
                    </script>
                </div>
                <script>

                </script>
                <div class="keypad-container">
                    <div class="keypad-box" onClick="addNumber2(1)">
                        1
                    </div>
                    <div class="keypad-box" onClick="addNumber2(2)">
                        2
                    </div>
                    <div class="keypad-box" onClick="addNumber2(3)">
                        3
                    </div>
                    <div class="keypad-box" onClick="addNumber2(4)">
                        4
                    </div>
                    <div class="keypad-box" onClick="addNumber2(5)">
                        5
                    </div>
                    <div class="keypad-box" onClick="addNumber2(6)">
                        6
                    </div>
                    <div class="keypad-box" onClick="addNumber2(7)">
                        7
                    </div>
                    <div class="keypad-box" onClick="addNumber2(8)">
                        8
                    </div>
                    <div class="keypad-box" onClick="addNumber2(9)">
                        9
                    </div>
                    <div class="keypad-box" onClick="delNumber2()">
                        <img src="/m/img/game/toto/left_c.png">
                    </div>
                    <div class="keypad-box" onClick="addNumber2(0)">
                        0
                    </div>
                    <div class="keypad-box submit-withdraw">
                        완료
                    </div>
                </div>
            </div>
        </div>

		<script src="/m/js/calc.js"></script>

	<span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>
	</div>
</div>