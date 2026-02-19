<?php

include G5_BBS_PATH.'/newwin.inc.php'; // 팝업레이어
?>
<div>
	<div class="main-banner-box">
		<div class="swiper swiper-3d m_swiper">
			<?php if($member['mb_id']) { ?>
				<div class="swiper-wrapper">
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev6.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev2.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev3.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev4.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev5.png');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev1.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev7.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev8.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev9.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev10.jpg');" onclick="location.href='/_/bbs/board.php?bo_table=event'">
					</div>
					</div>
					
				</div>						
			</div>
			<?php } else { ?>
				<div class="swiper-wrapper">
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev6.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev2.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev3.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev4.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev5.png');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev1.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev7.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev8.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					
					</div>
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev9.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					
					
					<div class="swiper-slide">
					<div class="main-banners" style="background-image: url('/img/ev/ev10.jpg');" onclick="alert('로그인 후 이용가능합니다.');">
					</div>
					</div>
					
				</div>						
			</div>
			<?php } ?>
			<div class="swiper-pagination"></div>
		</div>
	</div>
	<div class="main-sports-container">
		<div class="main-title-box">
			<div class="title-text">
				스포츠
			</div>
		</div>
		<?php if($member['mb_id']){?>

			<div class="main-sports-box">
			<div class="main-sports-game" onclick="location.href='/m/game_toto.php?type=soccer'">
				<img src="/m/img/main/mob_sports.png">
				<p class="title-text">
					축구
				</p>
				<p class="subtitle-text">
					SOCCER
				</p>
			</div>
			<div class="main-sports-game" onclick="location.href='/m/game_toto.php?type=basketball'">
				<img src="/m/img/main/mob_livesports.png">
				<p class="title-text">
					농구
				</p>
				<p class="subtitle-text">
					BASKETBALL
				</p>
			</div>
		</div>
		<?php } else { ?>
			<div class="main-sports-box">
			<div class="main-sports-game" onclick="alert('로그인 후 이용가능합니다.')">
				<img src="/m/img/main/mob_sports.png">
				<p class="title-text">
					축구
				</p>
				<p class="subtitle-text">
					SOCCER
				</p>
			</div>
			<div class="main-sports-game" onclick="alert('로그인 후 이용가능합니다.')">
				<img src="/m/img/main/mob_livesports.png">
				<p class="title-text">
					농구
				</p>
				<p class="subtitle-text">
					BASKETBALL
				</p>
			</div>
		</div>
			<?php } ?>
	</div>
	<div class="main-casino-container">
	<?php if($member['mb_id']){?>
		<div class="main-title-box">
			<div class="title-text">
				카지노
			</div>
			<div class="more-view" onclick="location.href='/m/live_casino.php'">
				MORE >
			</div>
		</div>
		<div class="main-casino-box">
			<div class="swiper c_swiper main-casino-slide">
				<div class="swiper-wrapper">
					<div class="swiper-slide slide">
						<div class="main-casino-game" onclick="accessGame('microgaming_casino','4528_5073')">
							<img class="logo-img" src="/m/img/main/c_mirco.png">
							<img class="girl-img" src="/m/img/main/c_mirco_n.png">
							<div class="title-box">
								<p class="title-text">
									마이크로게이밍
								</p>
								<p class="subtitle-text">
									MicroGaming
								</p>
							</div>
						</div>						
					</div>
					<div class="swiper-slide">
						<div class="main-casino-game" onclick="accessGame('ag_casino','lobby1000')">
							<img class="logo-img" src="/m/img/main/c_asia.png">
							<img class="girl-img" src="/m/img/main/c_asia_n.png">
							<div class="title-box">
								<p class="title-text">
									아시아게이밍
								</p>
								<p class="subtitle-text">
									AsiaGaming
								</p>
							</div>
						</div>					
					</div>
					<div class="swiper-slide">
						<div class="main-casino-game"  onclick="accessGame('evolution_casino','lobby1000')">
							<img class="logo-img" src="/m/img/main/c_evo.png">
							<img class="girl-img" src="/m/img/main/c_evo_n.png">
							<div class="title-box">
								<p class="title-text">
									에볼루션
								</p>
								<p class="subtitle-text">
									Evolution
								</p>
							</div>
						</div>						
					</div>
					<div class="swiper-slide">
						<div class="main-casino-game" onclick="accessGame('pragmatic_casino','lobby1000')">
							<img class="logo-img" src="/m/img/main/c_praomatic.png">
							<img class="girl-img" src="/m/img/main/c_praomatic_n.png">
							<div class="title-box">
								<p class="title-text">
									프라그마틱
								</p>
								<p class="subtitle-text">
									Pragmatic
								</p>
							</div>
						</div>						
					</div>
				</div>				
			</div>
		</div>
		<?php } else { ?>
		
			<div class="main-title-box">
			<div class="title-text">
				카지노
			</div>
			<div class="more-view" onclick="alert('로그인 후 이용가능합니다.')">
				MORE >
			</div>
		</div>
		<div class="main-casino-box">
			<div class="swiper c_swiper main-casino-slide">
				<div class="swiper-wrapper">
					<div class="swiper-slide slide">
						<div class="main-casino-game" onclick="alert('로그인 후 이용가능합니다.')">
							<img class="logo-img" src="/m/img/main/c_mirco.png">
							<img class="girl-img" src="/m/img/main/c_mirco_n.png">
							<div class="title-box">
								<p class="title-text">
									마이크로게이밍
								</p>
								<p class="subtitle-text">
									MicroGaming
								</p>
							</div>
						</div>						
					</div>
					<div class="swiper-slide">
						<div class="main-casino-game" onclick="alert('로그인 후 이용가능합니다.')">
							<img class="logo-img" src="/m/img/main/c_asia.png">
							<img class="girl-img" src="/m/img/main/c_asia_n.png">
							<div class="title-box">
								<p class="title-text">
									아시아게이밍
								</p>
								<p class="subtitle-text">
									AsiaGaming
								</p>
							</div>
						</div>					
					</div>
					<div class="swiper-slide">
						<div class="main-casino-game"  onclick="alert('로그인 후 이용가능합니다.')">
							<img class="logo-img" src="/m/img/main/c_evo.png">
							<img class="girl-img" src="/m/img/main/c_evo_n.png">
							<div class="title-box">
								<p class="title-text">
									에볼루션
								</p>
								<p class="subtitle-text">
									Evolution
								</p>
							</div>
						</div>						
					</div>
					<div class="swiper-slide">
						<div class="main-casino-game" onclick="alert('로그인 후 이용가능합니다.')">
							<img class="logo-img" src="/m/img/main/c_praomatic.png">
							<img class="girl-img" src="/m/img/main/c_praomatic_n.png">
							<div class="title-box">
								<p class="title-text">
									프라그마틱
								</p>
								<p class="subtitle-text">
									Pragmatic
								</p>
							</div>
						</div>						
					</div>
				</div>				
			</div>
		</div>
			<?php } ?>
	</div>
	<div class="main-slot-container">
	<?php if($member['mb_id']){?>
		<div class="main-title-box">
			<div class="title-text">
				슬롯
			</div>
			<div class="more-view" onclick="location.href='/m/slot.php'">
				MORE >
			</div>
		</div>
		<div class="main-slot-box">
			<div class="swiper s_swiper main-slot-slide">
				<div class="swiper-wrapper">
					<div class="swiper-slide slide">
						<div class="main-slot-game" onclick="getGames('pragmatic_slot')">
							<img class="character-img" src="/m/img/main/mob_5lion.png">
							<div class="title-box">
								<p class="title-text">
									프라그마틱 플레이
								</p>
								<p class="subtitle-text">
									Pragmatic Play
								</p>
							</div>
						</div>						
					</div>
					<div class="swiper-slide">
						<div class="main-slot-game" onclick="getGames('nlc_slot')">
							<img class="character-img" src="/m/img/main/mob_thedoghouse.png">
							<div class="title-box">
								<p class="title-text">
                                    노 리밋 시티
								</p>
								<p class="subtitle-text">
									No Limit City
								</p>
							</div>
						</div>					
					</div>
					<div class="swiper-slide">
						<div class="main-slot-game" onclick="getGames('relax_slot')">
							<img class="character-img" src="/m/img/main/mob_sugarrush.png">
							<div class="title-box">
								<p class="title-text">
                                    릴렉스게이밍
								</p>
								<p class="subtitle-text">
									RELA GAMING
								</p>
							</div>
						</div>					
					</div>
					<div class="swiper-slide slide">
						<div class="main-slot-game" onclick="getGames('png_slot')">
							<img class="character-img" src="/m/img/main/mob_thetweetyhouse.png">
							<div class="title-box">
								<p class="title-text">
									플레이 엔 고
								</p>
								<p class="subtitle-text">
									Play'n GO
								</p>
							</div>
						</div>					
					</div>
				</div>			
			</div>
		</div>
		<?php } else { ?>
		<div class="main-title-box">
			<div class="title-text">
				슬롯
			</div>
			<div class="more-view" onclick="alert('로그인 후 이용가능합니다.')">
				MORE >
			</div>
		</div>
		<div class="main-slot-box">
			<div class="swiper s_swiper main-slot-slide">
				<div class="swiper-wrapper">
					<div class="swiper-slide slide">
						<div class="main-slot-game" onclick="alert('로그인 후 이용가능합니다.')">
							<img class="character-img" src="/m/img/main/mob_5lion.png">
							<div class="title-box">
								<p class="title-text">
									프라그마틱 플레이
								</p>
								<p class="subtitle-text">
									Pragmatic Play
								</p>
							</div>
						</div>						
					</div>
					<div class="swiper-slide">
						<div class="main-slot-game" onclick="alert('로그인 후 이용가능합니다.')">
							<img class="character-img" src="/m/img/main/mob_thedoghouse.png">
							<div class="title-box">
								<p class="title-text">
                                    노 리밋 시티
								</p>
								<p class="subtitle-text">
									No Limit City
								</p>
							</div>
						</div>					
					</div>
					<div class="swiper-slide">
						<div class="main-slot-game" onclick="alert('로그인 후 이용가능합니다.')">
							<img class="character-img" src="/m/img/main/mob_sugarrush.png">
							<div class="title-box">
								<p class="title-text">
                                    릴렉스게이밍
								</p>
								<p class="subtitle-text">
									RELA GAMING
								</p>
							</div>
						</div>					
					</div>
					<div class="swiper-slide slide">
						<div class="main-slot-game" onclick="alert('로그인 후 이용가능합니다.')">
							<img class="character-img" src="/m/img/main/mob_thetweetyhouse.png">
							<div class="title-box">
								<p class="title-text">
									플레이 엔 고
								</p>
								<p class="subtitle-text">
									Play'n GO
								</p>
							</div>
						</div>					
					</div>
				</div>			
			</div>
		</div>
			<?php } ?>
	</div>
	<div class="main-all-container">
		<div class="main-title-box">
			<div class="title-text">
				기타 게임
			</div>
		</div>
		<div class="main-all-list-container">
			<?php if($member['mb_id']){?>
			<div class="main-all-list-box"  onclick="accessGame('evolution_casino','lobby3000')">
				<div class="img-box lotus">
					<img src="/m/img/main/c_evo.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						에볼루션 카지노
					</p>
					<p class="subtitle-text">
						Evolution Casino
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="accessGame('pragmatic_casino','lobby1000')">
				<div class="img-box lotus">
					<img src="/m/img/main/c_praomatic.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						프라그마틱 카지노
					</p>
					<p class="subtitle-text">
						Pragmtic Casino
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="location.href='/m/mini_game_g.php?sn=001'">
				<div class="img-box lotus">
					<img src="/m/img/main/eos_powerball.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						EOS 파워볼 1분
					</p>
					<p class="subtitle-text">
						EOS Powerball 1분
 					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="location.href='/m/mini_game_g.php?sn=011'">
				<div class="img-box lotus">
					<img src="/m/img/main/eos_powerball.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						별다리 1분
					</p>
					<p class="subtitle-text">
						Star Ladder 1분
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box"  onclick="getGames('pragmatic_slot')">
				<div class="img-box lotus">
					<img src="/slot_img/pragmatic_off.png" style="filter: brightness(4.5);">
				</div>
				<div class="contents-box">
					<p class="title-text">
						프라그마틱 슬롯
					</p>
					<p class="subtitle-text">
						Pragmatic Slot
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="getGames('png_slot')">
				<div class="img-box lotus">
					<img src="/slot_img/playngo_off.png" style="filter: brightness(4.5);">
				</div>
				<div class="contents-box">
					<p class="title-text">
						PlaynGo 슬롯
					</p>
					<p class="subtitle-text">
						PlaynGo Slot
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="location.href='/m/game_toto.php'">
				<div class="img-box lotus">
					<img src="/m/img/main/mob_vr.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						스포츠
					</p>
					<p class="subtitle-text">
						SPORTS
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<?php } else { ?>
			<div class="main-all-list-box"  onclick="alert('로그인 후 이용가능합니다.')">
				<div class="img-box lotus">
					<img src="/m/img/main/c_evo.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						에볼루션 카지노
					</p>
					<p class="subtitle-text">
						Evolution Casino
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="alert('로그인 후 이용가능합니다.')">
				<div class="img-box lotus">
					<img src="/m/img/main/c_praomatic.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						프라그마틱 카지노
					</p>
					<p class="subtitle-text">
						Pragmtic Casino
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="alert('로그인 후 이용가능합니다.')">
				<div class="img-box lotus">
					<img src="/m/img/main/eos_powerball.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						EOS 파워볼 1분
					</p>
					<p class="subtitle-text">
						EOS Powerball 1분
 					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="alert('로그인 후 이용가능합니다.')">
				<div class="img-box lotus">
					<img src="/m/img/main/eos_powerball.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						별다리 1분
					</p>
					<p class="subtitle-text">
						Star Ladder 1분
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box"  onclick="alert('로그인 후 이용가능합니다.')">
				<div class="img-box lotus">
					<img src="/slot_img/pragmatic_off.png" style="filter: brightness(4.5);">
				</div>
				<div class="contents-box">
					<p class="title-text">
						프라그마틱 슬롯
					</p>
					<p class="subtitle-text">
						Pragmatic Slot
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="alert('로그인 후 이용가능합니다.')">
				<div class="img-box lotus">
					<img src="/slot_img/playngo_off.png" style="filter: brightness(4.5);">
				</div>
				<div class="contents-box">
					<p class="title-text">
						PlaynGo 슬롯
					</p>
					<p class="subtitle-text">
						PlaynGo Slot
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
			<div class="main-all-list-box" onclick="alert('로그인 후 이용가능합니다.')">
				<div class="img-box lotus">
					<img src="/m/img/main/mob_vr.png">
				</div>
				<div class="contents-box">
					<p class="title-text">
						스포츠
					</p>
					<p class="subtitle-text">
						SPORTS
					</p>
				</div>
				<button class="play-btn">PLAY ></button>
			</div>
				<?php } ?>
			</div>
		</div>
	</div>
</div>