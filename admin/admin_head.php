<?php
include_once("/var/www/toto/_/common.php");
?>
<html lang="en">
<head>
<meta charset="utf-8">
<link rel="icon" href="/favicon.ico">
<meta name="viewport" content="initial-scale=1,user-scalable=no,maximum-scale=1,width=device-width">
<meta name="theme-color" content="#000000">
<title>ADMINISTRATOR</title>
<script src="/js/jquery-3.6.1.min.js"></script>
<script src="/admin/js/admin_menu.js"></script>
<link href="/admin/css/admin.css" rel="stylesheet">
<link href="/admin/css/main.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
<style>
	.modal {
		max-width:1900px;
	}
</style>
</head>
<body>
<div id="root">
	<div class="css-1x5bhkn ant-app">
		<div class="admin_layout_wrapper">
			<div class="admin_header_wrapper">
				<div>
				</div>
				<div class="top_head">
					<div class="summary_amount_box">
						<div class="row">
							<div class="label">
								이번달
							</div>
							<div class="row_info_area">
								<div class="info_item">
									<div class="item_title">
										충전
									</div>
									<div class="item_value">
										<span class="blue">55,520,000</span><span class="unit">원</span> / 68<span class="unit">건</span>
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										환전
									</div>
									<div class="item_value">
										<span class="red">12,460,000</span><span class="unit">원</span> / 5<span class="unit">건</span>
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										수익
									</div>
									<div class="item_value">
										<span class="blue">43,060,000</span><span class="unit">원</span>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="label">
								오늘
							</div>
							<div class="row_info_area">
								<div class="info_item">
									<div class="item_title">
										충전
									</div>
									<div class="item_value">
										<span class="blue">5,000,000</span><span class="unit">원</span> / 3<span class="unit">건</span>
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										환전
									</div>
									<div class="item_value">
										<span class="red">0</span><span class="unit">원</span> / 0<span class="unit">건</span>
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										수익
									</div>
									<div class="item_value">
										<span class="blue">5,000,000</span><span class="unit">원</span>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="summary_amount_box amount">
						<div class="row">
							<div class="row_info_area">
								<div class="info_item">
									<div class="item_title">
										회원 스포츠/미니게임
									</div>
									<div class="item_value">
										<span class="point">130,922,913</span> 원
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										회원 카지노/슬롯
									</div>
									<div class="item_value">
										<span class="point">51,200</span> 원
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="row_info_area">
								<div class="info_item">
									<div class="item_title">
										회원 총 정산금
									</div>
									<div class="item_value">
										<span class="point">2,461,322</span> 원
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										회원 포인트
									</div>
									<div class="item_value">
										<span class="point">3,766,052</span> 원
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="summary_amount_box ing_amount">
						<div class="row">
							<div class="row_info_area">
								<div class="info_item">
									<div class="item_title">
										진행중인 스포츠/미니게임 베팅금 / 건수
									</div>
									<div class="item_value">
										<span class="point">75,000</span> 원 / <span class="point">10</span> 건
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="row_info_area">
								<div class="info_item">
									<div class="item_title">
										진행중인 스포츠/미니게임 예상당첨금
									</div>
									<div class="item_value">
										<span class="point">165,550</span> 원
									</div>
								</div>
							</div>
						</div>
					</div>
					<div>
						<span> 통합알 : <b class="navigate">46,199</b> 원</span>
					</div>
				</div>
				<div class="bottom_head">
					<div class="nav_header">
						<div class="menu_item">
							<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 20 20" aria-hidden="true" height="1.7rem" width="1.7rem" xmlns="http://www.w3.org/2000/svg"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
						</div>
						<div class="menu_item" data-tab="tab1">
							<a href="/admin/game/league/">게임관리</a>
						</div>
						<div class="menu_item" data-tab="tab2">
							<a href="/admin/prematch/manage/">프리매치</a>
						</div>
						<div class="menu_item" data-tab="tab3">
							<a href="/admin/inplay/manage/">인플레이</a>
						</div>
						<div class="menu_item" data-tab="tab4">
							<a href="/admin/miniGame/">미니게임</a>
						</div>
						<div class="menu_item" data-tab="tab5">
							<a href="/admin/casino/onlineCasino/">카지노</a>
						</div>
						<div class="menu_item" data-tab="tab6">
							<a href="/admin/batting/total/">베팅관리</a>
						</div>
						<div class="menu_item" data-tab="tab7">
							<a href="/admin/recharge/charge/">충환전관리</a>
						</div>
						<div class="menu_item" data-tab="tab8">
							<a href="/admin/cs/customer/">고객대응</a>
						</div>
						<div class="menu_item" data-tab="tab9">
							<a href="/admin/member/manage/">회원관리</a>
						</div>
						<div class="menu_item" data-tab="tab10">
							<a href="/admin/partner/detail">총판/가맹 관리</a>
						</div>
						<div class="menu_item" data-tab="tab11">
							<a href="/admin/setting/site">환경설정</a>
						</div>
						<div class="menu_item" data-tab="tab12">
							<a href="/admin/monitoring/memberActivity/">모니터링<span class="ant-badge ant-badge-not-a-wrapper badge_monitoring css-1x5bhkn"><sup data-show="true" class="ant-scroll-number ant-badge-count" title="3"><bdi><span class="ant-scroll-number-only" style="transition: none 0s ease 0s;"><span class="ant-scroll-number-only-unit current">3</span></span></bdi></sup></span></a>
						</div>
					</div>
					<div id="tab1" class="follow_menu" style="left: 56.0938px;">
						<div class="follow_menu_item">
							<a href="/admin/game/league/">리그관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/game/nation/">국가관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/game/category/">종목관리(배당마진설정)</a>
						</div>
					</div>
					<div id="tab2" class="follow_menu" style="left: 138.031px;">
						<div class="follow_menu_item">
							<a href="/admin/prematch/manage/">게임관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/prematch/done/">완료</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/prematch/doneNoBatting/">완료(베팅실린게임만)</a>
						</div>				
						<div class="follow_menu_item">
							<a href="/admin/prematch/allocation/">배당완료(일반)</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/prematch/deleteCancel/">삭제</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/prematch/addGame/">추가게임관리</a>
						</div>
					</div>
					<div id="tab3" class="follow_menu" style="left: 219.969px;">
						<div class="follow_menu_item">
							<a href="/admin/inplay/manage/">게임관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/inplay/done/">완료</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/inplay/doneNoBatting/">완료(베팅실린게임만)</a>
						</div>				
						<div class="follow_menu_item">
							<a href="/admin/inplay/allocation/">배당완료(일반)</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/inplay/deleteCancel/">삭제</a>
						</div>					
					</div>		
					<div id="tab4" class="follow_menu">
										
					</div>	
					<div id="tab5" class="follow_menu" style="left: 383.844px;">
						<div class="follow_menu_item">
							<a href="/admin/casino/onlineCasino/">온라인카지노</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/casino/slot/">슬롯</a>
						</div>										
					</div>
					<div id="tab6" class="follow_menu" style="left: 452.297px;">
						<div class="follow_menu_item">
							<a href="/admin/batting/total/">전체 베팅내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/batting/sports/">스포츠/미니게임 배팅내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/batting/casino/">카지노/슬롯 뱨팅내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/batting/ing/">진행중인 베팅경기</a>
						</div>						
						<div class="follow_menu_item">
							<a href="/admin/batting/mini/">미니게임 통계</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/batting/sportsLog/">스포츠 베팅통계</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/batting/member/">회원별 게임통계</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/batting/rank/">베팅순위</a>
						</div>
					</div>
					<div id="tab7" class="follow_menu" style="left: 534.234px;">
						<div class="follow_menu_item">
							<a href="/admin/recharge/charge/">충전내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/recharge/exchange/">환전내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/recharge/processLog/">[충/환전 처리 로그]</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/recharge/rechargeLog/">충/환전 통합내역</a>
						</div>						
						<div class="follow_menu_item">
							<a href="/admin/recharge/moneyLog/">머니내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/recharge/pointLog/">포인트내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/recharge/pointTotal/">포인트통계[전체]</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/recharge/pointMember/">포인트통계[회원별]</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/recharge/partnerLog/">총판 정산금 내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/recharge/totalStatus/">종합 매출 현황</a>
						</div>
					</div>
					<div id="tab8" class="follow_menu" style="left: 629.656px;">
						<div class="follow_menu_item">
							<a href="/admin/cs/customer/">고객센터</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/cs/notice/">공지</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/cs/event/">이벤트</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/cs/attendanceEvent/">출석부</a>
						</div>						
						<div class="follow_menu_item">
							<a href="/admin/cs/rules/">규정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/cs/popup/">공지팝업</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/cs/joinNote/">가입쪽지</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/cs/banner/">배너</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/cs/note/">쪽지관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/cs/template/">템플릿관리</a>
						</div>
					</div>
					<div id="tab9" class="follow_menu" style="left: 711.594px;">
						<div class="follow_menu_item">
							<a href="/admin/member/manage/">회원관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/member/undeposited/">미입금회원관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/member/delete/">삭제 회원 관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/member/black/">블랙 회원 관리</a>
						</div>						
						<div class="follow_menu_item">
							<a href="/admin/member/changeInfoLog/">회원정보수정내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/member/recharge/">회원별 충/환전 통계</a>
						</div>						
					</div>
					<div id="tab10" class="follow_menu" style="left: 793.531px;">
						<div class="follow_menu_item">
							<a href="/admin/partner/detail/">총판관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/partner/short/">총판간소화</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/partner/joinKey/">가입코드 관리</a>
						</div>											
					</div>
					<div id="tab11" class="follow_menu" style="left: 911.719px;">
						<div class="follow_menu_item">
							<a href="/admin/setting/site/">사이트설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/setting/level/">레벨별설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/setting/batting/">베팅 설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/setting/battingLimitClear/">조합 베팅 설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/setting/domain/">도메인설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/setting/ip/">IP차단</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/setting/bank/">은행설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/setting/admin/">관리자관리</a>
						</div>						
					</div>
					<div id="tab12" class="follow_menu" style="left: 993.656px;">
						<div class="follow_menu_item">
							<a href="/admin/monitoring/memberActivity/">회원(총판) 활동</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/monitoring/adminActivity/">관리자활동</a>
						</div>
						<div class="follow_menu_item">
							<a href="/admin/monitoring/duplicationIp/">중복 아이피</a>
						</div>										
					</div>
					<div class="etc_header">
						<div class="icon_head">
							<span class="ant-badge css-1x5bhkn">
							<div class="badge_box">
								<a href="/admin/recharge/charge/">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>충전요청</title><path d="M150.81,131.79a8,8,0,0,1,.35,7.79l-16,32a8,8,0,0,1-14.32-7.16L131.06,144H112a8,8,0,0,1-7.16-11.58l16-32a8,8,0,1,1,14.32,7.16L124.94,128H144A8,8,0,0,1,150.81,131.79ZM96,16h64a8,8,0,0,0,0-16H96a8,8,0,0,0,0,16ZM200,56V224a24,24,0,0,1-24,24H80a24,24,0,0,1-24-24V56A24,24,0,0,1,80,32h96A24,24,0,0,1,200,56Zm-16,0a8,8,0,0,0-8-8H80a8,8,0,0,0-8,8V224a8,8,0,0,0,8,8h96a8,8,0,0,0,8-8Z"></path></svg><span class="title">충전요청</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper">
								0
							</div>
							</span><span class="ant-badge exchange css-1x5bhkn">
							<div class="badge_box">
								<a href="/admin/recharge/exchange/">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>환전요청</title><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm8.01-1c-1.65 0-3 1.35-3 3s1.35 3 3 3 3-1.35 3-3-1.35-3-3-3zm0 4c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zM16.5 3C13.47 3 11 5.47 11 8.5s2.47 5.5 5.5 5.5S22 11.53 22 8.5 19.53 3 16.5 3zm0 9c-1.93 0-3.5-1.57-3.5-3.5S14.57 5 16.5 5 20 6.57 20 8.5 18.43 12 16.5 12z"></path></svg><span class="title">환전요청</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper">
								0
							</div>
							</span><span class="ant-badge css-1x5bhkn">
							<div class="badge_box">
								<a href="/admin/member/manage/">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 16 16" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>신규가입자</title><path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0Zm-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path><path d="M2 13c0 1 1 1 1 1h5.256A4.493 4.493 0 0 1 8 12.5a4.49 4.49 0 0 1 1.544-3.393C9.077 9.038 8.564 9 8 9c-5 0-6 3-6 4Z"></path></svg><span class="title">신규가입자</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper">
								0
							</div>
							</span><span class="ant-badge css-1x5bhkn">
							<div class="badge_box">
								<a href="/admin/cs/customer/">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 16 16" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>고객센터</title><path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z"></path></svg><span class="title">고객센터</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper">
								4
							</div>
							</span><span class="ant-badge css-1x5bhkn">
							<div class="badge_box">
								<a href="/admin/miniGame/">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>미니게임</title><path d="M192,20a12,12,0,0,0-12,12V60H76V32a12,12,0,0,0-24,0V224a12,12,0,0,0,24,0V196H180v28a12,12,0,0,0,24,0V32A12,12,0,0,0,192,20ZM180,84v32H76V84ZM76,172V140H180v32Z"></path></svg><span class="title">미니게임</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper blue">
								0
							</div>
							</span><span class="ant-badge css-1x5bhkn">
							<div class="badge_box">
								<a href="/admin/batting/sports/">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 512 512" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>베팅</title><path d="M440.88 129.37L288.16 40.62a64.14 64.14 0 00-64.33 0L71.12 129.37a4 4 0 000 6.9L254 243.85a4 4 0 004.06 0L440.9 136.27a4 4 0 00-.02-6.9zM256 152c-13.25 0-24-7.16-24-16s10.75-16 24-16 24 7.16 24 16-10.75 16-24 16zm-18 118.81L54 163.48a4 4 0 00-6 3.46v173.92a48 48 0 0023.84 41.39L234 479.48a4 4 0 006-3.46V274.27a4 4 0 00-2-3.46zM96 368c-8.84 0-16-10.75-16-24s7.16-24 16-24 16 10.75 16 24-7.16 24-16 24zm96-32c-8.84 0-16-10.75-16-24s7.16-24 16-24 16 10.75 16 24-7.16 24-16 24zm266-172.49L274 271.56a4 4 0 00-2 3.45V476a4 4 0 006 3.46l162.15-97.23A48 48 0 00464 340.86V167a4 4 0 00-6-3.49zM320 424c-8.84 0-16-10.75-16-24s7.16-24 16-24 16 10.75 16 24-7.16 24-16 24zm0-88c-8.84 0-16-10.75-16-24s7.16-24 16-24 16 10.75 16 24-7.16 24-16 24zm96 32c-8.84 0-16-10.75-16-24s7.16-24 16-24 16 10.75 16 24-7.16 24-16 24zm0-88c-8.84 0-16-10.75-16-24s7.16-24 16-24 16 10.75 16 24-7.16 24-16 24z"></path></svg><span class="title">베팅</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper blue">
								0
							</div>
							</span>
							<div class="badge_box">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 512 512" class="cursor_pointer alarm" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><path d="M275.5 96l-96 96h-96v128h96l96 96V96zm50.863 89.637l-12.726 12.726L371.273 256l-57.636 57.637 12.726 12.726L384 268.727l57.637 57.636 12.726-12.726L396.727 256l57.636-57.637-12.726-12.726L384 243.273l-57.637-57.636z"></path></svg><span class="title">소리 켜기</span>
							</div>
							<div class="badge_box" style="cursor: pointer;">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 512 512" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><path d="M275.5 96l-96 96h-96v128h96l96 96V96zm51.46 27.668l-4.66 17.387c52.066 13.95 88.2 61.04 88.2 114.945 0 53.904-36.134 100.994-88.2 114.945l4.66 17.387C386.81 372.295 428.5 317.962 428.5 256c0-61.963-41.69-116.295-101.54-132.332zm-12.425 46.365l-4.658 17.387C340.96 195.748 362.5 223.822 362.5 256s-21.54 60.252-52.623 68.58l4.658 17.387C353.402 331.552 380.5 296.237 380.5 256c0-40.238-27.098-75.552-65.965-85.967zm-12.424 46.363l-4.657 17.387C307.55 236.49 314.5 245.547 314.5 256s-6.95 19.51-17.047 22.217l4.658 17.387c17.884-4.792 30.39-21.09 30.39-39.604 0-18.513-12.506-34.812-30.39-39.604z"></path></svg><span class="title">소리 설정</span>
							</div>
							<div class="badge_box logout">
								<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 6a7.75 7.75 0 1 0 10 0"></path><path d="M12 4l0 8"></path></svg><span class="title">로그아웃</span>
							</div>
						</div>
						<input placeholder="회원정보 입력 후 엔터" class="ant-input css-1x5bhkn user_info_search" type="text" value="">
					</div>
				</div>				
			</div>
