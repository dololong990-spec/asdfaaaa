<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가


include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
?>

<html lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="initial-scale=1,user-scalable=no,maximum-scale=1,width=device-width">
    <link rel="icon" href="/favicon.ico">
    <title>BEAR</title>
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="/m/js/main.js?<?=time()?>"></script>
    <link href="/m/css/style.css" rel="stylesheet">
    <link href="/m/css/main.css" rel="stylesheet">
</head>
<body class="mobile white">
<div id="app" data-v-app="">
    <section class="header-wrapper">
        <header>
            <div>
                <img class="menu-img" src="/m/img/head/menu.png">
            </div>
            <div>
                <a href="/m/"><img class="logo-img" src="/m/img/head/logo.png"></a>
            </div>
            <div class="right-menu-box">
                <div class="p-speeddial p-component p-speeddial-linear p-speeddial-direction-down header-speed-dial" style="right: 0px; top: 24px;">
                    <button class="p-button p-component p-button-icon-only p-speeddial-button p-button-rounded p-speeddial-rotate" type="button">
                        <span class="pi pi-user p-button-icon"></span><span class="p-button-label">&nbsp;</span>
                    </button>
                    <?php if(!$member['mb_id']) { ?>
                        <ul class="p-speeddial-list" role="menu">
                            <li class="p-speeddial-item login" role="none" style="transition-delay: 0ms;"><a href="#" role="menuitem" class="p-speeddial-action"><span class="p-speeddial-action-icon pi pi-sign-in"></span></a></li>
                            <li class="p-speeddial-item join" role="none" style="transition-delay: 30ms;"><a href="#" role="menuitem" class="p-speeddial-action"><span class="p-speeddial-action-icon pi pi-user-plus"></span></a></li>
                            <li class="p-speeddial-item" role="none" style="transition-delay: 90ms;"><a href="#" role="menuitem" class="p-speeddial-action"><span class="p-speeddial-action-icon pi pi-telegram"></span></a></li>
                        </ul>
                    <?php } else { ?>
                        <ul class="p-speeddial-list" role="menu">
                            <li class="p-speeddial-item" role="none" style="transition-delay: 0ms;" onclick="location.href='/m/mypage.php'"><a href="/m/mypage.php" role="menuitem" class="p-speeddial-action"><span class="p-speeddial-action-icon pi pi-user-edit"></span></a></li>
                            <li class="p-speeddial-item" role="none" style="transition-delay: 30ms;"><a href="#" role="menuitem" class="p-speeddial-action"><span class="p-speeddial-action-icon pi pi-telegram"></span></a></li>
                            <li class="p-speeddial-item" role="none" style="transition-delay: 60ms;" onclick="location.href='/_/bbs/logout.php?url=<?=$_SERVER['REQUEST_URI']?>'"><a href="/_/bbs/logout.php?url=<?=$_SERVER['REQUEST_URI']?>" role="menuitem" class="p-speeddial-action"><span class="p-speeddial-action-icon pi pi-sign-out"></span></a></li>
                        </ul>
                    <?php } ?>
                </div>
            </div>
        </header>
    </section>
    <div class="main-container">
