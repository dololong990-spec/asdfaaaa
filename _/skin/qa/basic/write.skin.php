<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$qa_skin_url.'/style.css">', 0);
?>
<link rel="stylesheet" href="/_/theme/basic/css/default.css?ver=<?=time()?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?=$qa_skin_url?>/style.css">
<style>
    <?php if($member['mb_level'] == 10){?>
        .sub-tab-container {
    display: none !important;
}
    <?php } ?> 
</style>
<div class="main-container-wrap">
	<div class="main-container">
		<div class="main-content">
			<div class="sub-container">
				<div class="sub-tab-container">
					<div class="sub-tab-box" onclick="location.href='/mypage.php'">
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
					<div class="sub-tab-box active" onclick="location.href='/_/bbs/qalist.php'">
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
				<div class="cs-list-container sub-list-container">
					<div class="sub-list-box">
                        <section id="bo_w">
                            <h2>1:1문의 작성</h2>
                            <!-- 게시물 작성/수정 시작 { -->
                            <form name="fwrite" id="fwrite" action="<?php echo $action_url ?>" onsubmit="return fwrite_submit(this);" method="post" enctype="multipart/form-data" autocomplete="off">
                            <input type="hidden" name="w" value="<?php echo $w ?>">
                            <input type="hidden" name="qa_id" value="<?php echo $qa_id ?>">
                            <input type="hidden" name="sca" value="<?php echo $sca ?>">
                            <input type="hidden" name="stx" value="<?php echo $stx ?>">
                            <input type="hidden" name="page" value="<?php echo $page ?>">
                            <input type="hidden" name="token" value="<?php echo $token ?>">
                            <input type="hidden" name="qa_category" value="회원">
                            <input type="hidden" name="adminshow" value="<?=$adminshow?>">
                            <?php
                            $option = '';
                            $option_hidden = '';
                            $option = '';

                            if ($is_dhtml_editor) {
                                $option_hidden .= '<input type="hidden" name="qa_html" value="1">';
                            } else {
                                $option .= "\n".'<input type="checkbox" id="qa_html" name="qa_html" onclick="html_auto_br(this);" value="'.$html_value.'" '.$html_checked.'>'."\n".'<label for="qa_html">html</label>';
                            }

                            echo $option_hidden;
                            ?>

                            <div class="form_01">
                                <ul>

                                    <li class="bo_w_sbj">
                                        <label for="qa_subject" class="sound_only">제목<strong class="sound_only">필수</strong></label>
                                        <input type="text" name="qa_subject" value="<?php echo get_text($write['qa_subject']); ?>" id="qa_subject" required class="frm_input full_input required" size="50" maxlength="255" placeholder="제목">        
                                    </li>

                                    <li class="qa_content_wrap <?php echo $is_dhtml_editor ? $config['cf_editor'] : ''; ?>">
                                        <label for="qa_content" class="sound_only">내용<strong class="sound_only">필수</strong></label>
                                            <?php echo $editor_html; // 에디터 사용시는 에디터로, 아니면 textarea 로 노출 ?>
                                        
                                    </li>

                                </ul>
                            </div>
                            
                            <div class="btn_confirm write_div">
                                <a href="<?php echo $list_href; ?>" class="btn_cancel btn">취소</a>
                                <button type="submit" id="btn_submit" accesskey="s" class="btn_submit btn">작성완료</button>
                            </div>
                            
                            </form>

                            <script>
                            function html_auto_br(obj)
                            {
                                if (obj.checked) {
                                    result = confirm("자동 줄바꿈을 하시겠습니까?\n\n자동 줄바꿈은 게시물 내용중 줄바뀐 곳을<br>태그로 변환하는 기능입니다.");
                                    if (result)
                                        obj.value = "2";
                                    else
                                        obj.value = "1";
                                }
                                else
                                    obj.value = "";
                            }

                            function fwrite_submit(f)
                            {
                                <?php echo $editor_js; // 에디터 사용시 자바스크립트에서 내용을 폼필드로 넣어주며 내용이 입력되었는지 검사함   ?>

                                var subject = "";
                                var content = "";
                                $.ajax({
                                    url: g5_bbs_url+"/ajax.filter.php",
                                    type: "POST",
                                    data: {
                                        "subject": f.qa_subject.value,
                                        "content": f.qa_content.value
                                    },
                                    dataType: "json",
                                    async: false,
                                    cache: false,
                                    success: function(data, textStatus) {
                                        subject = data.subject;
                                        content = data.content;
                                    }
                                });

                                if (subject) {
                                    alert("제목에 금지단어('"+subject+"')가 포함되어있습니다");
                                    f.qa_subject.focus();
                                    return false;
                                }

                                if (content) {
                                    alert("내용에 금지단어('"+content+"')가 포함되어있습니다");
                                    if (typeof(ed_qa_content) != "undefined")
                                        ed_qa_content.returnFalse();
                                    else
                                        f.qa_content.focus();
                                    return false;
                                }

                                <?php if ($is_hp) { ?>
                                var hp = f.qa_hp.value.replace(/[0-9\-]/g, "");
                                if(hp.length > 0) {
                                    alert("휴대폰번호는 숫자, - 으로만 입력해 주십시오.");
                                    return false;
                                }
                                <?php } ?>

                                $.ajax({
                                    type: "POST",
                                    url: g5_bbs_url+"/ajax.write.token.php",
                                    data: { 'token_case' : 'qa_write' },
                                    cache: false,
                                    async: false,
                                    dataType: "json",
                                    success: function(data) {
                                        if (typeof data.token !== "undefined") {
                                            token = data.token;

                                            if(typeof f.token === "undefined")
                                                $(f).prepend('<input type="hidden" name="token" value="">');

                                            $(f).find("input[name=token]").val(token);
                                        }
                                    }
                                });

                                document.getElementById("btn_submit").disabled = "disabled";

                                return true;
                            }
                            </script>
                        </section>

					</div>
				</div>
				<!---->
			</div>
		</div>
	</div>
</div>
<!-- } 게시물 작성/수정 끝 -->