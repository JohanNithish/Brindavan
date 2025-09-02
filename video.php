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
<a href="gallery.php" >Photos</a> 
<a class="active" href="javascript:;">Videos</a> 
</div>
</div>

<section class="bg-fff">
<div class="our-gallery-page pt-3">
        <div class="container">

            <div class="row gallery-items">
<? 
$select_events=mysqli_query($conn,"select * from  gallery  where 1=1 and type ='Video' $subqry order by id desc "); 

if(mysqli_num_rows($select_events)>>0){
?>
<?   
$SNo = 0;
while($row_events=mysqli_fetch_array($select_events))

{ 
$SNo = $SNo + 1; 
$events_id=$row_events['id'];
$title=$row_events['title'];

$youtube_url=$row_events['youtube_url'];
$status=$row_events['status'];
$description=$row_events['description'];
$created_datetime=$row_events['created_datetime'];
?>

<div class="col-lg-4 sponsors-outer">

<!--clients carousel-->

<h6 class="text-center mt-15 mb-2"><?=$description; ?></h6>
<iframe width="100%" height="350px" src="https://www.youtube.com/embed/<?=$youtube_url?>">
</iframe>

</div><? } } ?>
                
                
            </div>
             
        </div>
    </div>
</section>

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