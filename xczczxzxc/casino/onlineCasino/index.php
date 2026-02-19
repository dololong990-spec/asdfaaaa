<?php
include_once('../../../admin/admin_head.php'); 
?>
<div class="admin_contents">
	<div class="content__wrapper content_casino_onlineCasino">
		<div class="title-area">
			<div class="title">
				카지노 게임 설정
			</div>
		</div>
		<div class="content-area">
			<div class="ant-table-wrapper css-1x5bhkn">
				<div class="ant-spin-nested-loading css-1x5bhkn">
					<div class="ant-spin-container">
						<div class="ant-table ant-table-small ant-table-layout-fixed ant-table-scroll-horizontal">
							<div class="ant-table-container">
								<div class="ant-table-content" style="overflow: auto hidden;">
									<table style="width: auto; min-width: 100%; table-layout: fixed;">
									<colgroup><col style="width: 100px;"><col style="width: 70px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"><col style="width: 200px;"></colgroup>
									<thead class="ant-table-thead">
									<tr>
										<th class="ant-table-cell sort ant-table-cell-ellipsis" title="순서" scope="col" style="text-align: center;">
											순서
										</th>
										<th class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="No" scope="col" style="text-align: center;">
											No
										</th>
										<th class="ant-table-cell game_name ant-table-cell-ellipsis" title="테이블명" scope="col" style="text-align: center;">
											테이블명
										</th>
										<th class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="테이블ID" scope="col" style="text-align: center;">
											테이블ID
										</th>
										<th class="ant-table-cell is_public ant-table-cell-ellipsis" title="게임사용여부" scope="col" style="text-align: center;">
											게임사용여부
										</th>
										<th class="ant-table-cell is_maintenance ant-table-cell-ellipsis" title="게임 점검" scope="col" style="text-align: center;">
											게임 점검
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
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="1" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2064" style="text-align: center;">
											2064
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="에볼루션" style="text-align: center;">
											에볼루션
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="evolution" style="text-align: center;">
											evolution
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="2" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis ant-table-cell-row-hover" title="2001" style="text-align: center;">
											2001
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis ant-table-cell-row-hover" title="프라그마틱 라이브" style="text-align: center;">
											프라그마틱 라이브
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis ant-table-cell-row-hover" title="PragmaticPlay Live" style="text-align: center;">
											PragmaticPlay Live
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis ant-table-cell-row-hover" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="3" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2008" style="text-align: center;">
											2008
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="마이크로게이밍 플러스" style="text-align: center;">
											마이크로게이밍 플러스
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="MicroGaming Plus" style="text-align: center;">
											MicroGaming Plus
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="6" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2007" style="text-align: center;">
											2007
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="두윈" style="text-align: center;">
											두윈
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="Dowin" style="text-align: center;">
											Dowin
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="8" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2000" style="text-align: center;">
											2000
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="드림 게임" style="text-align: center;">
											드림 게임
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="DreamGame" style="text-align: center;">
											DreamGame
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="9" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2005" style="text-align: center;">
											2005
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="뱃게임즈TV" style="text-align: center;">
											뱃게임즈TV
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="Betgames.tv" style="text-align: center;">
											Betgames.tv
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="10" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2010" style="text-align: center;">
											2010
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="Vir2al" style="text-align: center;">
											Vir2al
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="vir2al" style="text-align: center;">
											vir2al
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="11" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2011" style="text-align: center;">
											2011
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="원터치 라이브" style="text-align: center;">
											원터치 라이브
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="onetouch-live" style="text-align: center;">
											onetouch-live
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="12" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2012" style="text-align: center;">
											2012
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="앱솔루트" style="text-align: center;">
											앱솔루트
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="absolute" style="text-align: center;">
											absolute
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="13" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2013" style="text-align: center;">
											2013
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="7 모조스" style="text-align: center;">
											7 모조스
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="7-mojos" style="text-align: center;">
											7-mojos
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="14" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2014" style="text-align: center;">
											2014
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="리우" style="text-align: center;">
											리우
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="liw" style="text-align: center;">
											liw
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="16" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2017" style="text-align: center;">
											2017
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="비보" style="text-align: center;">
											비보
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="vivo" style="text-align: center;">
											vivo
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="19" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2020" style="text-align: center;">
											2020
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="비트빌" style="text-align: center;">
											비트빌
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="bitville" style="text-align: center;">
											bitville
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="20" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2016" style="text-align: center;">
											2016
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="갤럭시스" style="text-align: center;">
											갤럭시스
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="galaxsys" style="text-align: center;">
											galaxsys
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="22" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2003" style="text-align: center;">
											2003
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="아시아 게이밍" style="text-align: center;">
											아시아 게이밍
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="Asia Gaming" style="text-align: center;">
											Asia Gaming
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
										</td>
									</tr>
									<tr class="ant-table-row ant-table-row-level-0" data-row-key="23" role="button" tabindex="0" aria-disabled="false" aria-roledescription="sortable" aria-describedby="DndDescribedBy-1" style="transition: transform 0ms linear 0s;">
										<td class="ant-table-cell sort ant-table-cell-ellipsis" style="text-align: center;">
											<div style="touch-action: none; cursor: move;">
												<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 3l0 18"></path><path d="M10 6l-3 -3l-3 3"></path><path d="M20 18l-3 3l-3 -3"></path><path d="M17 21l0 -18"></path></svg>
											</div>
										</td>
										<td class="ant-table-cell game_info_no ant-table-cell-ellipsis" title="2022" style="text-align: center;">
											2022
										</td>
										<td class="ant-table-cell game_name ant-table-cell-ellipsis" title="TV벳" style="text-align: center;">
											TV벳
										</td>
										<td class="ant-table-cell game_provider_id ant-table-cell-ellipsis" title="tvbet" style="text-align: center;">
											tvbet
										</td>
										<td class="ant-table-cell is_public ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="true" class="ant-switch css-1x5bhkn ant-switch-checked">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">사용</span><span class="ant-switch-inner-unchecked">사용안함</span></span></button>
										</td>
										<td class="ant-table-cell is_maintenance ant-table-cell-ellipsis" style="text-align: center;">
											<button type="button" role="switch" aria-checked="false" class="ant-switch game_switch css-1x5bhkn">
											<div class="ant-switch-handle">
											</div>
											<span class="ant-switch-inner"><span class="ant-switch-inner-checked">점검</span><span class="ant-switch-inner-unchecked">정상</span></span></button>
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
			<div id="DndDescribedBy-1" style="display: none;">
				 To pick up a draggable item, press the space bar. While dragging, use the arrow keys to move the item. Press space again to drop the item in its new position, or press escape to cancel.
			</div>
			<div id="DndLiveRegion-1" role="status" aria-live="assertive" aria-atomic="true" style="position: fixed; width: 1px; height: 1px; margin: -1px; border: 0px; padding: 0px; overflow: hidden; clip: rect(0px, 0px, 0px, 0px); clip-path: inset(100%); white-space: nowrap;">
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