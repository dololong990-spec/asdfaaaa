<?php
include_once("./common.php");
include_once("../head.php");
if(!$id) $id = "pragmatic_slot";
?>
<style>
    .slot-select-container .select-container .select-box .select-item {
        background: linear-gradient(to right bottom, #bcbcbc, #959595);
        width: 180px;
        height: 177px;
        border-radius: 20px;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: all .3s;
    }
</style>
    <link href="/css/can.css" rel="stylesheet">
    <script src="/js/can.js"></script>
    <div class="notice_area">
        <div class="inner">
            <p class="tit">
                <span class="">공지</span>
            </p>
            <div class="marquee">
                <div>
                    <p class="txt" id="lineMsg" style="color: rgb(255, 255, 255);">슬롯 입금 보너스 이벤트 !  매 입금 3% 최대 300,000원 !</p>
                </div>
            </div>
        </div>
    </div>

    <div id="theme_banner_outer">
        <div id="theme_banner_check" style="visibility: visible;">
            <div class="swiper-container caSwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner1.png">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner2.png">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner3.png">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner4.png">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner5.png">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner6.png">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner7.png">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner8.png">
                        </a>
                    </div>
                    <div class="swiper-slide">
                        <a class="bannerLink" href="javascript:;">
                            <img src="/img/game/casino/main_banner9.png">
                        </a>
                    </div>
                </div>
                <div class="swiper-btns">
                    <div class="swiper-button-next" tabindex="0" role="button" aria-label="Next slide"></div>
                    <div class="swiper-button-prev" tabindex="0" role="button" aria-label="Previous slide"></div>
                    <div class="swiper-pagination swiper-pagination-fraction" id="swiper-main-pagination"><span class="swiper-pagination-current">1</span> / <span class="swiper-pagination-total">10</span></div>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
        </div>
    </div>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
    <script src="/js/select.js"></script>
    <link href="/css/select.css" rel="stylesheet">
    <div class="main-container-wrap">
        <div class="main-container">
            <div class="main-content">
                <div class="slot-select-container">
                    <div class="selected-box">
                        <div class="selected-item">
                            <div class="inner-box img_act">
                                <img src="/slot_img/pragmatic_on.png">
                            </div>
                        </div>
                        <p class="title">
                            프라그마틱 슬롯
                        </p>
                    </div>
                    <div class="select-container">
                        <div class="select-box" style="max-height: 430px;">
                            <div>
                                <div class="select-item pragmatic active" onclick="accessGame('evolution_casino','lobby1000')">
                                    <img src="/slot_img/pragmatic_on.png">
                                    <span style="display:none">에볼루션 카지노</span>
                                </div>
                                <p class="provider-title">
                                    에볼루션 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item habanero" onclick="getGames('habanero_slot')">
                                    <img src="/slot_img/habanero_off.png">
                                    <span style="display:none">프라그마틱 플레이</span>
                                </div>
                                <p class="provider-title">
                                    하바네로
                                </p>
                            </div>
                            <div>
                                <div class="select-item micro" onclick="getGames('microgaming_slot')">
                                    <img src="/slot_img/micro_off.png">
                                    <span style="display:none">마이크로 게이밍</span>
                                </div>
                                <p class="provider-title">
                                    마이크로 게이밍
                                </p>
                            </div>
                            <div>
                                <div class="select-item quickspin" onclick="getGames('quickspin_slot')">
                                    <img src="/slot_img/quickspin_off.png">
                                    <span style="display:none">퀵스핀</span>
                                </div>
                                <p class="provider-title">
                                    퀵스핀
                                </p>
                            </div>
                            <div>
                                <div class="select-item blueprint" onclick="getGames('blueprint_slot')">
                                    <img src="/slot_img/blueprint_off.png">
                                    <span style="display:none">블루프린트</span>
                                </div>
                                <p class="provider-title">
                                    블루프린트
                                </p>
                            </div>
                            <div>
                                <div class="select-item relax" onclick="getGames('relax_slot')">
                                    <img src="/slot_img/rela_off.png">
                                    <span style="display:none">릴렉스</span>
                                </div>
                                <p class="provider-title">
                                    릴렉스
                                </p>
                            </div>
                            <div>
                                <div class="select-item cq9" onclick="getGames('cq9_slot')">
                                    <img src="/slot_img/cq9_off.png">
                                    <span style="display:none">씨큐나인 슬롯</span>
                                </div>
                                <p class="provider-title">
                                    씨큐나인 슬롯
                                </p>
                            </div>
                            <div>
                                <div class="select-item red_tiger" onclick="getGames('redtiger_slot')">
                                    <img src="/slot_img/red_tiger_off.png">
                                    <span style="display:none">레드타이거</span>
                                </div>
                                <p class="provider-title">
                                    레드타이거
                                </p>
                            </div>
                            <div>
                                <div class="select-item dragoon_soft" onclick="getGames('dragoon_slot')">
                                    <img src="/slot_img/dragoon_soft_off.png">
                                    <span style="display:none">드래곤 소프트</span>
                                </div>
                                <p class="provider-title">
                                    드래곤 소프트
                                </p>
                            </div>
                            <div>
                                <div class="select-item spearhead" onclick="getGames('spearhead_slot')">
                                    <img src="/slot_img/spearhead_off.png">
                                    <span style="display:none">스피어헤드</span>
                                </div>
                                <p class="provider-title">
                                    스피어헤드
                                </p>
                            </div>
                            <div>
                                <div class="select-item elysium" onclick="getGames('elysium_slot')">
                                    <img src="/slot_img/elysium_off.png">
                                    <span style="display:none">엘리시움</span>
                                </div>
                                <p class="provider-title">
                                    엘리시움
                                </p>
                            </div>
                            <div>
                                <div class="select-item gmw" onclick="getGames('gmw_slot')">
                                    <img src="/slot_img/gmw_off.png">
                                    <span style="display:none">GMW</span>
                                </div>
                                <p class="provider-title">
                                    GMW
                                </p>
                            </div>
                            <div>
                                <div class="select-item booongo" onclick="getGames('booongo_slot')">
                                    <img src="/slot_img/booongo_off.png">
                                    <span style="display:none">부운고</span>
                                </div>
                                <p class="provider-title">
                                    부운고
                                </p>
                            </div>
                            <div>
                                <div class="select-item playson" onclick="getGames('playson_slot')">
                                    <img src="/slot_img/playson_off.png">
                                    <span style="display:none">플레이손</span>
                                </div>
                                <p class="provider-title">
                                    플레이손
                                </p>
                            </div>
                            <div>
                                <div class="select-item game_art" onclick="getGames('gameart_slot')">
                                    <img src="/slot_img/game_art_off.png">
                                    <span style="display:none">게임아트</span>
                                </div>
                                <p class="provider-title">
                                    게임아트
                                </p>
                            </div>
                            <div>
                                <div class="select-item netent" onclick="getGames('netent_slot')">
                                    <img src="/slot_img/netent_off.png">
                                    <span style="display:none">넷엔트</span>
                                </div>
                                <p class="provider-title">
                                    넷엔트
                                </p>
                            </div>
                            <div>
                                <div class="select-item btg" onclick="getGames('btg_slot')">
                                    <img src="/slot_img/btg_off.png">
                                    <span style="display:none">BTG</span>
                                </div>
                                <p class="provider-title">
                                    BTG
                                </p>
                            </div>
                            <div>
                                <div class="select-item pgsoft" onclick="getGames('pgsoft_slot')">
                                    <img src="/slot_img/pg_off.png">
                                    <span style="display:none">PG 소프트</span>
                                </div>
                                <p class="provider-title">
                                    PG 소프트
                                </p>
                            </div>
                            <div>
                                <div class="select-item aspect" onclick="getGames('aspect_slot')">
                                    <img src="/slot_img/aspect_off.png">
                                    <span style="display:none">Aspect</span>
                                </div>
                                <p class="provider-title">
                                    Aspect
                                </p>
                            </div>
                            <div>
                                <div class="select-item betsoft" onclick="getGames('betsoft_slot')">
                                    <img src="/slot_img/bet_soft_off.png">
                                    <span style="display:none">벳소프트</span>
                                </div>
                                <p class="provider-title">
                                    벳소프트
                                </p>
                            </div>
                            <div>
                                <div class="select-item skywind" onclick="getGames('skywind_slot')">
                                    <img src="/slot_img/skywind_off.png">
                                    <span style="display:none">스카이윈드</span>
                                </div>
                                <p class="provider-title">
                                    스카이윈드
                                </p>
                            </div>
                            <div>
                                <div class="select-item ftg" onclick="getGames('ftg_slot')">
                                    <img src="/slot_img/ftg_off.png">
                                    <span style="display:none">FTG</span>
                                </div>
                                <p class="provider-title">
                                    FTG
                                </p>
                            </div>
                            <div>
                                <div class="select-item net" onclick="getGames('netgaming_slot')">
                                    <img src="/slot_img/net_off.png">
                                    <span style="display:none">넷 게이밍</span>
                                </div>
                                <p class="provider-title">
                                    넷 게이밍
                                </p>
                            </div>
                            <div>
                                <div class="select-item naga" onclick="getGames('naga_slot')">
                                    <img src="/slot_img/naga_off.png">
                                    <span style="display:none">NAGA</span>
                                </div>
                                <p class="provider-title">
                                    NAGA
                                </p>
                            </div>
                            <div>
                                <div class="select-item nextspin" onclick="getGames('nextspin_slot')">
                                    <img src="/slot_img/nextspin_off.png">
                                    <span style="display:none">넥스트스핀</span>
                                </div>
                                <p class="provider-title">
                                    넥스트스핀
                                </p>
                            </div>
                            <div>
                                <div class="select-item playngo" onclick="getGames('png_slot')">
                                    <img src="/slot_img/playngo_off.png">
                                    <span style="display:none">플레이엔고</span>
                                </div>
                                <p class="provider-title">
                                    플레이엔고
                                </p>
                            </div>
                            <div>
                                <div class="select-item nolimit" onclick="getGames('nlc_slot')">
                                    <img src="/slot_img/nolimit_off.png">
                                    <span style="display:none">노리밋시티</span>
                                </div>
                                <p class="provider-title">
                                    노리밋시티
                                </p>
                            </div>
                            <div>
                                <div class="select-item hacksaw" onclick="getGames('hs_slot')">
                                    <img src="/slot_img/hacksaw_off.png">
                                    <span style="display:none">핵쏘우 게이밍</span>
                                </div>
                                <p class="provider-title">
                                    핵쏘우 게이밍
                                </p>
                            </div>
                            <div>
                                <div class="select-item avata_ux" onclick="getGames('aux_slot')">
                                    <img src="/slot_img/avata_ux_off.png">
                                    <span style="display:none">아바타UX</span>
                                </div>
                                <p class="provider-title">
                                    아바타UX
                                </p>
                            </div>
                        </div>
                    </div>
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
<?php
include_once("../tail.php");
?>