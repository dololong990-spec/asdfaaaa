<?php

include G5_BBS_PATH.'/newwin.inc.php'; // 팝업레이어
?>
<style>html {overflow: hidden;}</style>
<link href="/css/can_main.css" rel="stylesheet">
<script src="/js/can.js"></script>

<div id="theme_banner_outer">
	<div id="theme_banner_check" style="visibility: visible;">
		<div class="swiper-container caSwiper">
			<div class="swiper-wrapper">
				<div class="swiper-slide">
					  <a class="bannerLink" href="javascript:;">
						<img src="/img/m1.png">						
					</a> 
				</div>
				<div class="swiper-slide">
					  <a class="bannerLink" href="javascript:;">
						<img src="/img/m2.png">						
					</a> 
				</div>
				<div class="swiper-slide">
					  <a class="bannerLink" href="javascript:;">
						<img src="/img/m3.png">						
					</a> 
				</div>
				<div class="swiper-slide">
					  <a class="bannerLink" href="javascript:;">
						<img src="/img/m4.png">						
					</a> 
				</div>
				<div class="swiper-slide">
					  <a class="bannerLink" href="javascript:;">
						<img src="/img/m5.png">						
					</a> 
				</div>
				<div class="swiper-slide">
					  <a class="bannerLink" href="javascript:;">
						<img src="/img/m6.png">						
					</a> 
				</div>
				<div class="swiper-slide">
					  <a class="bannerLink" href="javascript:;">
						<img src="/img/m7.png">						
					</a> 
				</div>
				<div class="swiper-slide">
					  <a class="bannerLink" href="javascript:;">
						<img src="/img/m8.png">						
					</a> 
				</div>
			</div>
			<div class="swiper-btns">
				<div class="swiper-pagination swiper-pagination-fraction" id="swiper-main-pagination"><span class="swiper-pagination-current">1</span> / <span class="swiper-pagination-total">10</span></div>
			</div>
			<span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
	</div>
</div>


