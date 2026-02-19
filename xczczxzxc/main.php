<?php
include_once('../xczczxzxc/admin_head.php'); 
?>
		<div class="admin_contents">
			
		<?php if($member['mb_level'] == 10) { ?> 
					<div class="content__wrapper intro_wrap content_intro_intro">
						<div class="table_box half">
							<div class="title">
								회원 머니 현황
							</div>
							<div class="table_content">
								<div class="ant-row row_cont css-1giduey">
									<div class="ant-col ant-col-12 css-1giduey" style="border-right: 1px solid rgb(0, 0, 0);"><span class="label">보유머니</span><span class="value blue"><?php
									$current = sql_fetch("SELECT SUM(mb_point) as mb_point,SUM(mb_money) as mb_money FROM g5_member WHERE mb_level < 9");
									echo number_format($current['mb_money']);
									$today = date("Y-m-d");
									$todayCharge = sql_fetch("SELECT SUM(충전금액) AS sum,count(*) as cnt FROM 입금 WHERE  상태='처리완료' AND disp_adm = 1 AND 신청일 BETWEEN '{$today} 00:00:00' AND '{$today} 23:59:59'");
									$todayExc = sql_fetch("SELECT SUM(출금액) AS sum,count(*) as cnt FROM 환전 WHERE 상태='처리완료' AND disp_adm = 1 AND  신청일 BETWEEN '{$today} 00:00:00' AND '{$today} 23:59:59'");
									
									$sports_bet = sql_fetch("SELECT COUNT(*) AS cnt,sum(betting_amt) as sum FROM betting_log WHERE bet_date BETWEEN '{$today} 00:00:00' AND '{$today} 23:59:59'");
									$casino_cnt = sql_fetch("SELECT COUNT(username) AS cnt FROM (SELECT username FROM casino_bet_info WHERE processed_at BETWEEN '{$today} 00:00:00' AND '{$today} 23:59:59' GROUP BY username) AS A");
									$casino_bet_amt = sql_fetch("SELECT  SUM(amount) as amt FROM casino_bet_info WHERE processed_at BETWEEN '{$today} 00:00:00' AND '{$today} 23:59:59'");
									?></span></div>
									<div class="ant-col ant-col-12 css-1giduey"><span class="label blue">오늘의 충전</span><span class="value"><span class="blue bold"><?=number_format($todayCharge['sum'])?></span><span class="blue"> / <?=number_format($todayCharge['cnt'])?></span></span>건</div>
								</div>
								<div class="ant-row row_cont css-1giduey">
									<div class="ant-col ant-col-12 css-1giduey" style="border-right: 1px solid rgb(0, 0, 0);"><span class="label">포인트</span><span class="value"><?=number_format($current['mb_point']);?></span></div>
									<div class="ant-col ant-col-12 css-1giduey"><span class="label red">오늘의 환전</span><span class="value"><span class="red"><?=number_format($todayExc['sum'])?></span><span class="blue"> / <?=number_format($todayExc['cnt'])?></span></span>건</div>
								</div>
							</div>
						</div>
						<div class="table_box half">
							<div class="title">
								남은 베팅 현황
							</div> 
							<div class="table_content">
								<div class="ant-row row_cont css-1giduey">
									<div class="ant-col ant-col-12 css-1giduey" style="border-right: 1px solid rgb(0, 0, 0);"><span class="label">진행된 베팅</span><span class="value"><span class="blue bold"><?=number_format($casino_bet_amt['amt']+$sports_bet['sum'])?></span><span class="blue bold"> /<?=$sports_bet['cnt']?></span></span>건</div>
									<div class="ant-col ant-col-12 css-1giduey"><span class="label blue">스포츠/미니게임 베팅</span><span class="value"><span class="blue bold"><?=number_format($sports_bet['sum'])?></span><span class="blue bold"> / <?=$sports_bet['cnt']?></span></span>건</div>
								</div>
								<div class="ant-row row_cont css-1giduey">
									<div class="ant-col ant-col-12 css-1giduey" style="border-right: 1px solid rgb(0, 0, 0);"></div>
									<div class="ant-col ant-col-12 css-1giduey"><span class="label">카지노 베팅</span><span class="value"><span class="blue bold"><?=number_format($casino_bet_amt['amt'])?></span><span class="blue bold"> / <?=$casino_cnt['cnt']?></span></span>명</div>
								</div>
							</div>
						</div>
						<div class="total_table_box">
							<div class="title_member_log">충/환전 현황</div>
							<div class="ant-table-wrapper table_member_log css-1giduey">
								<div class="ant-spin-nested-loading css-1giduey">
									<div class="ant-spin-container">
										<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
											<div class="ant-table-container">
												<div class="ant-table-content" style="overflow: auto hidden;">
													<table style="width: auto; min-width: 100%; table-layout: fixed;">
														<colgroup>
															<col style="width: 100px;">
															<col style="width: 130px;">
															<col style="width: 50px;">
															<col style="width: 100px;">
															<col style="width: 100px;">
															<col style="width: 100px;">
														</colgroup>
														<thead class="ant-table-thead">
															<tr>
																<th aria-label="날짜" class="ant-table-cell target_date ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="날짜" scope="col" rowspan="2" style="text-align: center;">
																	<div class="ant-table-column-sorters">
																		<span class="ant-table-column-title">날짜</span>
																	</div>
																</th>
																<th class="ant-table-cell ant-table-cell-ellipsis" title="본사" scope="colgroup" colspan="5" style="text-align: center;">본사</th>
															</tr>
															<tr>
																<th class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" title="일일 베팅유저" scope="col" style="text-align: center;">일일 베팅유저</th>
																<th class="ant-table-cell ant-table-cell-ellipsis" title="신규회원" scope="col" style="text-align: center;">신규회원</th>
																<th aria-label="충전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="충전" scope="col" style="text-align: center;">
																	<div class="ant-table-column-sorters">
																		<span class="ant-table-column-title">충전</span>
																	</div>
																</th>
																<th aria-label="환전" class="ant-table-cell ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="환전" scope="col" style="text-align: center;">
																	<div class="ant-table-column-sorters">
																		<span class="ant-table-column-title">환전</span>
																	</div>
																</th>
																<th aria-label="입출금 수익" class="ant-table-cell bg_yellow ant-table-cell-ellipsis ant-table-column-has-sorters" tabindex="0" title="입출금 수익" scope="col" style="text-align: center;">
																	<div class="ant-table-column-sorters">
																		<span class="ant-table-column-title">입출금 수익</span>
																	</div>
																</th>
															</tr>
														</thead>
														<tbody class="ant-table-tbody">
															<?php
															$start = $day = strtotime(date("Y-m-d",time()+86400));
															$end = strtotime(date("Y-m-01"));
															while($day > $end)
															{
																 $day = strtotime("-1 day",$day);
																 $daystr = date('Y-m-d', $day);
																 $sports_bet = sql_fetch("SELECT COUNT(*) AS cnt FROM betting_log WHERE bet_date BETWEEN '{$daystr} 00:00:00' AND '{$daystr} 23:59:59'");
																 $casino_bet = sql_fetch("SELECT COUNT(username) AS cnt FROM (SELECT username FROM casino_bet_info WHERE processed_at BETWEEN '{$daystr} 00:00:00' AND '{$daystr} 23:59:59' GROUP BY username) AS A");
																 $mb_open    = sql_fetch("SELECT COUNT(*) as cnt FROM g5_member WHERE mb_open_date = '{$daystr}'");
																 $deposit = sql_fetch("SELECT SUM(충전금액) AS cnt FROM 입금 WHERE disp_adm = 1 AND 상태='처리완료' AND  신청일 BETWEEN '{$daystr} 00:00:00' AND '{$daystr} 23:59:59'");
																 $withdraw = sql_fetch("SELECT SUM(출금액) AS cnt FROM 환전 WHERE disp_adm = 1 AND  상태='처리완료' AND 신청일 BETWEEN '{$daystr} 00:00:00' AND '{$daystr} 23:59:59'");
															?>
															<tr class="ant-table-row ant-table-row-level-0 bg_gray" data-row-key="1999-12-31T15:00:00+00:00">
																<td class="ant-table-cell target_date ant-table-cell-ellipsis" title="합계" style="text-align: center;"><?=date('Y-m-d', $day)?></td>
																<td class="ant-table-cell daily_bet_users ant-table-cell-ellipsis" style="text-align: center;">
																	<div class="tag_wrapper"><span class="ant-tag ant-tag-blue bet_count css-1giduey" style="margin: 0px;">전체 <?=$casino_bet['cnt'] + $sports_bet['cnt']?></span><span class="ant-tag ant-tag-geekblue bet_count css-1giduey" style="margin: 0px;">스포츠 <?=$sports_bet['cnt']?></span><span class="ant-tag ant-tag-gold bet_count css-1giduey" style="margin: 0px;">카지노 <?=$casino_bet['cnt']?></span></div>
																</td>
																<td class="ant-table-cell ant-table-cell-ellipsis" title="6" style="text-align: center;"><span><?=$mb_open['cnt']?></span></td>
																<td class="ant-table-cell ant-table-cell-ellipsis" title="36,860,000" style="text-align: center;"><span class="color_blue"><?=number_format($deposit['cnt'])?></span></td>
																<td class="ant-table-cell ant-table-cell-ellipsis" title="-4,710,000" style="text-align: center;"><span class="color_red">-<?=number_format($withdraw['cnt'])?></span></td>
																<td class="ant-table-cell bg_yellow ant-table-cell-ellipsis" title="32,150,000" style="text-align: center;"><span class="color_blue"><?=number_format($deposit['cnt'] -$withdraw['cnt']) ?></span></td>
																
															</tr>
															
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
					</div>
					
				<?php } ?>
				<div class="content__wrapper intro_wrap content_intro_intro">
					
					
					
					
					
					<div class="total_table_box">
						<?php if($member['mb_level'] == 10) { ?>
<iframe src="/xczczxzxc/deposit.php?iframedata=1&sfl=신청일&stx=<?=date("Y-m-d")?>" style="width:100%;height:200px;overflow:hidden;border:none"></iframe>
<iframe src="/xczczxzxc/withdraw.php?iframedata=1&sfl=신청일&stx=<?=date("Y-m-d")?>" style="width:100%;height:200px;overflow:hidden;border:none"></iframe>
<iframe src="/xczczxzxc/member.php?iframedata=1&sfl=mb_open_date&stx=<?=date("Y-m-d")?>" style="width:100%;height:200px;overflow:hidden;border:none" id="membersrc"></iframe></div>
						<?php } 
						if($member['mb_level'] == 9) { ?>
						<iframe src="/xczczxzxc/deposit.php?iframedata=1" style="width:100%;height:250px;overflow:hidden;border:none"></iframe>
						<iframe src="/xczczxzxc/withdraw.php?iframedata=1" style="width:100%;height:250px;overflow:hidden;border:none"></iframe>
						<iframe src="/xczczxzxc/member.php?iframedata=1" style="width:100%;height:250px;overflow:hidden;border:none" id="membersrc"></iframe></div>

						<?php } ?>
						
				</div>
			</div>
			<script>
				$(function () {
					$("#membersrc").on("click", function (e) {
						e.preventDefault();
						location.href='/xczczxzxc/member.php';
					});
				});
			</script>