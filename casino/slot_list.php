<?php
include_once("/var/www/toto/_/common.php");
include_once("./common.php");
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/");
    die();
}
?>
								<ul class="game_list outer clearfix">	
								<?php 
								$data = post_acc("http://api.vendor-khan.com/Games","thirdparty={$id}");
								$data = json_decode($data,true);
								for($i = 0; $i < 18;$i++){
									?>
									<li class="original-list">
										<span class="ca_"></span>
										<img src="<?=$data['data'][$i]['image']?>" style=" width: 191px;height: 130px;">
										<div class="play-overlay" >
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
											<?=($data['data'][$i]['name_kr'])?$data['data'][$i]['name_kr']:$data['data'][$i]['name_en']?>
											</p>
										</div>
										<div class="layer_item_set" data-code="<?=$id?>" data-id="<?=$data['data'][$i]['uuid']?>" style="top: 1px; left: 1px;"></div>
									</li>
									<?php
									}
								?>				
								</ul>
								<ul class="game_list outer clearfix bt_all_4_tab">
										
								<?php 
								for($i = 18; $i < count($data['data']);$i++){
									?>
									<li class="original-list">
										<span class="ca_"></span>
										<img src="<?=$data['data'][$i]['image']?>" style=" width: 191px;height: 130px;">
										<div class="play-overlay" >
											<div class="play-btn"> Play ▷ </div>
										</div>
										<div class="gameInfo">
											<p class="gameTitle">
											<?=($data['data'][$i]['name_kr'])?$data['data'][$i]['name_kr']:$data['data'][$i]['name_en']?>
											</p>
										</div>
										<div class="layer_item_set" data-code="<?=$id?>" data-id="<?=$data['data'][$i]['uuid']?>" style="top: 1px; left: 1px;"></div>
									</li>
									<?php
									}
								?>		
								</ul>
                                <script>
                                    $(function () {
                                                                        
                                        $(".layer_item_set").on("click",function () { 
                                            console.log("a");
                                            var id = $(this).data("id");
                                            var code = $(this).data("code");
                                            $.ajax({
                                                type: "post",
                                                url: "/casino/slot_access.php?id="+code+"&uuid="+id,
                                                success: function (response) {
                                                    var res = JSON.parse(response);
                                                    console.log(res);
                                                        window.open(res.url, "_blank", "width=1200, height=800");
                                                }
                                            });
                                        });
                                    });
                                </script>