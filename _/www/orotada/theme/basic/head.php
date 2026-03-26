<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    define('G5_IS_COMMUNITY_PAGE', true);
    include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
    return;
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');

if($bo_table=="news") {
    $dtitle = "News";
	$stitle ="News & Event";
}else if($bo_table=="event") {
    $dtitle = "Event";
	$stitle ="News & Event";
}else if($bo_table=="contact") {
    $dtitle = "Contact us";	
	$stitle ="Contact Us";
}else if($bo_table=="test") {
    $dtitle = "Contact us";	
	$stitle ="Contact Us";	
}

?>

   <link rel="stylesheet" href="../../inc_html/css/style.css">
</head>
<body>
    <div class="wrap sub" id="products">
<div class="menu">
            <a href="" alt=""><img src="../../img/menu.png"></a>
        </div>
        <div class="side-panel" id="side-panel">
            <div class="close-btn" id="close-btn">&times;</div>
            <a href="../../inc_html/index.html"><img src="../../img/logo.png" class="logo"></a>
            <ul>
                <li>
                    <a href="#">About<span>+</span></a>
                    <ul>
                        <li><a href="../../inc_html/about.html">About</a></li>
                        <li><a href="../../inc_html/history.html">History</a></li>
                        <li><a href="../../inc_html/distribution.html">Responsible Distribution</a></li>
                        <li><a href="../../inc_html/chemist.html">You Be The Chemist</a></li>
                        <li><a href="../../inc_html/careers.html">Careers</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">Our Products<span>+</span></a>
                    <ul>
                        <li><a href="../../inc_html/product.html">Surfactants</a></li>
                        <li><a href="../../inc_html/oleochemicals.html">Oleochemiclas</a></li>
                        <li><a href="../../inc_html/industrial_chemicals.html">Industrial Chemiclas</a></li>
                        <li><a href="../../inc_html/specialty_chemicals.html">Specialty Chemicals</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#">News & Events<span>+</span></a>
                    <ul>
                        <li><a href="../../orotada/bbs/board.php?bo_table=news">News</a></li>
                        <li><a href="../../orotada/bbs/board.php?bo_table=event">Event</a></li>
                    </ul>
                </li>
                <li>
                    <a href="">Blog</a>
                </li>
                    <a href="../../orotada/bbs/write.php?bo_table=contact">Contact Us</a>
            </ul>
        </div>
<div id="header">
    <a href="../../inc_html/index.html"><img src="../../img/logo.png" class="logo"></a>
    <div class="nav">
        <ul class="gnb">
            <li><a href="../../inc_html/about.html">About</a>
                <div class="lnb about">
                    <div class="left">
                        <a href="../../inc_html/about.html"><h2>About OROTADA</h2></a>
                        <p>Orotada is a leading full-service, chemical distributor.<br>
                            With high-quality functional ingredients to very basic chemicla commodities, 
                            we are tying to be the best partner to our clients and suppliers
                        </p>
                    </div>
                    <div class="bar"></div>
                    <div class="right">
                        <h2>Discover OROTADA CO.,LTD</h2>
                        <div>
                            <a href="../../inc_html/history.html"><h3>History</h3></a>
                            <p>Orotada was in corporated in 2019 in Seoul, Korea. Today the company serves customers over the world and has 
                                expanded the operation in various countries, including an innovation lab center for R&D in Korea.
                            </p>
                        </div>
                        <!-- <div>
                            <a href="location.html"><h3>Location</h3></a>
                            <p>Various contact point in China, EU, LATAM, US, KOREA</p>
                        </div> -->
                        <div>
                            <a href="../../inc_html/distribution.html"><h3>Responsible Distribution</h3></a>
                            <p>Responsible Distribution Partners in Korea, Industrial Oleochemical to Personal Care ingredients</p>
                        </div>
                        <div>
                            <a href="../../inc_html/chemist.html"><h3>You Be The Chemist</h3></a>
                            <p>Our teams consist of chemists, We always approach things scientifically and figure out the solution 
                                based on all scientific data.
                            </p>
                        </div>
                        <div>
                            <a href="../../inc_html/careers.html"><h3>Careers</h3></a>
                            <p>Orotada hires skilled and motivated individuals who enjoy working with customers and suppliers</p>
                        </div>
                    </div>
                </div>
            </li>
            <li><a href="../../inc_html/products.html">Our Products</a>
                <div class="lnb products">
                    <a href="../../inc_html/products.html"><h3>Surfactants</h3></a>
                    <a href="../../inc_html/oleochemicals.html"><h3>Oleochemicals</h3></a>
                    <a href="../../inc_html/industrial_chemicals.html"><h3>Industrial Chemicals</h3></a>
                    <a href="../../inc_html/specialty_chemicals.html"><h3>Specialty chemicals</h3></a>
                </div>
            </li>
            <li><a href="../../orotada/bbs/board.php?bo_table=news">News & Event</a>
                <div class="lnb news">
                    <a href="../../orotada/bbs/board.php?bo_table=news"><h3>News</h3></a>
                    <a href="../../orotada/bbs/board.php?bo_table=event"><h3>Event</h3></a>
                </div>
            </li>
            <li><a href="">Blog</a></li>
            <li><a href="../../orotada/bbs/write.php?bo_table=contact">Contact us</a>
                <div class="lnb contact">
                    <a href="../../orotada/bbs/write.php?bo_table=contact"><h3>Contact us</h3></a>
                    <!-- <a href="../../inc_html/location.html"><h3>Location</h3></a> -->
                </div>
            </li>
        </ul>
    </div>
