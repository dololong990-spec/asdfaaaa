<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_setting_admin">
		<div class="title-area">
			<div class="title">
				관리자관리
			</div>
		</div>
		<div class="content-area">
			<div class="content_button_area">
				<div class="btn_area">
					<button type="button" class="ant-btn css-1x5bhkn ant-btn-default ant-btn-sm content_button green"><span>관리자 생성</span></button>
				</div>
			</div>
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell user_id ant-table-cell-ellipsis" title="아이디" scope="col" style="text-align: center;">
											아이디
										</th>
										<th class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="닉네임" scope="col" style="text-align: center;">
											닉네임
										</th>
										<th class="ant-table-cell reg_date ant-table-cell-ellipsis" title="계정 생성일" scope="col" style="text-align: center;">
											계정 생성일
										</th>
										<th class="ant-table-cell user_type ant-table-cell-ellipsis" title="권한" scope="col" style="text-align: center;">
											권한
										</th>
										<th class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="접속 IP" scope="col" style="text-align: center;">
											접속 IP
										</th>
										<th class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="비밀번호 변경" scope="col" style="text-align: center;">
											비밀번호 변경
										</th>
										<th class="ant-table-cell ant-table-cell-ellipsis" title="관리" scope="col" style="text-align: center;">
											관리
										</th>
									</tr>
									</thead>
									<tbody class="ant-table-tbody">
									<tr aria-hidden="true" class="ant-table-measure-row" style="height: 0px; font-size: 0px;">
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
										<td style="padding: 0px; border: 0px; height: 0px;">
											<div style="height: 0px; overflow: hidden;">
												&nbsp;
											</div>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="261">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="261" style="text-align: center;">
											261
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="ryadmin" style="text-align: center;">
											ryadmin
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="ryadmin" style="text-align: center;">
											ryadmin
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-23 15:02" style="text-align: center;">
											24-02-23 15:02
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="258">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="258" style="text-align: center;">
											258
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xxadmin" style="text-align: center;">
											xxadmin
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="xxadmin" style="text-align: center;">
											xxadmin
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-17 20:07" style="text-align: center;">
											24-02-17 20:07
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="255">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="255" style="text-align: center;">
											255
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="todn10" style="text-align: center;">
											todn10
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="todn10" style="text-align: center;">
											todn10
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-16 15:23" style="text-align: center;">
											24-02-16 15:23
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="일반관리자" style="text-align: center;">
											일반관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" style="text-align: center;">
											<input class="ant-input ant-input-sm css-1x5bhkn" type="text" value="" style="width: 150px; border-color: rgb(153, 153, 153);">
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" style="text-align: center;">
											<input class="ant-input ant-input-sm css-1x5bhkn" type="text" value="" style="width: 150px; border-color: rgb(153, 153, 153);">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(63, 173, 247); border-color: rgb(63, 173, 247); border-radius: 3px; font-weight: bold; margin-right: 4px;"><span>삭제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(63, 173, 247); border-color: rgb(63, 173, 247); border-radius: 3px; font-weight: bold;"><span>변경</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="254">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="254" style="text-align: center;">
											254
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="일반관리자" style="text-align: center;">
											일반관리자
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="일반관리자" style="text-align: center;">
											일반관리자
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-16 14:55" style="text-align: center;">
											24-02-16 14:55
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="일반관리자" style="text-align: center;">
											일반관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" style="text-align: center;">
											<input class="ant-input ant-input-sm css-1x5bhkn" type="text" value="" style="width: 150px; border-color: rgb(153, 153, 153);">
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" style="text-align: center;">
											<input class="ant-input ant-input-sm css-1x5bhkn" type="text" value="" style="width: 150px; border-color: rgb(153, 153, 153);">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(63, 173, 247); border-color: rgb(63, 173, 247); border-radius: 3px; font-weight: bold; margin-right: 4px;"><span>삭제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(63, 173, 247); border-color: rgb(63, 173, 247); border-radius: 3px; font-weight: bold;"><span>변경</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="245">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="245" style="text-align: center;">
											245
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="ppadmin" style="text-align: center;">
											ppadmin
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="ppadmin" style="text-align: center;">
											ppadmin
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14 16:55" style="text-align: center;">
											24-02-14 16:55
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="242">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="242" style="text-align: center;">
											242
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="knadmin" style="text-align: center;">
											knadmin
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="knadmin" style="text-align: center;">
											knadmin
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-02-14 13:18" style="text-align: center;">
											24-02-14 13:18
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="227">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="227" style="text-align: center;">
											227
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="adminj" style="text-align: center;">
											adminj
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="adminj" style="text-align: center;">
											adminj
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-31 17:19" style="text-align: center;">
											24-01-31 17:19
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="188">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="188" style="text-align: center;">
											188
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis ant-table-cell-row-hover" title="gnadmin" style="text-align: center;">
											gnadmin
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis ant-table-cell-row-hover" title="gnadmin" style="text-align: center;">
											gnadmin
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="24-01-29 14:31" style="text-align: center;">
											24-01-29 14:31
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis ant-table-cell-row-hover" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis ant-table-cell-row-hover" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis ant-table-cell-row-hover" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="184">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="184" style="text-align: center;">
											184
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="topadmin" style="text-align: center;">
											topadmin
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="topadmin" style="text-align: center;">
											topadmin
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-27 17:42" style="text-align: center;">
											24-01-27 17:42
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="148">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="148" style="text-align: center;">
											148
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="etest0" style="text-align: center;">
											etest0
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="etest0" style="text-align: center;">
											etest0
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-23 13:45" style="text-align: center;">
											24-01-23 13:45
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="129">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="129" style="text-align: center;">
											129
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="55test" style="text-align: center;">
											55test
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="55test" style="text-align: center;">
											55test
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-23 13:25" style="text-align: center;">
											24-01-23 13:25
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="128">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="128" style="text-align: center;">
											128
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="44test" style="text-align: center;">
											44test
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="44test" style="text-align: center;">
											44test
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-23 13:25" style="text-align: center;">
											24-01-23 13:25
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="127">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="127" style="text-align: center;">
											127
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="33test" style="text-align: center;">
											33test
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="33test" style="text-align: center;">
											33test
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-23 13:24" style="text-align: center;">
											24-01-23 13:24
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="126">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="126" style="text-align: center;">
											126
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="22test" style="text-align: center;">
											22test
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="22test" style="text-align: center;">
											22test
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-23 13:24" style="text-align: center;">
											24-01-23 13:24
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" style="text-align: center;">
											<input class="ant-input ant-input-sm css-1x5bhkn" type="text" value="" style="width: 150px; border-color: rgb(153, 153, 153);">
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" style="text-align: center;">
											<input class="ant-input ant-input-sm css-1x5bhkn" type="text" value="" style="width: 150px; border-color: rgb(153, 153, 153);">
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(63, 173, 247); border-color: rgb(63, 173, 247); border-radius: 3px; font-weight: bold; margin-right: 4px;"><span>삭제</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm" style="background-color: rgb(63, 173, 247); border-color: rgb(63, 173, 247); border-radius: 3px; font-weight: bold;"><span>변경</span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="125">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="125" style="text-align: center;">
											125
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="11test" style="text-align: center;">
											11test
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="11test" style="text-align: center;">
											11test
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-23 13:24" style="text-align: center;">
											24-01-23 13:24
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="124">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="124" style="text-align: center;">
											124
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="dtest0" style="text-align: center;">
											dtest0
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="dtest0" style="text-align: center;">
											dtest0
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-21 22:17" style="text-align: center;">
											24-01-21 22:17
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="123">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="123" style="text-align: center;">
											123
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="ctest0" style="text-align: center;">
											ctest0
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="ctest0" style="text-align: center;">
											ctest0
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-21 22:17" style="text-align: center;">
											24-01-21 22:17
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="122">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="122" style="text-align: center;">
											122
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="btest0" style="text-align: center;">
											btest0
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="btest0" style="text-align: center;">
											btest0
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-21 22:17" style="text-align: center;">
											24-01-21 22:17
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="121">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="121" style="text-align: center;">
											121
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="atest0" style="text-align: center;">
											atest0
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="atest0" style="text-align: center;">
											atest0
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-21 22:17" style="text-align: center;">
											24-01-21 22:17
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="110">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="110" style="text-align: center;">
											110
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin11" style="text-align: center;">
											admin11
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="admin11" style="text-align: center;">
											admin11
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-21 15:45" style="text-align: center;">
											24-01-21 15:45
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="108">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="108" style="text-align: center;">
											108
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="sktest1" style="text-align: center;">
											sktest1
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="sktest1" style="text-align: center;">
											sktest1
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-20 12:41" style="text-align: center;">
											24-01-20 12:41
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="102">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="102" style="text-align: center;">
											102
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="xpfl777" style="text-align: center;">
											xpfl777
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="테리777" style="text-align: center;">
											테리777
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="24-01-19 17:09" style="text-align: center;">
											24-01-19 17:09
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1">
										<td class="ant-table-cell user_info_no ant-table-cell-ellipsis" title="1" style="text-align: center;">
											1
										</td>
										<td class="ant-table-cell user_id ant-table-cell-ellipsis" title="admin" style="text-align: center;">
											admin
										</td>
										<td class="ant-table-cell user_nickname ant-table-cell-ellipsis" title="어드민" style="text-align: center;">
											어드민
										</td>
										<td class="ant-table-cell reg_date ant-table-cell-ellipsis" title="23-07-31 18:26" style="text-align: center;">
											23-07-31 18:26
										</td>
										<td class="ant-table-cell user_type ant-table-cell-ellipsis" title="슈퍼관리자" style="text-align: center;">
											슈퍼관리자
										</td>
										<td class="ant-table-cell allow_ip ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell user_passwd ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
										<td class="ant-table-cell ant-table-cell-ellipsis" title="권한없음" style="text-align: center;">
											권한없음
										</td>
									</tr>
									</tbody>
									</table>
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