<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_setting_batting">
		<div class="title-area">
			<div class="title">
				베팅설정
			</div>
		</div>
		<div class="content-area">
			<form class="ant-form ant-form-horizontal css-1x5bhkn">
				<div class="content_button_area">
					<button type="submit" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button"><span>베팅설정 수정</span></button>
				</div>
				<div class="filled_setting_table_box">
					<div class="title">
						베팅 제한
					</div>
					<div class="filled_setting_table auto">
						<div class="row">
							<div class="label">
								최소베팅금
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="min_betting_amount" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="5000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								보너스 적용 최소 배당
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="bonus_min_odd" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="1.3"><span class="ant-input-group-addon">배당</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								프리매치 베팅 가능<br>
								<span style="font-size: 0.82rem;">(파란색이면 베팅 가능/회색 베팅 불가)</span>
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<button type="button" role="switch" aria-checked="true" class="ant-switch setting_switch css-1x5bhkn ant-switch-checked">
									<div class="ant-switch-handle">
									</div>
									<span class="ant-switch-inner"><span class="ant-switch-inner-checked"></span><span class="ant-switch-inner-unchecked"></span></span></button>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								최대베팅폴더수
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input name="max_betting_foler_count" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="10"><span class="ant-input-group-addon">개</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								보너스 배당 최소 배당 미만시
							</div>
							<div class="value">
								<div class="ant-radio-group ant-radio-group-outline setting_radio_group css-1x5bhkn">
									<label class="ant-radio-wrapper css-1x5bhkn"><span class="ant-radio ant-wave-target"><input name="bonus_apply_type" class="ant-radio-input" type="radio" value="1"><span class="ant-radio-inner"></span></span><span>보너스제외</span></label><label class="ant-radio-wrapper ant-radio-wrapper-checked css-1x5bhkn"><span class="ant-radio ant-wave-target ant-radio-checked"><input name="bonus_apply_type" class="ant-radio-input" type="radio" value="2" checked=""><span class="ant-radio-inner"></span></span><span>폴카운트 차감</span></label>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								인플레이 베팅 가능<br>
								<span style="font-size: 0.82rem;">(파란색이면 베팅 가능/회색 베팅 불가)</span>
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<button type="button" role="switch" aria-checked="true" class="ant-switch setting_switch css-1x5bhkn ant-switch-checked">
									<div class="ant-switch-handle">
									</div>
									<span class="ant-switch-inner"><span class="ant-switch-inner-checked"></span><span class="ant-switch-inner-unchecked"></span></span></button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="filled_setting_table_box">
					<div class="title">
						시간 제한
					</div>
					<div class="filled_setting_table">
						<div class="row half">
							<div class="label">
								베팅가능시간
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">경기 전</span><input name="betting_time" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="0"><span class="ant-input-group-addon">분</span></span></span>
								</div>
							</div>
						</div>
						<div class="row half">
							<div class="label">
								1일 베팅 취소 가능횟수<br>
								<span style="font-size: 0.82rem;">(0일 경우 제한없음)</span>
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="daily_bet_cancel_count" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">회</span></span></span>
								</div>
							</div>
						</div>
						<div class="row half">
							<div class="label">
								경기 시작전 베팅 취소 가능시간
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">경기 전</span><input type="number" name="cancel_time_before_play" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">분</span></span></span>
								</div>
							</div>
						</div>
						<div class="row half">
							<div class="label">
								베팅 후 베팅 취소 가능시간<br>
								<span style="font-size: 0.82rem;">(0일 경우 취소불가)</span>
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">베팅 후</span><input type="number" name="cancel_time_after_bet" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">분</span></span></span>
								</div>
							</div>
						</div>
						<div class="row half">
							<div class="label">
								게임 출력 시간
							</div>
							<div class="value center">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><span class="ant-input-group-addon">시작 후</span><input type="number" name="public_time_after_start" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">분</span></span></span>
								</div>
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