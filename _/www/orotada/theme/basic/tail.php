<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/tail.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
    return;
}
?>
<?php if($bo_table=="contact") { ?>
			</div>		
<?php }?>
</div>
            </div>
            <div class="section02">
                
            </div>
        </div>

<div id="footer">
    <div class="info">
        <img src="../../img/footer_logo.png" alt="로고">
        <div class="text">
            <p>GENERAL MANAGER : ALEX SEO<br>
                E-mail : alexseo@orotadacorp.com<br><br>
                SALES MANAGER : ALFRED<br>
                E-mail : alfred@orotadacorp.com
            </p>
            <p>Contact Us<br>
                Orotada Co.,Ltd<br>
                Unit609, Tower-Dong, Central Park Tower 17, Seobinggo-ro,<br>
                Yongsan-gu, Seoul, Republic of Korea, 04387
            </p>
        </div>
    </div>
    <div class="copyright">
        <p>Copyright ⓒ 2024 Orotadacorp Co., Ltd.  All Rights Reserved.</p>
    </div>
    <button onclick="backToTop()" id="btn-back-to-top" title="위로 가기">Top</button>
</div>

</div>
<script defer>
window.addEventListener('scroll', () => {
  if (
    document.body.scrollTop > 100 ||
    document.documentElement.scrollTop > 20
  ) {
    document.getElementById('btn-back-to-top').style.display = 'flex';
  } else {
    document.getElementById('btn-back-to-top').style.display = 'none';
  }
});

function backToTop() {
  const position =
    document.documentElement.scrollTop || document.body.scrollTop;
  if (position) {
    window.requestAnimationFrame(() => {
      window.scrollTo(0, position - position / 10);
      backToTop();
    });
  }
}

document.addEventListener('DOMContentLoaded', function() {
    const menuButton = document.querySelector('.menu a'); // .menu의 자식 a 요소 선택
    const sidePanel = document.getElementById('side-panel');
    const closeButton = document.getElementById('close-btn');

    // Menu button 클릭 시 side-panel 보이기
    menuButton.addEventListener('click', function(event) {
        event.preventDefault(); // 기본 링크 클릭 동작 방지
        sidePanel.style.left = "0";
    });

    // Close button 클릭 시 side-panel 숨기기
    closeButton.addEventListener('click', function() {
        sidePanel.style.left = "-100%";
    });
});

const lis = document.querySelectorAll('.category ul li');
    const contents = document.querySelectorAll('.content');


    // 각 li를 클릭했을 때 동작
    lis.forEach((li, index) => {
        li.addEventListener('click', () => {
            // 선택한 li와 연결된 content를 표시
            showContent(index);
            // 클릭한 상태를 localStorage에 저장
            localStorage.setItem('activeIndex', index);
        });
    });

    // content를 표시하는 함수
    function showContent(index) {
        // 모든 li에서 active 클래스 제거
        lis.forEach((el) => el.classList.remove('active'));
        // 클릭한 li에 active 클래스 추가
        lis[index].classList.add('active');
        
        // 모든 content 숨기기
        contents.forEach((content) => content.style.display = 'none');
        // 해당 index의 content를 표시
        contents[index].style.display = 'block';
    }

    const newsBtn = document.getElementById('newsBtn');
    const eventBtn = document.getElementById('eventBtn');
    const newsArea = document.getElementById('newsArea');
    const eventArea = document.getElementById('eventArea');

    // 모든 버튼에서 slct 클래스 제거
    function removeSlctClass() {
        newsBtn.classList.remove('slct');
        eventBtn.classList.remove('slct');
    }

    // 뉴스 버튼 클릭 시
    newsBtn.addEventListener('click', function() {
        newsArea.style.display = 'flex';  // 뉴스 콘텐츠 보이기
        eventArea.style.display = 'none'; // 이벤트 콘텐츠 숨기기
        removeSlctClass();                // 모든 버튼에서 slct 클래스 제거
        newsBtn.classList.add('slct');    // 뉴스 버튼에 slct 클래스 추가
    });

    // 이벤트 버튼 클릭 시
    eventBtn.addEventListener('click', function() {
        newsArea.style.display = 'none';  // 뉴스 콘텐츠 숨기기
        eventArea.style.display = 'flex'; // 이벤트 콘텐츠 보이기
        removeSlctClass();                // 모든 버튼에서 slct 클래스 제거
        eventBtn.classList.add('slct');   // 이벤트 버튼에 slct 클래스 추가
    });


</script>


<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>

<!-- } 하단 끝 -->

<script>
$(function() {
    // 폰트 리사이즈 쿠키있으면 실행
    font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});

$(document).ready(function () {
    $(".side-panel > ul > li > a").on("click", function (e) {
        e.preventDefault();

        // 현재 클릭한 메뉴 활성화
        $(".side-panel > ul > li > a").removeClass("active");
        $(this).addClass("active");

        // 하위 메뉴 토글
        let submenu = $(this).next("ul");
        $(".side-panel > ul > li > ul").not(submenu).slideUp(400);
        submenu.stop(true, true).slideToggle(400);
    });
});
</script>

<?php
include_once(G5_THEME_PATH."/tail.sub.php");