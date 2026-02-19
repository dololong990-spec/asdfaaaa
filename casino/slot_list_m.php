<?php
include_once("/var/www/toto/_/common.php");
include_once("./common.php");
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/");
    die();
}
?>
								<?php 
								$data = post_acc("http://api.vendor-khan.com/Games","thirdparty={$id}");
								$data = json_decode($data,true);
                                for($i = 0; $i < count($data['data']);$i++){
									?>
                                    <div class="game-list-box"  data-code="<?=$id?>" data-id="<?=$data['data'][$i]['uuid']?>">
                                        <div class="img-box">
                                            <img class="game-img" src="<?=$data['data'][$i]['image']?>">
                                        </div>
                                        <div class="title-box">
                                            <p class="ko">
                                                <?=($data['data'][$i]['name_kr'])?$data['data'][$i]['name_kr']:$data['data'][$i]['name_en']?>
                                            </p>
                                            <p class="en">
                                                <?=($data['data'][$i]['name_en'])?$data['data'][$i]['name_en']:$data['data'][$i]['name_en']?>
                                            </p>
                                        </div>
                                    </div>

									<?php
									}
								?>
                                <script>
                                    $(function () {
                                                                        
                                        $(".game-list-box").on("click",function () {
                                            console.log("a");
                                            var id = $(this).data("id");
                                            var code = $(this).data("code");
                                            $.ajax({
                                                type: "post",
                                                url: "/casino/slot_access.php?id="+code+"&uuid="+id,
                                                success: function (response) {
                                                    var res = JSON.parse(response);
                                                    console.log(res);
                                                    location.href=res.url;
                                                }
                                            });
                                        });
                                    });
                                </script>