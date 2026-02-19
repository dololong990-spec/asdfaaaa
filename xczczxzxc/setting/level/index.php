<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_setting_level">
		<div class="title-area">
			<div class="title">
				레벨별설정
			</div>
		</div>
		<div class="content-area">
			<form class="ant-form ant-form-horizontal css-1x5bhkn">
				<div class="content_summary_box">
					<div class="btn_area">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button active"><span>레벨1</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨2</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨3</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨4</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨5</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨6</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨7</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨8</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨9</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨10</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨11</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨12</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨13</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨14</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨15</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨16</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨17</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨18</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨19</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm content_button"><span>레벨20</span></button>
					</div>
					<div class="btn_area">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm btn_all_level" style="cursor: pointer;"><span>레벨별 적용</span></button><button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm"><span>레벨설정 저장</span></button>
					</div>
				</div>
			</form>
			<div class="filled_setting_table_part_box">
				<div class="title">
					낙첨시 지급 보너스 포인트
				</div>
				<div class="filled_setting_table_part">
					<div class="row">
						<div class="label">
							프리매치 단폴 낙첨 지급 보너스 포인트
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_lose_point_single_folder" class="ant-input ant-input-sm css-1x5bhkn" value="1"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							인플레이 단폴 낙첨 지급 보너스 포인트
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_lose_point_single_folder" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							미니게임 낙첨 지급 보너스 포인트
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="minigame_lose_point" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							프리매치 다폴 낙첨 지급 보너스 포인트
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_lose_point_many_folder" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							인플레이 다폴 낙첨 지급 보너스 포인트
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_lose_point_many_folder" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="filled_setting_table_part_box">
				<div class="title">
					페이백 이벤트
				</div>
				<div class="filled_setting_table_part">
					<div class="row">
						<div class="label">
							페이백 지급율
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="payback_rate" class="ant-input ant-input-sm css-1x5bhkn" value="5"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							페이백 최대 지급 포인트
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="payback_max_point" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">P</span></span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="filled_setting_table_part_box">
				<div class="title">
					충환전 보너스 카테고리 설정<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" style="margin-left: 10px; cursor: pointer;"><span>카테고리 설정</span></button>
				</div>
				<div class="filled_setting_table_part">
					<div class="row" style="width: 50%; border: none;">
						<div class="label">
							보너스 카테고리 사용 여부
						</div>
						<div class="value">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked setting_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="is_charge_point_category" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label><span style="margin-left: 10px;">(미사용시 아래의 충환전 보너스 적용, 사용시 아래의 보너스는 무시됨)</span>
						</div>
					</div>
				</div>
			</div>
			<div class="filled_setting_table_part_box">
				<div class="title">
					충전설정
				</div>
				<div class="filled_setting_table_part">
					<div class="row">
						<div class="label">
							충전 보너스 일일 최대 지급포인트<span class="desc">(0일 경우 제한없음)</span>
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="charge_bonus_daily_max_point" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">P</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							충전 보너스 일일 최대 지급횟수<span class="desc">(0일 경우 제한없음)</span>
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="charge_bonus_daily_max_count" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">회</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							충전보너스 1회 최대 포인트<span class="desc">(0일 경우 제한없음)</span>
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="charge_bonus_once_max_point" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">P</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							가입후 첫충전 지급포인트
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="first_charge_point_rate_after_join" class="ant-input ant-input-sm css-1x5bhkn" value="40"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							오늘환전시 매충 미지급
						</div>
						<div class="value">
							<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked setting_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="is_unpaid_per_charge_point" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							매충 지급포인트
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="per_charge_point_rate" class="ant-input ant-input-sm css-1x5bhkn" value="5"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							본인 첫충전 요일별-월
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="today_first_charge_point_rate_0" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							본인 첫충전 요일별-화
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="today_first_charge_point_rate_1" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							본인 첫충전 요일별-수
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="today_first_charge_point_rate_2" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							본인 첫충전 요일별-목
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="today_first_charge_point_rate_3" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							본인 첫충전 요일별-금
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="today_first_charge_point_rate_4" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							본인 첫충전 요일별-토
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="today_first_charge_point_rate_5" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							본인 첫충전 요일별-일
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="today_first_charge_point_rate_6" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="filled_setting_table_part_box">
				<div class="title">
					환전설정
					<div class="label">
						<div class="desc">
							 보너스 카테고리 미사용시 모든 롤링이 충족하지 못한 경우 환전신청에 제한됩니다
						</div>
					</div>
				</div>
				<div class="filled_setting_table_part">
					<div class="row">
						<div class="label">
							일일 최대 환전 신청 건수<span class="desc">(0일 경우 사이트설정에 따름)</span>
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="daily_exchange_request_max_count" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">건</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							일일 최대 환전 금액<span class="desc">(0일 경우 사이트설정에 따름)</span>
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="daily_exchange_max_amount" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">원</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							1회 최대 환전 신청 금액<span class="desc">(0일 경우 사이트설정에 따름)</span>
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="once_exchange_max_amount" class="ant-input ant-input-sm css-1x5bhkn" value="20000000"><span class="ant-input-group-addon">원</span></span></span>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="label">
							환전시 시간 간격 제한(분)<span class="desc">(0일 경우 사이트설정에 따름)</span>
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="withdrawal_time_limit" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">분</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							단폴 스포츠 롤링
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="exchange_single_folder_sports_roll_rate" class="ant-input ant-input-sm css-1x5bhkn" value="200"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							다폴 스포츠 롤링
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="exchange_many_folder_sports_roll_rate" class="ant-input ant-input-sm css-1x5bhkn" value="100"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							미니게임 롤링
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="exchange_minigame_sports_roll_rate" class="ant-input ant-input-sm css-1x5bhkn" value="200"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							카지노 롤링
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="exchange_casino_roll_rate" class="ant-input ant-input-sm css-1x5bhkn" value="200"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
					<div class="row ui_disabled">
						<div class="label">
							슬롯 롤링
						</div>
						<div class="value">
							<div class="error_wrapper">
								<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="exchange_slot_roll_rate" class="ant-input ant-input-sm css-1x5bhkn" value="200"><span class="ant-input-group-addon">%</span></span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="filled_setting_table_part_box">
				<div class="title">
					베팅 제한
				</div>
				<div class="filled_setting_table_part">
					<div class="column_row_wrap">
						<div class="row">
							<div class="label">
								단폴 프리매치 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_1foler_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="2000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								단폴 프리매치 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_1foler_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="6000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								2폴 프리매치 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_2foler_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								2폴 프리매치 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_2foler_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								3폴 프리매치 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_3foler_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								3폴 프리매치 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_3foler_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								4폴이상 프리매치 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_4foler_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								4폴이상 프리매치 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_4foler_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
					</div>
					<div class="column_row_wrap">
						<div class="row">
							<div class="label">
								단폴 인플레이 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_1foler_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="1000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								단폴 인플레이 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_1foler_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								2폴 인플레이 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_2foler_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="1000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								2폴 인플레이 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_2foler_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								3폴 인플레이 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_3foler_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="1000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								3폴 인플레이 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_3foler_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								4폴이상 인플레이 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_4foler_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="1000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								4폴이상 인플레이 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_4foler_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="3000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
					</div>
					<div class="column_row_wrap">
						<div class="row">
							<div class="label">
								미니게임 최대 베팅금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="minigame_max_bet" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								미니게임 최대 당첨금<span class="desc">(0일 경우 제한없음)</span>
							</div>
							<div class="value">
								<div class="error_wrapper">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="minigame_max_win" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="filled_setting_table_part_box">
					<div class="title">
						축 베팅 제한
					</div>
					<div class="filled_setting_table_part">
						<div class="column_row_wrap">
							<div class="row">
								<div class="label">
									프리매치 - 축베팅 제한
								</div>
								<div class="value">
									<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked setting_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="is_prematch_axis_bet" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 축베팅 제한 갯수
								</div>
								<div class="value">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_axis_bet_count" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">개</span></span></span>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 축베팅 제한 금액
								</div>
								<div class="value">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_axis_bet_amount" class="ant-input ant-input-sm css-1x5bhkn" value="2000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 제한 당첨금
								</div>
								<div class="value">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_axis_win_amount" class="ant-input ant-input-sm css-1x5bhkn" value="6000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
						<div class="column_row_wrap">
							<div class="row">
								<div class="label">
									인플레이 - 축베팅 제한
								</div>
								<div class="value">
									<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked setting_checkbox css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="is_inplay_axis_bet" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
								</div>
							</div>
							<div class="row">
								<div class="label">
									인플레이 - 축베팅 제한 갯수
								</div>
								<div class="value">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_axis_bet_count" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">개</span></span></span>
								</div>
							</div>
							<div class="row">
								<div class="label">
									인플레이 - 축베팅 제한 금액
								</div>
								<div class="value">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_axis_bet_amount" class="ant-input ant-input-sm css-1x5bhkn" value="2000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
							<div class="row">
								<div class="label">
									인플레이 - 제한 당첨금
								</div>
								<div class="value">
									<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_axis_win_amount" class="ant-input ant-input-sm css-1x5bhkn" value="6000000"><span class="ant-input-group-addon">원</span></span></span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="filled_setting_table_part_box">
					<div class="title">
						베팅
					</div>
					<div class="filled_setting_table_part">
						<div class="column_row_wrap">
							<div class="row">
								<div class="label">
									프리매치 - 최대폴더<span class="desc">(0일 경우 베팅설정에 따름)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_max_folder" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">폴더</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 최소폴더<span class="desc">(0일 경우 제한없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_min_folder" class="ant-input ant-input-sm css-1x5bhkn" value="1"><span class="ant-input-group-addon">폴더</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 단폴최소배당<span class="desc">(0일 경우 제한없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_1folder_min_odds" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 최소배당<span class="desc">(0일 경우 제한없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_min_odds" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 1폴 베팅차감<span class="desc">(0일 경우 차감없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_1folder_deduction" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 2폴 베팅차감<span class="desc">(0일 경우 차감없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_2folder_deduction" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									프리매치 - 3폴 베팅차감<span class="desc">(0일 경우 차감없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="prematch_3folder_deduction" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
						</div>
						<div class="column_row_wrap">
							<div class="row">
								<div class="label">
									인플레이 - 최대폴더<span class="desc">(0일 경우 베팅설정에 따름)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_max_folder" class="ant-input ant-input-sm css-1x5bhkn" value="10"><span class="ant-input-group-addon">폴더</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									인플레이 - 최소폴더<span class="desc">(0일 경우 제한없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_min_folder" class="ant-input ant-input-sm css-1x5bhkn" value="1"><span class="ant-input-group-addon">폴더</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									인플레이 - 최소배당<span class="desc">(0일 경우 제한없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_min_odds" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									인플레이 - 1폴 베팅차감<span class="desc">(0일 경우 차감없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="inplay_1folder_deduction" class="ant-input ant-input-sm css-1x5bhkn" value="0"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									최대 배당<span class="desc">(0일 경우 제한없음)</span>
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="max_odds" class="ant-input ant-input-sm css-1x5bhkn" value="50"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="filled_setting_table_part_box">
					<div class="title">
						베팅 보너스 (1.0 이상 보너스 배당 적용)
					</div>
					<div class="filled_setting_table_part">
						<div class="column_row_wrap">
							<div class="row">
								<div class="label">
									2폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_2folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.0"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									3폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_3folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.03"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									4폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_4folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.03"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
						</div>
						<div class="column_row_wrap">
							<div class="row">
								<div class="label">
									5폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_5folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.03"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									6폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_6folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.06"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									7폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_7folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.06"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
						</div>
						<div class="column_row_wrap">
							<div class="row">
								<div class="label">
									8폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_8folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.06"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									9폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_9folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.09"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="label">
									10폴더 보너스 배당
								</div>
								<div class="value">
									<div class="error_wrapper">
										<span class="ant-input-group-wrapper setting_input ant-input-group-wrapper-sm css-1x5bhkn"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input type="number" name="bonus_odds_10folder" class="ant-input ant-input-sm css-1x5bhkn" value="1.09"><span class="ant-input-group-addon">배당</span></span></span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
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