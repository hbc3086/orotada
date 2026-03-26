<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가
// 내용 필수 입력 해제
if ($bo_table == 'contact') {
    $editor_js = '';
    $editor_js .= get_editor_js('wr_content', $is_dhtml_editor);
}
// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);

?>
<style type="text/css">
    #products .section02.inquiry .wrap {
    background-color: #fafafa;
    padding: 60px 120px;
}

#products .section02.inquiry .wrap h1 {
    text-align: center;
    font-size: 36px;
    margin-bottom:30px;
}

#products .section02.inquiry .wrap p {
    font-size: 16px;
}

#products .section02.inquiry .wrap p span {
    font-size: 14px;
}

#products .section02.inquiry .wrap .form {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 50px;
    width: 100%;
    margin-top: 50px;
}

#products .section02.inquiry .wrap .form .inner {
    display: flex;
    flex-direction: column;
    width: 45%;
}

#products .section02.inquiry .wrap .form .inner label {
    font-size: 14px;
    margin-bottom: 10px;
}

#products .section02.inquiry .wrap .form .inner input, select {
    height: 40px;
    font-size: 14px;
    padding: 5px;
}

#products .section02.inquiry .wrap .form .inner.message {
    width: 100%;
}

#products .section02.inquiry .wrap .form .inner.message textarea {
    font-size: 14px;
    padding: 10px;
}

#products .section02.inquiry .wrap .form .submit {
    min-width: 200px;
    padding: 15px 30px;
    background: #0b109f;
    color: white;
    font-size: 19px;
    font-weight: bold;
    margin: 0 auto;
}

