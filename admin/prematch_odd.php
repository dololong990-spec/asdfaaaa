<?php
include_once("/var/www/toto/_/common.php");

$sql = "select * FROM sport_odds WHERE match_id = '{$match_id}'";
$result = sql_query($sql);
$match = "SELECT * FROM sports_data WHERE match_id = '{$match_id}'";
$match = sql_fetch($match);
?>

		<div tabindex="-1" class="ant-modal-wrap">
					

			<div role="dialog" aria-labelledby=":r15u:" aria-modal="true" class="css-1x5bhkn modal_prematch_inplay admin__modal" >
		<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
		</div>
		<div class="ant-modal-content">
			<button type="button" aria-label="Close" class="ant-modal-close" onclick=""><span class="ant-modal-close-x">
			<div class="close_modal_icon_box">
				<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" stroke="#000" stroke-width="2" d="M7,7 L17,17 M7,17 L17,7"></path></svg>
			</div>
			</span></button>
			<div class="ant-modal-header">
				<div class="ant-modal-title" id=":r15u:">
				</div>
			</div>
			<div class="ant-modal-body">
				<div class="title_box">
					<div class="label">
						<span>프리매치</span><span><?=$match['sport']?></span><img class="flag_img" src="<?=$match['cc_image']?>"><span style="margin-right: 20px;"><?=$match['league_name']?></span><span class="team_name">홈팀 - <?=$match['home_name']?></span><span class="team_name">원정팀 - <?=$match['away_name']?></span><span><?=$match['time']?></span><span>(게임번호 : <?=$match['match_id']?>)</span>
					</div>
					<div class="etc_button">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary filter_area_btn_refresh" onclick="location.reload()"><span>새로고침</span></button>
					</div>
				</div>
				<!-- <div class="add_form">
					<form class="ant-form ant-form-horizontal css-1x5bhkn form_wrapper">
						<div class="title">
							추가 마켓 등록
						</div>
						<div class="form_item">
							<div class="item_label">
								출력
							</div>
							<div class="item_value">
								<div class="error_wrapper">
									<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><span class="ant-checkbox ant-wave-target css-1x5bhkn ant-checkbox-checked"><input name="is_public" class="ant-checkbox-input" type="checkbox" value="1" checked=""><span class="ant-checkbox-inner"></span></span></label>
								</div>
							</div>
						</div>
						<div class="form_item">
							<div class="item_label">
								마켓 종류
							</div>
							<div class="item_value">
								<div class="error_wrapper">
									<div class="ant-select ant-select-sm css-1x5bhkn ant-select-single ant-select-show-arrow" name="market_info_no" style="width: 100px;">
										<div class="ant-select-selector">
											<span class="ant-select-selection-search"><input type="search" autocomplete="off" class="ant-select-selection-search-input" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="rc_select_100_list" aria-autocomplete="list" aria-controls="rc_select_100_list" readonly="" unselectable="on" value="" style="opacity: 0;" id="rc_select_100"></span><span class="ant-select-selection-placeholder">마켓 등록</span>
										</div>
										<span class="ant-select-arrow" unselectable="on" aria-hidden="true" style="user-select: none;"><span role="img" aria-label="down" class="anticon anticon-down ant-select-suffix"><svg viewBox="64 64 896 896" focusable="false" data-icon="down" width="1em" height="1em" fill="currentColor" aria-hidden="true"><path d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z"></path></svg></span></span>
									</div>
								</div>
							</div>
						</div>
						<div class="form_item">
							<div class="item_label">
								기준점
							</div>
							<div class="item_value">
								<div class="error_wrapper">
									<input name="base" placeholder="기준점" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0.0" style="width: 50px;">
								</div>
							</div>
						</div>
						<div class="form_item">
							<div class="item_label">
								배당
							</div>
							<div class="item_value">
								<div class="error_wrapper">
									<input name="odds.0" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0.0" style="width: 50px; margin-right: 2px;">
								</div>
								<div class="error_wrapper">
									<input name="odds.1" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="0.0" style="width: 50px; margin-right: 2px;">
								</div>
							</div>
							<span class="ant-tag ant-tag-cyan tag_label css-1x5bhkn">최종마진율</span><span class="ant-input-group-wrapper ant-input-group-wrapper-sm css-1x5bhkn" style="width: 80px;"><span class="ant-input-wrapper ant-input-group css-1x5bhkn"><input step="0.01" readonly="" class="ant-input ant-input-sm css-1x5bhkn" type="text" value="100"><span class="ant-input-group-addon">%</span></span></span>
						</div>
						<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>마켓 등록</span></button>
					</form>
					<form class="ant-form ant-form-horizontal css-1x5bhkn batch_score_wrap">
						<div class="batch_title">
							점수 일괄 적용
							<div class="desc">
								(점수 개별 선택한 목록이 없으면 현재 필터링된 전체 목록이 일괄 적용됩니다.)
							</div>
						</div>
						<div class="fieid_batch_score">
							<div class="error_wrapper">
								<input type="number" name="score1" class="ant-input ant-input-sm css-1x5bhkn" value="" style="width: 100px;">
							</div>
							<span>-</span>
							<div class="error_wrapper">
								<input type="number" name="score2" class="ant-input ant-input-sm css-1x5bhkn" value="" style="width: 100px;">
							</div>
						</div>
						<button type="submit" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green"><span>일괄 적용</span></button>
					</form>
				</div> -->
				<!-- <div class="filter_box">
					<div class="filter_area">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter active"><span>전체</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter"><span>풀타임</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter"><span>전반</span></button>
					</div>
					<div class="filter_area">
						<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter active"><span>전체 배당 보기</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter"><span>베팅 마켓만 보기</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm front_filter"><span>최근 배당 변경 보기</span></button>
					</div>
				</div> -->
				<div class="ant-table-wrapper css-1x5bhkn">
					<div class="ant-spin-nested-loading css-1x5bhkn">
						<div class="ant-spin-container">
							<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
								<div class="ant-table-container">
									<div class="ant-table-content" style="overflow: auto hidden;">
										<table style="width: auto; min-width: 100%; table-layout: fixed;">
										<colgroup>
										<col style="width: 200px;">
										<col style="width: 40px;">
										<col style="width: 100px;">
										<col style="width: 100px;">
										<col style="width: 620px;">
										<col style="width: 140px;">
										<col style="width: 100px;">
										<col style="width: 100px;">
										<col style="width: 120px;"></colgroup>
										<thead class="ant-table-thead">
										<tr>
											<th class="ant-table-cell market_name ant-table-cell-ellipsis" title="종류" scope="col" style="text-align: center;">
												종류
											</th>
											<th class="ant-table-cell is_public ant-table-cell-ellipsis" title="출력" scope="col" style="text-align: center;">
												출력
											</th>
											<th class="ant-table-cell is_manual ant-table-cell-ellipsis" title="수동" scope="col" style="text-align: center;">
												수동
											</th>
											<th class="ant-table-cell base ant-table-cell-ellipsis" title="기준점" scope="col" style="text-align: center;">
												기준점
											</th>
											<th class="ant-table-cell is_update ant-table-cell-ellipsis" scope="col" style="text-align: left;">
												<div class="is_update_th_wrapper">
													배당
												</div>
											</th>
											<th class="ant-table-cell update_date ant-table-cell-ellipsis" title="마지막배당변경시" scope="col" style="text-align: center;">
												마지막배당변경시
											</th>
											<th class="ant-table-cell ant-table-cell-ellipsis" title="베팅" scope="col" style="text-align: center;">
												베팅
											</th>
											<th class="ant-table-cell scores ant-table-cell-ellipsis" title="점수" scope="col" style="text-align: center;">
												점수
											</th>
											<th class="ant-table-cell ant-table-cell-ellipsis" title="관리" scope="col" style="text-align: center;">
												관리
											</th>
										</tr>
										</thead>
										<tbody class="ant-table-tbody">
										<?php 
										while($row = sql_fetch_array($result)){
											if($row['draw'] == 0){
												?>

										<tr class="ant-table-row ant-table-row-level-0 " data-row-key="<?=$row['idx']?>">
											<td class="ant-table-cell market_name ant-table-cell-ellipsis" title="<?=$row['market_name']?>" style="text-align: center;">
												<?=$row['market_name']?>
											</td>
											<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" <?=($row['display'])?"checked":""?> onchange="toggleOdds('<?=$row['idx']?>')"></label>
											</td>
											<td class="ant-table-cell is_manual ant-table-cell-ellipsis" style="text-align: center;">
												<label class="ant-checkbox-wrapper css-1x5bhkn"><input name="data.is_manual" <?=($row['is_manual'])?"checked":""?> class="ant-checkbox-input" type="checkbox" value="0"></label>
											</td>
											<td class="ant-table-cell base ant-table-cell-ellipsis" style="text-align: center;">
												<div class="base_item">
													<span class="ant-tag ant-tag-green base_tag_label css-1x5bhkn">기준점</span>
													<div class="error_wrapper">
														<input name="data.base" type="number" readonly="" class="ant-input ant-input-sm css-1x5bhkn" value="<?=($row['point'])?$row['point']:"0"?>" style="width: 80px; text-align: center;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell is_update ant-table-cell-ellipsis" style="text-align: left;">
												<div class="row_update_wrapper">
													<div class="update_item">
														<div class="update_wrap">
															<div class="score_box">
																<div class="score_item">
																	<span title="<?=$row['home_name']?>" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn"><?=getBetName($row['home_name'])?></span>
																	<div class="error_wrapper">
																		<input name="data.option_list.0.odds" id="odds_home_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" <?=($row['win'])?"readonly":""?> value="<?=$row['home']?>" style="width: 160px; text-align: center;">
																	</div>
																</div>
																<div class="score_item">
																	<span title="<?=$row['away_name']?>" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn"><?=getBetName($row['away_name'])?></span>
																	<div class="error_wrapper">
																		<input name="data.option_list.1.odds" id="odds_away_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" <?=($row['win'])?"readonly":""?> value="<?=$row['away']?>" style="width: 160px; text-align: center;">
																	</div>
																</div>
															</div>
														</div>
														<div class="btn_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" onclick="updateOdds('<?=$row['idx']?>')" <?=($row['win'])?"disabled":""?>><span>배당 변경</span></button>
														</div>
													</div>
												</div>
											</td>
											<td class="ant-table-cell update_date ant-table-cell-ellipsis" title="<?=$row['latest']?>" style="text-align: center;">
											<?=$row['latest']?>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" title="0 / 0" style="text-align: center;">
												0 / 0
											</td>
											<td class="ant-table-cell scores ant-table-cell-ellipsis" style="text-align: center;">
												<div class="scores_area">
													<div class="error_wrapper">
														<input name="data.1.scores.0" id="score_home_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="<?=($row['home_score'])?$row['home_score']:"0"?>" style="width: 50px;">
													</div>
													<div class="error_wrapper">
														<input name="data.1.scores.1" id="score_away_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="<?=($row['away_score'])?$row['away_score']:"0"?>" style="width: 50px;">
													</div>
												</div>
											</td>
											<td class="ant-table-cell ant-table-cell-ellipsis" style="text-align: center;">
												<div class="manage_box">
													<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" onclick="regScore('<?=$row['idx']?>')"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green" onclick="returnScore('<?=$row['idx']?>')"><span>적특</span></button>
												</div>
											</td>
										</tr>
												<?php
											} else {
												?>

												<tr class="ant-table-row ant-table-row-level-0 bg_red" data-row-key="<?=$row['idx']?>">
													<td class="ant-table-cell market_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="<?=$row['market_name']?>" style="text-align: center;">
														<?=$row['market_name']?>
													</td>
													<td class="ant-table-cell is_public ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
														<label class="ant-checkbox-wrapper ant-checkbox-wrapper-checked css-1x5bhkn"><input name="data.is_public" class="ant-checkbox-input" type="checkbox" value="1" <?=($row['display'])?"checked":""?> onchange="toggleOdds('<?=$row['idx']?>')"></label>
													</td>
													<td class="ant-table-cell is_manual ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
														<label class="ant-checkbox-wrapper css-1x5bhkn"><input name="data.is_manual" <?=($row['is_manual'])?"checked":""?> class="ant-checkbox-input" type="checkbox" value="1"></label>
													</td>
													<td class="ant-table-cell base ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
														-
													</td>
													<td class="ant-table-cell is_update ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: left;">
														<div class="row_update_wrapper">
															<div class="update_item">
																<div class="update_wrap">
																	<div class="score_box">
																		<div class="score_item">
																			<span title="<?=$row['home_name']?>" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn"><?=getBetName($row['home_name'])?></span>
																			<div class="error_wrapper">
																				<input name="data.option_list.0.odds" id="odds_home_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" <?=($row['win'])?"readonly":""?> value="<?=$row['home']?>" style="width: 160px; text-align: center;">
																			</div>
																		</div>
																		<div class="score_item">
																			<span title="<?=$row['draw_name']?>" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn"><?=getBetName($row['draw_name'])?></span>
																			<div class="error_wrapper">
																				<input name="data.option_list.1.odds" id="odds_draw_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" <?=($row['win'])?"readonly":""?> value="<?=$row['draw']?>" style="width: 160px; text-align: center;">
																			</div>
																		</div>
																		<div class="score_item">
																			<span title="<?=$row['away_name']?>" class="ant-tag ant-tag-geekblue name_tag css-1x5bhkn"><?=getBetName($row['away_name'])?></span>
																			<div class="error_wrapper">
																				<input name="data.option_list.2.odds" id="odds_away_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="<?=$row['away']?>" style="width: 160px; text-align: center;">
																			</div>
																		</div>
																	</div>
																</div>
																<div class="btn_box">
																	<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" onclick="updateOdds('<?=$row['idx']?>')" <?=($row['win'])?"disabled":""?>><span>배당 변경</span></button>
																</div>
															</div>
														</div>
													</td>
													<td class="ant-table-cell update_date ant-table-cell-ellipsis ant-table-cell-row-hover" title="<?=$row['latest']?>" style="text-align: center;">
													<?=$row['latest']?>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" title="0 / 0" style="text-align: center;">
														0 / 0
													</td>
													<td class="ant-table-cell scores ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
														<div class="scores_area">
															<div class="error_wrapper">
																<input name="data.1.scores.0" id="score_home_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="<?=($row['home_score'])?$row['home_score']:"0"?>" style="width: 50px;">
															</div>
															<div class="error_wrapper">
																<input name="data.1.scores.1" id="score_away_<?=$row['idx']?>" type="number" class="ant-input ant-input-sm css-1x5bhkn" value="<?=($row['away_score'])?$row['away_score']:"0"?>" style="width: 50px;">
															</div>
														</div>
													</td>
													<td class="ant-table-cell ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
														<div class="manage_box">
															<button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_blue" onclick="regScore('<?=$row['idx']?>')"><span>결과등록</span></button><button type="button" class="ant-btn css-1x5bhkn ant-btn-primary ant-btn-sm btn_green" onclick="returnScore('<?=$row['idx']?>')"><span>적특</span></button>
														</div>
													</td>
												</tr>
												<?php
											}
										?>
										
										<?php
										} 
										?>
										
										
										
										
										
										
										
										
										
										
										
										
										
										</tbody>
										</table>
									</div>
								</div>
							</div>
							
						</div>
					</div>
				</div>
			</div>
			<div class="ant-modal-footer">
			</div>
		</div>
		<div tabindex="0" aria-hidden="true" style="width: 0px; height: 0px; overflow: hidden; outline: none;">
		</div>
	</div>

</div><div id="ui-datepicker-div" class="ui-datepicker ui-widget ui-widget-content ui-helper-clearfix ui-corner-all"></div>