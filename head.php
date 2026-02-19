<?php
include_once("/var/www/toto/_/common.php");
$cfgs = sql_fetch("SELECT * FROM site_setting");
$memoExist = sql_fetch("select * FROM g5_memo WHERE me_read_datetime = '0000-00-00 00:00:00' AND me_recv_mb_id = '{$member['mb_id']}'");
if($member['mb_id'] && $memoExist && strpos($_SERVER['REQUEST_URI'],"memo") === false){
	alert("읽지않은 쪽지가 있습니다.","/memo_list.php");
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
$useragent=$_SERVER['HTTP_USER_AGENT'];

if(preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4))){
	header("Location: /m/?key={$key}");
}
?>
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="initial-scale=1,user-scalable=no,maximum-scale=1,width=device-width">
<link rel="icon" href="">
<title><?=$cfgs['site_name']?></title>
<script src="/js/jquery-3.6.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="/js/main.js"></script>
<link href="/css/main.css" rel="stylesheet">
<link href="/css/style.css" rel="stylesheet">
<script>
// 자바스크립트에서 사용하는 전역변수 선언
var g5_url       = "<?php echo G5_URL ?>";
var g5_bbs_url   = "<?php echo G5_BBS_URL ?>";
var g5_is_member = "<?php echo isset($is_member)?$is_member:''; ?>";
var g5_is_admin  = "<?php echo isset($is_admin)?$is_admin:''; ?>";
var g5_is_mobile = "<?php echo G5_IS_MOBILE ?>";
var g5_bo_table  = "<?php echo isset($bo_table)?$bo_table:''; ?>";
var g5_sca       = "<?php echo isset($sca)?$sca:''; ?>";
var g5_editor    = "<?php echo ($config['cf_editor'] && $board['bo_use_dhtml_editor'])?$config['cf_editor']:''; ?>";
var g5_cookie_domain = "<?php echo G5_COOKIE_DOMAIN ?>";
<?php if(defined('G5_USE_SHOP') && G5_USE_SHOP) { ?>
var g5_shop_url = "<?php echo G5_SHOP_URL; ?>";
<?php } ?>
<?php if(defined('G5_IS_ADMIN')) { ?>
var g5_admin_url = "<?php echo G5_ADMIN_URL; ?>";
<?php } ?>
</script>
<style>
	span.sound_only {
    display: none;
}
div#hd_pop h2 {
    display: none;
}
</style>
</head>
<body class="white">
<div id="app" data-v-app="">
	<div class="header-fixed-box">
		<header>
			<div class="header-box">
				<ul class="left-nav">
					<!--<li>공지사항</li>
					<li><div class="dot"></div></li>
					<li>배팅규정</li>
					<li><div class="dot"></div></li>
					<li>이벤트</li>
					<li><div class="dot"></div></li>
					<li>고객센터</li>-->
				</ul>
				<ul>
					
					<?php if(!$member['mb_id']) { ?>
					<li><button class="btn-type1 login" onclick="$('.loginbox').show();"><img src="/img/head/login.png">로그인</button></li>
					<li><button class="btn-type1 join" onclick="$('.regcode').show();"><img src="/img/head/add_group.png">회원가입</button></li><li>	
					<?php } ?>				
				</ul>
					<?php if($member['mb_id']) { ?>
					<ul class="info-list">
						<li><button class="btn-type1 login" onclick="location.href='/deposit.php'"><img src="/img/head/deposit.png">입금</button></li>
						<li><button class="btn-type1 login" onclick="location.href='/withdraw.php'"><img src="/img/head/withdraw.png">출금</button></li>
						<li><button class="btn-type1 login" onclick="location.href='/casino/withdraw.php'"><img src="/img/head/withdraw.png">카지노머니이동</button></li>
						<li class="balance-box"><span class="label"> 보유머니 </span><span class="info money">0 원 </span></li>
						<li class="balance-box"><span class="label"> 카지노머니 </span><span class="info casino_money">0 원 </span></li>
						<li class="balance-box" onclick="location.href='/api/changepoint.php'"><span class="label"> 포인트 </span><span class="info point_amt">0 P </span> </li>
						<li>
							<div class="img-box">
								<img src="/img/bell2.e42ff032.png" width="21">
								<div class="img-desc-box">쪽지함</div>
							</div>
						</li>
						<li>
							<div class="img-box" onclick="location.href='/mypage.php'">
								<img src="/img/user.c93148e2.png" width="19">
								<div class="img-desc-box">마이페이지</div>
							</div>
						</li>
						<!---->
						<li class="logout">
							<div class="img-box">
								<a href="/_/bbs/logout.php?url=<?=$_SERVER['REQUEST_URI']?>">
									<img class="filter" src="data:image/png;base64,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" width="21" style="margin-left: 3px;">
									<div class="img-desc-box">로그아웃</div>
								</a>
							</div>
						</li>
					</ul>
					<script>
						function getCasinoBalance() {
							$.ajax({
								type: "get",
								url: "/casino/balance.php",
								success: function (response) {
									$(".casino_money").html(response);
								}
							});
						}
						function getBalance() {
							$.ajax({
								type: "get",
								url: "/balance.php",
								success: function (response) {
									$(".money").html(response);
								}
							});
						}
						function getpoint_amt() {
							$.ajax({
								type: "get",
								url: "/point.php",
								success: function (response) {
									$(".point_amt").html(response);
								}
							});
						}
						
						$(function () {
								getCasinoBalance();
								getBalance();
								getpoint_amt();
							setInterval(() => {
								getCasinoBalance();
								getBalance();
								getpoint_amt();
							}, 2500);
						});
					</script>
					<?php } ?>				
			</div>