@media (max-width: 1023px) {
    #products .section02.inquiry .wrap {
        padding: 30px;
    }

    #products .section02.inquiry .wrap .form {
        flex-direction: column;
    }

    #products .section02.inquiry .wrap .form .inner {
        width: 100%;
    }
}
</style>
<section id="bo_w">
    <h2 class="sound_only"><?php echo $g5['title'] ?></h2>

    <!-- 게시물 작성/수정 시작 { -->
    <form name="fwrite" id="fwrite" action="<?php echo $action_url ?>" onsubmit="return fwrite_submit(this);" method="post" enctype="multipart/form-data" autocomplete="off" style="width:<?php echo $width; ?>">
    <input type="hidden" name="uid" value="<?php echo get_uniqid(); ?>">
    <input type="hidden" name="w" value="<?php echo $w ?>">
    <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
    <input type="hidden" name="wr_id" value="<?php echo $wr_id ?>">
    <input type="hidden" name="sca" value="<?php echo $sca ?>">
    <input type="hidden" name="sfl" value="<?php echo $sfl ?>">
    <input type="hidden" name="stx" value="<?php echo $stx ?>">
    <input type="hidden" name="spt" value="<?php echo $spt ?>">
    <input type="hidden" name="sst" value="<?php echo $sst ?>">
    <input type="hidden" name="sod" value="<?php echo $sod ?>">
    <input type="hidden" name="page" value="<?php echo $page ?>">
	<input type="hidden" name="wr_name" value="상담문의">
	<input type="hidden" name="wr_subject" value="상담문의">
	<input type="hidden" name="wr_content" value="상담문의">
    <?php
    $option = '';
    $option_hidden = '';
    if ($is_notice || $is_html || $is_secret || $is_mail) {
        $option = '';
        if ($is_notice) {
            $option .= "\n".'<input type="checkbox" id="notice" name="notice" value="1" '.$notice_checked.'>'."\n".'<label for="notice">공지</label>';
        }

        if ($is_html) {
            if ($is_dhtml_editor) {
                $option_hidden .= '<input type="hidden" value="html1" name="html">';
            } else {
                $option .= "\n".'<input type="checkbox" id="html" name="html" onclick="html_auto_br(this);" value="'.$html_value.'" '.$html_checked.'>'."\n".'<label for="html">HTML</label>';
            }
        }

        if ($is_secret) {
            if ($is_admin || $is_secret==1) {
                $option .= "\n".'<input type="checkbox" id="secret" name="secret" value="secret" '.$secret_checked.'>'."\n".'<label for="secret">비밀글</label>';
            } else {
                $option_hidden .= '<input type="hidden" name="secret" value="secret">';
            }
        }

        if ($is_mail) {
            $option .= "\n".'<input type="checkbox" id="mail" name="mail" value="mail" '.$recv_email_checked.'>'."\n".'<label for="mail">답변메일받기</label>';
        }
    }

    echo $option_hidden;
    ?>

<div class="section02 inquiry">
                <div class="wrap">
                    <h1>Let's Connect</h1>
                    <p>To send us a message, please complete the form below.<br><br>
                        <sapn>* Required</sapn>
                    </p>
                    <div class="form">
                        <div class="inner">
                            <label for="fullname">FULL NAME *</label>
                            <input type="text" id="name" name="wr_1" value="<?php echo $wr_1 ?>" name="fullname" required>
                        </div>
                        <div class="inner">
                            <label for="message">MESSAGE TYPE</label>
                          <!--   <select id="message" name="message">
                                <option value="messagetype">Message Type</option>
                                <option value="generalinquiry">General Inquiry</option>
                                <option value="requestsample">Request Sample</option>
                                <option value="requestquote">Request Quote</option>
                            </select> -->
							
							
							 <?php if ($is_category) { ?>
							<div class="bo_w_select write_div">
								<label for="ca_name" class="sound_only">분류<strong>필수</strong></label>
								<select name="ca_name" id="ca_name" required>
									<!-- <option value="">Message Type</option> -->
									<?php echo $category_option ?>
								</select>
							</div>
							<?php } ?>
							
                        </div>
                        <div class="inner">
                            <label for="jobtitle">JOB TITLE</label>
                            <input type="text" id="wr_2" name="wr_2" value="<?php echo $wr_2 ?>" required >
                        </div>
                        <div class="inner">
                            <label for="company">COMPANY *</label>
                            <input type="text" id="wr_3" name="wr_3" value="<?php echo $wr_3?>" required>
                        </div>
                        <div class="inner">
                            <label for="phonenumber">PHONE NUMBER *</label>
                            <input type="text" id="wr_4" name="wr_4" value="<?php echo $wr_4?>" required>
                        </div>
                        <div class="inner">
                            <label for="email">EMAIL *</label>
                            <input type="text" name="wr_email" value="<?php echo $wr_email ?>" id="wr_email" required>

                        </div>
                        <div class="inner message">
                            <label for="message">MESSAGE</label>
                            <!-- <input type="text" id="wr_content" name="wr_content" value="<?php echo $wr_content ?>"> -->
                            <textarea id="wr_content" name="wr_content" rows="5" required><?php echo $wr_content ?></textarea>
                        </div>
<!--                         <input type="submit" value="Submit" class="submit"> -->
    <div class="btn_confirm write_div ac">
						<input type="submit" value="Submit" id="btn_submit" accesskey="s" class="btn_submit btn">
    </div>
					</div>
                </div>
            </div>
	
	



    </form>

    <script>
    <?php if($write_min || $write_max) { ?>
    // 글자수 제한
    var char_min = parseInt(<?php echo $write_min; ?>); // 최소
    var char_max = parseInt(<?php echo $write_max; ?>); // 최대
    check_byte("wr_content", "char_count");

    $(function() {
        $("#wr_content").on("keyup", function() {
            check_byte("wr_content", "char_count");
        });
    });

    <?php } ?>
    function html_auto_br(obj)
    {
        if (obj.checked) {
            result = confirm("자동 줄바꿈을 하시겠습니까?\n\n자동 줄바꿈은 게시물 내용중 줄바뀐 곳을<br>태그로 변환하는 기능입니다.");
            if (result)
                obj.value = "html2";
            else
                obj.value = "html1";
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
                "subject": f.wr_subject.value,
                "content": f.wr_content.value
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
            f.wr_subject.focus();
            return false;
        }

        if (content) {
            alert("내용에 금지단어('"+content+"')가 포함되어있습니다");
            if (typeof(ed_wr_content) != "undefined")
                ed_wr_content.returnFalse();
            else
                f.wr_content.focus();
            return false;
        }

        if (document.getElementById("char_count")) {
            if (char_min > 0 || char_max > 0) {
                var cnt = parseInt(check_byte("wr_content", "char_count"));
                if (char_min > 0 && char_min > cnt) {
                    alert("내용은 "+char_min+"글자 이상 쓰셔야 합니다.");
                    return false;
                }
                else if (char_max > 0 && char_max < cnt) {
                    alert("내용은 "+char_max+"글자 이하로 쓰셔야 합니다.");
                    return false;
                }
            }
        }

        document.getElementById("btn_submit").disabled = "disabled";

        return true;
    }
    </script>
</section>
<!-- } 게시물 작성/수정 끝 -->