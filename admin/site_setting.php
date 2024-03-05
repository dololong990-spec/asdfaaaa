<?php
include_once('./admin_head.php');
?>
<div class="admin_contents">
    <div class="content__wrapper content_setting_site">
        <div class="title-area">
            <div class="title">
                사이트설정
            </div>
        </div>
        <div class="content-area">
            <form class="ant-form ant-form-horizontal css-1x5bhkn" >
                <div class="content_button_area">
                    <button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button"><span>사이트 설정 수정</span></button>
                </div>
                <div class="filled_setting_table_box">
                    <div class="filled_setting_table">
                        <div class="row half">
                            <div class="label">
                                * 사이트명
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="site_name" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="TOPCLASS ">
                                </div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 파트너 바로가기 버튼
                            </div>
                            <div class="value">
                                <button type="button" role="switch" aria-checked="true" class="ant-switch game_switch css-1x5bhkn ant-switch-checked">
                                    <div class="ant-switch-handle">
                                    </div>
                                    <span class="ant-switch-inner"><span class="ant-switch-inner-checked">보이기</span><span class="ant-switch-inner-unchecked">숨기기</span></span></button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">
                                라인 공지
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <div class="ant-radio-group ant-radio-group-outline setting_radio_group css-1x5bhkn">
                                        <label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input name="is_line_notice" class="ant-radio-input" type="radio" value="1" checked=""><span class="ant-radio-inner"></span></span><span>사용</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="is_line_notice" class="ant-radio-input" type="radio" value="0"><span class="ant-radio-inner"></span></span><span>미사용</span></label>
                                    </div>
                                </div>
                                <input class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="안녕하세요 TOPCLASS 데모사이트 입니다. (수정금지)" style="min-width: 500px;">
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 텔레그램 ID
                            </div>
                            <div class="value">
                                <input name="telegram_id" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="eggs777com"><b class="sns_desc">ID가 없을 경우 배너가 나오지 않습니다.</b>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 카카오톡 ID
                            </div>
                            <div class="value">
                                <input name="kakaotalk_id" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="kakaotest"><b class="sns_desc">ID가 없을 경우 배너가 나오지 않습니다.</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">
                                텔레그램 배너 유형
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <div class="ant-radio-group ant-radio-group-outline setting_radio_group css-1x5bhkn">
                                        <label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input name="telegram_banner_type" class="ant-radio-input" type="radio" value="1" checked=""><span class="ant-radio-inner"></span></span><span>기본</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="telegram_banner_type" class="ant-radio-input" type="radio" value="2"><span class="ant-radio-inner"></span></span><span>이미지</span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                페이백 이벤트
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <div class="ant-radio-group ant-radio-group-outline setting_radio_group css-1x5bhkn">
                                        <label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input name="is_payback" class="ant-radio-input" type="radio" value="1" checked=""><span class="ant-radio-inner"></span></span><span>사용</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="is_payback" class="ant-radio-input" type="radio" value="0"><span class="ant-radio-inner"></span></span><span>미사용</span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                페이백 기간
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <div class="ant-picker ant-picker-small css-1x5bhkn setting_date_picker">
                                        <div class="ant-picker-input">
                                            <input readonly="" placeholder="날짜 선택" title="2024-01-01" size="12" autocomplete="off" value="2024-01-01"><span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span>
                                        </div>
                                    </div>
                                </div>
                                <b style="padding: 0px 10px;"> ~ </b>
                                <div class="error_wrapper">
                                    <div class="ant-picker ant-picker-small css-1x5bhkn setting_date_picker">
                                        <div class="ant-picker-input">
                                            <input readonly="" placeholder="날짜 선택" title="2024-01-31" size="12" autocomplete="off" value="2024-01-31"><span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="week_wrap">
                                    <button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_moment_week"><span>지난주(월~일)</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_moment_week"><span>이번주(월~일)</span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="filled_setting_table_box">
                    <div class="title">
                        * 입출금설정
                    </div>
                    <div class="filled_setting_table">
                        <div class="row">
                            <div class="label">
                                * 기본 입출금 방식
                            </div>
                            <div class="value">
                                <div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" style="width: 134px;">
                                    <div class="ant-select-selector">
                                        <span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_590_list" aria-autocomplete="list" aria-controls="rc_select_590_list" readonly="" unselectable="on" value="" id="rc_select_590" style="opacity: 0;"></span><span class="ant-select-selection-item" title="기본">기본</span>
                                    </div>
                                    <span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewbox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
                                </div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 최소입금금액
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="min_deposit_amount" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="10000">
                                </div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 입금단위
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="deposit_unit" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="1000">
                                </div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 최소출금금액
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="min_withdraw_amount" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="10000">
                                </div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 출금단위
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="withdrawal_unit" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="1000">
                                </div>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 일일최대환전신청건수
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="today_exchange_max_count" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="0">
                                </div>
                                <b class="desc">0일 경우 제한없음</b>
                            </div>
                        </div>
                        <div class="row half">
                            <div class="label">
                                * 일일최대환전금액
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="today_exchange_max_amount" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="0">
                                </div>
                                <b class="desc">0일 경우 제한없음</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">
                                * 1회 최대환전신청금액
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="one_time_exchange_max_amount" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="0">
                                </div>
                                <b class="desc">0일 경우 제한없음</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">
                                * 환전시 시간 간격 제한(분) - 기본
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="withdrawal_time_limit" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="0">
                                </div>
                                <b class="desc">환전신청시 마지막 성공한 환전으로부터 최소 몇 분이 지나야 신청 가능한 지. 0일 경우 제한없음</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">
                                * 가입후 무료회원 관리(1)
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <input name="manager_free_member" class="ant-input ant-input-sm css-1x5bhkn setting_input" type="text" value="1">
                                </div>
                                <b class="desc">일이 넘어도 충전이 없으면 미입금 회원으로 이동 (매일 05:00 갱신)</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">
                                * (1)의 적용 시점
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <div class="ant-picker ant-picker-small css-1x5bhkn setting_date_picker">
                                        <div class="ant-picker-input">
                                            <input readonly="" placeholder="날짜 선택" title="2023-11-03" size="12" autocomplete="off" value="2023-11-03"><span class="ant-picker-suffix"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 11h2v2H7v-2zm14-5v14c0 1.1-.9 2-2 2H5a2 2 0 01-2-2l.01-14c0-1.1.88-2 1.99-2h1V2h2v2h8V2h2v2h1c1.1 0 2 .9 2 2zM5 8h14V6H5v2zm14 12V10H5v10h14zm-4-7h2v-2h-2v2zm-4 0h2v-2h-2v2z"></path></svg></span>
                                        </div>
                                    </div>
                                </div>
                                <b class="desc">해당날짜 또는, 이후로 가입한 회원</b>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="filled_setting_table_box">
                    <div class="title">
                        * 사이트 활성화 여부
                    </div>
                    <div class="filled_setting_table">
                        <div class="row">
                            <div class="value">
                                <div class="error_wrapper">
                                    <div class="ant-radio-group ant-radio-group-outline setting_radio_group css-1x5bhkn">
                                        <label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input name="is_site_acitve" class="ant-radio-input" type="radio" value="1" checked=""><span class="ant-radio-inner"></span></span><span>활성화</span></label><label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="is_site_acitve" class="ant-radio-input" type="radio" value="0"><span class="ant-radio-inner"></span></span><span>비활성화</span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="value" style="width: 80%;">
                                <div class="error_wrapper" style="width: 100%;">
                                    <textarea name="site_disable_notice" rows="15" class="ant-input css-1x5bhkn" style="width: 100%;">안녕하세요 현재 시스템 점검중입니다. 잠시만 기다려주세요. </textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <form class="ant-form ant-form-horizontal css-1x5bhkn">
                <div class="content_button_area">
                    <button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button"><span>포인트/첫충 정보 수정</span></button>
                </div>
                <div class="filled_setting_table_box">
                    <div class="title">
                        * 포인트 설정
                    </div>
                    <div class="filled_setting_table auto">
                        <div class="row">
                            <div class="label">
                                회원가입시 지급 포인트
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="sign_up_point" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="0"><span class="ant-input-group-addon">P</span></span></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">
                                회원가입시 첫충전포인트%
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="first_charge_point_rate" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="0"><span class="ant-input-group-addon">%</span></span></span>
                                </div>
                                <b class="desc">* 0일 경우, 레벨별 설정을 따름. </b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="label">
                                회원가입시 첫충전 최대 포인트
                            </div>
                            <div class="value">
                                <div class="error_wrapper">
                                    <span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="first_charge_max_point" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="0"><span class="ant-input-group-addon">원</span></span></span>
                                </div>
                                <b class="desc">* 0일 경우, 최대 포인트 제한 없음. </b>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
</div>
<div>
    <div class="ant-tooltip ant-tooltip-hidden tooltip_connect css-1x5bhkn ant-tooltip-placement-bottom" style="--arrow-x: 125px; --arrow-y: -6px; inset: 122.5px auto auto 966.094px; box-sizing: border-box; pointer-events: none;">
        <div class="ant-tooltip-arrow" style="position: absolute; left: 125px; top: 0px;">
        </div>
        <div class="ant-tooltip-content">
            <div class="ant-tooltip-inner" role="tooltip">
                <div class="connect_users_wrap">
                    <div class="connect_users_item">
                        번호 : 104 / 아이디 : k2 / 닉네임 : k2
                    </div>
                    <div class="connect_users_item">
                        번호 : 105 / 아이디 : wontest / 닉네임 : 원테스트
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>