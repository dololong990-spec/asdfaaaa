<?php
$db_host = "localhost";
$db_name = "bellygom";

$db_id = 'root';
$db_pw = '1Q2w3e4r!';

$dbconn = mysqli_connect("$db_host", "$db_id", "$db_pw", "$db_name");
var_dump($_SESSION);
?>
<html lang="en"><head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="//code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<link type="text/css" rel="Stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/ui-lightness/jquery-ui.css">
    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="/sports/style.css">
    <script>
       $(function () {
            
            $(".morebtn").on("click",function(){
                var id = $(this).data("id");
                var className = `.class_${id}`;
                $(className).toggle();
                var isopen = $(this).data("isopen");
                console.log(isopen);
                if(isopen == false){
                    $(this).html("닫기");
                    $(this).data("isopen",true);
                } else {
                    $(this).html($(this).data("beforetext"));
                    $(this).data("isopen",false);
                }
            });
            
            setTimeout("resizeBetSlip()", 100);

            $(".betting").on("click",function(){
                var data = $(this).data("odds");
                var that = $(this); 
                $.ajax({
                    url: '/sports/addBet.php',
                    type: 'POST',
                    data: {'odds':data},
                    success: function(res){
                        if(res.code == true){
                            if(that.hasClass("betSelectColor")){
                                that.removeClass("betSelectColor");
                                that.addClass("betOnColor");
                            } else {
                                that.removeClass("betOnColor");
                                that.addClass("betSelectColor");
                            }
                        } else {
                            alert(res.msg);
                        }
                    }
                });
            });

       });
       
    var _isMoveBetSlip = true;
    var _oldWindowWidth = 0;

    function MoveBetSlip()
    {
        if(_isMoveBetSlip)
            _isMoveBetSlip = false;
        else
            _isMoveBetSlip = true;
    }
 
    function viewBetSlip() {
        if ($(".betSlipBarMobile").height() == "50") {
            $(".betSlipBarMobile").animate({ height: "80%" }, 500);
            $(".imgBetSlipBtn").html('<i class="fa-solid fa-chevron-down"></i>');

            //body 스크롤 정지
            $("body").css("overflow-y", "hidden");
        }
        else {
            $(".betSlipBarMobile").animate({ height: "50px" }, 500);
            $(".imgBetSlipBtn").html('<i class="fa-solid fa-chevron-up"></i>');

            //body 스크롤 사용
            $("body").css("overflow-y", "auto");
        }
    }

    function betCallback() {
        $("#game_pick_num").text(_selectGameInfo.length);
    }

    function resizeBetSlip() {
        var windowWidth = $(window).width();
        var $divBetSlip = $("#divBetSlip");
        var divBetSlipHtml = '<div id="divBetSlip">' + $divBetSlip.html() + '</div>';
        $divBetSlip.remove();
        if (windowWidth >= 1000) {
            //PC
            _isMoveBetSlip = true;
            $(".betSlipBarMobile").after(divBetSlipHtml);

        }
        else {
            //Mobile
            _isMoveBetSlip = false;
            $(".betSlipBarMobile").append(divBetSlipHtml);
        }
    }


    $(window).resize(function () {
        //가로만 감지
        var windowWidth = $(window).width();

        if (_oldWindowWidth != windowWidth) {
            resizeBetSlip();
            _oldWindowWidth = windowWidth;
        }
    });
    </script>
  </head>

  <body>
    <main>
        <div class="container-fluid">
            <div class="col-sm-9">
                
      <div class="gameContain">
    <div class="list">
        <!-- 여기서 캐쉬 정의하면 aspx 까지 전체 적용됨 CS에서 적용해야 컨트롤만 적용됨. -->
        <div class="gameList">
            <div class="sportTopBox">
                <div class="sportTypeBox">
                    <div id="sportTypeMenu_"<?=(!$_GET['sport']) ? ' class="on"':""?>><a href="/sports/?"><i class="fas fa-trophy"></i> 전체</a></div>
                    <div id="sportTypeMenu_41"<?=($_GET['sport'] == "soccer") ? ' class="on"':""?>><a href="/sports/?sport=soccer"><i class="fas fa-futbol"></i> 축구</a></div>
                    <div id="sportTypeMenu_42"<?=($_GET['sport'] == "baseball") ? ' class="on"':""?>><a href="/sports/?sport=baseball"><i class="fa-solid fa-baseball-bat-ball"></i> 야구</a></div>
                    <div id="sportTypeMenu_43"<?=($_GET['sport'] == "basketball") ? ' class="on"':""?>><a href="/sports/?sport=basketball"><i class="fas fa-basketball-ball"></i> 농구</a></div>
                    <div id="sportTypeMenu_44"<?=($_GET['sport'] == "volleyball") ? ' class="on"':""?>><a href="/sports/?sport=volleyball"><i class="fas fa-volleyball-ball"></i> 배구</a></div>
                    <div id="sportTypeMenu_145"<?=($_GET['sport'] == "icehockey") ? ' class="on"':""?>><a href="/sports/?sport=icehockey"><i class="fas fa-hockey-puck"></i> 하키</a></div>
                    <div id="sportTypeMenu_151"<?=($_GET['sport'] == "americanfootball") ? ' class="on"':""?>><a href="/sports/?sport=americanfootball"><i class="fas fa-football-ball"></i> 미식축구</a></div>
                    <div id="sportTypeMenu_152"<?=($_GET['sport'] == "tennis") ? ' class="on"':""?>><a href="/sports/?sport=tennis"><i class="fas fa-baseball-ball"></i> 테니스</a></div>
                    <div id="sportTypeMenu_45"<?=($_GET['sport'] == "esports") ? ' class="on"':""?>><a href="/sports/?sport=esports"><i class="fas fa-crosshairs"></i> e스포츠</a></div>
                </div>
            </div>
            <style>
                .displaynone{
                    display:none;
                }
            </style>
            <table style="width:100%;table-layout:fixed;border-collapse: separate;border-spacing: 10px 5px;">
                <thead>
                    <tr>
                        <th>베팅명</th>
                        <th>홈팀</th>
                        <th colspan="2" width="12%" colspan="2">무</th>
                        <th>원정팀</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($_GET['sport']) $where = ' AND sport = "'.$_GET['sport'].'"';
                        $now = date("Y-m-d H:i:s");
                        $sql = mysqli_query($dbconn,"SELECT * FROM sports_data WHERE status_id = 0 {$where} AND `time` > '{$now}' AND sport != 'tabletennis' ORDER BY `time` ASC");
                        while($row = mysqli_fetch_array($sql)){
                            $odds = json_decode($row['odds'],true);
                            foreach($odds as $oddsrow){
                                $date = strtotime($row['time']);
                                $date = date("m-d H:i",$date);
                                
                                if($oddsrow['stop'] == 0 && !empty($oddsrow)){
                                    
                                    $tmp[$row['time'].$row['league_id']][$row['match_id']]['match_data'] = $row;
                                    $tmp[$row['time'].$row['league_id']][$row['match_id']]['odds'][$oddsrow['market_id']] = $oddsrow;
                                    $tmp[$row['time'].$row['league_id']]['리그정보'] = $row['league_name'];
                                    $tmp[$row['time'].$row['league_id']]['국가이미지'] = $row['cc_image'];
                                    $tmp[$row['time'].$row['league_id']]['국가정보'] = $row['cc_kr'];
                                    $tmp[$row['time'].$row['league_id']]['시간'] = $row['time'];
                                    $tmp[$row['time'].$row['league_id']]['스포츠'] = $row['sport'];
                                }
                            }
                        }
                    ?>
                    <?php 
                        foreach($tmp as $league){
                            $date = strtotime($league['시간']);
                            $date = date("m-d H:i",$date);
                            ?>
                                <tr id="ContentPlaceHolder1_ucGameListMore_rptList_trLeagueName_3">
                                    <td class="betListTDPC" align="left" colspan="5">
                                        <div class="betLeague"><img src="/Upload/Sport/<?=$league['스포츠']?>.png" style="max-height:22px;"> <img src="<?=$league['국가이미지']?>" width="30" height="20">   <span style="color:"><?=$league['리그정보']?></span></div>
                                    </td>
                                    <td class="betListTDMobile" align="left" colspan="5">
                                        <div class="betLeague">
                                            <div style="float:left;max-width: 50%;overflow: hidden;max-height: 22px;">
                                                <img src="/Upload/Sport/<?=$league['스포츠']?>.png" style="max-height:22px;"> <img src="<?=$league['국가이미지']?>" width="30" height="20">                                                  <span style="color:"><?=$league['리그정보']?></span>
                                            </div>
                                            <div style="float:right"><?=$date?></div>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            foreach($league as $key => $matchdata){
                                if(in_array($key,["리그정보","국가이미지","국가정보","시간","스포츠"])) continue;
                                    if(is_array($matchdata) || is_object($matchdata)) {
                                        foreach($matchdata as $key2=>$match){
                                            if($key2 == "match_data"){
                                                $matchdata['match_data']['time'] = strtotime($matchdata['match_data']['time']);
                                                $matchdata['match_data']['time'] = date("m-d H:i",$matchdata['match_data']['time']);
                                            }
                                            if(in_array($key2,["match_data"])) continue;
                                            ?>
                                            
                                            <tr class="betOnColor" id="id_<?=$matchdata['match_data']['match_id']?>">
                                                <td colspan="5"><?=$matchdata['match_data']['time']?></td>
                                            </tr>
                                            <?php
                                            foreach($match as $market_no => $odds){
                                                if($odds['list'][0]['stop'] == 1) continue;
                                                if(in_array($market_no, [10001,17001])){
                                                    if(in_array($market_no, [10001,17001])){
                                                        $disable = false;
                                                    } else {
                                                        $disable = true;
                                                    }
                                                    ?> 
                                                    <tr class="betOnColor <?=$disable?"displaynone class_{$matchdata['match_data']['match_id']}":""?>" id="id_<?=$matchdata['match_data']['match_id']?>">
                                                    <td><?=$odds['market_name']?></td>
                                                        <td data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@Home" class="betting betOnColor" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="70%" style="color:; text-align:left;"><?=$matchdata['match_data']['home_name']?></td>
                                                                        <td width="15%" class="L"></td>
                                                                        <td width="15%" class="betRateOnColor"><?=$odds['list'][0]['odds'][0]['value']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td  colspan="2" id="tdRate2_19930597" class="betting betOnColor" data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@Draw" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="betRateOnColor"><?=$odds['list'][0]['odds'][1]['value']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td class="betting betOnColor" data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@Away" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="15%" class="betRateOnColor"><?=$odds['list'][0]['odds'][2]['value']?> </td>
                                                                        <td width="15%" class="R"></td>
                                                                        <td width="70%" style="color:; text-align:right"><?=$matchdata['match_data']['away_name']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <?
                                                $count++;
                                                } 
                                                if(in_array($market_no,[10008,10013,11002,11003,13002,13007,14002,14003,15002,15003,16002,16003,17002,17003,18002,18003,20002,20003,20001,18001,16001,15001,14001,13001,12001,11001])){
                                                    ?>
                                                    <?php
                                                    foreach($odds['list'] as $bet){
                                                        ?>
                                                        
                                                        <tr class="betOnColor" id="id_<?=$matchdata['match_data']['match_id']?>">
                                                        <td><?=$odds['market_name']?><?=($bet['name'])?"({$bet['name']})":""?></td>
                                                        <td colspan="2" data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@<?=$bet['odds'][0]['name']?>@<?=($bet['name'])?"{$bet['name']}":""?>" class="betting betOnColor" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="70%" style="color:; text-align:left;"><?=$bet['odds'][0]['name']?></td>
                                                                        <td width="15%" class="L"></td>
                                                                        <td width="15%" class="betRateOnColor"><?=$bet['odds'][0]['value']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td colspan="2" class="betting betOnColor" data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@<?=$bet['odds'][1]['name']?>" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="15%" class="betRateOnColor"><?=$bet['odds'][1]['value']?> </td>
                                                                        <td width="15%" class="R"></td>
                                                                        <td width="70%" style="color:; text-align:right"><?=$bet['odds'][1]['name']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                        <?php
                                                    $count++;
                                                    }
                                                }
                                            }
                                            $count = 0;
                                            foreach($match as $market_no => $odds){
                                                if($odds['list'][0]['stop'] == 1) continue;
                                                
                                                if(in_array($market_no, [  10033, 10043, 14007,   15004, 15016, 16010,16011,16012,16013,15007,15017])){
                                                    
                                                    ?>
                                                    <tr class="betOnColor <?="displaynone class_{$matchdata['match_data']['match_id']}"?>" id="id_<?=$matchdata['match_data']['match_id']?>">
                                                    
                                                        <td><?=$odds['market_name']?></td>
                                                        <td data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@Home" class="betting betOnColor" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="70%" style="color:; text-align:left;"><?=$matchdata['match_data']['home_name']?></td>
                                                                        <td width="15%" class="L"></td>
                                                                        <td width="15%" class="betRateOnColor"><?=$odds['list'][0]['odds'][0]['value']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td  colspan="2" id="tdRate2_19930597" class="betting betOnColor" data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@Draw" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="betRateOnColor"><?=$odds['list'][0]['odds'][1]['value']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td class="betting betOnColor" data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@Away" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="15%" class="betRateOnColor"><?=$odds['list'][0]['odds'][2]['value']?> </td>
                                                                        <td width="15%" class="R"></td>
                                                                        <td width="70%" style="color:; text-align:right"><?=$matchdata['match_data']['away_name']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    <?
                                                    $count++;
                                                }
                                                if(!in_array($market_no, [10008,10013,11002,11003,13002,13007,14002,14003,15002,15003,16002,16003,17002,17003,18002,18003,20002,20003,20001,18001,16001,15001,14001,13001,12001,11001,16024,10001,10008, 10013, 10033, 10043, 14007,   15004, 15016, 16010,16011,16012,16013,17001,15007,15017]) && count($odds['list'][0]['odds']) == 2){
                                                    ?>
                                                    <?php
                                                    foreach($odds['list'] as $bet){
                                                        ?>
                                                        
                                                        <tr class="betOnColor <?="displaynone class_{$matchdata['match_data']['match_id']}"?>" id="id_<?=$matchdata['match_data']['match_id']?>">
                                                        <td><?=$odds['market_name']?><?=($bet['name'])?"({$bet['name']})":""?></td>
                                                        <td colspan="2" data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@<?=$bet['odds'][0]['name']?>@<?=($bet['name'])?"{$bet['name']}":""?>" class="betting betOnColor" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="70%" style="color:; text-align:left;"><?=$bet['odds'][0]['name']?></td>
                                                                        <td width="15%" class="L"></td>
                                                                        <td width="15%" class="betRateOnColor"><?=$bet['odds'][0]['value']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                        <td colspan="2" class="betting betOnColor" data-odds="<?=$matchdata['match_data']['match_id']?>@<?=$odds['market_id']?>@<?=$bet['odds'][1]['name']?>" style="cursor:pointer">
                                                            <table width="100%" class="selectBox">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="15%" class="betRateOnColor"><?=$bet['odds'][1]['value']?> </td>
                                                                        <td width="15%" class="R"></td>
                                                                        <td width="70%" style="color:; text-align:right"><?=$bet['odds'][1]['name']?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                        <?
                                                    $count++;
                                                    }
                                                }
                                            }
                                            
                                            ?>
                                            <tr class="betOnColor">
                                                <td colspan="5" class="morebtn morebtncss selectBox" data-beforetext="<?=$count?>개 배당 더 보기" data-isopen="false" data-id="<?=$matchdata['match_data']['match_id']?>"><?=$count?>개 배당 더 보기</td>
                                            </tr>
                                            
                                            <?php                                     
                                        }
                                    }
                                ?>
                                <?
                            }
                        }
                    ?>
                    
                             
                </tbody>
            </table>
        </div>
        
    </div>
