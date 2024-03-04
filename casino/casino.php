<?php
include_once("./common.php");
include_once("../head.php");
if(!$id) $id = "pragmatic_slot";
?>
<style>
    .slot-select-container .select-container .select-box .select-item {
        width: 400px !important;
        height: 170px !important;
    }
    .slot-select-container .select-container .select-box .select-item img {
        width: 400px !important;
        border-radius: 15px !important;;
        filter: none !important;
        border: 2px solid #ccc;
    }
    .white .slot-select-container .select-box {
        background: #1a1a1a !important;
        box-shadow: none !important;
    }
    .slot-select-container .select-container .select-box .provider-title {
        color: #ffffff !important;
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
                            에볼루션 카지노
                        </p>
                    </div>
                    <div class="select-container">
                        <div class="select-box" style="max-height: 1047px;">
                            <div>
                                <div class="select-item pragmatic active" onclick="accessGame('evolution_casino','lobby1000')">
                                    <img src="/img/casino/evol.png">
                                    <span style="display:none">에볼루션 카지노</span>
                                </div>
                                <p class="provider-title">
                                    에볼루션 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item pragmatic " onclick="accessGame('pragmatic_casino','lobby1000')">
                                    <img src="/img/casino/pp.png">
                                    <span style="display:none">프라그마틱 카지노</span>
                                </div>
                                <p class="provider-title">
                                    프라그마틱 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item habanero" onclick="getGames('habanero_slot')">
                                    <img src="/img/casino/playtech.png">
                                    <span style="display:none">플레이텍 카지노</span>
                                </div>
                                <p class="provider-title">
                                    플레이텍 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item micro" onclick="getGames('microgaming_slot')">
                                    <img src="/img/casino/skywind.png">
                                    <span style="display:none">스카이윈드 카지노</span>
                                </div>
                                <p class="provider-title">
                                    스카이윈드 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item quickspin" onclick="getGames('quickspin_slot')">
                                    <img src="/img/casino/taisan.png">
                                    <span style="display:none">타이산 카지노</span>
                                </div>
                                <p class="provider-title">
                                    타이산 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item blueprint" onclick="getGames('blueprint_slot')">
                                    <img src="/img/casino/micro.png">
                                    <span style="display:none">마이크로게이밍 카지노</span>
                                </div>
                                <p class="provider-title">
                                    마이크로게이밍 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item relax" onclick="getGames('relax_slot')">
                                    <img src="/img/casino/btg.png">
                                    <span style="display:none">빅게이밍 카지노</span>
                                </div>
                                <p class="provider-title">
                                    빅게이밍 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item cq9" onclick="getGames('cq9_slot')">
                                    <img src="/img/casino/cq9.png">
                                    <span style="display:none">CQ9 카지노</span>
                                </div>
                                <p class="provider-title">
                                    CQ9 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item red_tiger" onclick="getGames('redtiger_slot')">
                                    <img src="/img/casino/ezugi.png">
                                    <span style="display:none">이주기 카지노</span>
                                </div>
                                <p class="provider-title">
                                    이주기 카지노
                                </p>
                            </div>
                            <div>
                                <div class="select-item dragoon_soft" onclick="getGames('dragoon_slot')">
                                    <img src="/img/casino/asia.png">
                                    <span style="display:none">아시안게이밍 카지노</span>
                                </div>
                                <p class="provider-title">
                                    아시안게이밍 카지노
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