</header>
<nav>
	<div class="nav-contents">
		<div class="nav-box">
			<div class="logo-box">
				<a href="/"><img src="/img/head/logo3.png"></a>
			</div>
			<div class="right-box">
				<div class="game-nav-box">
					<ul class="game-nav">
					<?php if($member['mb_id']) { ?>
						<li class=""  onclick="location.href='/sports/'"><img src="/img/head/sports_off.png">스포츠</li>
							<li class="" onclick="location.href='/casino/casino.php'"><img src="/img/head/livecasino_off.png">라이브카지노</li>
							<li class="" onclick="location.href='/mini_game.php?sn=001'"><img src="/img/head/minigame_off.png">미니게임</li>
							<li class="" onclick="location.href='/casino/slot.php'"><img src="/img/head/slot_off.png">슬롯</li>
							<li class="" onclick="location.href='/_/bbs/board.php?bo_table=notice'"><img src="/img/head/notice_off.png">공지사항</li>
							<li class="" onclick="location.href='/_/bbs/board.php?bo_table=event'"><img src="/img/head/event_off.png">이벤트</li>
							<li class="" onclick="location.href='/bet_history.php'"><img src="/img/trans_off.png">베팅내역</li>
							<?php } else { ?>
						<li class=""  onclick="alert('로그인 후 이용가능합니다.')"><img src="/img/head/sports_off.png">스포츠</li>
							<li class="" onclick="alert('로그인 후 이용가능합니다.')"><img src="/img/head/livecasino_off.png">라이브카지노</li>
							<li class="" onclick="alert('로그인 후 이용가능합니다.')"><img src="/img/head/minigame_off.png">미니게임</li>
							<li class="" onclick="alert('로그인 후 이용가능합니다.')"><img src="/img/head/slot_off.png">슬롯</li>
							<li class="" onclick="alert('로그인 후 이용가능합니다.')"><img src="/img/head/notice_off.png">공지사항</li>
							<li class="" onclick="alert('로그인 후 이용가능합니다.')"><img src="/img/head/event_off.png">이벤트</li>
							<li class="" onclick="alert('로그인 후 이용가능합니다.')"><img src="/img/trans_off.png">베팅내역</li>
							<?php } ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div id="tab1"  class="drop-box">
		<div class="menu-box">
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/soccer_off.png" onmouseover="this.src='/img/head/soccer_on.png'" onmouseout="this.src='/img/head/soccer_off.png'">
				</div>
				<p class="tit">축구</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/basketball_off.png" onmouseover="this.src='/img/head/basketball_on.png'" onmouseout="this.src='/img/head/basketball_off.png'">
				</div>
				<p class="tit">농구</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/baseball_off.png" onmouseover="this.src='/img/head/baseball_on.png'" onmouseout="this.src='/img/head/baseball_off.png'">
				</div>
				<p class="tit">야구</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/volleyball_off.png" onmouseover="this.src='/img/head/volleyball_on.png'" onmouseout="this.src='/img/head/volleyball_off.png'">
				</div>
				<p class="tit">배구</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/ice-hockey_off.png" onmouseover="this.src='/img/head/ice-hockey_on.png'" onmouseout="this.src='/img/head/ice-hockey_off.png'">
				</div>
				<p class="tit">아이스하키</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/all_off.png" onmouseover="this.src='/img/head/all_on.png'" onmouseout="this.src='/img/head/all_off.png'">
				</div>
			<p class="tit">+ 전체보기</p>
			</div>
		</div>
	</div>
	
	<script>
		$(function () {
			$("#tab2 a").on("click",function() { 
				var src = $(this).data("src");
				var code = $(this).data("code");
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
			});
		});
	</script>
	<div id="tab2"  class="drop-box">
		<div class="menu-box">
			<div class="menu">
				<a href="#" data-src="evolution_casino"  data-code="lobby1000">
				<div class="img-box" data-src="1" data-code="evolution_top_games">
					<img class="on" width="170"  data-src="1" src="/img/head/evolution_off.png" onmouseover="this.src='/img/head/evolution_on.png'" onmouseout="this.src='/img/head/evolution_off.png'">
				</div>
				<p class="tit">에볼루션 카지노</p></a>
			</div>
			<div class="menu">
				<a href="#" data-src="pragmatic_casino" data-code="lobby1000">
				<div class="img-box" data-src="33" data-code="104">
					<img class="on" width="170" src="/img/head/pragmatic_off.png" data-src="33" onmouseover="this.src='/img/head/pragmatic_on.png'" onmouseout="this.src='/img/head/pragmatic_off.png'">
				</div>
				<p class="tit">프라그마틱 플레이</p></a>
			</div>
			<div class="menu">
				<a href="#" data-src="54" data-code="SMG_titaniumLiveGames_MP_Baccarat">
				<div class="img-box" data-src="54" data-code="SMG_titaniumLiveGames_MP_Baccarat">
					<img class="on" width="170" src="/img/head/mircogaming_off.png" data-src="54" onmouseover="this.src='/img/head/mircogaming_on.png'" onmouseout="this.src='/img/head/mircogaming_off.png'">
				</div>
				<p class="tit">마이크로게이밍</p></a>
			</div>
			<div class="menu">
				<a href="#" data-src="29" data-code="0">
				<div class="img-box" data-src="29" data-code="0">
					<img class="on" width="170" src="/img/head/asiagaming_off.png"  data-src="29" onmouseover="this.src='/img/head/asiagaming_on.png'" onmouseout="this.src='/img/head/asiagaming_off.png'">
				</div>
				<p class="tit">아시아게이밍</p></a>
			</div>
			<div class="menu">
				<a href="#" data-src="13" data-code="VGL-lobby">
				<div class="img-box" data-src="13" data-code="VGL-lobby">
					<img class="on" width="170" src="/img/head/botagaming_off.png"  data-src="13" onmouseover="this.src='/img/head/botagaming_on.png'" onmouseout="this.src='/img/head/botagaming_off.png'">
				</div>
				<p class="tit">비보게이밍</p></a>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/all_off.png" onmouseover="this.src='/img/head/all_on.png'" onmouseout="this.src='/img/head/all_off.png'">
				</div>
			<p class="tit">+ 전체보기</p>
			</div>
		</div>
	</div>
	<div id="tab3"  class="drop-box">
		<div class="menu-box">
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/eosball_off.png" onmouseover="this.src='/img/head/eosball_on.png'" onmouseout="this.src='/img/head/eosball_off.png'">
				</div>
				<p class="tit">EOS파워볼</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/powerball_off.png" onmouseover="this.src='/img/head/powerball_on.png'" onmouseout="this.src='/img/head/powerball_off.png'">
				</div>
				<p class="tit">코인파워볼</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/coinladder_off.png" onmouseover="this.src='/img/head/coinladder_on.png'" onmouseout="this.src='/img/head/coinladder_off.png'">
				</div>
				<p class="tit">코인사다리</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/odd_off.png" onmouseover="this.src='/img/head/odd_on.png'" onmouseout="this.src='/img/head/odd_off.png'">
				</div>
				<p class="tit">로투스 홀짝</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/baccara_off.png" onmouseover="this.src='/img/head/baccara_on.png'" onmouseout="this.src='/img/head/baccara_off.png'">
				</div>
				<p class="tit">로투스 바카라</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/dragon_off.png" onmouseover="this.src='/img/head/dragon_on.png'" onmouseout="this.src='/img/head/dragon_off.png'">
				</div>
				<p class="tit">로투스 용호</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/all_off.png" onmouseover="this.src='/img/head/all_on.png'" onmouseout="this.src='/img/head/all_off.png'">
				</div>
			<p class="tit">+ 전체보기</p>
			</div>
		</div>
	</div>
	<div id="tab5"  class="drop-box">
		<div class="menu-box">
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/v-soccer_off.png" onmouseover="this.src='/img/head/v-soccer_on.png'" onmouseout="this.src='/img/head/v-soccer_off.png'">
				</div>
				<p class="tit">가상축구</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/v-football_off.png" onmouseover="this.src='/img/head/v-football_on.png'" onmouseout="this.src='/img/head/v-football_off.png'">
				</div>
				<p class="tit">미식축구</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/v-dogracing_off.png" onmouseover="this.src='/img/head/v-dogracing_on.png'" onmouseout="this.src='/img/head/v-dogracing_off.png'">
				</div>
				<p class="tit">개경주</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/v-horse-racing_off.png" onmouseover="this.src='/img/head/v-horse-racing_on.png'" onmouseout="this.src='/img/head/v-horse-racing_off.png'">
				</div>
				<p class="tit">말경주</p>
			</div>
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/v-carracing_off.png" onmouseover="this.src='/img/head/v-carracing_on.png'" onmouseout="this.src='/img/head/v-carracing_off.png'">
				</div>
				<p class="tit">자동차경주</p>
			</div>			
			<div class="menu">
				<div class="img-box">
					<img class="on" width="170" src="/img/head/all_off.png" onmouseover="this.src='/img/head/all_on.png'" onmouseout="this.src='/img/head/all_off.png'">
				</div>
			<p class="tit">+ 전체보기</p>
			</div>
		</div>
	</div>
</nav>
</div>
<?php
if($member['mb_id']){
	include_once('./quick.php'); 
}
?>
<div class="all-container">