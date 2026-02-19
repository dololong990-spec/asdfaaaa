<?php
include_once('./admin_head.php');
$cfg = sql_fetch("SELECT * FROM site_setting");
?>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
<div class="admin_contents">
    <div class="content__wrapper content_setting_site">
        <div class="title-area">
            <div class="title">사이트설정</div>
        </div>
        <div class="content-area">
            <form class="ant-form ant-form-horizontal css-1giduey" action="./site_setting_submit.php" method="POST">
                <div class="content_button_area"><button type="submit" class="ant-btn css-1giduey ant-btn-default ant-btn-sm content_button"><span>설정 수정</span></button></div>
                <div class="filled_setting_table_box">
                    <div class="filled_setting_table">
                        <div class="row half">
                            <div class="label">사이트명</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="site_name" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['site_name']?>"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">라인 공지</div>
                            <div class="value">
                                <div class="error_wrapper"></div>
                                <input class="ant-input ant-input-sm css-1giduey setting_input" type="text" name="line_notice" value="<?=$cfg['line_notice']?>" style="min-width: 500px;">
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">카카오톡 ID</div>
                            <div class="value"><input name="kakaotalk_id" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['kakaotalk_id']?>"><b class="sns_desc">ID가 없을 경우 배너가 나오지 않습니다.</b></div>
                        </div>
                        <div class="row">
                            <div class="label">텔레그램 고객센터 설정</div>
                            <div class="value">
                                <div class="telegram_setting_wrapper">
                                    <div class="telegram_setting_item">
                                        <div class="telegram_setting_item_label">· 고객센터 ID</div>
                                        <div class="telegram_setting_item_area"><input name="telegram_id" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['telegram_id']?>"><b class="sns_desc">ID가 없을 경우 배너가 나오지 않습니다.</b></div>
                                    </div>
                                    <div class="telegram_setting_item">
                                        
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">텔레그램 공지 채널 설정</div>
                            <div class="value">
                                <div class="telegram_setting_wrapper">
                                    <div class="telegram_setting_item">
                                        <div class="telegram_setting_item_label">· 공지 채널 ID</div>
                                        <div class="telegram_setting_item_area"><input name="telegram_notice_id" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['telegram_notice_id']?>"><b class="sns_desc">ID가 없을 경우 배너가 나오지 않습니다.</b></div>
                                    </div>
                                    <div class="telegram_setting_item">
                                        
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="filled_setting_table_box">
                    <div class="title">입금 보너스(시간) 설정</div>
                    <div class="filled_setting_table">
                        <div class="row half">
                            <div class="label">시작시간</div>
                            <div class="value">
                                <div class="error_wrapper"><input id="s_time" name="s_time" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?= substr($cfg['s_time'], 0, 5) ?>" placeholder="시간 선택" autocomplete="off" readonly></div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">종료시간</div>
                            <div class="value">
                                <div class="error_wrapper"><input id="e_time" name="e_time" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?= substr($cfg['e_time'], 0, 5) ?>" placeholder="시간 선택" autocomplete="off" readonly></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">보너스 %</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="bonus" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['bonus']?>"> %</div>
                            </div>
                        </div>                                                                 
                    </div>
                </div>
                <div class="filled_setting_table_box">
                    <div class="title">입출금설정</div>
                    <div class="filled_setting_table">
                        <div class="row half">
                            <div class="label">최소입금금액</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="min_dep" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['min_dep']?>"></div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">입금단위</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="min_dep_val" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['min_dep_val']?>"></div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">최소출금금액</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="min_with" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['min_with']?>"></div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">출금단위</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="min_with_val" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['min_with_val']?>"></div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">일일최대환전신청건수</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="daily_max_with_cnt" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['daily_max_with_cnt']?>"></div>
                                <b class="desc">0일 경우 제한없음</b>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">일일최대환전금액</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="daily_max_with_amt" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['daily_max_with_amt']?>"></div>
                                <b class="desc">0일 경우 제한없음</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">1회 최대환전신청금액</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="max_with_per_cnt" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['max_with_per_cnt']?>"></div>
                                <b class="desc">0일 경우 제한없음</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">환전시 시간 간격 제한(분) - 기본</div>
                            <div class="value">
                                <div class="error_wrapper"><input name="with_between" class="ant-input ant-input-sm css-1giduey setting_input" type="text" value="<?=$cfg['with_between']?>"></div>
                                <b class="desc">환전신청시 마지막 성공한 환전으로부터 최소 몇 분이 지나야 신청 가능한 지. 0일 경우 제한없음</b>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="filled_setting_table_box">
                    <div class="title">포인트 설정</div>
                    <div class="filled_setting_table auto">
                        <div class="row">
                            <div class="label">회원가입시 지급 포인트</div>
                            <div class="value">
                                <div class="error_wrapper"><span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1giduey"><span class="ant-input-wrapper ant-input-group css-1giduey"><input name="reg_point" class="ant-input ant-input-sm css-1giduey" type="text" value="<?=$cfg['reg_point']?>"><span class="ant-input-group-addon">P</span></span></span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>    
$(document).ready(function() {   
	$("#s_time, #e_time").timepicker({  		
		timeFormat: 'HH:mm',
		//interval: 60,
		step: 30,
		minTime: '01:00',
		maxTime: '23:00', 
		//defaultTime: 'now',
		dropdown: true,
		scrollbar: true
	 });        
});
</script>