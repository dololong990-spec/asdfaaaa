<?php
include_once("/var/www/toto/_/common.php");
include_once("/var/www/toto/casino/common.php");

if($member['mb_level'] < 9){
    include_once("404.php");
    exit();
}

if($member['mb_level'] == 9){
    
	$first = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$member['mb_id']}'");
    $tmpmem = explode(",",$first['grp']);
    foreach($tmpmem as $grp_str){
        if(!$grp_str) continue;
        if($reseller_1_str) $reseller_1_str .= ",";
        $reseller_1_str .= "'".$grp_str."'";
        $sec = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str}'");
        if($sec){
            $tmpmem2 = explode(",",$sec['grp']);
            foreach($tmpmem2 as $grp_str2){
                if(!$grp_str2) continue;
                if($reseller_1_str) $reseller_1_str .= ",";
                $reseller_1_str .= "'".$grp_str2."'";
                $third = sql_fetch("SELECT GROUP_CONCAT(mb_id SEPARATOR ',') AS grp FROM g5_member WHERE mb_recommend = '{$grp_str2}'");
                if($third){
                    $tmpmem3 = explode(",",$third['grp']);
                    foreach($tmpmem3 as $grp_str3){
                        if(!$grp_str3) continue;
                        if($reseller_1_str) $reseller_1_str .= ",";
                        $reseller_1_str .= "'".$grp_str3."'";
                    }

                }
            }
        }
    }

    $reseller_1 = " AND 아이디 IN ({$reseller_1_str})";
    $reseller_2 = " AND mb_id IN ({$reseller_1_str})";
    $reseller_3 = " AND username IN ({$reseller_1_str})";
}

$this_month_start = date("Y-m-01");
$this_month_end   = date("Y-m-t");
$today = date("Y-m-d");

$dep_log = sql_fetch("SELECT SUM(충전금액) AS sum,count(*) as cnt FROM 입금 WHERE 신청일 BETWEEN '$this_month_start' AND '$this_month_end' $reseller_1 AND 상태 = '처리완료' AND disp_adm = 1");
$with_log = sql_fetch("SELECT SUM(출금액) AS sum,count(*) as cnt FROM 환전 WHERE 신청일 BETWEEN '$this_month_start' AND '$this_month_end' $reseller_1 AND 상태 = '처리완료' AND disp_adm = 1");
$dep_tod_log = sql_fetch("SELECT SUM(충전금액) AS sum,count(*) as cnt FROM 입금 WHERE 신청일 LIKE '$today%' AND 상태 = '처리완료' $reseller_1 AND disp_adm = 1");
$with_tod_log = sql_fetch("SELECT SUM(출금액) AS sum,count(*) as cnt FROM 환전 WHERE 신청일 LIKE '$today%' AND 상태 = '처리완료' $reseller_1 AND disp_adm = 1");
$memberMP = sql_fetch("SELECT SUM(mb_money) AS money,sum(mb_point) as point FROM g5_member WHERE (1) $reseller_2");
$prematch = sql_fetch("SELECT SUM(betting_amt) as sum FROM betting_log WHERE bet_date BETWEEN '$this_month_start' AND '$this_month_end' AND sport_type = 'sports' $reseller_2")['sum'];
$minigame = sql_fetch("SELECT SUM(betting_amt) as sum FROM betting_log WHERE bet_date BETWEEN '$this_month_start' AND '$this_month_end' AND sport_type = 'minigame' $reseller_2")['sum'];
$minigame_wait = sql_fetch("SELECT SUM(betting_amt) as sum FROM betting_log WHERE bet_date BETWEEN '$this_month_start' AND '$this_month_end' AND bet_status = '대기' $reseller_2")['sum'];
$slot_bet = sql_fetch("SELECT SUM(amount) AS sum FROM casino_bet_info WHERE category = 'slot' AND `type` = 'BET' AND processed_at BETWEEN '$this_month_start' AND '$this_month_end' $reseller_3")['sum'];
$slot_win = sql_fetch("SELECT SUM(amount) AS sum FROM casino_bet_info WHERE category = 'slot' AND `type` = 'WIN' AND processed_at BETWEEN '$this_month_start' AND '$this_month_end' $reseller_3")['sum'];
$casino_bet = sql_fetch("SELECT SUM(amount) AS sum FROM casino_bet_info WHERE category != 'slot' AND `type` = 'BET' AND processed_at BETWEEN '$this_month_start' AND '$this_month_end' $reseller_3")['sum'];
$casino_win = sql_fetch("SELECT SUM(amount) AS sum FROM casino_bet_info WHERE category != 'slot' AND `type` = 'WIN' AND processed_at BETWEEN '$this_month_start' AND '$this_month_end' $reseller_3")['sum'];

