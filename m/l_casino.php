<?php
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/m/");
    die();
}
?>
<div class="mob-sub-container">	
	<div class="casino-game-container">
		<div class="casino-game-box evolution"  onclick="accessGame('evolution_casino','lobby3000')">
			<img class="back-img" src="/m/img/game/casino/card_bg.png">
			<img class="girl-img evolution" src="/m/img/game/casino/mob_evolution.png">
			<div class="game-title-box">
				<p class="game-title">
					에볼루션 게이밍
				</p>
				<p class="game-subtitle">
					Evolution Gaming
				</p>
				<button>입장하기 <i class="pi pi-arrow-right"></i></button>
			</div>
		</div>
		<div class="casino-game-box pragmatic" onclick="accessGame('pragmatic_casino','lobby1000')">
			<img class="back-img" src="/m/img/game/casino/card_bg.png">
			<img class="girl-img pragmatic" src="/m/img/game/casino/mob_pragmatic.png">
			<div class="game-title-box">
				<p class="game-title">
					프라그마틱 플레이
				</p>
				<p class="game-subtitle">
					Pragmatic Play
				</p>
				<button>입장하기 <i class="pi pi-arrow-right"></i></button>
			</div>
		</div>
		<div class="casino-game-box micro" onclick="accessGame('skywind_casino','lobby')">
			<img class="back-img" src="/m/img/game/casino/card_bg.png">
			<img class="girl-img micro" src="/m/img/game/casino/mob_micro.png">
			<div class="game-title-box">
				<p class="game-title">
					스카이윈드 카지노
				</p>
				<p class="game-subtitle">
					SkyWind
				</p>
				<button>입장하기 <i class="pi pi-arrow-right"></i></button>
			</div>
		</div>
		<div class="casino-game-box dream" onclick="accessGame('microgaming_casino','lobby')">
			<img class="back-img" src="/m/img/game/casino/card_bg.png">
			<img class="girl-img dream" src="/m/img/game/casino/mob_dream.png">
			<div class="game-title-box">
				<p class="game-title">
					마이크로게이밍 카지노
				</p>
				<p class="game-subtitle">
					MicroGaming
				</p>
				<button>입장하기 <i class="pi pi-arrow-right"></i></button>
			</div>
		</div>

		<div class="casino-game-box asia" onclick="accessGame('bg_casino','1')">
			<img class="back-img" src="/m/img/game/casino/card_bg.png">
			<img class="girl-img asia" src="/m/img/game/casino/mob_asia.png">
			<div class="game-title-box">
				<p class="game-title">
				 빅 게이밍 카지노
				</p>
				<p class="game-subtitle">
					BTG
				</p>
				<button>입장하기 <i class="pi pi-arrow-right"></i></button>
			</div>
		</div>
		<div class="casino-game-box cq9" onclick="accessGame('ezugi_casino','lobby')">
			<img class="back-img" src="/m/img/game/casino/card_bg.png">
			<img class="girl-img ezugi" src="/m/img/game/casino/mob_ezugi.png">
			<div class="game-title-box">
				<p class="game-title">
					이주기
				</p>
				<p class="game-subtitle">
					Ezugi
				</p>
				<button>입장하기 <i class="pi pi-arrow-right"></i></button>
			</div>
		</div>
		<div class="casino-game-box cq9" onclick="accessGame('ag_casino','lobby1000')">
			<img class="back-img" src="/m/img/game/casino/card_bg.png">
			<img class="girl-img ezugi" src="/m/img/game/casino/mob_ezugi.png">
			<div class="game-title-box">
				<p class="game-title">
					아시아게이밍
				</p>
				<p class="game-subtitle">
					Asia Gaming
				</p>
				<button>입장하기 <i class="pi pi-arrow-right"></i></button>
			</div>
		</div>
	</div>
</div>
        <script>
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
        </script>