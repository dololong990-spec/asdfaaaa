<script src="/js/sweetalert.min.js"></script>
<script src="/js/kan.js"></script>
<script src="/m/js/bett_prematch.js" defer></script>
<link href="/m/css/toto.css" rel="stylesheet">

<form name="frm" method="post" onsubmit="return false;">	
<input type="hidden" name="DS" value="">
<input type="hidden" name="game_type" value="">
	
<div id="Wrap">
	<div id="ContainerSub">		
		<div id="ContainerSubInner">					
			<div class="Content">			

<div class="loader" style="margin-top: 250px; position: absolute; z-index: 100; width: 100%; display: none;">
	<img src="/m/img/game/toto/loader.gif">
</div>

<div class="ContentLeft mob-sports-container">		
	<div class="game-type-container">
		<div class="game-type-box active">
			<div class="img-box">
				<img src="/m/img/game/toto/all.png">
			</div>
			<p class="sports-name">
				전체
			</p>
		</div>
		<div class="game-type-box">
			<div class="img-box">
				<img src="/m/img/game/toto/soccer.png">
			</div>
			<p class="sports-name">
				축구
			</p>
		</div>
		<div class="game-type-box">
			<div class="img-box">
				<img src="/m/img/game/toto/basketball.png">
			</div>
			<p class="sports-name">
				농구
			</p>
		</div>
		<div class="game-type-box">
			<div class="img-box">
				<img src="/m/img/game/toto/icehockey.png">
			</div>
			<p class="sports-name">
				아이스하키
			</p>
		</div>		
	</div>

	<div class="virtual-nav-box">
		<ul class="league-list">
			<li class="active">Premiership</li>
			<li class="">Euro Cup</li>
			<li class="">World Cup</li>
			<li class="">Superleague</li>
		</ul>
	</div>

	<div class="virtual-game-frame-box">
		<iframe id="vframe1" class="m-vr-iframe" src="https://vet3.net/video?q=high&amp;player=1&amp;autostart=true&amp;title=Premiership" frameborder="0" scrolling="no" allowfullscreen></iframe>
	</div>
										 
					<div class="BoxA">
													
						<div id="prematch">							
							
							<!--보너스 배당-->
							<div class="prematch_div">
							
								<div class="league_div">
									<img class="league_img" src="/m/img/game/toto/22792.gif">
									<span class="league_name">★보너스배당★ 1.30 이하 배당 제외</span>
								</div>
								
								<div class="game_div g_item" id="tr_777" data-item="777" data-fi="777">
																				
									<!-- 분류 -->

									<div class="game_tit"><span class="black">보너스</span></div>
									<div class="game_name">
										<input type="hidden" id="timechk_777" value="9999999999">								
									</div>	

									
																		
									<div id="tw_777" class="bonus_div" onclick="Bett(&#39;w&#39;, 777)">
										
										<span id="777_w">♣ 3폴더 이상 조합 ♣</span>
										<span class="odds">1.03</span>
										<input type="checkbox" name="bett[w_777]" id="w_777" class="bet_chk" value="1.03">
										<input type="checkbox" name="c_divd[777]" id="cc_777" value="1.03|1.05|1.07" style="display:none;">
										
									</div>
																			
									<div id="tt_777" class="bonus_div " onclick="Bett(&#39;t&#39;, 777);" style="margin-top: 5px;margin-left: 2px;">
									
										<span id="777_t">♣ 5폴더 이상 조합 ♣</span>
										<span class="odds">1.05</span>
										<input type="checkbox" name="bett[t_777]" id="t_777" class="bet_chk" value="1.05">
																					
									</div>									
											
									<div id="tl_777" class="bonus_div" onclick="Bett(&#39;l&#39;, 777);" style="margin-top: 5px;margin-left: 2px;">
										
										<span id="777_l">♣ 7폴더 이상 조합 ♣</span>
										<span class="odds">1.07</span>
										<input type="checkbox" name="bett[l_777]" id="l_777" class="bet_chk" value="1.07">
										
									</div>
								</div>								
								
							</div>														
							<!--@보너스 배당@-->
							
							<div class="g_item prematch_div" data-item="1" data-major=""><div class="g_item league_div" data-item="1" data-major="">
												<img class="sport_img" src="/m/img/game/toto/1.png">
												<img class="league_img" src="/m/img/game/toto/35704.gif">
												<span class="league_name">Europe Friendlies</span>
												<span class="gtime">02월 21일 00:00</span>
											</div>												
										<div class="game_div g_item " id="tr_121924" data-item="1" data-major="" data-kind="1" data-sort="1" data-fi="151250564">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Red">승무패</span></div>
											<div class="game_name">	
												<input type="hidden" id="timechk_121924" value="1708441200">					
											</div>	
											
											<!--win-->
											<div id="tw_121924" class="bet_div" onclick="Bett(&#39;w&#39;, 121924)">							
											
												<span id="h_121924" class="Left">모스 FK</span>												
																									<span class="Right odds">5.50</span>
												<input type="checkbox" name="bett[w_121924]" id="w_121924" class="bet_chk" value="5.50">
												<input type="checkbox" name="c_divd[121924]" id="cc_121924" value="5.50|4.75|1.40" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121924" class="game_tie bet_div" onclick="Bett(&#39;t&#39;, 121924);">
												
													<input type="checkbox" name="bett[t_121924]" id="t_121924" class="bet_chk" value="4.75">
													<span class="odds">4.75</span>
																								
												</div>
												
																																							
											<!--lost-->
											<div id="tl_121924" class="bet_div" onclick="Bett(&#39;l&#39;, 121924);">
												
												<span class="Left odds">1.40</span>
												<span id="a_121924" class="Right">바이킹 FK</span>		
																									<input type="checkbox" name="bett[l_121924]" id="l_121924" class="bet_chk" value="1.40">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item " id="tr_121990" data-item="1" data-major="" data-kind="2" data-sort="1" data-fi="151250564">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Sky">핸디캡</span></div>
											<div class="game_name">	
											
												<input type="hidden" id="timechk_121990" value="1708441200">
												
											</div>	
											
											<!--win-->
											<div id="tw_121990" class="bet_div" onclick="Bett(&#39;w&#39;, 121990)">							
											
												<span id="h_121990" class="Left">모스 FK</span>												
																									<span class="Right odds">1.80</span>
												<input type="checkbox" name="bett[w_121990]" id="w_121990" class="bet_chk" value="1.80">
												<input type="checkbox" name="c_divd[121990]" id="cc_121990" value="1.80|+1.5|2.00" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121990" class="game_tie bet_div not_click">
													
													<span class="odds">+1.5</span>
													<input type="hidden" id="t_121990" value="+1.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121990" class="bet_div" onclick="Bett(&#39;l&#39;, 121990);">
												
												<span class="Left odds">2.00</span>
												<span id="a_121990" class="Right">바이킹 FK</span>		
																									<input type="checkbox" name="bett[l_121990]" id="l_121990" class="bet_chk" value="2.00">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item " id="tr_121989" data-item="1" data-major="" data-kind="3" data-sort="1" data-fi="151250564">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Green1">언오버</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121989" value="1708441200">
												
											</div>	
											
											<!--win-->
											<div id="tw_121989" class="bet_div" onclick="Bett(&#39;w&#39;, 121989)">							
											
												<span id="h_121989" class="Left">모스 FK <font color="#7272ff">[언더]</font></span>												
																									<span class="Right odds">2.50</span>
												<input type="checkbox" name="bett[w_121989]" id="w_121989" class="bet_chk" value="2.50">
												<input type="checkbox" name="c_divd[121989]" id="cc_121989" value="2.50|2.5|1.30" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121989" class="game_tie bet_div not_click">
													
													<span class="odds">2.5</span>
													<input type="hidden" id="t_121989" value="2.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121989" class="bet_div" onclick="Bett(&#39;l&#39;, 121989);">
												
												<span class="Left odds">1.30</span>
												<span id="a_121989" class="Right"><font color="#f41c59">[오버]</font> 바이킹 FK</span>		
																									<input type="checkbox" name="bett[l_121989]" id="l_121989" class="bet_chk" value="1.30">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
									</div><div class="g_item prematch_div" data-item="1" data-major=""><div class="g_item league_div" data-item="1" data-major="">
												<img class="sport_img" src="/m/img/game/toto/1.png">
												<img class="league_img" src="/m/img/game/toto/1090.gif">
												<span class="league_name">AFC Cup</span>
												<span class="gtime">02월 21일 01:00</span>
											</div>												
										<div class="game_div g_item " id="tr_121668" data-item="1" data-major="" data-kind="1" data-sort="1" data-fi="151248057">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Red">승무패</span></div>
											<div class="game_name">	
											
																							
												<input type="hidden" id="timechk_121668" value="1708444800">
												
											</div>	
											
											<!--win-->
											<div id="tw_121668" class="bet_div" onclick="Bett(&#39;w&#39;, 121668)">							
											
												<span id="h_121668" class="Left">알카흐라바 FC</span>												
																									<span class="Right odds">2.00</span>
												<input type="checkbox" name="bett[w_121668]" id="w_121668" class="bet_chk" value="2.00">
												<input type="checkbox" name="c_divd[121668]" id="cc_121668" value="2.00|2.90|3.60" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121668" class="game_tie bet_div" onclick="Bett(&#39;t&#39;, 121668);">
												
													<input type="checkbox" name="bett[t_121668]" id="t_121668" class="bet_chk" value="2.90">
													<span class="odds">2.90</span>
																								
												</div>
												
																																							
											<!--lost-->
											<div id="tl_121668" class="bet_div" onclick="Bett(&#39;l&#39;, 121668);">
												
												<span class="Left odds">3.60</span>
												<span id="a_121668" class="Right">알 아헤드 SC</span>		
																									<input type="checkbox" name="bett[l_121668]" id="l_121668" class="bet_chk" value="3.60">
												
											</div>
											
											
										
										</div>
														 
																					
										<div class="game_div g_item " id="tr_121996" data-item="1" data-major="" data-kind="2" data-sort="1" data-fi="151248057">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Sky">핸디캡</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121996" value="1708444800">
												
											</div>	
											
											<!--win-->
											<div id="tw_121996" class="bet_div" onclick="Bett(&#39;w&#39;, 121996)">							
											
												<span id="h_121996" class="Left">알카흐라바 FC</span>												
																									<span class="Right odds">2.10</span>
												<input type="checkbox" name="bett[w_121996]" id="w_121996" class="bet_chk" value="2.10">
												<input type="checkbox" name="c_divd[121996]" id="cc_121996" value="2.10|-0.5|1.70" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121996" class="game_tie bet_div not_click">
													
													<span class="odds">-0.5</span>
													<input type="hidden" id="t_121996" value="-0.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121996" class="bet_div" onclick="Bett(&#39;l&#39;, 121996);">
												
												<span class="Left odds">1.70</span>
												<span id="a_121996" class="Right">알 아헤드 SC</span>		
																									<input type="checkbox" name="bett[l_121996]" id="l_121996" class="bet_chk" value="1.70">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item " id="tr_121992" data-item="1" data-major="" data-kind="3" data-sort="1" data-fi="151248057">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Green1">언오버</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121992" value="1708444800">
												
											</div>	
											
											<!--win-->
											<div id="tw_121992" class="bet_div" onclick="Bett(&#39;w&#39;, 121992)">							
											
												<span id="h_121992" class="Left">알카흐라바 FC <font color="#7272ff">[언더]</font></span>												
																									<span class="Right odds">2.03</span>
												<input type="checkbox" name="bett[w_121992]" id="w_121992" class="bet_chk" value="2.03">
												<input type="checkbox" name="c_divd[121992]" id="cc_121992" value="2.03|2.0|1.77" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121992" class="game_tie bet_div not_click">
													
													<span class="odds">2.0</span>
													<input type="hidden" id="t_121992" value="2.0">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121992" class="bet_div" onclick="Bett(&#39;l&#39;, 121992);">
												
												<span class="Left odds">1.77</span>
												<span id="a_121992" class="Right"><font color="#f41c59">[오버]</font> 알 아헤드 SC</span>		
																									<input type="checkbox" name="bett[l_121992]" id="l_121992" class="bet_chk" value="1.77">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>

										<!-- 분석 -->
											<div class="analysis">												
												<span class="multi_game_toggle_flus" onclick="multi_game_toggle(&quot;151248057&quot;)">+ 2 더보기</span> 													
											</div> 
														 
																					
										<div class="game_div g_item2 " id="tr_121991" data-item="1" data-major="" data-kind="5" data-sort="2" data-fi="151248057">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Blue1">홈승+언오버</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121991" value="1708444800">
												
											</div>	
											
											<!--win-->
											<div id="tw_121991" class="bet_div" onclick="Bett(&#39;w&#39;, 121991)">							
											
												<span id="h_121991" class="Left">알카흐라바 FC <font color="#7272ff">[홈언더]</font></span>												
																									<span class="Right odds">4.00</span>
												<input type="checkbox" name="bett[w_121991]" id="w_121991" class="bet_chk" value="4.00">
												<input type="checkbox" name="c_divd[121991]" id="cc_121991" value="4.00|2.5|3.75" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121991" class="game_tie bet_div not_click">
													
													<span class="odds">2.5</span>
													<input type="hidden" id="t_121991" value="2.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121991" class="bet_div" onclick="Bett(&#39;l&#39;, 121991);">
												
												<span class="Left odds">3.75</span>
												<span id="a_121991" class="Right"><font color="#f41c59">[홈오버]</font> 알카흐라바 FC</span>		
																									<input type="checkbox" name="bett[l_121991]" id="l_121991" class="bet_chk" value="3.75">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item2 " id="tr_121993" data-item="1" data-major="" data-kind="5" data-sort="3" data-fi="151248057">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Black">원정승+언오버</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121993" value="1708444800">
												
											</div>	
											
											<!--win-->
											<div id="tw_121993" class="bet_div" onclick="Bett(&#39;w&#39;, 121993)">							
											
												<span id="h_121993" class="Left">알 아헤드 SC <font color="#7272ff">[원언더]</font></span>												
																									<span class="Right odds">6.50</span>
												<input type="checkbox" name="bett[w_121993]" id="w_121993" class="bet_chk" value="6.50">
												<input type="checkbox" name="c_divd[121993]" id="cc_121993" value="6.50|2.5|7.50" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121993" class="game_tie bet_div not_click">
													
													<span class="odds">2.5</span>
													<input type="hidden" id="t_121993" value="2.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121993" class="bet_div" onclick="Bett(&#39;l&#39;, 121993);">
												
												<span class="Left odds">7.50</span>
												<span id="a_121993" class="Right"><font color="#f41c59">[원오버]</font> 알 아헤드 SC</span>		
																									<input type="checkbox" name="bett[l_121993]" id="l_121993" class="bet_chk" value="7.50">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
									</div>	 
																					
									<div class="g_item prematch_div" data-item="6" data-major="Y"><div class="g_item league_div" data-item="6" data-major="Y">
												<img class="sport_img" src="/m/img/game/toto/6.png">
												<img class="league_img" src="/m/img/game/toto/33173.gif">
												<span class="league_name" style="color:#2dca3f">KHL</span>
												<span class="gtime">02월 21일 01:10</span>
											</div>												
										<div class="game_div g_item " id="tr_121591" data-item="6" data-major="Y" data-kind="1" data-sort="1" data-fi="34334d1">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Red">승무패</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121591" value="1708445400">
												
											</div>	
											
											<!--win-->
											<div id="tw_121591" class="bet_div" onclick="Bett(&#39;w&#39;, 121591)">							
											
												<span id="h_121591" class="Left">민스크</span>												
																									<span class="Right odds">2.03</span>
												<input type="checkbox" name="bett[w_121591]" id="w_121591" class="bet_chk" value="2.03">
												<input type="checkbox" name="c_divd[121591]" id="cc_121591" value="2.03|3.76|2.85" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121591" class="game_tie bet_div" onclick="Bett(&#39;t&#39;, 121591);">
												
													<input type="checkbox" name="bett[t_121591]" id="t_121591" class="bet_chk" value="3.76">
													<span class="odds">3.76</span>
																								
												</div>
												
																																							
											<!--lost-->
											<div id="tl_121591" class="bet_div" onclick="Bett(&#39;l&#39;, 121591);">
												
												<span class="Left odds">2.85</span>
												<span id="a_121591" class="Right">니즈네캄스크</span>		
																									<input type="checkbox" name="bett[l_121591]" id="l_121591" class="bet_chk" value="2.85">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
												<span class="multi_game_toggle" onclick="multi_game_toggle(&quot;34334d1&quot;)">+ 5</span> 													
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item " id="tr_121590" data-item="6" data-major="Y" data-kind="2" data-sort="1" data-fi="34334d1">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Sky">핸디캡</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121590" value="1708445400">
												
											</div>	
											
											<!--win-->
											<div id="tw_121590" class="bet_div" onclick="Bett(&#39;w&#39;, 121590)">							
											
												<span id="h_121590" class="Left">민스크</span>												
																									<span class="Right odds">2.10</span>
												<input type="checkbox" name="bett[w_121590]" id="w_121590" class="bet_chk" value="2.10">
												<input type="checkbox" name="c_divd[121590]" id="cc_121590" value="2.10|-0.5|1.70" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121590" class="game_tie bet_div not_click">
													
													<span class="odds">-0.5</span>
													<input type="hidden" id="t_121590" value="-0.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121590" class="bet_div" onclick="Bett(&#39;l&#39;, 121590);">
												
												<span class="Left odds">1.70</span>
												<span id="a_121590" class="Right">니즈네캄스크</span>		
																									<input type="checkbox" name="bett[l_121590]" id="l_121590" class="bet_chk" value="1.70">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item " id="tr_121589" data-item="6" data-major="Y" data-kind="3" data-sort="1" data-fi="34334d1">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Green1">언오버</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121589" value="1708445400">
												
											</div>	
											
											<!--win-->
											<div id="tw_121589" class="bet_div" onclick="Bett(&#39;w&#39;, 121589)">							
											
												<span id="h_121589" class="Left">민스크 <font color="#7272ff">[언더]</font></span>												
																									<span class="Right odds">1.98</span>
												<input type="checkbox" name="bett[w_121589]" id="w_121589" class="bet_chk" value="1.98">
												<input type="checkbox" name="c_divd[121589]" id="cc_121589" value="1.98|5|1.82" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121589" class="game_tie bet_div not_click">
													
													<span class="odds">5</span>
													<input type="hidden" id="t_121589" value="5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121589" class="bet_div" onclick="Bett(&#39;l&#39;, 121589);">
												
												<span class="Left odds">1.82</span>
												<span id="a_121589" class="Right"><font color="#f41c59">[오버]</font> 니즈네캄스크</span>		
																									<input type="checkbox" name="bett[l_121589]" id="l_121589" class="bet_chk" value="1.82">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item2 " id="tr_121592" data-item="6" data-major="Y" data-kind="5" data-sort="2" data-fi="34334d1">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Blue1">홈승+언오버</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121592" value="1708445400">
												
											</div>	
											
											<!--win-->
											<div id="tw_121592" class="bet_div" onclick="Bett(&#39;w&#39;, 121592)">							
											
												<span id="h_121592" class="Left">민스크 <font color="#7272ff">[홈언더]</font></span>												
																									<span class="Right odds">4.40</span>
												<input type="checkbox" name="bett[w_121592]" id="w_121592" class="bet_chk" value="4.40">
												<input type="checkbox" name="c_divd[121592]" id="cc_121592" value="4.40|4.5|2.63" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121592" class="game_tie bet_div not_click">
													
													<span class="odds">4.5</span>
													<input type="hidden" id="t_121592" value="4.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121592" class="bet_div" onclick="Bett(&#39;l&#39;, 121592);">
												
												<span class="Left odds">2.63</span>
												<span id="a_121592" class="Right"><font color="#f41c59">[홈오버]</font> 민스크</span>		
																									<input type="checkbox" name="bett[l_121592]" id="l_121592" class="bet_chk" value="2.63">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item2 " id="tr_121588" data-item="6" data-major="Y" data-kind="5" data-sort="3" data-fi="34334d1">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Black">원정승+언오버</span></div>
											<div class="game_name">	
											
																								
												<input type="hidden" id="timechk_121588" value="1708445400">
												
											</div>	
											
											<!--win-->
											<div id="tw_121588" class="bet_div" onclick="Bett(&#39;w&#39;, 121588)">							
											
												<span id="h_121588" class="Left">니즈네캄스크 <font color="#7272ff">[원언더]</font></span>												
																									<span class="Right odds">5.70</span>
												<input type="checkbox" name="bett[w_121588]" id="w_121588" class="bet_chk" value="5.70">
												<input type="checkbox" name="c_divd[121588]" id="cc_121588" value="5.70|4.5|3.67" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121588" class="game_tie bet_div not_click">
													
													<span class="odds">4.5</span>
													<input type="hidden" id="t_121588" value="4.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121588" class="bet_div" onclick="Bett(&#39;l&#39;, 121588);">
												
												<span class="Left odds">3.67</span>
												<span id="a_121588" class="Right"><font color="#f41c59">[원오버]</font> 니즈네캄스크</span>		
																									<input type="checkbox" name="bett[l_121588]" id="l_121588" class="bet_chk" value="3.67">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item2 " id="tr_121587" data-item="6" data-major="Y" data-kind="5" data-sort="4" data-fi="34334d1">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Pick">무+언오버</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121587" value="1708445400">
												
											</div>	
											
											<!--win-->
											<div id="tw_121587" class="bet_div" onclick="Bett(&#39;w&#39;, 121587)">							
											
												<span id="h_121587" class="Left">민스크 <font color="#7272ff">[무언더]</font></span>												
																									<span class="Right odds">6.40</span>
												<input type="checkbox" name="bett[w_121587]" id="w_121587" class="bet_chk" value="6.40">
												<input type="checkbox" name="c_divd[121587]" id="cc_121587" value="6.40|4.5|9.00" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121587" class="game_tie bet_div not_click">
													
													<span class="odds">4.5</span>
													<input type="hidden" id="t_121587" value="4.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121587" class="bet_div" onclick="Bett(&#39;l&#39;, 121587);">
												
												<span class="Left odds">9.00</span>
												<span id="a_121587" class="Right"><font color="#f41c59">[무오버]</font> 니즈네캄스크</span>		
																									<input type="checkbox" name="bett[l_121587]" id="l_121587" class="bet_chk" value="9.00">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item2 " id="tr_121586" data-item="6" data-major="Y" data-kind="9" data-sort="3" data-fi="34334d1">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Sky">1P핸디캡</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121586" value="1708445400">
												
											</div>	
											
											<!--win-->
											<div id="tw_121586" class="bet_div" onclick="Bett(&#39;w&#39;, 121586)">							
											
												<span id="h_121586" class="Left">민스크</span>												
																									<span class="Right odds">1.69</span>
												<input type="checkbox" name="bett[w_121586]" id="w_121586" class="bet_chk" value="1.69">
												<input type="checkbox" name="c_divd[121586]" id="cc_121586" value="1.69|0|2.05" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121586" class="game_tie bet_div not_click">
													
													<span class="odds">0</span>
													<input type="hidden" id="t_121586" value="0">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121586" class="bet_div" onclick="Bett(&#39;l&#39;, 121586);">
												
												<span class="Left odds">2.05</span>
												<span id="a_121586" class="Right">니즈네캄스크</span>		
																									<input type="checkbox" name="bett[l_121586]" id="l_121586" class="bet_chk" value="2.05">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
											</div> 
										
										</div>
														 
																					
										<div class="game_div g_item2 " id="tr_121585" data-item="6" data-major="Y" data-kind="9" data-sort="4" data-fi="34334d1">
										
											<!-- 분류 -->
											<div class="game_tit"><span class="Green1">1P언오버</span></div>
											<div class="game_name">	
											
																									
												<input type="hidden" id="timechk_121585" value="1708445400">
												
											</div>	
											
											<!--win-->
											<div id="tw_121585" class="bet_div" onclick="Bett(&#39;w&#39;, 121585)">							
											
												<span id="h_121585" class="Left">민스크 <font color="#7272ff">[언더]</font></span>												
																									<span class="Right odds">1.70</span>
												<input type="checkbox" name="bett[w_121585]" id="w_121585" class="bet_chk" value="1.70">
												<input type="checkbox" name="c_divd[121585]" id="cc_121585" value="1.70|1.5|2.04" style="display:none;">
													
											</div>
											
											<!--tie-->
																							
												<div id="tt_121585" class="game_tie bet_div not_click">
													
													<span class="odds">1.5</span>
													<input type="hidden" id="t_121585" value="1.5">
													
												</div>											
												  
																																							
											<!--lost-->
											<div id="tl_121585" class="bet_div" onclick="Bett(&#39;l&#39;, 121585);">
												
												<span class="Left odds">2.04</span>
												<span id="a_121585" class="Right"><font color="#f41c59">[오버]</font> 니즈네캄스크</span>		
																									<input type="checkbox" name="bett[l_121585]" id="l_121585" class="bet_chk" value="2.04">
												
											</div>
											
											<!-- 분석 -->
											<div class="analysis">												
																									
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

<div class="bet-slip-btn"><div class="cart-box"><img src="/m/img/game/toto/cart.png"><div class="slip-count"><span id="bettcnt">0</span></div></div></div>

<div class="p-dialog-mask p-component-overlay p-component-overlay-enter p-dialog-bottom p-betting" style="display:none;z-index: 1101;">
	<div class="p-dialog p-component p-ripple-disabled bet-slip-modal" role="dialog" aria-labelledby="pv_id_6_header" aria-modal="true" pv_id_7="">
		<span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>
		<!---->
		<div class="p-dialog-content">
			<div class="header-box">
				<p>
					배팅카트
				</p>
				<img class="close-img" src="/m/img/game/toto/bet_close.png">
			</div>
			<div>
				<div class="slip-list-container">
					<div id="chkd"></div>
					<div class="empty-box">
						<img src="/m/img/game/toto/empty_cart.png">
						<p class="empty-text">
							카트가 비어있어요!
						</p>
					</div>
				</div>
				<div class="amount-info-cotainer">
					<div class="amount-info-box">
						<div class="amount-info-row">
							<span class="label">보유머니</span><span class="balance-text" style="color:#fff">0 원</span>
						</div>
						<div class="amount-info-row">
							<span class="label">최소 배팅금액</span><span style="color:#fff">5,000 원</span>
						</div>
						<div class="amount-info-row">
							<span class="label">최대 배팅금액</span><span style="color:#fff">2,000,000 원</span>
						</div>
						<div class="amount-info-row">
							<span class="label">최대 당첨금액</span><span style="color:#fff">10,000,000 원</span>
						</div>
						<div class="bet-info-container">
							<div class="bet-info-box">
								<div>
									<input type="text" name="divd" id="divd" value="0.00" size="12" readonly="" class="Ipt CartIpt" style="color:#fff;border:none;background: #ff0000 !important;">
									<input type="text" name="divd2" id="divd2" value="0.00" readonly="" style="display:none">
								</div>
								<div class="label">
									총 배당
								</div>
							</div>
							<div class="bet-info-box">
								<div>
									<input type="text" name="eprice" id="eprice" value="0" class="Ipt CartIpt" readonly="" style="width:90px;color:#fff;border:none;background: #ff0000 !important;">
								</div>
								<div class="label">
									예상 적중금액
								</div>
							</div>
						</div>
					</div>
					<div class="amount-box">
						<span>
						<input type="text" pattern="[0-9]+([,][0-9]+)*" inputmode="numeric" maxlength="10" name="price" id="price" value="0" size="10" class="Ipt CartIpt" onfocus="this.select()" onkeyup="Account2(this.value)" onkeydown="javascript: if(event.keyCode == 13) { CheckForm(&#39;bett&#39;); return false;}" style="width:175px;font-size: 30px;padding: 20px;border: none;background: #f5f5f5 !important;" readonly="">원	
						</span>
						<img src="/m/img/game/toto/delete_circle.png" onclick="resetCoin();">
					</div>
					<div class="amount-btn-box">
						<button onclick="selChk(5000)">+5천</button>
						<button onclick="selChk(10000)">+1만</button>
						<button onclick="selChk(30000)">+3만</button>
						<button onclick="selChk(50000)">+5만</button>
						<button onclick="selChk(100000)">+10만</button>
						<button onclick="selChk(500000)">+50만</button>
						<button onclick="selChk(1000000)">+100만</button>
						<button onclick="maxBet(2000000,10000000);">MAX</button>
					</div>
				</div>
				<div class="keypad-container">
					<div class="keypad-box" onClick="number(1)">
						1
					</div>
					<div class="keypad-box" onClick="number(2)">
						2
					</div>
					<div class="keypad-box" onClick="number(3)">
						3
					</div>
					<div class="keypad-box" onClick="number(4)">
						4
					</div>
					<div class="keypad-box" onClick="number(5)">
						5
					</div>
					<div class="keypad-box" onClick="number(6)">
						6
					</div>
					<div class="keypad-box"onClick="number(7)">
						7
					</div>
					<div class="keypad-box" onClick="number(8)">
						8
					</div>
					<div class="keypad-box" onClick="number(9)">
						9
					</div>
					<div class="keypad-box" onClick="calc()">
						<img src="/m/img/game/toto/left_c.png">
					</div>
					<div class="keypad-box" onClick="number(0)">
						0
					</div>
					<div class="keypad-box submit">
						완료
					</div>
				</div>
			</div>
		</div>
		<script src="/m/js/calc.js"></script>
		<span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>
	</div>
</div>

</form>

<script type="text/javascript">
//뒤로가기시 새로고침
window.onpageshow = function(event) {
	if (event.persisted) {
		document.location.reload();
	}
};

$(document).ready(function(){
	$(".window .close").click(function (e) {//분석 닫기  			
		e.preventDefault();//링크 기본동작은 작동하지 않도록 한다.
		$("#mask, .window").hide();  
	});       	
	$("#mask").click(function () {//닫기 
		$(this).hide();  
		$(".window").hide();  
	});    
	$('.loader').hide();
	$('.ContentLeft').show();
});

//prematch.js에도 사용되는 전역변수
var max_point = "10000000"; //레벨별 최대베팅 상한가
var mb_point = "0"; 	
if(!mb_point) mb_point = 0;
else mb_point = parseInt(mb_point);	
var max_rate = 100;

function CheckForm(smt){
	var fn = document.frm;
	var price = parseInt(notComma(fn.price.value));
	var eprice = parseInt(notComma(fn.eprice.value));
	var min = parseInt(5000);
	var max = parseInt(2000000); //레벨별 베팅금액
	var max2 = parseInt(max_point); //레벨별 최대베팅 상한가
	var totalcnt = document.getElementById("bettcnt").innerHTML;
	var divd = parseFloat(document.getElementById("divd").value);
	
	if(!price) price = 0;
	if(totalcnt == 0){
		alert('선택된 경기가 존재하지 않습니다.\n경기부터 선택해 주시기 바랍니다.'); return false;
	}else if(price < min){
		alert('최소 베팅금액은 5,000 원입니다.'); return false;
	}else if(max < price){
		alert('최대 베팅금액은 2,000,000 원입니다.'); return false;
	}else if(max2 < eprice){
		alert('최대 베팅 상한가는 10,000,000 원입니다.\n예상 적중금을 낮추어 주시기 바랍니다.'); return false;
	}else if(eprice < 0){
		alert('베팅 상한가가 잘못 되었습니다.\n새로고침 후 다시 베팅해주시기 바랍니다.'); return false;			
	}else if(totalcnt < 1){			
		alert('최소 배팅갯수는 1개 초과입니다.'); return false;			
	}else if(10 < totalcnt){			
		alert('최대 배팅갯수는 10개 미만입니다.'); return false;			
	}else if( 100 < divd ){			
		alert('최대 베팅가능배당은 100배 미만입니다.'); return false;			
	}else if(mb_point < price){
		alert('베팅금액보다 보유머니가 작습니다.\n다시 확인해 주시기 바랍니다.'); return false;
	}else if(odds_checking() == 'change'){//배당체크				
		alert('배당이 변경된 경기가 있습니다.\n확인을 누르시면 새로운정보로 업데이트 됩니다.'); return false;
	}else if(totalcnt == 1){
		if(!confirm('단폴더 베팅시 5% 배당이 하락됩니다.\n이대로 진행 하시겠습니까?'))
			return false;
	}        

	var conmsg = "";
	conmsg = "실시간게임을 제외한 경우 베팅 후 15분이내에 취소가 가능합니다.\n정말 베팅하시겠습니까?";
	
	if(confirm(conmsg) == false){
	
		 return false;
	
	}else{
		if(fn.DS.value == ""){					
			$.ajax({//토큰생성								
				type:'POST',
				cache : false, 
				async : false,
				url: './get_token.php',         
				dataType:'json',
				success: function(r){
					fn.token.value = r.token;
				},
				error : function(xhr, status, error) {
					console.log("토큰 에러발생");
					console.log("code:"+xhr.status+"\n"+"message:"+xhr.responseText+"\n"+"error:"+error);
				}
			});
			fn.DS.value = 'Bett_prematch';
			fn.action = '../db_save.php';
			fn.submit();
			document.getElementById("betbtn").style.display='none';				
			
		}		
	};
}
	
//차트
function wrapWindowByMask(){	
	//화면의 높이와 너비를 구한다.
	var maskHeight = $(document).height();  
	var maskWidth = $(window).width();  
	//마스크의 높이와 너비를 화면 것으로 만들어 전체 화면을 채운다.
	$("#mask").css({"width":maskWidth,"height":maskHeight});  
	//윈도우 띄운다.
	$("#mask").fadeTo("slow", 0.6);  
	$(".window").fadeIn("slow");	
}

function openChart( no, flag, item ){		
	wrapWindowByMask();		
	$('#score_loading').show();
	$('.window').width('894px');
	$('#scoreIframe').width('894px');		
	if(flag == '888'){
		$('#scoreIframe').attr('style', 'margin-top:-99px');
		$('#scoreIframe').height('764px');
		$('#scoreIframe').attr('src', 'https://st-cdn001.akamaized.net/peachco/ko/4/match/'+no);
	}else{	
		$('#scoreIframe').attr('style', 'margin-top:-35px');
		$('#scoreIframe').height('700px');			
		switch(item){
			case '1':
				$('#scoreIframe').attr('src', 'http://sports.named.com/soccer/lineup.html?game_id='+no);
				break;				
			case '2':
				$('#scoreIframe').attr('src', 'http://sports.named.com/baseball/new_lineup.html?gidx='+no);
				break;
			case '3':
				$('.window').width('1125px');
				$('#scoreIframe').width('1125px');
				$('#scoreIframe').attr('src', 'http://sports.named.com/basketball/lineup.html?game_id='+no);
				break;
		}
		
	}
	$('#scoreIframe').load(function(){ $('#score_loading').fadeOut(); });		
}
	
//bet_slip 체크
$(window).scroll(function(){
	if(document.getElementById("ANIMATE").checked == false){
		/*
		if($(window).scrollTop() < 200){
			$('#divMenu').animate({top:"200px" },{queue: false, duration: 0});
		}else{
			$('#divMenu').animate({top:$(window).scrollTop()+"px" },{queue: false, duration: 0});
		}
		*/
		
		$('#divMenu').animate({top:$(window).scrollTop()+"px" },{queue: false, duration: 0});			
	}
});  

//종목선택
function g_item_sel(item){			
				$('.g_item2').hide();
					
	$('.g_item').each(function(){ 	
		if( $(this).data('item') == '777' ) return true; //보너스는 패스			
		if( (item == 'hot' && $(this).data('major') == 'Y') 
			|| item == $(this).data('item')
			|| item == 'all'){ 
			$(this).show();
		}else 
			$(this).hide();
	});						
	
	//선택 다중게임 열기
	var chk_tr;
	$('.cart_seq').each(function(){			
		chk_tr = $('#tr_' + $(this).val());				
		if( chk_tr.is(':visible') == false 
			&& ((item == 'hot' && chk_tr.data('major') == 'Y') 
			|| item == chk_tr.data('item')
			|| item == 'all')){			
			multi_game_toggle(chk_tr.data('fi'));
		}
	});	
}

//다중게임
function multi_game_toggle(fi){
	$('.g_item2').each(function(){ 		
		if( $(this).data('fi') == fi ) 
			$(this).css('display', 'block');
			$('.multi_game_toggle_flus').css('display', 'none');
	});
}

//전체열기 닫기
function all_game_toggle(ele){
	if( $(ele).text() == '전체펼침'){
		$('.g_item2').css('display', 'block');			
		$(ele).text('전체닫기')
	}else{
		$('.g_item2').css('display', 'none');			
		$(ele).text('전체펼침')
	}
}

//게임마감
_bet_auto.start([{"seq":"121924","stime":"1708441200"},{"seq":"121990","stime":"1708441200"},{"seq":"121989","stime":"1708441200"},{"seq":"121668","stime":"1708444800"},{"seq":"121996","stime":"1708444800"},{"seq":"121992","stime":"1708444800"},{"seq":"121991","stime":"1708444800"},{"seq":"121993","stime":"1708444800"},{"seq":"121669","stime":"1708444800"},{"seq":"121925","stime":"1708444800"},{"seq":"121926","stime":"1708444800"},{"seq":"121591","stime":"1708445400"},{"seq":"121590","stime":"1708445400"},{"seq":"121589","stime":"1708445400"},{"seq":"121592","stime":"1708445400"},{"seq":"121588","stime":"1708445400"},{"seq":"121587","stime":"1708445400"},{"seq":"121586","stime":"1708445400"},{"seq":"121585","stime":"1708445400"},{"seq":"121593","stime":"1708446600"},{"seq":"121594","stime":"1708446600"},{"seq":"121599","stime":"1708446600"},{"seq":"121598","stime":"1708446600"},{"seq":"121600","stime":"1708446600"},{"seq":"121597","stime":"1708446600"},{"seq":"121596","stime":"1708446600"},{"seq":"121595","stime":"1708446600"},{"seq":"121606","stime":"1708446600"},{"seq":"121605","stime":"1708446600"},{"seq":"121603","stime":"1708446600"},{"seq":"121604","stime":"1708446600"},{"seq":"121602","stime":"1708446600"},{"seq":"121607","stime":"1708446600"},{"seq":"121601","stime":"1708446600"},{"seq":"121608","stime":"1708446600"},{"seq":"121615","stime":"1708446600"},{"seq":"121612","stime":"1708446600"},{"seq":"121613","stime":"1708446600"},{"seq":"121614","stime":"1708446600"},{"seq":"121616","stime":"1708446600"},{"seq":"121609","stime":"1708446600"},{"seq":"121610","stime":"1708446600"},{"seq":"121611","stime":"1708446600"},{"seq":"121670","stime":"1708446600"},{"seq":"121671","stime":"1708446600"},{"seq":"121672","stime":"1708446600"},{"seq":"121674","stime":"1708446600"},{"seq":"121673","stime":"1708446600"},{"seq":"121675","stime":"1708448400"},{"seq":"121676","stime":"1708448400"},{"seq":"121677","stime":"1708448400"},{"seq":"121679","stime":"1708448400"},{"seq":"121678","stime":"1708448400"},{"seq":"121680","stime":"1708448400"},{"seq":"121681","stime":"1708448400"},{"seq":"121682","stime":"1708448400"},{"seq":"121683","stime":"1708448400"},{"seq":"121684","stime":"1708448400"},{"seq":"121997","stime":"1708448400"},{"seq":"122002","stime":"1708448400"},{"seq":"122003","stime":"1708448400"},{"seq":"121933","stime":"1708448400"},{"seq":"122004","stime":"1708448400"},{"seq":"121927","stime":"1708448400"},{"seq":"122006","stime":"1708448400"},{"seq":"121930","stime":"1708448400"},{"seq":"121929","stime":"1708448400"},{"seq":"121928","stime":"1708448400"},{"seq":"121685","stime":"1708448400"},{"seq":"121686","stime":"1708448400"},{"seq":"121687","stime":"1708448400"},{"seq":"121689","stime":"1708448400"},{"seq":"121688","stime":"1708448400"},{"seq":"122000","stime":"1708452000"},{"seq":"122008","stime":"1708452000"},{"seq":"122007","stime":"1708452000"},{"seq":"121931","stime":"1708452000"},{"seq":"122010","stime":"1708452000"},{"seq":"121690","stime":"1708454700"},{"seq":"121691","stime":"1708454700"},{"seq":"121692","stime":"1708454700"},{"seq":"121693","stime":"1708455600"},{"seq":"122011","stime":"1708455600"},{"seq":"121934","stime":"1708457400"},{"seq":"121946","stime":"1708457400"},{"seq":"121694","stime":"1708457400"},{"seq":"121696","stime":"1708457400"},{"seq":"121695","stime":"1708457400"},{"seq":"121697","stime":"1708457400"},{"seq":"121698","stime":"1708457400"},{"seq":"121699","stime":"1708457400"},{"seq":"121700","stime":"1708457400"},{"seq":"121701","stime":"1708457400"},{"seq":"121702","stime":"1708457400"},{"seq":"121703","stime":"1708457400"},{"seq":"121704","stime":"1708457400"},{"seq":"121705","stime":"1708457400"},{"seq":"121706","stime":"1708458300"},{"seq":"121707","stime":"1708458300"},{"seq":"121708","stime":"1708458300"},{"seq":"121710","stime":"1708458300"},{"seq":"121709","stime":"1708458300"},{"seq":"121711","stime":"1708458300"},{"seq":"121712","stime":"1708458300"},{"seq":"121713","stime":"1708458300"},{"seq":"121714","stime":"1708458300"},{"seq":"121715","stime":"1708458300"},{"seq":"121716","stime":"1708458300"},{"seq":"121717","stime":"1708458300"},{"seq":"121718","stime":"1708458300"},{"seq":"121720","stime":"1708458300"},{"seq":"121719","stime":"1708458300"},{"seq":"121721","stime":"1708458300"},{"seq":"121722","stime":"1708458300"},{"seq":"121723","stime":"1708458300"},{"seq":"121725","stime":"1708458300"},{"seq":"121724","stime":"1708458300"},{"seq":"121726","stime":"1708458300"},{"seq":"121727","stime":"1708458300"},{"seq":"121728","stime":"1708458300"},{"seq":"121729","stime":"1708458300"},{"seq":"121730","stime":"1708458300"},{"seq":"121731","stime":"1708458300"},{"seq":"121732","stime":"1708458300"},{"seq":"121733","stime":"1708458300"},{"seq":"121735","stime":"1708458300"},{"seq":"121734","stime":"1708458300"},{"seq":"121736","stime":"1708458300"},{"seq":"121737","stime":"1708458300"},{"seq":"121738","stime":"1708458300"},{"seq":"121739","stime":"1708458300"},{"seq":"121740","stime":"1708458300"},{"seq":"121741","stime":"1708458300"},{"seq":"121742","stime":"1708458300"},{"seq":"121743","stime":"1708458300"},{"seq":"121744","stime":"1708458300"},{"seq":"121745","stime":"1708458300"},{"seq":"121746","stime":"1708458300"},{"seq":"121747","stime":"1708458300"},{"seq":"121748","stime":"1708458300"},{"seq":"121749","stime":"1708458300"},{"seq":"121750","stime":"1708458300"},{"seq":"121751","stime":"1708458300"},{"seq":"121752","stime":"1708458300"},{"seq":"121753","stime":"1708458300"},{"seq":"121754","stime":"1708458300"},{"seq":"121755","stime":"1708458300"},{"seq":"121756","stime":"1708458300"},{"seq":"121757","stime":"1708458300"},{"seq":"121758","stime":"1708458300"},{"seq":"121759","stime":"1708458300"},{"seq":"121760","stime":"1708458300"},{"seq":"121761","stime":"1708458300"},{"seq":"121762","stime":"1708458300"},{"seq":"121763","stime":"1708458300"},{"seq":"121764","stime":"1708458300"},{"seq":"121765","stime":"1708458300"},{"seq":"121766","stime":"1708458300"},{"seq":"121767","stime":"1708458300"},{"seq":"121768","stime":"1708458300"},{"seq":"121769","stime":"1708458300"},{"seq":"121770","stime":"1708458300"},{"seq":"121771","stime":"1708458300"},{"seq":"121772","stime":"1708458300"},{"seq":"121773","stime":"1708458300"},{"seq":"121774","stime":"1708458300"},{"seq":"121775","stime":"1708458300"},{"seq":"121776","stime":"1708458300"},{"seq":"121777","stime":"1708458300"},{"seq":"121778","stime":"1708458300"},{"seq":"121779","stime":"1708458300"},{"seq":"121780","stime":"1708458300"},{"seq":"121781","stime":"1708458300"},{"seq":"121782","stime":"1708458300"},{"seq":"121783","stime":"1708458300"},{"seq":"121784","stime":"1708458300"},{"seq":"121785","stime":"1708458300"},{"seq":"121786","stime":"1708458300"},{"seq":"121787","stime":"1708458300"},{"seq":"121788","stime":"1708458300"},{"seq":"121789","stime":"1708458300"},{"seq":"121790","stime":"1708458300"},{"seq":"121791","stime":"1708458300"},{"seq":"121792","stime":"1708458300"},{"seq":"121793","stime":"1708458300"},{"seq":"121794","stime":"1708458300"},{"seq":"121795","stime":"1708458300"},{"seq":"121796","stime":"1708458300"},{"seq":"121797","stime":"1708458300"},{"seq":"121798","stime":"1708458300"},{"seq":"121799","stime":"1708458300"},{"seq":"121800","stime":"1708458300"},{"seq":"121801","stime":"1708458300"},{"seq":"121802","stime":"1708458300"},{"seq":"121803","stime":"1708458300"},{"seq":"121804","stime":"1708458300"},{"seq":"121805","stime":"1708458300"},{"seq":"121806","stime":"1708458300"},{"seq":"121807","stime":"1708458300"},{"seq":"121808","stime":"1708458300"},{"seq":"121809","stime":"1708458300"},{"seq":"121810","stime":"1708458300"},{"seq":"121811","stime":"1708458300"},{"seq":"121812","stime":"1708458300"},{"seq":"121813","stime":"1708458300"},{"seq":"121814","stime":"1708458300"},{"seq":"121815","stime":"1708458300"},{"seq":"121816","stime":"1708458300"},{"seq":"121818","stime":"1708458300"},{"seq":"121817","stime":"1708458300"},{"seq":"121819","stime":"1708458300"},{"seq":"121820","stime":"1708458300"},{"seq":"121821","stime":"1708458300"},{"seq":"121822","stime":"1708458300"},{"seq":"121823","stime":"1708458300"},{"seq":"121824","stime":"1708458300"},{"seq":"121825","stime":"1708459200"},{"seq":"121826","stime":"1708459200"},{"seq":"121827","stime":"1708459200"},{"seq":"121828","stime":"1708459200"},{"seq":"121829","stime":"1708459200"},{"seq":"121830","stime":"1708459200"},{"seq":"121831","stime":"1708459200"},{"seq":"121832","stime":"1708459200"},{"seq":"121834","stime":"1708459200"},{"seq":"121833","stime":"1708459200"},{"seq":"121835","stime":"1708459200"},{"seq":"121837","stime":"1708459200"},{"seq":"121836","stime":"1708459200"},{"seq":"121838","stime":"1708459200"},{"seq":"121840","stime":"1708459200"},{"seq":"121839","stime":"1708459200"},{"seq":"121841","stime":"1708459200"},{"seq":"121842","stime":"1708459200"},{"seq":"121843","stime":"1708459200"},{"seq":"121846","stime":"1708459200"},{"seq":"121845","stime":"1708459200"},{"seq":"121844","stime":"1708459200"},{"seq":"121847","stime":"1708459200"},{"seq":"121850","stime":"1708459200"},{"seq":"121848","stime":"1708459200"},{"seq":"121849","stime":"1708459200"},{"seq":"121853","stime":"1708459200"},{"seq":"121852","stime":"1708459200"},{"seq":"121851","stime":"1708459200"},{"seq":"121855","stime":"1708459200"},{"seq":"121854","stime":"1708459200"},{"seq":"121856","stime":"1708459200"},{"seq":"121857","stime":"1708459200"},{"seq":"121858","stime":"1708459200"},{"seq":"121859","stime":"1708461000"},{"seq":"121860","stime":"1708461000"},{"seq":"121861","stime":"1708461000"},{"seq":"121862","stime":"1708466400"},{"seq":"121938","stime":"1708466400"},{"seq":"121939","stime":"1708466400"},{"seq":"121940","stime":"1708466400"},{"seq":"121941","stime":"1708466400"},{"seq":"121863","stime":"1708466400"},{"seq":"121998","stime":"1708466400"},{"seq":"121864","stime":"1708466400"},{"seq":"121865","stime":"1708466400"},{"seq":"121866","stime":"1708466400"},{"seq":"121867","stime":"1708466400"},{"seq":"121869","stime":"1708466400"},{"seq":"121868","stime":"1708466400"},{"seq":"121870","stime":"1708468200"},{"seq":"121871","stime":"1708468200"},{"seq":"121872","stime":"1708468200"},{"seq":"121874","stime":"1708468200"},{"seq":"121873","stime":"1708468200"},{"seq":"121916","stime":"1708470000"},{"seq":"121950","stime":"1708470000"},{"seq":"121951","stime":"1708470000"},{"seq":"121935","stime":"1708470000"},{"seq":"121947","stime":"1708470000"},{"seq":"121875","stime":"1708470000"},{"seq":"121876","stime":"1708470000"},{"seq":"121877","stime":"1708470000"},{"seq":"121878","stime":"1708470000"},{"seq":"121879","stime":"1708470000"},{"seq":"121919","stime":"1708473600"},{"seq":"121942","stime":"1708473600"},{"seq":"121943","stime":"1708473600"},{"seq":"121918","stime":"1708473600"},{"seq":"121917","stime":"1708473600"},{"seq":"122019","stime":"1708473600"},{"seq":"122020","stime":"1708473600"},{"seq":"122021","stime":"1708473600"},{"seq":"122022","stime":"1708473600"},{"seq":"122018","stime":"1708473600"},{"seq":"122029","stime":"1708473600"},{"seq":"122025","stime":"1708473600"},{"seq":"122026","stime":"1708473600"},{"seq":"122027","stime":"1708473600"},{"seq":"122028","stime":"1708473600"},{"seq":"122024","stime":"1708473600"},{"seq":"122023","stime":"1708473600"},{"seq":"121961","stime":"1708473600"},{"seq":"121962","stime":"1708473600"},{"seq":"121960","stime":"1708473600"},{"seq":"121963","stime":"1708473600"},{"seq":"121952","stime":"1708473600"},{"seq":"121959","stime":"1708473600"},{"seq":"121953","stime":"1708473600"},{"seq":"121954","stime":"1708473600"},{"seq":"121955","stime":"1708473600"},{"seq":"121956","stime":"1708473600"},{"seq":"121957","stime":"1708473600"},{"seq":"121958","stime":"1708473600"},{"seq":"122030","stime":"1708473600"},{"seq":"122031","stime":"1708473600"},{"seq":"122032","stime":"1708473600"},{"seq":"122033","stime":"1708473600"},{"seq":"122034","stime":"1708473600"},{"seq":"122035","stime":"1708473600"},{"seq":"122036","stime":"1708473600"},{"seq":"122037","stime":"1708473600"},{"seq":"122038","stime":"1708473600"},{"seq":"122039","stime":"1708473600"},{"seq":"122040","stime":"1708473600"},{"seq":"121964","stime":"1708473600"},{"seq":"121965","stime":"1708473600"},{"seq":"121966","stime":"1708473600"},{"seq":"121967","stime":"1708473600"},{"seq":"121968","stime":"1708473600"},{"seq":"121969","stime":"1708473600"},{"seq":"121974","stime":"1708473600"},{"seq":"121973","stime":"1708473600"},{"seq":"121975","stime":"1708473600"},{"seq":"121972","stime":"1708473600"},{"seq":"121971","stime":"1708473600"},{"seq":"121970","stime":"1708473600"},{"seq":"121880","stime":"1708475400"},{"seq":"121881","stime":"1708475400"},{"seq":"121882","stime":"1708475400"},{"seq":"121883","stime":"1708475400"},{"seq":"121884","stime":"1708475400"},{"seq":"121885","stime":"1708475400"},{"seq":"121887","stime":"1708475400"},{"seq":"121886","stime":"1708475400"},{"seq":"121888","stime":"1708475400"},{"seq":"121889","stime":"1708475400"},{"seq":"121890","stime":"1708475400"},{"seq":"121891","stime":"1708475400"},{"seq":"121892","stime":"1708475400"},{"seq":"121920","stime":"1708476000"},{"seq":"121948","stime":"1708476000"},{"seq":"121949","stime":"1708476000"},{"seq":"121893","stime":"1708477200"},{"seq":"121894","stime":"1708477200"},{"seq":"121895","stime":"1708477200"},{"seq":"121897","stime":"1708477200"},{"seq":"121896","stime":"1708477200"},{"seq":"121921","stime":"1708477200"},{"seq":"122077","stime":"1708477200"},{"seq":"122014","stime":"1708477200"},{"seq":"122016","stime":"1708477200"},{"seq":"122015","stime":"1708477200"},{"seq":"121898","stime":"1708477200"},{"seq":"121899","stime":"1708477200"},{"seq":"121900","stime":"1708477200"},{"seq":"121902","stime":"1708477200"},{"seq":"121901","stime":"1708477200"},{"seq":"122042","stime":"1708477200"},{"seq":"122051","stime":"1708477200"},{"seq":"122052","stime":"1708477200"},{"seq":"122050","stime":"1708477200"},{"seq":"122043","stime":"1708477200"},{"seq":"122049","stime":"1708477200"},{"seq":"122048","stime":"1708477200"},{"seq":"122047","stime":"1708477200"},{"seq":"122041","stime":"1708477200"},{"seq":"122046","stime":"1708477200"},{"seq":"122045","stime":"1708477200"},{"seq":"122044","stime":"1708477200"},{"seq":"121903","stime":"1708477500"},{"seq":"121904","stime":"1708477500"},{"seq":"121905","stime":"1708477500"},{"seq":"121922","stime":"1708480800"},{"seq":"122012","stime":"1708480800"},{"seq":"122013","stime":"1708480800"},{"seq":"121995","stime":"1708480800"},{"seq":"121994","stime":"1708480800"},{"seq":"122063","stime":"1708480800"},{"seq":"122064","stime":"1708480800"},{"seq":"122062","stime":"1708480800"},{"seq":"122061","stime":"1708480800"},{"seq":"122060","stime":"1708480800"},{"seq":"122059","stime":"1708480800"},{"seq":"122057","stime":"1708480800"},{"seq":"122058","stime":"1708480800"},{"seq":"122054","stime":"1708480800"},{"seq":"122056","stime":"1708480800"},{"seq":"122053","stime":"1708480800"},{"seq":"122055","stime":"1708480800"},{"seq":"121906","stime":"1708484400"},{"seq":"121907","stime":"1708484400"},{"seq":"121908","stime":"1708484400"},{"seq":"121909","stime":"1708484400"},{"seq":"121910","stime":"1708484400"},{"seq":"121911","stime":"1708484400"},{"seq":"121912","stime":"1708484400"},{"seq":"121913","stime":"1708484400"},{"seq":"121915","stime":"1708484400"},{"seq":"121914","stime":"1708484400"},{"seq":"122076","stime":"1708484400"},{"seq":"122067","stime":"1708484400"},{"seq":"122065","stime":"1708484400"},{"seq":"122074","stime":"1708484400"},{"seq":"122073","stime":"1708484400"},{"seq":"122072","stime":"1708484400"},{"seq":"122071","stime":"1708484400"},{"seq":"122075","stime":"1708484400"},{"seq":"122070","stime":"1708484400"},{"seq":"122069","stime":"1708484400"},{"seq":"122068","stime":"1708484400"},{"seq":"122066","stime":"1708484400"},{"seq":"121936","stime":"1708484700"},{"seq":"121937","stime":"1708484700"},{"seq":"121976","stime":"1708486200"},{"seq":"121986","stime":"1708486200"},{"seq":"121981","stime":"1708486200"},{"seq":"121977","stime":"1708486200"},{"seq":"121978","stime":"1708486200"},{"seq":"121979","stime":"1708486200"},{"seq":"121985","stime":"1708486200"},{"seq":"121980","stime":"1708486200"},{"seq":"121982","stime":"1708486200"},{"seq":"121983","stime":"1708486200"},{"seq":"121984","stime":"1708486200"}], '50');
</script>
