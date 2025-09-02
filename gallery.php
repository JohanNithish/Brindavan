<?php
$Pagename=basename($_SERVER['PHP_SELF']); 
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
$currentTime = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="eng">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="Brindavan">
    <title>Brindavan</title>
	<link rel="shortcut icon" type="image/x-icon" href="brindavan/image-brindavan/web-images/images/favicon.ico">
	<link href="brindavan/file-brindavan/css/bootstrap.min.css" rel="stylesheet" media="screen">
	<link href="brindavan/file-brindavan/css/slicknav.min.css" rel="stylesheet">
	<link rel="stylesheet" href="brindavan/file-brindavan/css/swiper-bundle.min.css">
	<link href="brindavan/file-brindavan/css/all.css" rel="stylesheet" media="screen">
	<link href="brindavan/file-brindavan/css/animate.css" rel="stylesheet">
	<link rel="stylesheet" href="brindavan/file-brindavan/css/magnific-popup.css">
	 
	<link href="brindavan/file-brindavan/css/custom.css" rel="stylesheet" media="screen">

</head>
<body>
<?php include "header.php";?>
<section>
<div class="page-header">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box">
						<h1 class="text-anime-style-2" data-cursor="-opaque">Gallery</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">home <i class="fa fa-angle-right"></i></a></li>
								<li class="breadcrumb-item active" aria-current="page">Gallery</li>
							</ol>
						</nav>
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
</section>
<div class="mt-5">
  <div class="gallerybtn filter-menu1 filter-menu-active wow fadeInUp wow- marg-tp-40 animated animated" data-wow-delay="0.3s">
<a class="active" href="javascript:;">Photos</a> 
<a href="video.php">Videos</a> 
</div>
</div>
<? 
$select_events=mysqli_query($conn,"select * from  gallery  where status='1' and type='Photo' order by id desc"); 
if(mysqli_num_rows($select_events) >> 0){
?>
<section class="bg-fff">
<div class="our-gallery-page pt-3">
        <div class="container">

            <div class="row gallery-items">
<?
$SNO=0; while($rows_events = mysqli_fetch_array($select_events)){
$SNO = $SNO+1;
$events_id=$rows_events['id'];
$category_names=$rows_events['category_names'];
$price=$rows_events['price'];
$image1=$rows_events['image1'];
$image2=$rows_events['image2'];
$image3=$rows_events['image3'];
$image4=$rows_events['image4'];
$image5=$rows_events['image5'];
$image6=$rows_events['image6'];
$image7=$rows_events['image7'];
$image8=$rows_events['image8'];
$image9=$rows_events['image9'];
$image10=$rows_events['image10'];

$created_datetime=$rows_events['created_datetime'];
?>
                <div class="col-lg-4 col-md-4 col-6">
                  <h6 class="text-center mt-15 mb-2"><?=$category_names; ?></h6>
                      <div class="testimonial-slider position-relative">
                     <div class="swiper">


<?if($image1 !=''){ ?>
                    <div class="swiper-wrapper">
                                <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image1; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image1; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? } if($image2 !=''){ ?>

                    <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image2; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image2; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? } if($image3 !=''){ ?>
                    <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image3; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image3; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? }  if($image4 !=''){ ?>
                     <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image4; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image4; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? }  if($image5 !=''){ ?>
                     <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image5; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image5; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? }  if($image6 !=''){ ?>
                     <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image6; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image6; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? }  if($image7 !=''){ ?>
                     <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image7; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image7; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? }  if($image8 !=''){ ?>
                     <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image8; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image8; ?>" alt="">
                            </figure>
                        </a>
                    </div>

<? } if($image9 !=''){ ?>
                     <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image9; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image9; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? } if($image10 !=''){ ?>
                     <div class="swiper-slide photo-gallery" data-cursor-text="View">
                        <a href="adminln/uploads/<?=$image10; ?>">
                            <figure>
                                <img src="adminln/uploads/<?=$image10; ?>" alt="">
                            </figure>
                        </a>
                    </div>
<? } ?>

                    </div>
                    <div class="testimonial-btn gallery-btn">
                                <div class="testimonial-button-prev"></div>
                                <div class="testimonial-button-next"></div>
                            </div>
                    </div>
                </div>  
                </div>
<? } ?>
                
                
            </div>
             
        </div>
    </div>
</section>
<? } ?>

   <?php include "footer.php";?>

<script src="brindavan/file-brindavan/js/jquery-3.7.1.min.js"></script>
<script src="brindavan/file-brindavan/js/bootstrap.min.js"></script>
<script src="brindavan/file-brindavan/js/validator.min.js"></script>
<script src="brindavan/file-brindavan/js/jquery.slicknav.js"></script>
<script src="brindavan/file-brindavan/js/swiper-bundle.min.js"></script>
<script src="brindavan/file-brindavan/js/jquery.waypoints.min.js"></script>
<script src="brindavan/file-brindavan/js/jquery.counterup.min.js"></script>
<script src="brindavan/file-brindavan/js/jquery.magnific-popup.min.js"></script>
<script src="brindavan/file-brindavan/js/SmoothScroll.js"></script>
<script src="brindavan/file-brindavan/js/parallaxie.js"></script>
<script src="brindavan/file-brindavan/js/imagesloaded.pkgd.min.js"></script>
<script src="brindavan/file-brindavan/js/gsap.min.js"></script>
<script src="brindavan/file-brindavan/js/ScrollTrigger.min.js"></script>
<script src="brindavan/file-brindavan/js/whatsapp.js"></script>

 
<script src="brindavan/file-brindavan/js/SplitText.js"></script>
<script src="brindavan/file-brindavan/js/jquery.mb.YTPlayer.min.js"></script>
<script src="brindavan/file-brindavan/js/wow.js"></script>
<script src="brindavan/file-brindavan/js/function.js"></script>

</body>
</html>