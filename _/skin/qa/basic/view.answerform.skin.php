<?php
if (!defined("_GNUBOARD_")) exit; // 개별 페이지 접근 불가

$macro = sql_fetch("SELECT * FROM macro LIMIT 0,1");
?>

<section id="bo_v_ans_form">
    <?php
    if($is_admin) // 관리자이면 답변등록
    {
    ?>
    <h2>답변등록</h2>

    <div style="display:flex">
    <form action="/api/macro.php" style="width:25%" id="one" method="post">
        <input type="hidden" name="num" value="one">
        <textarea name="content"  onchange="form1update()"  style="width:100%;height:200px;" ><?=$macro['one']?></textarea>
    </form>
    <form action="/api/macro.php" style="width:25%" id="two" method="post">
        <input type="hidden" name="num" value="two">
        <textarea name="content"  onchange="form2update()"  style="width:100%;height:200px;" ><?=$macro['two']?></textarea>
    </form> 
    
    <form action="/api/macro.php" style="width:25%" id="three" method="post">
        <input type="hidden" name="num" value="three">
        <textarea name="content"  onchange="form3update()"  style="width:100%;height:200px;" ><?=$macro['three']?></textarea>
    </form>
    
    <form action="/api/macro.php" style="width:25%" id="four" method="post">
        <input type="hidden" name="num" value="four">
        <textarea name="content"  onchange="form4update()"  style="width:100%;height:200px;" ><?=$macro['four']?></textarea>
    </form>
    
    <form action="/api/macro.php" style="width:25%" id="five" method="post">
        <input type="hidden" name="num" value="five">
        <textarea name="content"  onchange="form1update()"  style="width:100%;height:200px;" ><?=$macro['five']?></textarea>
    </form>
    
    </div>
    
    <div style="display:flex">
    <button type="button" style="width:20%;height:50px;" onclick="useForm1()">1번 매크로 사용</button>
    <button type="button" style="width:20%;height:50px;" onclick="useForm2()">2번 매크로 사용</button>
    <button type="button" style="width:20%;height:50px;" onclick="useForm3()">3번 매크로 사용</button>
    <button type="button" style="width:20%;height:50px;" onclick="useForm4()">4번 매크로 사용</button>
    <button type="button" style="width:20%;height:50px;" onclick="useForm5()">5번 매크로 사용</button>
    </div>
    <form name="fanswer" method="post" action="./qawrite_update.php" onsubmit="return fwrite_submit(this);" enctype="multipart/form-data" autocomplete="off">
    <input type="hidden" name="qa_id" value="<?php echo $view['qa_id']; ?>">
    <input type="hidden" name="w" value="a">
    <input type="hidden" name="sca" value="<?php echo $sca ?>">
    <input type="hidden" name="stx" value="<?php echo $stx; ?>">
    <input type="hidden" name="page" value="<?php echo $page; ?>">
    <input type="hidden" name="token" value="<?php echo $token ?>">
    <input type="hidden" name="adminshow" value="Y">
    <?php
    $option = '';
    $option_hidden = '';
    $option = '';

    if ($is_dhtml_editor) {
        $option_hidden .= '<input type="hidden" name="qa_html" value="1">';
    } else {
        $option .= "\n".'<input type="checkbox" id="qa_html" name="qa_html" onclick="html_auto_br(this);" value="'.$html_value.'" '.$html_checked.'>'."\n".'<label for="qa_html">html</label>';
    }

    echo $option_hidden;
    ?>
    <script>
        function form1update(){
            $.ajax({
                type: "post",
                url: "/api/macro.php",
                data: {num:$("#one input[name='num']").val(), content:$("#one textarea[name='content']").val()}
            });
        }
        function form2update(){
            $.ajax({
                type: "post",
                url: "/api/macro.php",
                data: {num:$("#two input[name='num']").val(), content:$("#two textarea[name='content']").val()}
            });
        }
        function form3update(){
            $.ajax({
                type: "post",
                url: "/api/macro.php",
                data: {num:$("#three input[name='num']").val(), content:$("#three textarea[name='content']").val()}
            });
        }
        function form4update(){
            $.ajax({
                type: "post",
                url: "/api/macro.php",
                data: {num:$("#four input[name='num']").val(), content:$("#four textarea[name='content']").val()}
            });
        }
        function form5update(){
            $.ajax({
                type: "post",
                url: "/api/macro.php",
                data: {num:$("#five input[name='num']").val(), content:$("#five textarea[name='content']").val()}
            });
        }
        function useForm1(){
            $("#qa_subject").val("관리자 답변입니다.");
            oEditors.getById["qa_content"].exec("PASTE_HTML", [$("#one textarea").val().replace(/(\n|\r\n)/g, '<br>')]);
        }
        function useForm2(){
            $("#qa_subject").val("관리자 답변입니다.");
            oEditors.getById["qa_content"].exec("PASTE_HTML", [$("#two textarea").val().replace(/(\n|\r\n)/g, '<br>')]);
        }
        function useForm3(){
            $("#qa_subject").val("관리자 답변입니다.");
            oEditors.getById["qa_content"].exec("PASTE_HTML", [$("#three textarea").val().replace(/(\n|\r\n)/g, '<br>')]);
        }
        function useForm4(){
            $("#qa_subject").val("관리자 답변입니다.");
            oEditors.getById["qa_content"].exec("PASTE_HTML", [$("#four textarea").val().replace(/(\n|\r\n)/g, '<br>')]);
        }
        function useForm5(){
            $("#qa_subject").val("관리자 답변입니다.");
            oEditors.getById["qa_content"].exec("PASTE_HTML", [$("#five textarea").val().replace(/(\n|\r\n)/g, '<br>')]);
        }
    </script>
    <div class="form_01">
        <ul>
            <?php if ($option) { ?>
            <li>
                옵션
                <?php echo $option; ?>
            </li>
            <?php } ?>
            <li>
                <label for="qa_subject" class="sound_only">제목</label>
                <input type="text" name="qa_subject" value="" id="qa_subject" required class="frm_input required full_input" size="50" maxlength="255" placeholder="제목">
            </li>
            <li class="qa_content_wrap <?php echo $is_dhtml_editor ? $config['cf_editor'] : ''; ?>">
                <label for="qa_content" class="sound_only">내용<strong>필수</strong></label>
                <span class="wr_content">
                    <?php echo $editor_html; // 에디터 사용시는 에디터로, 아니면 textarea 로 노출 ?>
                </span>
            </li>

            <li class="bo_w_flie">
                <div class="file_wr">
                    <label for="bf_file_1" class="lb_icon"><i class="fa fa-download" aria-hidden="true"></i><span class="sound_only"> 파일 #1</span></label>
                    <input type="file" name="bf_file[1]" id="bf_file_1" title="파일첨부 1 :  용량 <?php echo $upload_max_filesize; ?> 이하만 업로드 가능" class="frm_file">
                </div>
            </li>

            <li class="bo_w_flie">
                <div class="file_wr">
                    <label for="bf_file_2" class="lb_icon"><i class="fa fa-download" aria-hidden="true"></i><span class="sound_only"> 파일 #2</span></label>
                    <input type="file" name="bf_file[2]" id="bf_file_2" title="파일첨부 2 :  용량 <?php echo $upload_max_filesize; ?> 이하만 업로드 가능" class="frm_file">
                </div>
            </li>
        </ul>
    </div>

    <div class="btn_confirm">
        <button type="submit" id="btn_submit" accesskey="s" class="btn_submit">답변등록</button>
    </div>
    </form>

    <script>
    function html_auto_br(obj)
    {
        if (obj.checked) {
            result = confirm("자동 줄바꿈을 하시겠습니까?\n\n자동 줄바꿈은 게시물 내용중 줄바뀐 곳을<br>태그로 변환하는 기능입니다.");
            if (result)
                obj.value = "2";
            else
                obj.value = "1";
        }
        else
            obj.value = "";
    }

    function fwrite_submit(f)
    {
        <?php echo $editor_js; // 에디터 사용시 자바스크립트에서 내용을 폼필드로 넣어주며 내용이 입력되었는지 검사함   ?>

        var subject = "";
        var content = "";
        $.ajax({
            url: g5_bbs_url+"/ajax.filter.php",
            type: "POST",
            data: {
                "subject": f.qa_subject.value,
                "content": f.qa_content.value
            },
            dataType: "json",
            async: false,
            cache: false,
            success: function(data, textStatus) {
                subject = data.subject;
                content = data.content;
            }
        });

        if (subject) {
            alert("제목에 금지단어('"+subject+"')가 포함되어있습니다");
            f.qa_subject.focus();
            return false;
        }

        if (content) {
            alert("내용에 금지단어('"+content+"')가 포함되어있습니다");
            if (typeof(ed_qa_content) != "undefined")
                ed_qa_content.returnFalse();
            else
                f.qa_content.focus();
            return false;
        }

        $.ajax({
            type: "POST",
            url: g5_bbs_url+"/ajax.write.token.php",
            data: { 'token_case' : 'qa_write' },
            cache: false,
            async: false,
            dataType: "json",
            success: function(data) {
                if (typeof data.token !== "undefined") {
                    token = data.token;
                    if(typeof f.token === "undefined")
                        $(f).prepend('<input type="hidden" name="token" value="">');
                    $(f).find("input[name=token]").val(token);
                }
            }
        });

        document.getElementById("btn_submit").disabled = "disabled";

        return true;
    }
    </script>
    <?php
    }
    else
    {
    ?>
    <p id="ans_msg">고객님의 문의에 대한 답변을 준비 중입니다.</p>
    <?php
    }
    ?>
</section>