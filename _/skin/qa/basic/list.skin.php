<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// 선택옵션으로 인해 셀합치기가 가변적으로 변함
$colspan = 6;

if ($is_checkbox) $colspan++;

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$qa_skin_url.'/style.css">', 0);
?>
<style>
    .cs-write-btn:hover {
    background: #ebebeb;
    color:#fff;
}

.cs-write-btn {
    color: #272727;
}
.cs-write-btn:hover {
    background: #252525;
    color:#fff;
}
.cs-write-btn {
    background: transparent;
    color: #474747;
    font-size: 16px;
    border: 1px solid #666;
    padding: 10px 30px;
    border-radius: 10px;
    display: block;
}
/* 기본테이블 */
.tbl_wrap table {width:100%;border-collapse:collapse;border-spacing:0 5px;background:#fff;border-top:1px solid #ececec;border-bottom:1px solid #ececec} 
.tbl_wrap caption {padding:10px 0;font-weight:bold;text-align:left}
.tbl_head01 {margin:0 0 10px;color: #474747;}
.tbl_head01 caption {padding:0;font-size:0;line-height:0;overflow:hidden}
.tbl_head01 thead th {padding:20px 0;font-weight:normal;text-align:center;border-bottom:1px solid #ececec;height:40px}
.tbl_head01 thead th input {vertical-align:top} /* middle 로 하면 게시판 읽기에서 목록 사용시 체크박스 라인 깨짐 */
.tbl_head01 tfoot th, .tbl_head01 tfoot td {padding:10px 0;border-top:1px solid #c1d1d5;border-bottom:1px solid #c1d1d5;background:#d7e0e2;text-align:center}
.tbl_head01 tbody th {padding:8px 0;border-bottom:1px solid #e8e8e8}
.tbl_head01 td {color:#666;font-size: 0.9em !important;padding:10px 5px;border-top:1px solid #ecf0f1;border-bottom:1px solid #ecf0f1;line-height:1.4em;height:60px;word-break:break-all}
.tbl_head01 tbody tr:hover td {background:#fafafa}
.tbl_head01 a:hover {text-decoration:underline}

.tbl_head02 {margin:0 0 10px}
.tbl_head02 caption {padding:0;font-size:0;line-height:0;overflow:hidden}
.tbl_head02 thead th {padding:5px 0;border-top:1px solid #d1dee2;border-bottom:1px solid #d1dee2;background:#e5ecef;color:#383838;font-size:0.95em;text-align:center;letter-spacing:-0.1em}
.tbl_head02 thead a {color:#383838}
.tbl_head02 thead th input {vertical-align:top} /* middle 로 하면 게시판 읽기에서 목록 사용시 체크박스 라인 깨짐 */
.tbl_head02 tfoot th, .tbl_head02 tfoot td {padding:10px 0;border-top:1px solid #c1d1d5;border-bottom:1px solid #c1d1d5;background:#d7e0e2;text-align:center}
.tbl_head02 tbody th {padding:5px 0;border-top:1px solid #e9e9e9;border-bottom:1px solid #e9e9e9;background:#fff}
.tbl_head02 td {padding:5px 3px;border-top:1px solid #e9e9e9;border-bottom:1px solid #e9e9e9;background:#fff;line-height:1.4em;word-break:break-all}
.tbl_head02 a {}

/* 폼 테이블 */
.tbl_frm01 {margin:0 0 20px}
.tbl_frm01 table {width:100%;border-collapse:collapse;border-spacing:0}
.tbl_frm01 th {width:70px;padding:7px 13px;border:1px solid #e9e9e9;border-left:0;background:#f5f8f9;text-align:left}
.tbl_frm01 td {padding:7px 10px;border-top:1px solid #e9e9e9;border-bottom:1px solid #e9e9e9;background:transparent}
.wr_content textarea,.tbl_frm01 textarea,.form_01 textarea, .frm_input {border:1px solid #d0d3db;background:#fff;color:#000;vertical-align:middle;border-radius:3px;padding:5px;
-webkit-box-shadow:inset 0 1px 1px rgba(0, 0, 0, .075);
-moz-box-shadow:inset 0 1px 1px rgba(0, 0, 0, .075);
box-shadow:inset 0 1px 1px rgba(0, 0, 0, .075);
}
.tbl_frm01 textarea {padding:2px 2px 3px}
.frm_input {height:40px}

.full_input {width:100%}
.half_input {width:49.5%}
.twopart_input {width:385px;margin-right:10px}
.tbl_frm01 textarea, .write_div textarea {width:100%;height:100px}
.tbl_frm01 a {text-decoration:none}
.tbl_frm01 .frm_file {display:block;margin-bottom:5px}
.tbl_frm01 .frm_info {display:block;padding:0 0 5px;line-height:1.4em}

/*기본 리스트*/
.list_01 ul {border-top:1px solid #ececec}
.list_01 li {border-bottom:1px solid #ececec;background:#fff;padding:10px 15px;list-style:none;position:relative}
.list_01 li:nth-child(odd) {background:#f6f6f6}
.list_01 li:after {display:block;visibility:hidden;clear:both;content:""}
.list_01 li:hover {background:#f9f9f9}
.list_01 li.empty_li {text-align:center;padding:20px 0;color:#666}
legend {
    position: absolute;
    margin: 0;
    padding: 0;
    font-size: 0;
    line-height: 0;
    text-indent: -9999em;
    overflow: hidden;
    display:none;
}
/*폼 리스트*/
.form_01 h2 {font-size:1.167em}
.form_01 li {margin-bottom:10px}
.form_01 ul:after,
.form_01 li:after {display:block;visibility:hidden;clear:both;content:""}
.form_01 .left_input {float:left}
.form_01 .margin_input {margin-right:1%}
.form_01 textarea {height:100px;width:100%}
.form_01 .frm_label {display:inline-block;width:130px}

/* 자료 없는 목록 */
.empty_table {padding:50px 0 !important;text-align:center}
.empty_list {padding:20px 0 !important;color:#666;text-align:center}

/* 필수입력 */
.required, textarea.required {background-image:url('../img/require.png') !important;background-repeat:no-repeat !important;background-position:right top !important}

/* 테이블 항목별 정의 */
.td_board {width:80px;text-align:center}
.td_category {width:80px;text-align:center}
.td_chk {width:30px;text-align:center}
.td_date {width:60px;text-align:center}
.td_datetime {width:110px;text-align:center}
.td_group {width:80px;text-align:center}
.td_mb_id {width:100px;text-align:center}
.td_mng {width:80px;text-align:center}
.td_name {width:100px;text-align:left}
.td_nick {width:100px;text-align:center}
.td_num {width:50px;text-align:center}
.td_numbig {width:80px;text-align:center}
.td_stat {width:60px;text-align:center}

.txt_active {color:#5d910b}
.txt_done {color:#e8180c}
.txt_expired {color:#ccc}
.txt_rdy {color:#8abc2a}


.bo_sch_wrap .sound_only {
    display: none;
}

.bo_sch h3 {
    margin: 0;
}

.bo_sch .bo_sch_cls {
    font-size: 28px;
}
</style>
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
						
                        <div id="bo_list">
                            
                            <!-- 게시판 페이지 정보 및 버튼 시작 { -->
                            <div id="bo_btn_top">
                                <div id="bo_list_total">
                                    <span>Total <?php echo number_format($total_count) ?>건</span>
                                    <?php echo $page ?> 페이지
                                </div>

                                <?php if ($admin_href || $write_href) { ?>
                                <ul class="btn_bo_user">
                                    <?php if ($write_href && !$adminshow) { ?><li><a href="<?php echo $write_href ?>" class="btn_b01 btn cs-write-btn" title="문의등록"><i class="fa fa-pencil" aria-hidden="true"></i><span class="sound_only">문의등록</span></a></li><?php } ?>
                                </ul>
                                <?php } ?>
                            </div>
                            <!-- } 게시판 페이지 정보 및 버튼 끝 -->
                            
                            <form name="fqalist" id="fqalist" action="./qadelete.php" onsubmit="return fqalist_submit(this);" method="post">
                            <input type="hidden" name="stx" value="<?php echo $stx; ?>">
                            <input type="hidden" name="sca" value="<?php echo $sca; ?>">
                            <input type="hidden" name="page" value="<?php echo $page; ?>">
                            <input type="hidden" name="token" value="<?php echo get_text($token); ?>">
                                    
                            <div class="tbl_head01 tbl_wrap">
                                <table>
                                <caption><?php echo $board['bo_subject'] ?> 목록</caption>
                                <thead>
                                <tr>
                                    <th scope="col">번호</th>
                                    <th scope="col">제목</th>
                                    <th scope="col">회원명</th>
                                    <th scope="col">등록일</th>
                                    <?php if($member['mb_level'] == 10){ ?>
                                    <th scope="col">레벨</th>
                                    <th scope="col">은행</th>
                                    <th scope="col" style="width: 170px;">계좌</th>
                                    <th scope="col">예금주</th>
                                    <th scope="col">아이디</th>
                                    <th scope="col">닉네임</th>
                                    <th scope="col">상위</th>
                                    <th scope="col">IP</th>
                                    <?php } ?>
                                    <th scope="col">상태</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                for ($i=0; $i<count($list); $i++) {
                                    if ($i%2==0) $lt_class = "even";
                                    else $lt_class = "";
                                    $mb = get_member($list[$i]['mb_id']);
                                ?>
                                <tr class="<?php echo $lt_class ?>">
                                    <td class="td_num"><?php echo $list[$i]['num']; ?></td>
                                    <td class="td_subject">
                                        <a href="<?php echo $list[$i]['view_href']; ?><?=($adminshow)?"&adminshow=Y":""?>" class="bo_tit">
                                            <?php echo $list[$i]['subject']; ?>
                                            <?php if ($list[$i]['icon_file']) echo " <i class=\"fa fa-download\" aria-hidden=\"true\"></i>" ; ?>
                                        </a>
                                    </td>
                                    <td class="td_name"><?php echo $list[$i]['name']; ?></td>
                                    <td class="td_date"><?php echo $list[$i]['date']; ?></td>
                                    <?php if($member['mb_level'] == 10){ ?>
                                    <td class="td_name "><?php echo $mb['mb_level_2']; ?></td>
                                    <td class="td_name "><?php echo $mb['mb_1']; ?></td>
                                    <td class="td_name " style="width: 170px;"><?php echo $mb['mb_2']; ?></td>
                                    <td class="td_name "><?php echo $mb['mb_3']; ?></td>
                                    <td class="td_name modal_member_trigger" style="cursor:pointer;" data-mbno="<?=$mb['mb_no']?>"><?php echo $mb['mb_id']; ?></td>
                                    <td class="td_name modal_member_trigger" style="cursor:pointer;" data-mbno="<?=$mb['mb_no']?>"><?php echo $mb['mb_nick']; ?></td>
                                    <td class="td_name modal_member_trigger" style="cursor:pointer;" data-mbno="<?=$mb['mb_no']?>"><?php echo $mb['mb_recommend']; ?></td>
                                    <td class="td_name modal_member_trigger" style="cursor:pointer;" data-mbno="<?=$mb['mb_no']?>"><?php echo $mb['mb_login_ip']; ?></td>
                                    <?php } ?>
                                    <td class="td_stat"><span class=" <?php echo ($list[$i]['qa_status'] ? 'txt_done' : 'txt_rdy'); ?>"><?php echo ($list[$i]['qa_status'] ? '답변완료' : '답변대기'); ?></span></td>
                                    
                                </tr>
                                <?php
                                }
                                ?>

                                <?php if ($i == 0) { echo '<tr><td colspan="'.$colspan.'" class="empty_table">게시물이 없습니다.</td></tr>'; } ?>
                                </tbody>
                                </table>
                            </div>
                            <!-- 페이지 -->
                            <?php echo $list_pages; ?>
                            <!-- 페이지 -->
                            
                            <div class="bo_fx">
                                <ul class="btn_bo_user">
                                    <?php if ($write_href && !$adminshow) { ?><li><a href="<?php echo $write_href ?>" class="btn_b01 btn cs-write-btn" title="문의등록"><i class="fa fa-pencil" aria-hidden="true"></i><span class="sound_only">문의등록</span></a></li><?php } ?>
                                </ul>
                            </div>
                            </form>
                        </div>

					</div>
				</div>
				<!---->
			</div>
		</div>
	</div>
</div>
<?php if($is_checkbox) { ?>
<noscript>
<p>자바스크립트를 사용하지 않는 경우<br>별도의 확인 절차 없이 바로 선택삭제 처리하므로 주의하시기 바랍니다.</p>
</noscript>
<?php } ?>

<?php if ($is_checkbox) { ?>
<script>
function all_checked(sw) {
    var f = document.fqalist;

    for (var i=0; i<f.length; i++) {
        if (f.elements[i].name == "chk_qa_id[]")
            f.elements[i].checked = sw;
    }
}

function fqalist_submit(f) {
    var chk_count = 0;

    for (var i=0; i<f.length; i++) {
        if (f.elements[i].name == "chk_qa_id[]" && f.elements[i].checked)
            chk_count++;
    }

    if (!chk_count) {
        alert(document.pressed + "할 게시물을 하나 이상 선택하세요.");
        return false;
    }

    if(document.pressed == "선택삭제") {
        if (!confirm("선택한 게시물을 정말 삭제하시겠습니까?\n\n한번 삭제한 자료는 복구할 수 없습니다"))
            return false;
    }

    return true;
}
</script>
<?php } ?>
<?php if($member['mb_level'] == 10) { ?>

    <div>
	<div class="ant-modal-root css-1x5bhkn">
		<div class="ant-modal-mask">
		</div>
		<div tabindex="-1" class="ant-modal-wrap">


		<div role="dialog" aria-labelledby=":r32:" aria-modal="true" class="ant-modal css-1x5bhkn modal_add_member admin__modal" style="top: 0px; width: 1230px; transform-origin: 1513.5px 342px;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close" onclick="location.reload()"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r32:">
						</div>
					</div>
					<div class="ant-modal-body">
						<form class="ant-form ant-form-horizontal css-1x5bhkn" action="/xczczxzxc/regmember.php" method="POST">
							<div class="finish_button">
								<button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm form_btn"><span>회원등록</span></button>
							</div>
							<div class="form_modal_wrapper">
								
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											가입코드
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_recommend" class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
										</div>
									</div>
									
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											이름*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_name" placeholder="이름을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											닉네임*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_nick" placeholder="닉네임을 입력하세요." id="reg_mb_nick" class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
											<button type="button" onclick="reg_mb_nick_check()" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-compact-item ant-btn-compact-last-item btn_dup"><span>닉네임 중복 확인</span></button>
										</div>
									</div>
									<script>
										var reg_mb_nick_check = function() {
												var result = "";
												$.ajax({
													type: "POST",
													url: "/_/bbs/ajax.mb_nick.php",
													data: {
														"reg_mb_nick": ($("#reg_mb_nick").val()),
														"reg_mb_id": encodeURIComponent($("#reg_mb_id").val())
													},
													cache: false,
													async: false,
													success: function(data) {
														result = data;
														if(!result){
															alert("중복되지 않습니다.");
														} else {
															alert(result);
														}
													}
												});
												return result;
											}
																					
											var reg_mb_id_check = function() {
												var result = "";
												$.ajax({
													type: "POST",
													url: "/_/bbs/ajax.mb_id.php",
													data: {
														"reg_mb_id": encodeURIComponent($("#reg_mb_id").val())
													},
													cache: false,
													async: false,
													success: function(data) {
														result = data;
														if(!result){
															alert("중복되지 않습니다.");
														} else {
															alert(result);
														}
													}
												});
												return result;
											}
									</script>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											아이디*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_id" id="reg_mb_id" placeholder="아이디를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item" type="text" value="">
											</div>
											<button type="button" onclick="reg_mb_id_check()" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-compact-item btn_dup"><span>아이디 중복 확인</span></button>
										</div>
									</div>
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											비밀번호*
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="mb_password" placeholder="비밀번호를 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											핸드폰
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="user_phone" placeholder="핸드폰을 입력하세요." class="ant-input ant-input-sm css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											은행/예금주
										</div>
										<div class="form_item_value_area">
											<input placeholder="은행명을 입력하세요." name="mb_1" class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 160px;">
											<input placeholder="예금주를 입력하세요." name="mb_2" class="ant-input css-1x5bhkn ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 160px;">
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item" style="width: 50%;">
										<div class="form_item_label">
											계좌번호/환전비번
										</div>
										<div class="form_item_value_area">
											<div class="error_wrapper">
												<input name="account_number" name="mb_1" placeholder="-제외" class="ant-input css-1x5bhkn ant-input-compact-item" type="text" value="" style="width: 130px;">
											</div>
										</div>
									</div>
									
								</div>
								
								
								<div class="ant-space-compact css-1x5bhkn ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1x5bhkn form_item_row_item">
										<div class="form_item_label">
											메모
										</div>
										<div class="form_item_value_area">
											<textarea name="mb_memo" rows="10" class="ant-input css-1x5bhkn" style="width: 600px; height: 200px;"></textarea>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="ant-modal-footer">
					</div>
				</div>
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
			</div>
			
			<div role="dialog" aria-labelledby=":r2v:" aria-modal="true" class="ant-modal css-1x5bhkn modal_about_member admin__modal" style="top: 0px; width: 1000px; transform-origin: 181px 368.594px;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close" onclick="location.reload()"><span class="ant-modal-close-x">
				<div class="close_modal_icon_box">
					<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
				</div>
				</span></button>
				<div class="ant-modal-header">
					<div class="ant-modal-title" id=":r2v:">
					</div>
				</div>
				<div class="ant-modal-body">
					<div class="info_wrapper">
						<div class="title_info_box">
							<div class="info">
								<div class="nickname">
									[레벨1] <span></span>
								</div>
								<div class="id">
									아이디 : 
									
								</div>
								<input type="hidden" id="real_mb_id">
								<div class="name">
									이름 : 
								</div>
							</div>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/black.php?mb_id='+$('#real_mb_id').val()"><span>블랙 등록/해제</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/intercept.php?mb_id='+$('#real_mb_id').val()"><span>회원승인</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm ant-btn-block" style="background: rgb(0, 0, 0); border-color: rgb(0, 0, 0); width: 32%;" onclick="location.href='/xczczxzxc/intercept2.php?mb_id='+$('#real_mb_id').val()"><span>회원거절</span></button>
						</div>
						<div class="info_row_box">
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										휴대폰번호
									</div>
									<span class="value mb_hp"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										회원식별아이디
									</div>
									<span class="value mb_no"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최상위
									</div>
									<span class="value top_top"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										상 위
									</div>
									<span class="value top"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										가입 일시
									</div>
									<span class="value regdate"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										최종 로그인 일시
									</div>
									<span class="value lastlogin"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										보유금
									</div>
									<span class="value blue money">0원</span>
								</div>
								<!-- <a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargeMoneyLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a> -->
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										포인트
									</div>
									<span class="value point">0원</span>
								</div>
								<!-- <a class="log" href="https://to-adm.topclass.site/userInfo/264/rechargePointLog?eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MDk3Mjk1ODYsInVzZXJfaW5mb19ubyI6MTI2LCJ1c2VyX2lkIjoiMjJ0ZXN0IiwidXNlcl9uaWNrbmFtZSI6IjIydGVzdCIsInVzZXJfdW5pcXVlX2lkIjoiNmNtMzJxMjRuMmRhIiwidXNlcl90eXBlIjoxMCwidXNlcl9sZXZlbCI6MSwiYWxsb3dfaXAiOltdfQ.6YS6LQkPZX0Z3CoHfIVHpSzwjWstAQIzqwoKlb1gvmA&amp;admin_type=1" target="_blank">[내역]</a> -->
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										충전
									</div>
									<span class="value blue recharge">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										환전
									</div>
									<span class="value red exchange">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										수익
									</div>
									<span class="value red site_win">0원</span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										블랙 등록일자
									</div>
									<span class="value red mb_leave_date"></span>
								</div>
							</div>
							<div class="info_row">
								<div class="title_part">
									<div class="label">
										회원 레벨
									</div>
									<span class="value red mb_level_2"></span>
								</div>
							</div>

						</div>
						<?php if($member['mb_level'] == 10){ ?>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/betting_total.php?sfl=mb_id&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>베팅 내역</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/deposit.php?sst=신청일&sod=DESC&sfl=아이디&stx2=전체&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>입금 내역</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="window.open('/xczczxzxc/withdraw.php?sfl=아이디&stx='+$('#real_mb_id').val(), '_blank', 'width=1900, height=800')"><span>출금 내역</span></button>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/extract.php?exec=money&mb_id='+$('#real_mb_id').val()"><span>머니 회수</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/extract.php?exec=point&mb_id='+$('#real_mb_id').val()"><span>포인트 회수</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/make_resell.php?mb_id='+$('#real_mb_id').val()"><span>총판으로 전환</span></button>
						</div>
						<div class="ant-btn-group ant-btn-group-sm gray_button_group bottom_button_top css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/levelup.php?mb_id='+$('#real_mb_id').val()"><span>레벨 업</span></button>
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_blues" onclick="location.href='/xczczxzxc/leveldown.php?mb_id='+$('#real_mb_id').val()"><span>레벨 다운</span></button>
						</div>
						
						<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/write_memo.php" method="post">
								<input type="hidden" name="mb_id" id="memo_mb_id">
								<textarea placeholder="유저 메모" id="mb_memo" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>메모작성</span></button>
								</div>
							</form>

							
						
						<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/send_memo.php" method="post">
								<input type="hidden" name="mb_id" id="send_memo_mb_id">
								<input type="text" name="subject" id="subject" class="ant-input ant-input-sm" placeholder="쪽지 제목">
								<textarea placeholder="쪽지 발송" id="mb_memo" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>쪽지발송</span></button>
								</div>
							</form>

							<?php } ?>
					</div>
					<div class="tab_wrapper">
						<!-- <div class="ant-btn-group ant-btn-group-sm tab_seg css-1x5bhkn">
							<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block active"><span>전체</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block"><span>지난 일주일</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm ant-btn-block"><span>어제~오늘</span></button>
						</div> -->
						<div class="short_money_log">
							<div class="log_detail">
								<div class="title">
									프리매치
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value prematch_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value prematch_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value prematch_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									미니게임
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value minigame_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value minigame_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value minigame_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									카지노
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value casino_bet">
											0원
										</div>
									</div>
									<div class="detail_item">
										<div class="label">
											당첨금
										</div>
										<div class="value casino_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value casino_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="log_detail">
								<div class="title">
									슬롯
								</div>
								<div class="detail_box">
									<div class="detail_item">
										<div class="label">
											베팅금
										</div>
										<div class="value slot_bet">
											0원
										</div>
									</div>
									<div class="detail_item ">
										<div class="label">
											당첨금
										</div>
										<div class="value slot_user_win">
											0원
										</div>
									</div>
									<div class="detail_item total_short">
										<div class="label">
											베팅수익
										</div>
										<div class="value slot_site_win">
											<span>0</span>원
										</div>
									</div>
								</div>
							</div>
							<div class="total_margin">
								<div class="label">
									총 베팅 수익
								</div>
								<div class="value total_bet_site_win">
									0원
								</div>
							</div>
						</div>
						<?php if($member['mb_level'] == 10){ ?>
						<div class="pay_group">
							<form class="ant-form ant-form-horizontal css-1x5bhkn pay_item" action="/xczczxzxc/insert.php" method="POST">
								<input type="hidden" name="mb_id" id="insert_mb_id">
								<div class="title">
									<div class="ant-radio-group ant-radio-group-outline ant-radio-group-small info_radio_group css-1x5bhkn">
									<input name="exec" class="ant-radio-input" type="radio" value="point"><label>포인트</label>
									<input name="exec" class="ant-radio-input" type="radio" value="money" checked=""><label>머니</label>
									</div>
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper input_money ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" placeholder="-입력시 차감" name="amount" class="ant-input ant-input-sm css-1x5bhkn" value=""><span class="ant-input-group-addon">원</span></span></span>
									</div>
								</div>
								<textarea placeholder="메모" name="comment" class="ant-input ant-input-sm css-1x5bhkn textarea_memo" style="overflow-y: hidden; resize: none; height: 95px; min-height: 95px; max-height: 95px;"></textarea>
								<div class="button_area">
									<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_pay"><span>지급</span></button>
								</div>
							</form>
						</div>
						<?php } ?>
					</div>
				</div>
				<div class="ant-modal-footer">
				</div>
			</div>
			<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
			</div>
		</div>
		
		<div role="dialog" aria-labelledby=":r59:" aria-modal="true" class="ant-modal css-1giduey modal_note_big admin__modal" style="top: 0px; width: 1200px; transform-origin: -283px 270px; display:none;">
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
				<div class="ant-modal-content">
					<button type="button" aria-label="Close" class="ant-modal-close" onclick="location.reload()"><span class="ant-modal-close-x">
					<div class="close_modal_icon_box">
						<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
					</div>
					</span></button>
					<div class="ant-modal-header">
						<div class="ant-modal-title" id=":r59:">
						</div>
					</div>
					<div class="ant-modal-body">
						<div class="title">
							쪽지발송
						</div>
						<form class="ant-form ant-form-horizontal css-1giduey" action="/xczczxzxc/send_all_memo.php" method="post">
							<div class="finish_button">
								<button type="submit" class="ant-btn css-1giduey ant-btn-default ant-btn-sm form_btn"><span>쪽지발송</span></button>
							</div>
							<div class="form_modal_wrapper">
								
								<div class="ant-space-compact css-1giduey ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1giduey form_item_row_item">
										<div class="form_item_label">
											쪽지제목
										</div>
										<div class="form_item_value_area column">
											<div class="error_wrapper">
												<input name="title" placeholder="제목" class="ant-input css-1giduey ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 100%;">
											</div>
										</div>
									</div>
								</div>
								<div class="ant-space-compact css-1giduey ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1giduey form_item_row_item">
										<div class="form_item_label column">
											쪽지내용
											
										</div>
										<div class="form_item_value_area column">
											<div class="error_wrapper">
												<textarea name="content" placeholder="내용" class="ant-input css-1giduey" style="width: 100%; height: 212px; overflow-y: hidden; resize: none; min-height: 212px; max-height: 212px;"></textarea>
											</div>
										</div>
									</div>
								</div>
								
								
								
								
								
								<div class="ant-space-compact css-1giduey ant-space-compact-block form_item_row">
									<div class="ant-space-compact css-1giduey form_item_row_item">
										<div class="form_item_label">
											특정 회원들에게만 전송<br>
											(아이디 입력)
										</div>
										<div class="form_item_value_area column">
											<div>
												* 회원 아이디를 콤마(,)로 구분하여 입력합니다.<br>
												* 여기 아이디를 넣으시면 위에 여기 입력된 아이디에 대해서만 전송됩니다.<br><br>
												* 존재하지 않는 아이디는 쪽지발송시 자동으로 제외됩니다.<br>
											</div>
											<div class="error_wrapper">
												<input placeholder="회원 아이디를 콤마로(,)로 구분하여 입력" name="user_id" class="ant-input css-1giduey ant-input-compact-item ant-input-compact-last-item" type="text" value="" style="width: 100%;">
											</div>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="ant-modal-footer">
					</div>
				</div>
				<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
				</div>
			</div>
	</div>
</div>
<script>
    $(document).ready(function () {
        
	$('.modal_member_trigger').on("click", function(e){
        
		<?php if(!$iframedata) { ?>
		$(".modal_note_big").hide();
		var mb_no = $(this).data("mbno");
		$.ajax({
			type: "GET",
			url: "/xczczxzxc/ajax.member.php",
			async: false,
			data: {"mb_no":mb_no},
			success: function (res) {
				console.log(res);
				$(".mb_leave_date").html(res.member.mb_leave_date);
				$("#real_mb_id").val(res.member.mb_id);
				$("#memo_mb_id").val(res.member.mb_id);
				$("#send_memo_mb_id").val(res.member.mb_id);
				$("#insert_mb_id").val(res.member.mb_id);
				$(".mb_level_2").html(res.member.mb_level_2);
				
				$("#mb_memo").val(res.member.mb_memo);
				$(".info .nickname").html("닉네임: "+res.member.mb_nick);
				$(".info .id").html("아이디: "+res.member.mb_id);
				$(".info .name").html("회원이름: "+res.member.mb_name);
				$(".mb_no").html(res.member.mb_no);
				$(".mb_hp").html(res.member.mb_hp);
				$(".top_top").html(res.top_top);
				$(".top").html(res.top);
				$(".site_win").html(res.site_win+"원");
				$(".regdate").html(res.member.mb_datetime);
				$(".lastlogin").html(res.member.mb_today_login);
				$(".money").html(res.member.mb_money+"원");
				$(".point").html(res.member.mb_point+"원");
				$(".recharge").html(res.dep_log+"원");
				$(".exchange").html(res.with_log+"원");
				$(".prematch_bet").html(res.prematch_bet+"원");
				$(".prematch_user_win").html(res.prematch_user_win+"원");
				$(".prematch_site_win").html(res.prematch_site_win+"원");
				
				$(".minigame_bet").html(res.minigame_bet+"원");
				$(".minigame_user_win").html(res.minigame_user_win+"원");
				$(".minigame_site_win").html(res.minigame_site_win+"원");
				
				$(".slot_bet").html(res.slot_bet+"원");
				$(".slot_user_win").html(res.slot_user_win+"원");
				$(".slot_site_win").html(res.slot_site_win+"원");

				
				$(".casino_bet").html(res.casino_bet+"원");
				$(".casino_user_win").html(res.casino_win+"원");
				$(".casino_site_win").html(res.casino_site_win+"원");
				$(".total_bet_site_win").html(res.total_bet_site_win+"원");
				
			}
		});
		$('.ant-modal-root').css('display', 'block');
		$('.ant-modal.css-1x5bhkn.modal_add_member.admin__modal').css('display', 'none');
		$('.ant-modal.css-1x5bhkn.modal_about_member.admin__modal').css('display', 'block');
		<?php } else { ?>
			parent.location.href='/xczczxzxc/member.php'
		<?php } ?>
	});
    });
</script>
    <?php } ?>
<!-- } 게시판 목록 끝 -->