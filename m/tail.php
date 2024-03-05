	</div>
	<div class="bottom-nav-container">
		<div class="bottom-nav-item <?=($member['mb_id'])?"cash":"login"?>">
			<div class="img-box">
				<img src="/m/img/foot/cash.png">
			</div>
			 입금
		</div>
		<div class="bottom-nav-item <?=($member['mb_id'])?"excash":"login"?>">
			<div class="img-box">
				<img src="/m/img/foot/exch.png">
			</div>
			 출금
		</div>		
		<div class="bottom-nav-item login">
			<div class="img-box">
				<img src="/m/img/foot/gyga.png">
			</div>
			 계좌요청
		</div>
		<div class="bottom-nav-item nologin">
			<div class="img-box">
                <span class="pi pi-user p-button-icon"></span>
			</div>
			 마이페이지
		</div>
	</div>
</div>
<?php
include_once('../m/side_menu.php'); 
?>

    <script>
        <?php if($member['mb_id']){ ?>

        function accessGame (src,code){
            console.log("/slot/gameOpen/"+src+"/"+code);
            $.ajax({
                type: "post",
                async: false,
                url: "/casino/slot_access.php?id="+src+"&uuid="+code,
                success: function (response) {
                    var res = JSON.parse(response);
                    console.log(res);
                    window.open(res.url, "_blank", "width=1200, height=800");
                }
            });
        }
        function getGames(id){
            $.ajax({
                type: "get",
                async: false,
                url: "/casino/slot_list_m.php?id="+id,
                success: function (response) {
                    $(".game-list-container").empty().append(response);
                    $(".slot").show();
                }
            });
        }
        <?php } else { ?>

        function getGames(id){
            alert("로그인 후 이용바랍니다.");
        }
        function accessGame(src,uuid){
            alert("로그인 후 이용바랍니다.");
        }
        <?php } ?>
    </script>

<div class="p-dialog-mask p-component-overlay p-component-overlay-enter p-dialog-bottom slot" style="display:none;z-index: 1101;">
        <div class="p-dialog p-component p-ripple-disabled slot-game-modal" role="dialog" aria-labelledby="pv_id_4_header" aria-modal="true" pv_id_5="" style="width: 100%; background: unset;">
            <span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>
            <!---->
            <div class="p-dialog-content pragmatic">
                <div class="header-box">
                    <p>
                        슬롯 게임 선택
                    </p>
                    <img class="close-img" src="/m/img/side/close.png">
                </div>
                <div class="game-search-box">
                    <input placeholder="찾으시는 게임명을 검색해보세요">
                </div>
                <div class="mob-slot-game-container">
                    <div class="game-list-container">

                    </div>
                </div>
            </div>

            <span class="p-hidden-accessible p-hidden-focusable" tabindex="0" aria-hidden="true" role="presentation"></span>
        </div>
    </div>
</body>
</html>