<div class="main-container-wrap">
	<div class="main-container">
		<div class="main-content">
			<div class="main-content-box">
				<div class="top-game-container">	
					<div class="top-game-tab-box">
						<div class="gridbox">
							<?php if($member['mb_id']){ ?>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="location.replace('/sports/')" data-aos="zoom-in" data-aos-delay="0" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/sportlabel.png" alt="label">
								<img class="bg" src="/img/main/sportbg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="location.replace('/casino/casino.php')" data-aos="zoom-in" data-aos-delay="100" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/casinolabel.png" alt="label">
								<img class="bg" src="/img/main/casinobg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="location.replace('/casino/slot.php')" data-aos="zoom-in" data-aos-delay="200" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/slotlabel.png" alt="label">
								<img class="bg" src="/img/main/slotbg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="alert('준비중입니다.')" data-aos="zoom-in" data-aos-delay="300" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/virtlabel.png" alt="label">
								<img class="bg" src="/img/main/virtbg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="location.replace('/mini_game.php?sn=001')" data-aos="zoom-in" data-aos-delay="400" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/minilabel.png" alt="label">
								<img class="bg" src="/img/main/minibg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="location.replace('/_/bbs/board.php?bo_table=event')" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/eventlabel.png" alt="label">
								<img class="bg" src="/img/main/eventbg.png" alt="bg">
							</div>
							<div class="service_item mini_off sound-mouseenter aos-init aos-animate" onclick="location.replace('/_/bbs/qalist.php')" data-aos="zoom-in" data-aos-delay="600" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/cslabel.png" alt="label">
								<img class="bg" src="/img/main/csbg.png" alt="bg">
							</div>
							<div class="service_item mini_off sound-mouseenter aos-init aos-animate" onclick="location.replace('/bet_history.php')" data-aos="zoom-in" data-aos-delay="700" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/bettinglabel.png" alt="label">
								<img class="bg" src="/img/main/bettingbg.png" alt="bg">
							</div>
							<?php } else {?>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="alert('로그인 후 이용가능합니다')" data-aos="zoom-in" data-aos-delay="0" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/sportlabel.png" alt="label">
								<img class="bg" src="/img/main/sportbg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="alert('로그인 후 이용가능합니다')" data-aos="zoom-in" data-aos-delay="100" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/casinolabel.png" alt="label">
								<img class="bg" src="/img/main/casinobg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="alert('로그인 후 이용가능합니다')" data-aos="zoom-in" data-aos-delay="200" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/slotlabel.png" alt="label">
								<img class="bg" src="/img/main/slotbg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="alert('로그인 후 이용가능합니다')" data-aos="zoom-in" data-aos-delay="300" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/virtlabel.png" alt="label">
								<img class="bg" src="/img/main/virtbg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="alert('로그인 후 이용가능합니다')" data-aos="zoom-in" data-aos-delay="400" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/minilabel.png" alt="label">
								<img class="bg" src="/img/main/minibg.png" alt="bg">
							</div>
							<div class="service_item sound-mouseenter aos-init aos-animate" onclick="alert('로그인 후 이용가능합니다')" data-aos="zoom-in" data-aos-delay="500" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/eventlabel.png" alt="label">
								<img class="bg" src="/img/main/eventbg.png" alt="bg">
							</div>
							<div class="service_item mini_off sound-mouseenter aos-init aos-animate" onclick="alert('로그인 후 이용가능합니다')" data-aos="zoom-in" data-aos-delay="600" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/cslabel.png" alt="label">
								<img class="bg" src="/img/main/csbg.png" alt="bg">
							</div>
							<div class="service_item mini_off sound-mouseenter aos-init aos-animate" onclick="alert('로그인 후 이용가능합니다')" data-aos="zoom-in" data-aos-delay="700" data-aos-duration="500" data-aos-anchor="#main_services">
								<img class="label" src="/img/main/bettinglabel.png" alt="label">
								<img class="bg" src="/img/main/bettingbg.png" alt="bg">
							</div>
								<?php } ?>
					</div>
				</div>
				
			<div class="main-casino-container">
				<div class="sub_contents game_contents">

				<div id="gameList">
							<div class="game_list1">
								<div class="sport inner">
									<div class="titlebox">
										<h4>바카라</h4>
												<!--<a class="bt_all_1">+&nbsp;&nbsp;&nbsp;모두보기</a>-->
									</div>
									<div class="game_list_wrap">
										<div class="align_box_r clearfix">
											<ul class="game_list">															
												<li class="original-list"  onclick="accessGame('evolution_casino','lobby3000')">
													<span class="ca_new"></span>
													<img src="/img/game/casino/baccarat1.png">
													<div class="play-overlay">
														<div class="play-btn"> Play ▷ </div>
													</div>
													<div class="gameInfo">
														<p class="gameTitle">
															익스트림 라이트닝 바카라
														</p>
													</div>
													<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
												</li>
												<li class="original-list" onclick="accessGame('evolution_casino','lobby3000')">
													<span class="ca_best"></span>
													<img src="/img/L6tP_zGpX_DGVE_qwOf.png">
													<div class="play-overlay">
														<div class="play-btn"> Play ▷ </div>
													</div>
													<div class="gameInfo">
														<p class="gameTitle">
															한국인 스피드 바카라 1
														</p>
													</div>
													<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
												</li>
												<li class="original-list" onclick="accessGame('evolution_casino','lobby3000')">
													<span class="ca_hot"></span>
													<img src="/img/fhYE_tpTH_hZfj_jTIX.png">
													<div class="play-overlay">
														<div class="play-btn"> Play ▷ </div>
													</div>
													<div class="gameInfo">
														<p class="gameTitle">
															한국인 스피드 바카라 2
														</p>
													</div>
													<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
												</li>
												<li class="original-list" onclick="accessGame('evolution_casino','lobby3000')">
													<span class="ca_"></span>
													<img src="/img/KyuY_arh6_SDZj_s5e6.png">
													<div class="play-overlay">
														<div class="play-btn"> Play ▷ </div>
													</div>
													<div class="gameInfo">
														<p class="gameTitle">
															코리안 스피드 바카라 A
														</p>
													</div>
													<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
												</li>	
												<li class="original-list" onclick="accessGame('evolution_casino','lobby3000')">
													<span class="ca_"></span>
													<img src="/img/lSi4_nNi7_Wayo_vm5S.png">
													<div class="play-overlay">
														<div class="play-btn"> Play ▷ </div>
													</div>
													<div class="gameInfo">
														<p class="gameTitle">
														코리안 스피드 바카라 B
														</p>
													</div>
													<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
												</li>
												<li class="original-list" onclick="accessGame('evolution_casino','lobby3000')">
													<span class="ca_"></span>
													<img src="/img/game/casino/baccarat6.png">
													<div class="play-overlay">
														<div class="play-btn"> Play ▷ </div>
													</div>
													<div class="gameInfo">
														<p class="gameTitle">
														코리안 스피드 바카라 C
														</p>
													</div>
													<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
												</li>	
												<li class="original-list" onclick="accessGame('evolution_casino','lobby3000')">
													<span class="ca_"></span>
													<img src="/img/game/casino/baccarat6.png">
													<div class="play-overlay">
														<div class="play-btn"> Play ▷ </div>
													</div>
													<div class="gameInfo">
														<p class="gameTitle">
														코리안 스피드 바카라 D
														</p>
													</div>
													<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
												</li>	
												<li class="original-list" onclick="accessGame('evolution_casino','lobby3000')">
													<span class="ca_"></span>
													<img src="/img/game/casino/baccarat6.png">
													<div class="play-overlay">
														<div class="play-btn"> Play ▷ </div>
													</div>
													<div class="gameInfo">
														<p class="gameTitle">
														코리안 스피드 바카라 E
														</p>
													</div>
													<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
												</li>	
											</ul>
											<div class="big_banner"  onclick="accessGame('evolution_casino','lobby3000')">
												<span class="ca_new"></span>
												<img style="width: 452px; height: 452px;" src="/img/game/casino/main_baccarat.png">
												<div class="play-overlay">
													<div class="play-btn"> Play ▷ </div>
												</div>
												<div class="gameInfo">
													<p class="gameTitle">
														풍성한 골든 바카라
													</p>
												</div>
												<div class="layer_item_big_set" style="top: 1px; left: 1px;"></div>
											</div>
										</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<script>
					<?php if($member['mb_id']){ ?>

						function accessGame (src,code){
							console.log("/slot/gameOpen/"+src+"/"+code);
							$.ajax({
								type: "post",
								url: "/casino/slot_access.php?id="+src+"&uuid="+code,
								success: function (response) {
									var res = JSON.parse(response);
									console.log(res);
									window.open(res.url, "_blank", "width=1200, height=800");
								}
							});
						}
					<?php } else { ?>
						function accessGame (src,code){
							alert("로그인 후 이용바랍니다.");
						}
						<?php } ?>
        </script>
		<div class="main-casino-container slot">
			<!--<div class="title">
				<img src="/img/main/slot-title.png">HOT SLOT
			</div>-->
			<div id="gameList">
				<div class="game_list1">
					<div class="sport inner">
						<div class="titlebox">
							<h4>슬롯</h4>
								<!--<a class="bt_all_1">+&nbsp;&nbsp;&nbsp;모두보기</a>-->
						</div>
						<script>
							
							$(function () {
                                                                        
								$(".slot .layer_item_set,.slot .layer_item_big_set").on("click",function () { 
									<?php if($member['mb_id']){ ?>

										console.log("a");
									var id = $(this).data("id");
									var code = $(this).data("code");
									$.ajax({
										type: "post",
										url: "/casino/slot_access.php?id="+code+"&uuid="+id,
										success: function (response) {
											var res = JSON.parse(response);
											console.log(res);
												window.open(res.url, "_blank", "width=1200, height=800");
										}
									});
									<?php } else { ?>
										alert('로그인 후 이용가능합니다.');
									<?php } ?>
								});
							});
						</script>
						<div class="game_list_wrap">
							<div class="align_box_l clearfix">
								<div class="big_banner">
									<span class="ca_new"></span>
									<img style="width: 452px; height: 452px;" src="/img/game/slot/main_superrush.png">
									<div class="play-overlay">
										<div class="play-btn"> Play ▷ </div>
									</div>
									<div class="gameInfo">
										<p class="gameTitle">
											슈거 러시
										</p>
									</div>
									<div class="layer_item_big_set" data-code="pragmatic_slot" data-id="vs20sugarrush"  style="top: 1px; left: 1px;"></div>
								</div>
								<ul class="game_list">															
									<li class="original-list">
										<span class="ca_new"></span>
										<img src="/img/game/slot/top1.png">
										<div class="play-overlay">
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
												5 라이언스 메가웨이
											</p>
										</div>
										<div class="layer_item_set" data-code="pragmatic_slot" data-id="vswayslions" style="top: 1px; left: 1px;"></div>
									</li>
									<li class="original-list">
										<span class="ca_best"></span>
										<img src="/img/game/slot/top2.png">
										<div class="play-overlay">
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
												올림푸스의 문
											</p>
										</div>
										<div class="layer_item_set" data-code="pragmatic_slot" data-id="vs20olympgate"  style="top: 1px; left: 1px;"></div>
									</li>
									<li class="original-list">
										<span class="ca_hot"></span>
										<img src="/img/game/slot/top3.png">
										<div class="play-overlay">
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
												더 독 하우스 메가웨이
											</p>
										</div>
										<div class="layer_item_set"  data-code="pragmatic_slot" data-id="vswaysdogs"  style="top: 1px; left: 1px;"></div>
									</li>
									<li class="original-list">
										<span class="ca_"></span>
										<img src="/img/game/slot/top4.png">
										<div class="play-overlay">
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
												더 빅 도그스
											</p>
										</div>
										<div class="layer_item_set"  data-code="pragmatic_slot" data-id="vs20bigdawgs"  style="top: 1px; left: 1px;"></div>
									</li>	
									<li class="original-list">
										<span class="ca_"></span>
										<img src="/img/game/slot/top5.png">
										<div class="play-overlay">
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
												5 토끼 메가웨이
											</p>
										</div>
										<div class="layer_item_set" data-code="pragmatic_slot" data-id="vswaysrabbits"  style="top: 1px; left: 1px;"></div>
									</li>
									<li class="original-list">
										<span class="ca_"></span>
										<img src="/img/game/slot/top6.png">
										<div class="play-overlay">
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
												올림푸스의 문 1000
											</p>
										</div>
										<div class="layer_item_set" data-code="pragmatic_slot" data-id="vs20olympx" style="top: 1px; left: 1px;"></div>
									</li>	
									<li class="original-list">
										<span class="ca_"></span>
										<img src="https://common-static.ppgames.net/game_pic/rec/325/vs20fruitsw.png" style="
    max-width: 100%;
    min-height: 220px;