if ($member['mb_level'] == 10) {
    $agent = get_acc("http://api.vendor-khan.com/AgentBalance");
    $agent = json_decode($agent, true);
    $agent = number_format($agent['agent_balance']);
}

/*
$prematch_win_sql = sql_query("SELECT * FROM betting_log WHERE bet_status = '당첨' AND sport_type = 'sports' $reseller_2");
while($row = sql_fetch_array($prematch_win_sql)){
    $subsql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
    $total_odds = 1;
    while($odds = sql_fetch_array($subsql)){
        if($odds['status'] != '패배'){

            $total_odds = $total_odds * $odds['odds'];
        } else {
            $total_odds = 0;
        }
    }
    $prematch_win += round(round($total_odds,2) * $row['betting_amt'],2);
}
*/

$prematch_wait_win = 0; // Initialize the variable to hold the total potential winnings

$prematch_wait_sql = sql_query("SELECT * FROM betting_log WHERE bet_status = '대기' AND sport_type = 'sports' $reseller_2");

while ($row = sql_fetch_array($prematch_wait_sql)) {
    $subsql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
    $total_odds = 1; // Initialize the variable to hold the total odds for this bet

    while ($odds = sql_fetch_array($subsql)) {
        if ($odds['status'] != '패배') {
            $total_odds *= $odds['odds']; // Multiply the odds
        } else {
            $total_odds = 0; // If any of the odds are '패배', the total odds become 0
            break; // No need to continue if one odd is '패배'
        }
    }

    // Calculate the potential winnings and add it to the total
    $prematch_wait_win += round($total_odds * $row['betting_amt'], 2);
}

/*
$minigame_win_sql = sql_query("SELECT * FROM betting_log WHERE bet_status = '당첨' AND sport_type = 'minigame' $reseller_2");
while($row = sql_fetch_array($minigame_win_sql)){
    $subsql = sql_query("SELECT * FROM betting_log_odds WHERE bet_id = '{$row['unique']}'");
    $total_odds = 1;
    while($odds = sql_fetch_array($subsql)){
        if($odds['status'] != '패배'){

            $total_odds = $total_odds * $odds['odds'];
        } else {
            $total_odds = 0;
        }
    }
    $minigame_win += round(round($total_odds,2) * $row['betting_amt'],2);
}
*/
$site_win = number_format($dep_log['sum'] - $with_log['sum']);
$casino_site_win = number_format($casino_bet - $casino_win);
$slot_site_win = number_format($slot_bet - $slot_win);
$prematch_site_win = number_format($prematch - $prematch_win);
$minigame_site_win = number_format($minigame - $minigame_win);
$total_bet_site_win = number_format(str_replace(",","",$prematch_site_win) + str_replace(",","",$minigame_site_win) + str_replace(",","",$slot_site_win) + str_replace(",","",$casino_site_win) );

$prematch = number_format($prematch);
$minigame = number_format($minigame);
$minigame_wait = number_format($minigame_wait);
$prematch_wait_win = number_format($prematch_wait_win);
$prematch_win = number_format($prematch_win);
$minigame_win = number_format($minigame_win);
$slot_bet   = number_format($slot_bet);
$slot_win   = number_format($slot_win);
$dep_log['sum']    = number_format($dep_log['sum']);
$with_log['sum']   = number_format($with_log['sum']);
$casino_bet   = number_format($casino_bet);
$casino_win   = number_format($casino_win);

