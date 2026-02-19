<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가
include_once(G5_LIB_PATH.'/thumbnail.lib.php');

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$qa_skin_url.'/style.css">', 0);
?>

<script src="<?php echo G5_JS_URL; ?>/viewimageresize.js"></script>

<!-- 게시물 읽기 시작 { -->
<link rel="stylesheet" href="/_/theme/basic/css/default.css?ver=<?=time()?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?=$qa_skin_url?>/style.css">
<div class="main-container-wrap">
	<div class="main-container">
		<div class="main-content">
			<div class="sub-container">
                <?php if(!$_GET['adminshow']){ ?>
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
                <? } ?>
				<div class="cs-list-container sub-list-container">
					<div class="sub-list-box">
                        <article id="bo_v">
                            <header>
                                <h2 id="bo_v_title">
                                    <?php
                                    echo '<span class="bo_v_cate">'.$view['category'].'</span> '; // 분류 출력 끝
                                    ?>
                                    <?php
                                    echo $view['subject']; // 글제목 출력
                                    ?>
                                </h2>
                            </header>

                            <section id="bo_v_info">
                                <h2>페이지 정보</h2>
                                <span class="sound_only">작성자</span><strong><?php echo $view['name'] ?></strong>
                                <?php if($member['mb_level'] == 10){ ?>
                                    <form action="/xczczxzxc/write_memo.php" method="POST" role="form">                                       
                                        <input type="hidden" name="mb_id" id="memo_mb_id" value="<?=$view['mb_id']?>">
                                        <textarea placeholder="유저 메모" id="mb_memo" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="resize: none; height: 95px; min-height: 95px; max-height: 95px;"><?=get_member($view['mb_id'])['mb_memo']?></textarea>
                                        <button type="submit" class="btn btn-primary" style="border:1px solid #000">메모 적용</button>
                                    </form>
                                    
                                <?php } ?>
                                <span class="sound_only">작성일</span><strong class="bo_date"><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo $view['datetime']; ?></strong>
                                <?php if($view['email'] || $view['hp']) { ?>
                                    <?php if($view['email']) { ?>
                                    <span class="sound_only">이메일</span>
                                    <strong><i class="fa fa-envelope-o" aria-hidden="true"></i> <?php echo $view['email']; ?></strong>
                                    <?php } ?>
                                    <?php if($view['hp']) { ?>
                                    <span class="sound_only">휴대폰</span>
                                    <strong><i class="fa fa-phone" aria-hidden="true"></i> <?php echo $view['hp']; ?></strong>
                                    <?php } ?>
                                <?php } ?>
                                
                                <!-- 게시물 상단 버튼 시작 { -->
                                <div id="bo_v_top">
                                    <?php
                                    ob_start();
                                    ?>

                                    <ul class="bo_v_com">
                                        <li><a href="<?php echo $list_href ?><?=($adminshow)?"?adminshow=Y":""?>" class="btn_b01 btn" title="목록"><i class="fa fa-list" aria-hidden="true"></i><span class="sound_only">목록</span></a></li>
                                        <?php if ($write_href && !$adminshow) { ?><li><a href="<?php echo $write_href ?>" class="btn_b01 btn" title="글쓰기"><i class="fa fa-pencil" aria-hidden="true"></i><span class="sound_only">글쓰기</span></a></li><?php } ?>
                                        <?php if ($update_href || $delete_href) { ?>
                                        <li>
                                            <button type="button" class="btn_more_opt btn_b01 btn" title="게시판 읽기 옵션"><i class="fa fa-ellipsis-v" aria-hidden="true"></i><span class="sound_only">게시판 읽기 옵션</span></button>
                                            <ul class="more_opt">
                                                <?php if ($update_href) { ?><li><a href="<?php echo $update_href ?>" class="btn_b01 btn" title="수정">수정<i class="fa fa-pencil-square-o" aria-hidden="true"></i></a></li><?php } ?>
                                                <?php if ($delete_href) { ?><li><a href="<?php echo $delete_href ?>" class="btn_b01 btn" onclick="del(this.href); return false;" title="삭제">삭제<i class="fa fa-trash-o" aria-hidden="true"></i></a></li><?php } ?>
                                            </ul>
                                        </li>
                                        <?php } ?>
                                    </ul>
                                    <script>
                                        // 게시판 리스트 옵션
                                        $(".btn_more_opt").on("click", function() {
                                            $(".more_opt").toggle();
                                        })
                                    </script>
                                    <?php
                                    $link_buttons = ob_get_contents();
                                    ob_end_flush();
                                    ?>
                                </div>
                                <!-- } 게시물 상단 버튼 끝 -->
                            </section>

                            <section id="bo_v_atc">
                                <h2 id="bo_v_atc_title">본문</h2>

                                <?php
                                // 파일 출력
                                if($view['img_count']) {
                                    echo "<div id=\"bo_v_img\">\n";

                                    for ($i=0; $i<$view['img_count']; $i++) {
                                        //echo $view['img_file'][$i];
                                        echo get_view_thumbnail($view['img_file'][$i], $qaconfig['qa_image_width']);
                                    }

                                    echo "</div>\n";
                                }
                                ?>

                                <!-- 본문 내용 시작 { -->
                                <div id="bo_v_con"><?php echo get_view_thumbnail($view['content'], $qaconfig['qa_image_width']); ?></div>
                                <!-- } 본문 내용 끝 -->

                                <?php if($view['qa_type']  && !$adminshow) { ?>
                                <div id="bo_v_addq"><a href="<?php echo $rewrite_href; ?>" class="btn_b01">추가질문</a></div>
                                <?php } ?>

                                <?php if($view['download_count']) { ?>

                                <!-- 첨부파일 시작 { -->
                                <section id="bo_v_file">
                                    <h2>첨부파일</h2>
                                    <ul>
                                    <?php
                                    // 가변 파일
                                    for ($i=0; $i<$view['download_count']; $i++) {
                                    ?>
                                        <li>
                                            <i class="fa fa-download" aria-hidden="true"></i>
                                            <a href="<?php echo $view['download_href'][$i];  ?>" class="view_file_download" download>
                                                <strong><?php echo $view['download_source'][$i] ?></strong>
                                            </a>
                                        </li>
                                    <?php
                                    }
                                    ?>
                                    </ul>
                                </section>
                                <!-- } 첨부파일 끝 -->
                                <?php } ?>
                            </section>
                            
                            <?php if ($prev_href || $next_href) { ?>
                            <ul class="bo_v_nb">
                                <?php if ($prev_href) { ?><li><a href="<?php echo $prev_href ?>" class="btn_b01 btn"><i class="fa fa-chevron-left" aria-hidden="true"></i> 이전글</a></li><?php } ?>
                                <?php if ($next_href) { ?><li><a href="<?php echo $next_href ?>" class="btn_b01 btn">다음글 <i class="fa fa-chevron-right" aria-hidden="true"></i></a></li><?php } ?>
                            </ul>
                            <?php } ?>

                            <?php
                            // 질문글에서 답변이 있으면 답변 출력, 답변이 없고 관리자이면 답변등록폼 출력
                            if(!$view['qa_type']) {
                                if($answer['qa_id'])
                                    include_once($qa_skin_path.'/view.answer.skin.php');
                                else
                                    include_once($qa_skin_path.'/view.answerform.skin.php');
                            }
                            ?>




                        </article>
					</div>
				</div>
				<!---->
			</div>
		</div>
	</div>
</div>
<!-- } 게시판 읽기 끝 -->

<script>
$(function() {
    $("a.view_image").click(function() {
        window.open(this.href, "large_image", "location=yes,links=no,toolbar=no,top=10,left=10,width=10,height=10,resizable=yes,scrollbars=no,status=no");
        return false;
    });

    // 이미지 리사이즈
    $("#bo_v_atc").viewimageresize();
});
</script>