">
										<div class="play-overlay">
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
												스위트 보난자
											</p>
										</div>
										<div class="layer_item_set" data-code="pragmatic_slot" data-id="vs20fruitsw"  style="top: 1px; left: 1px;"></div>
									</li>	
									<li class="original-list">
										<span class="ca_"></span>
										<img src="https://common-static.ppgames.net/game_pic/rec/325/vs4096bufking.png" style="
    max-width: 100%;
    min-height: 220px;
">
										<div class="play-overlay">
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
												버팔로 킹
											</p>
										</div>
										<div class="layer_item_set" data-code="pragmatic_slot" data-id="vs4096bufking"  style="top: 1px; left: 1px;"></div>
									</li>	
								</ul>								
							</div>
							<ul class="game_list outer clearfix bt_all_1_tab">
								<li class="original-list">
									<span class="ca_"></span>
									<img src="/img/game/slot/top7.png">
									<div class="play-overlay">
										<div class="play-btn"> Play ▷ </div>
									</div>
									<div class="gameInfo">
										<p class="gameTitle">
											펀다의 포춘
										</p>
									</div>
									<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
								</li>
								<li class="original-list">
									<span class="ca_"></span>
									<img src="/img/game/slot/top8.png">
									<div class="play-overlay">
										<div class="play-btn"> Play ▷ </div>
									</div>
									<div class="gameInfo">
										<p class="gameTitle">
											트위티 하우스
										</p>
									</div>
									<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
								</li>
								<li class="original-list">
									<span class="ca_"></span>
									<img src="/img/game/slot/top9.png">
									<div class="play-overlay">
										<div class="play-btn"> Play ▷ </div>
									</div>
									<div class="gameInfo">
										<p class="gameTitle">
											파워 오브 멀린 메가웨이
										</p>
									</div>
									<div class="layer_item_set" style="top: 1px; left: 1px;"></div>
								</li>								
							</ul>
					</div>
				</div>
			</div>
		</div>		
		<style>
			.game_list_wrap.event .ev-swiper {
				padding-left: 42px;
			}
		</style>
		<div class="main-casino-container">
				<div class="sub_contents game_contents">

					<div id="gameList">
							<div class="game_list1" style="position:relative">
								<div class="sport inner">
									<div class="titlebox">
										<h4>이벤트</h4>											
									</div>
									<div class="game_list_wrap event">

										<div class="swiper ev-swiper">
											<div class="swiper-wrapper">
												<?php if($member['mb_id']) { ?>
													
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev6.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev2.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev3.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev4.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev5.png" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev1.jpg" style="max-width: 420px;">						
													</a>													
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev7.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev8.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev9.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="/_/bbs/board.php?bo_table=event">
														<img src="/img/ev/ev10.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<?php } else { ?>
													
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev6.jpg" style="max-width: 420px;">						
													</a>
												</div>
												
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev2.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev3.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev4.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev5.png" style="max-width: 420px;">						
													</a>
												</div>
													<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev1.jpg" style="max-width: 420px;">						
													</a>													
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev7.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev8.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev9.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<div class="swiper-slide">
													<a class="bannerLink" href="javascript:alert('로그인 후 이용가능합니다.');">
														<img src="/img/ev/ev10.jpg" style="max-width: 420px;">						
													</a>
												</div>
												<?php } ?>
											</div>
											<div class="swiper-button-prev ev-butt-prev"></div>
											<div class="swiper-button-next ev-butt-next"></div>  
										</div>
							
									</div>
								</div>
							</div>
					</div>
				</div>

			</div>
				<!-- <div class="main-half-row">
					<div class="main-sports-game-container">
						<div class="main-sports-game-box">
							<div class="title">
								<img src="/img/main/medal-icon.png">인기배팅 경기
							</div>
							<div class="list-container">
								<ul class="sports-type-list">
									<li class="active"> 전체보기
										<img src="">
									</li>
								</ul>
								<div class="match-list-box">
									<div class="match-scroll-box">
									</div>
									<div class="no-data-box2">
										<div class="img-box">
											<img src="/img/main/search_magnify.png">
										</div> 등록된 인기경기가 없습니다 
									</div>
								</div>
						</div>
					</div>
				</div>
				<div class="main-live-ts-container">
					<div class="main-live-ts-box">
						<div class="title">
							<img src="/img/main/time-title.png">실시간 입출금 목록
						</div>
						<div class="list-container">
							<ul class="ts-type-list">
								<li class="active"> 전체보기  
									<img src="">
								</li>
								<li class="">입금<img src=""></li>
							</ul>
							<ul class="ts-list-head">
							<li>타입</li>
							<li>닉네임</li>
							<li>금액</li>
							<li>시간</li>
							</ul>
							<div class="ts-list-box">
								<ul class="ts-list">
									<li class="withdrawal-list">
										<ul>
											<li>입금</li>
											<li>프***</li>
											<li>50,000</li>
											<li>02-15 14:47</li>
										</ul>
									</li>
									<li class="withdrawal-list">
										<ul>
											<li>출금</li>
											<li>프***</li>
											<li>70,000</li>
											<li>02-15 14:41</li>
										</ul>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div> -->
			</div>
		
		</div>
		
	</div>		
</div>

</div>
</div>

</div>

		
			