?>
<html lang="en">
<head>
<meta charset="utf-8">
<link rel="icon" href="/favicon.ico">
<meta name="viewport" content="initial-scale=1,user-scalable=no,maximum-scale=1,width=device-width">
<meta name="theme-color" content="#000000">
<title>ADMINISTRATOR</title>
<script src="/js/jquery-3.6.1.min.js"></script>
<script src="/xczczxzxc/js/admin_menu.js"></script>
<script>
$(function () {
	getLive();
	setTimeout(() => {
		getLive();
	}, 5000);
	function getLive(){
		$.ajax({
				type: "GET",
				url: "/xczczxzxc/livedata.php",
				async: true,
				success:function(res){
					$(".admin_header_wrapper .charge_alarm").html(res.charge_alarm);
					$(".admin_header_wrapper .excharge_alarm").html(res.exchange_alarm);
					$(".admin_header_wrapper .new_member_alarm").html(res.new_member_alarm);
					$(".admin_header_wrapper .customer_alarm").html(res.customer_alarm);
					<?php if($member['mb_level'] == 10){ ?>
					if(parseInt(res.charge_alarm) > 0){
						var audio1 = new Audio('/xczczxzxc/css/dep2.mp3');
							audio1.play();
					}
					if(parseInt(res.exchange_alarm) > 0){
						var audio2 = new Audio('/xczczxzxc/css/with2.mp3');
							audio2.play();
					}
					if(parseInt(res.new_member_alarm) > 0){
						var audio3 = new Audio('/xczczxzxc/css/reg3.mp3');
							audio3.play();
					}
					if(parseInt(res.customer_alarm) > 0){
						var audio4 = new Audio('/xczczxzxc/css/cs4.mp3');
							audio4.play();
					}
					<?php } ?>				
				}
		});
	}
	setInterval(getLive, 45 * 1000); 
});
</script>
<link href="/xczczxzxc/css/admin.css" rel="stylesheet">
<link href="/xczczxzxc/css/main.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
<style>
	.modal {
		max-width:1900px;
	}
	footer {
		display: none;
	}
