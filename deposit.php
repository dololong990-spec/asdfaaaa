<?php
include_once("head.php");
if(!$member['mb_id']){
    alert("로그인 후 이용 가능합니다.","/");
    die();
}
?>
<div class="main-container-wrap">
   <div class="main-container">
      <div class="main-content">
         <div class="transaction-container">
            <div class="left-container">
               <div class="caution-container">
                  <p class="label">입금시 주의사항</p>
                  <div class="caution-box">
                     <div>
                        <h1><strong style="color: rgb(230, 0, 0);">입금 주의사항</strong></h1>
                        <p><br></p>
                        <p>▶ 선입금 후 충전신청 시 빠른 확인이 가능합니다</p>
                        <p><br></p>
                        <p>▶ 충전 금액은 10,000원 단위로만 가능합니다 (10,000원 이후 10,000원 단위로만 충전 가능합니다)</p>
                        <p><br></p>
                        <p>▶ 1회 입금 한도는 900만원까지 가능하며 초과시 분할 입금 부탁드립니다 (ex 900만원 이체시 500/400만원 입금 후 900만원 충전신청)</p>
                        <p><br></p>
                        <p>▶ 가입 당시 등록된 계좌로만 가능하며 3자입금,타행이체,간편송금(토스,카카오페이,핀크등), atm, 수표입금 등은 불가합니다&nbsp;</p>
                        <p><br></p>
                        <p>▶ 입금 신청 시 필히 배팅 하실 게임 선택 후 입금 신청 부탁드리며, 신청 게임과 다른 게임을 배팅할 경우 고객센터로 문의 바랍니다 </p>
                     </div>
                  </div>
               </div>
               <div class="history-container">
                  <div class="label-box">
                     <p class="label">입금내역</p>
                  </div>
                  <?php
                  $sql = sql_query("SELECT * FROM 입금 WHERE 아이디 = '{$member['mb_id']}' AND display=1");
                  
                  while($row = sql_fetch_array($sql)){
                    ?>
                    <div class="history-list-box">
                       <div>
                          <div class="request-type"><?=$row['충전보너스유형']?></div>
                          <div class="date-text"><?=$row['신청일']?> <?=($row['처리일'])?" - ".$row['처리일']:""?></div>
                       </div>
                       <div class="right-box">
                          <div class="amount-box">
                             <div class="amount-text"><?=number_format($row['충전금액'])?>원</div>
                             <div><span class="status-text"><?=$row['상태']?></span></div>
                          </div>
                          <div class="delete-box" onclick="location.href='/api/deposit_nondis.php?idx=<?=$row['idx']?>'"><img src="data:image/png;base64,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"></div>
                       </div>
                    </div>
                    <?php
                  }
                  ?>
                  <!----><!---->
               </div>
            </div>
            <div class="right-container">
                <div class="label-box">
                    <p class="label">입금신청</p>
                    <button  onclick="location.href='/_/bbs/qawrite_update.php?qa_subject=자동%20계좌문의&qa_category=회원&qa_content=계좌%20문의합니다'">계좌요청</button><!---->
                </div>
                <div class="transaction-request-container">
                    <div class="money-type-container"><button class="cash active"> 충전보너스선택 </button></div>
                    <div class="deposit-type-container"><input type="hidden" name="deposit_type" id="deposit_type" value="카지노"><button class="active">카지노</button><button class="">슬롯</button><button class="">스포츠</button><button class="">미니게임</button><button class="">선택안함</button></div>
                    <div class="amount-container">
                        <div class="amount-box"><input placeholder="금액 직접입력" pattern="\d*" name="amount" id="amount"><img src="/img/delete_circle.a044f6bb.png"></div>
                        <p class="bank-holder-text">입금자: <?=$member['mb_name']?></p>
                    </div>
                    <div class="amount-btn-container"><button data-value="10000">1만원</button><button data-value="30000">3만원</button><button data-value="50000">5만원</button><button data-value="100000">10만원</button><button data-value="300000">30만원</button><button data-value="500000">50만원</button><button data-value="1000000">100만원</button><button data-value="2000000">200만원</button><button data-value="5000000">500만원</button><button data-value="10000000">1000만원</button></div>
                    <button class="submit-btn">입금신청</button>
                </div>
                <script>
                    $(function () {
                        $(".deposit-type-container button").on("click",function(){
                            $("#deposit_type").val($(this).html());
                            $(".deposit-type-container button").removeClass("active");
                            $(this).addClass("active");
                        });
                        
                        $(".amount-btn-container button").on("click",function(){
                            var value = parseInt($(this).data("value"));
                            if(!$("#amount").val()) $("#amount").val(0);
                            var prevVal = parseInt($("#amount").val());
                            var newVal = value + prevVal;
                            $("#amount").val(newVal);

                        });
                        $(".submit-btn").on("click",function(){
                            if(!$("#amount").val()) $("#amount").val(0);
                            if(!$("#amount").val() || $("#amount").val() == 0){
                                alert("입금금액을 확인해주세요");
                                return;
                            }

                            $.ajax({
                                type: "post",
                                url: "/api/deposit.php",
                                data: {deposit_type:$("#deposit_type").val(), amount:$("#amount").val()},
                                success: function (response) {
                                    alert(response);
                                    location.reload();
                                }
                            });
                        })
                    });
                </script>
            </div>
         </div>
      </div>
   </div>
</div>
<?php
include_once("tail.php");
?>