</div>
        <div class="container">
            <?php if($bo_table=="news"||$bo_table=="event"){?>
                <div class="sub_banner news">
                    <h1><?php echo $stitle; ?></h1>
                </div>
            <?php } elseif($bo_table=="contact"||$bo_table=="test"){?>
                <div class="sub_banner contact">
                    <h1><?php echo $stitle; ?></h1>
                </div>
            <?php } ?>
            <div class="sub_nav">
                <ul>
                    <div class="bar"></div>
                    <li>
                        <?php if($bo_table=="news"||$bo_table=="event"){?>
						<a href="../../orotada/bbs/board.php?bo_table=news">News & Event</a><span></span>
						<?php } elseif($bo_table=="contact"||$bo_table=="test"){?>
						<a href="../../orotada/bbs/write.php?bo_table=contact">Contact Us</a><span></span>					
                        <?php } ?>
						<div class="sub_lnb">
                            <a href="../../inc_html/about.html">About</a>
                            <a href="../../inc_html/products.html">Our Products</a>
                            <a href="">Blog</a>
	                        <?php if($bo_table=="contact"||$bo_table=="test"){?>
							<a href="../../orotada/bbs/board.php?bo_table=news">News & Event</a>
                            <?php }else { ?>
							<a href="../../orotada/bbs/write.php?bo_table=contact">Contact Us</a>
							<?php } ?>
                        </div>
                    </li>
                    <div class="bar"></div>
                    <?php if($bo_table=="news") { ?>
					<li><a href="../../orotada/bbs/board.php?bo_table=news">News</a><span></span>
                        <div class="sub_lnb">
                            <a href="../../orotada/bbs/board.php?bo_table=event">event</a>
                        </div>
                    </li>
					<?php } elseif($bo_table=="event") { ?>
					<li><a href="../../orotada/bbs/board.php?bo_table=event">event</a><span></span>
                        <div class="sub_lnb">
                            <a href="../../orotada/bbs/board.php?bo_table=news">News</a>
                        </div>
                    </li>					
					<?php }elseif($bo_table=="contact"||$bo_table=="test"){?>
					<!-- <li><a href="../../orotada/bbs/write.php?bo_table=contact">Contact Us</a><span></span>
                        <div class="sub_lnb">
                            <a href="../../inc_html/location.html">Location</a>
                        </div>
                    </li> -->
					<?php } ?>
                </ul>
            </div>					
         <?php if($bo_table=="news"||$bo_table=="event") { ?>
			<div class="section01">
                <div class="text_area news">
                    <h1><?=$dtitle?></h1>
         <?php } elseif($bo_table=="contact"||$bo_table=="test") { ?>					
		<div class="section01 contact">
                <div class="text_area">
                    <h1>Contact Us</h1>
                    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1582.1033482452858!2d126.96515373892777!3d37.5266245930122!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x357ca3229f4828dd%3A0x233b0e9ecd8d9f1e!2z7IS87Yq465-07YyM7YGs7YOA7JuM!5e0!3m2!1sko!2skr!4v1730966315901!5m2!1sko!2skr" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                    <div class="inner">
                        <img src="/img/orotada_map.png">
                        <div class="hq">
                            <h2>Corporate Headquarters</h2>
                            <div class="info">
                                <p><b>ADDRESS</b>Unit 609, Tower-Dong, Central Park Tower 17, Seobinggo-ro, Yongsan-gu, Seoul, Republic of Korea, 04387</p>
                                <p><b>PHONE</b>+82 10 3035 0258</p>
                                <p><b>E-MAIL</b>alexseo@orotadacorp.com</p>
                            </div>
                            <p>To view our other locations, <a href="../../inc_html/location.html">click here.</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="section02">
                
	
          <?php } ?>