</style>
</head>
<?php if(!$iframedata){ ?>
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
										<span class="blue dep_log"><?=$dep_log['sum']?></span><span class="unit">원</span> / <span class="unit dep_cnt"><?= $dep_log['cnt']?></span>건
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										환전
									</div>
									<div class="item_value">
										<span class="red with_log"><?=$with_log['sum']?></span><span class="unit">원</span> / <span class="unit with_cnt"><?=$with_log['cnt']?></span>건
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										수익
									</div>
									<div class="item_value">
										<span class="blue site_win"><?=$site_win?></span><span class="unit">원</span>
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
										<span class="blue dep_tod_log"><?=number_format($dep_tod_log['sum'])?></span><span class="unit">원</span><span class="unit dep_tod_cnt"><?=number_format($dep_tod_log['cnt'])?></span>건
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										환전
									</div>
									<div class="item_value">
										<span class="red with_tod_log"><?=number_format($with_tod_log['sum'])?></span><span class="unit">원</span><span class="unit with_tod_cnt"><?=number_format($with_tod_log['cnt'])?></span>건
									</div>
								</div>
								<div class="info_item">
									<div class="item_title">
										수익
									</div>
									<div class="item_value">
										<span class="blue site_tod_win"><?=number_format($dep_tod_log['sum'] - $with_tod_log['sum'])?></span><span class="unit">원</span>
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
										<span class="point prematch_bet"><?=$prematch?></span> 원
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="row_info_area">
								<div class="info_item">
									<div class="item_title">
										회원 머니
									</div>
									<div class="item_value ">
										<span class="point mb_moneys"><?=number_format($memberMP['money'])?></span> 원
									</div>
								</div>
								<div class="info_item">
									<div class="item_title ">
										회원 포인트
									</div>
									<div class="item_value">
										<span class="point mb_points"><?=number_format($memberMP['point'])?></span> 원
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
										<span class="point minigame_wait"><?=$minigame_wait?></span> 원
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
										<span class="point prematch_wait_win"><?=$prematch_wait_win?></span> 원
									</div>
								</div>
							</div>
						</div>
					</div>
						<?php if($member['mb_level'] == 10){
								?>
					<div>
						<span> 통합알 : <b class="navigate total_egg"><?=$agent?></b> 원</span>
					</div>
					<?php } ?>
				</div>
				<div class="bottom_head">
					<div class="nav_header">
						<?php if($member['mb_level'] == 10){
								?>
								
						<div class="menu_item">
						<a href="/xczczxzxc/main.php"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 20 20" aria-hidden="true" height="1.7rem" width="1.7rem" xmlns="http://www.w3.org/2000/svg"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
							</a>
						</div>
						<!-- <div class="menu_item">
							<a href="/xczczxzxc/game/league/">게임관리</a>
						</div> -->
						<div class="menu_item">
							<a href="/xczczxzxc/prematch.php">프리매치</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/member.php">회원관리</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/member_casino.php">전체회원관리</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/memo_log.php">쪽지관리</a>
						</div>
						<!-- <div class="menu_item">
							<a href="/xczczxzxc/inplay/manage/">인플레이</a>
						</div> -->
						<!-- <div class="menu_item">
							<a href="/xczczxzxc/miniGame/">미니게임</a>
						</div> -->
						<!-- <div class="menu_item">
							<a href="/xczczxzxc/casino/onlineCasino/">카지노</a>
						</div> -->
						<div class="menu_item">
							<a href="/xczczxzxc/betting_total2.php">베팅관리</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/casino_betting_total.php">카지노베팅목록</a>
						</div>
						<div class="menu_item"  data-tab="tab7">
							<a href="/xczczxzxc/deposit.php">입출금관리</a>
						</div>
						<div class="menu_item">
							<a href="/_/bbs/board.php?bo_table=notice&adminshow=Y">공지사항관리</a>
						</div>
						<div class="menu_item">
							<a href="/_/bbs/board.php?bo_table=event&adminshow=Y">이벤트관리</a>
						</div>
						<div class="menu_item">
							<a href="/_/bbs/qalist.php?adminshow=Y">1대1문의</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/reseller.php">총판/가맹 관리</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/member_comp.php">회원별 콤프 관리</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/site_setting.php">사이트 설정</a>
						</div>
						<!-- <div class="menu_item">
							<a href="/xczczxzxc/setting/site">환경설정</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/monitoring/memberActivity/">모니터링<span class="ant-badge ant-badge-not-a-wrapper badge_monitoring css-1x5bhkn"><sup data-show="true" class="ant-scroll-number ant-badge-count" title="3"><bdi><span class="ant-scroll-number-only" style="transition: none 0s ease 0s;"><span class="ant-scroll-number-only-unit current">3</span></span></bdi></sup></span></a>
						</div> -->
								<?
						}?>
						<?php if($member['mb_level'] == 9){ ?>
						<div class="menu_item">
						<a href="/xczczxzxc/main.php"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 20 20" aria-hidden="true" height="1.7rem" width="1.7rem" xmlns="http://www.w3.org/2000/svg"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
							</a>
						</div>
						<!-- <div class="menu_item">
							<a href="/xczczxzxc/game/league/">게임관리</a>
						</div> -->
						<div class="menu_item">
							<a href="/xczczxzxc/member.php">회원관리</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/betting_total.php">베팅관리</a>
						</div>
						<div class="menu_item"  data-tab="tab7">
							<a href="/xczczxzxc/deposit.php">입출금관리</a>
						</div>
						<div class="menu_item">
							<a href="/xczczxzxc/reseller.php">총판/가맹 관리</a>
						</div>
						<?php } ?>
					</div>
					<div id="tab1" class="follow_menu" style="left: 56.0938px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/game/league/">리그관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/game/nation/">국가관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/game/category/">종목관리(배당마진설정)</a>
						</div>
					</div>
					<div id="tab2" class="follow_menu" style="left: 138.031px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/prematch/manage/">게임관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/prematch/done/">완료</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/prematch/doneNoBatting/">완료(베팅실린게임만)</a>
						</div>				
						<div class="follow_menu_item">
							<a href="/xczczxzxc/prematch/allocation/">배당완료(일반)</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/prematch/deleteCancel/">삭제</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/prematch/addGame/">추가게임관리</a>
						</div>
					</div>
					<div id="tab3" class="follow_menu" style="left: 219.969px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/inplay/manage/">게임관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/inplay/done/">완료</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/inplay/doneNoBatting/">완료(베팅실린게임만)</a>
						</div>				
						<div class="follow_menu_item">
							<a href="/xczczxzxc/inplay/allocation/">배당완료(일반)</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/inplay/deleteCancel/">삭제</a>
						</div>					
					</div>		
					<div id="tab4" class="follow_menu">
										
					</div>	
					<div id="tab5" class="follow_menu" style="left: 383.844px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/casino/onlineCasino/">온라인카지노</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/casino/slot/">슬롯</a>
						</div>										
					</div>
					<div id="tab6" class="follow_menu" style="left: 452.297px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/batting/total/">전체 베팅내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/batting/sports/">스포츠/미니게임 배팅내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/batting/casino/">카지노/슬롯 뱨팅내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/batting/ing/">진행중인 베팅경기</a>
						</div>						
						<div class="follow_menu_item">
							<a href="/xczczxzxc/batting/mini/">미니게임 통계</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/batting/sportsLog/">스포츠 베팅통계</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/batting/member/">회원별 게임통계</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/batting/rank/">베팅순위</a>
						</div>
					</div>
					
					<?php if($member['mb_level'] == 10){ ?>
					<div id="tab7" class="follow_menu" style="left: 421.234px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/deposit.php">충전내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/withdraw.php">환전내역</a>
						</div>	
						<div class="follow_menu_item">
							<a href="/xczczxzxc/money_log.php">머니내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/point_log.php">포인트내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/point_log.php?&sfl=po_content&stx=입금%20보너스">포인트-입금 보너스 내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/point_log.php?&sfl=po_rel_table&stx=@admin">포인트-관리자 임의지급 내역</a>
						</div>
					</div>
					<?php } ?>
					<?php if($member['mb_level'] == 9){ ?>
					<div id="tab7" class="follow_menu" style="left: 244.234px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/deposit.php">충전내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/withdraw.php">환전내역</a>
						</div>	
						<div class="follow_menu_item">
							<a href="/xczczxzxc/money_log.php">머니내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/point_log.php">포인트내역</a>
						</div>
					</div>
					<?php } ?>
					<div id="tab8" class="follow_menu" style="left: 629.656px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/customer/">고객센터</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/notice/">공지</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/event/">이벤트</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/attendanceEvent/">출석부</a>
						</div>						
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/rules/">규정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/popup/">공지팝업</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/joinNote/">가입쪽지</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/banner/">배너</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/note/">쪽지관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/cs/template/">템플릿관리</a>
						</div>
					</div>
					<div id="tab9" class="follow_menu" style="left: 711.594px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/member/manage/">회원관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/member/undeposited/">미입금회원관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/member/delete/">삭제 회원 관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/member/black/">블랙 회원 관리</a>
						</div>						
						<div class="follow_menu_item">
							<a href="/xczczxzxc/member/changeInfoLog/">회원정보수정내역</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/member/recharge/">회원별 충/환전 통계</a>
						</div>						
					</div>
					<div id="tab10" class="follow_menu" style="left: 793.531px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/partner/detail/">총판관리</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/partner/short/">총판간소화</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/partner/joinKey/">가입코드 관리</a>
						</div>											
					</div>
					<div id="tab11" class="follow_menu" style="left: 911.719px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/setting/site/">사이트설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/setting/level/">레벨별설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/setting/batting/">베팅 설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/setting/battingLimitClear/">조합 베팅 설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/setting/domain/">도메인설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/setting/ip/">IP차단</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/setting/bank/">은행설정</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/setting/xczczxzxc/">관리자관리</a>
						</div>						
					</div>
					<div id="tab12" class="follow_menu" style="left: 993.656px;">
						<div class="follow_menu_item">
							<a href="/xczczxzxc/monitoring/memberActivity/">회원(총판) 활동</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/monitoring/adminActivity/">관리자활동</a>
						</div>
						<div class="follow_menu_item">
							<a href="/xczczxzxc/monitoring/duplicationIp/">중복 아이피</a>
						</div>										
					</div>
					<?php if($member['mb_level'] == 10) { ?>
					<div class="etc_header">
						<div class="icon_head">
							<span class="ant-badge css-1x5bhkn">
							<div class="badge_box">
								<a href="/xczczxzxc/deposit.php">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 256 256" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>충전요청</title><path d="M150.81,131.79a8,8,0,0,1,.35,7.79l-16,32a8,8,0,0,1-14.32-7.16L131.06,144H112a8,8,0,0,1-7.16-11.58l16-32a8,8,0,1,1,14.32,7.16L124.94,128H144A8,8,0,0,1,150.81,131.79ZM96,16h64a8,8,0,0,0,0-16H96a8,8,0,0,0,0,16ZM200,56V224a24,24,0,0,1-24,24H80a24,24,0,0,1-24-24V56A24,24,0,0,1,80,32h96A24,24,0,0,1,200,56Zm-16,0a8,8,0,0,0-8-8H80a8,8,0,0,0-8,8V224a8,8,0,0,0,8,8h96a8,8,0,0,0,8-8Z"></path></svg><span class="title">충전요청</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper charge_alarm">
								0
							</div>
							</span><span class="ant-badge exchange css-1x5bhkn">
							<div class="badge_box">
								<a href="/xczczxzxc/withdraw.php">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 24 24" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>환전요청</title><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M7 10c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 6c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm8.01-1c-1.65 0-3 1.35-3 3s1.35 3 3 3 3-1.35 3-3-1.35-3-3-3zm0 4c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zM16.5 3C13.47 3 11 5.47 11 8.5s2.47 5.5 5.5 5.5S22 11.53 22 8.5 19.53 3 16.5 3zm0 9c-1.93 0-3.5-1.57-3.5-3.5S14.57 5 16.5 5 20 6.57 20 8.5 18.43 12 16.5 12z"></path></svg><span class="title">환전요청</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper excharge_alarm">
								0
							</div>
							</span><span class="ant-badge css-1x5bhkn">
							<div class="badge_box">
								<a href="/xczczxzxc/member.php">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 16 16" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>신규가입자</title><path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0Zm-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path><path d="M2 13c0 1 1 1 1 1h5.256A4.493 4.493 0 0 1 8 12.5a4.49 4.49 0 0 1 1.544-3.393C9.077 9.038 8.564 9 8 9c-5 0-6 3-6 4Z"></path></svg><span class="title">신규가입자</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper new_member_alarm">
								0
							</div>
							</span><span class="ant-badge css-1x5bhkn">
							<div class="badge_box">
								<a href="/_/bbs/qalist.php?adminshow=Y">
								<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewbox="0 0 16 16" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><title>고객센터</title><path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z"></path></svg><span class="title">고객센터</span></a>
							</div>
							<div class="ant-scroll-number-custom-component count_wrapper customer_alarm">
								0
							</div>
							</span>
							<!-- <div class="badge_box logout">
								<svg stroke="currentColor" fill="none" stroke-width="2" viewbox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" color="#fff" height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" style="color: rgb(255, 255, 255);"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M7 6a7.75 7.75 0 1 0 10 0"></path><path d="M12 4l0 8"></path></svg><span class="title">로그아웃</span>
							</div> -->
						</div>
					</div>
					<?php  } ?>
				</div>				
			</div>
<?php } ?>