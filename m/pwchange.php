<?php
include_once('../m/head.php'); 
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/m/");
    die();
}?>
<div class="mypage-form-box">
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
<?php
include_once('../m/tail.php');
?>