</div>

            </div>
            <div class="col-sm-3">
            <div class="cell mainRight" style="vertical-align:top;">
                        

                        <div>
                            









<div class="betSlipBarMobile">
    <div style="background:#705e8e; height:50px; padding:15px 20px;" onclick="viewBetSlip();">
        <div class="col" style="font-size:20px; font-weight:bold;"><i class="fa-solid fa-cart-shopping"></i> Betting Slip (<span id="game_pick_num">1</span>)</div>
        <div class="col"></div>
        <div class="imgBetSlipBtn"><i class="fa-solid fa-chevron-up"></i></div>
    </div>
</div><div id="divBetSlip">

    <div class="title">
        <div style="float:left">BETSLIP</div>
        <div style="float:right; cursor:pointer;" onclick="MoveBetSlip();"><i class="fa-solid fa-paperclip"></i>고정</div>
    </div>

    <!-- 담기는곳 -->
    <div id="divSelectGame" class="scrollbar" style="height:200px; overflow-y:scroll;">
        <div class="listContain">
            <div class="table">
                <div class="cell  ellipsis" style="width:45%; height:25px; padding:0px 10px;">아인트라흐트 프랑크푸르트 (W)</div>
                <div class="cell" style="width:10%; color:red;">VS</div>
                <div class="cell on ellipsis" style="width:45%; height:25px; padding:0px 10px;">SC 프라이부르크 (W)</div>
            </div>
            
            <div class="table">
                <div class="cell" style="width:30%;">원정</div>
                <div class="cell" style="width:30%; color:#0282f9;">8.76</div>
                <div class="cell" style="width:30%;"><a href="javascript:;" onclick="" style="color:#e6360d"><i class="fa-regular fa-circle-xmark"></i></a></div>
            </div>
        </div>
    </div>
    <!-- //담기는곳 -->

    <!-- 담기는곳 템플릿 -->
    <div id="divListTemplate" style="display:none;">
        <div class="listContain">
            <div class="table">
                <div class="cell {HomeTeamOn} ellipsis" style="width:45%; height:25px; padding:0px 10px;">{HomeTeamName}</div>
                <div class="cell" style="width:10%; color:red;">VS</div>
                <div class="cell {AwayTeamOn} ellipsis" style="width:45%; height:25px; padding:0px 10px;">{AwayTeamName}</div>
            </div>
            
            <div class="table">
                <div class="cell" style="width:30%;">{SelectTeam}</div>
                <div class="cell" style="width:30%; color:#0282f9;">{Rate}</div>
                <div class="cell" style="width:30%;"><a href="javascript:;" onclick="RemoveGame('{Seq}'); RefreshBetSlip();" style="color:#e6360d"><i class="fa-regular fa-circle-xmark"></i></a></div>
            </div>
        </div>
    </div>

    <div id="divListTemplateForeign" style="display:none;">               
         <div class="listContain">
            <div class="table on">
                <div class="cell {HomeTeamOn} ellipsis" style="width:45%; height:25px; padding:0px 10px;">{HomeTeamName}</div>
                <div class="cell" style="width:10%; color:red;">VS</div>
                <div class="cell {AwayTeamOn} ellipsis" style="width:45%; height:25px; padding:0px 10px;">{AwayTeamName}</div>
            </div>
            
            <div class="table">
                <div class="cell ellipsis" style="width:60%;">{GameOptionComment} - <span style="padding:3px 5px; border-radius:5px; background:black; color:white">{SelectTeam}</span></div>
                <div class="cell" style="width:20%; color:#0282f9;">{Rate}</div>
                <div class="cell" style="width:20%;"><a href="javascript:;" onclick="RemoveGame('{Seq}'); RefreshBetSlip();" style="color:#e6360d"><i class="fa-regular fa-circle-xmark"></i></a></div>
            </div>
        </div>
    </div>

    


      
    <div> 
        <table class="betSlipInputBox">
            <tbody><tr>
                <td width="40%">보유금액</td>
                <td width="60%" style="color:#0282f9">11,219,000</td>
            </tr>
            <tr>
                <td>배당률합계</td>
                <td style="color:#56aa00"><span id="spnSelectRateSum">8.76</span></td>
            </tr>
            <tr>
                <td>배팅금액</td>
                <td><input id="txtBetMoney" name="txtBetMoney" type="text" maxlength="10" style="width:80px; padding-right:5px;" class="text" value="5,000" onkeyup="CalculateBetSlip(); MakeMoney(this);" onclick="this.value = ''; CalculateBetSlip();"></td>
            </tr>
            <tr>
                <td>적중예상금액</td>
                <td><span id="spnResultMoneySum">43,800</span></td>
            </tr>
        </tbody></table>
    </div>
    

    <div class="betSlipMoneyBtnBox">
        <a href="javascript:;" onclick="addBetMoney(5000)"><div class="btnMoney">5천</div></a>
        <a href="javascript:;" onclick="addBetMoney(10000)"><div class="btnMoney">1만</div></a>
        <a href="javascript:;" onclick="addBetMoney(50000)"><div class="btnMoney">5만</div></a>
        <a href="javascript:;" onclick="addBetMoney(100000)"><div class="btnMoney">10만</div></a>
        <a href="javascript:;" onclick="addBetMoney(1000000)"><div class="btnMoney">100만</div></a>
    </div>

    <div class="table betSlipBtnBox">
        <div class="cell" style="width:50%"><a href="javascript:SetBetMax()"><div class="btnBet">MAX</div></a></div>
        <div class="cell" style="width:50%"><a href="javascript:ClearBetSlip()"><div class="btnBet">RESET</div></a></div>
    </div>

    <div class="table betSlipBtnBox">
        <div class="cell"><a onclick="return CheckBet();" id="ucBetSlip_lbtDoBet" href="javascript:__doPostBack('ctl00$ucBetSlip$lbtDoBet','')"><div class="btnBet2">BETTING</div></a></div>
    </div>

    

</div>










                        </div>
                    </div>
            </div>
        </div>
        
    </main>
    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
  

</body></html>