<?php
include_once("head.php");
?>
<div class="main-container-wrap">
    <div class="main-container">
        <div class="main-content">
            <div class="transaction-container">
                <div class="left-container">
                    <div class="caution-container">
                        <p class="label">출금시 주의사항</p>
                        <div class="caution-box">
                            <div>
                                <h1><strong style="color: rgb(230, 0, 0);">출금 주의사항</strong></h1>
                                <p><br></p>
                                <p>▶ 24시간 자유롭게 환전이 가능하며 3~10분정도 소요 됩니다 ( 주요 경기가 끝난 직 후 환전신청이 많아 신청하신 순서대로 진행되니 다소 지연될 수 있습니다)</p>
                                <p><br></p>
                                <p>▶ 출저가 불분명한 자금세탁을 방지하고자 충전 후 30분이 지난 이후 환전 가능합니다</p>
                                <p><br></p>
                                <p>▶ 환전 금액은 10,000원 단위로만 가능합니다 (10,000원 이후 10,000원 단위로만 환전 가능합니다)</p>
                                <p><br></p>
                                <p>▶ 은행 점검 시간에는 환전이 불가하오니 각 은행의 점검시간 확인 후 환전신청 해주시기 바랍니다</p>
                                <p><br></p>
                            </div>
                        </div>
                    </div>
                    <div class="history-container">
                        <div class="label-box">
                            <p class="label">출금내역</p>
                            <!---->
                        </div>
                        <div class="empty-box">
                            <div><img src="data:image/png;base64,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"></div>
                            조회된 내역이 없습니다 
                        </div>
                        <!---->
                    </div>
                </div>
                <div class="right-container">
                    <div class="label-box">
                        <p class="label">출금신청</p>
                    </div>
                    <div class="transaction-request-container">
                        <div class="wallet-container">
                            <div class="balance-label">보유머니</div>
                            <div class="balance-text">0원</div>
                            <div>광주 ***1025531***</div>
                        </div>
                        <div class="amount-container">
                            <div class="amount-box"><input placeholder="금액 직접입력" pattern="\d*" name="amount" id="amount"><img src="/img/delete_circle.a044f6bb.png"></div>
                        </div>
                        <div class="amount-btn-container"><button data-value="10000">1만원</button><button data-value="30000">3만원</button><button data-value="50000">5만원</button><button data-value="100000">10만원</button><button data-value="300000">30만원</button><button data-value="500000">50만원</button><button data-value="1000000">100만원</button><button data-value="2000000">200만원</button><button data-value="5000000">500만원</button><button data-value="10000000">1000만원</button></div>
                        <button class="submit-btn">출금신청</button>
                    </div>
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
                                url: "/api/withdraw.php",
                                data: {amount:$("#amount").val()},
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
<?php
include_once("tail.php");
?>