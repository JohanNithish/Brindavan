<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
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
			<div class="row">
				<div class="col-lg-12">
					<div class="page-header-box">
						<h1 class="text-anime-style-2 " data-cursor="-opaque">Blogs</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">home</a> <i class="fa fa-angle-right"></i> </li>
								<li class="breadcrumb-item active" aria-current="page">Blogs</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section>

 <div class="page-blog">
        <div class="container">
             <div class="row text-center">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2 class="text-anime-style-2" data-cursor="-opaque"><span>Enhancing</span> your Life</h2>
                    </div>
                </div>
            </div>
            <div class="row">
<? 
$select_blog = mysqli_query($conn,"select * from blogs where status=1 order by id desc ");
if(mysqli_num_rows($select_blog) >> 0){
?>
<? while($rows_blog = mysqli_fetch_array($select_blog)){
$blog_id=$rows_blog['id'];
$title=$rows_blog['title'];
$url=$rows_blog['url'];
$published_by=$rows_blog['published_by'];
$short_description=$rows_blog['short_description'];
$image1=$rows_blog['image1'];
$created_datetime=$rows_blog['created_datetime'];
$ProductSlog = str_replace(' ','-',$url);
?>
                <div class="col-lg-4 col-md-6">
                    <div class="blog-item wow fadeInUp">
                        <div class="post-featured-image mb-3" data-cursor-text="View">
                            <figure>
                                <a href="<?=get_absolute_url('blog', $ProductSlog, '')?>" class="image-anime">
                                    <img src="adminln/uploads/<?=$image1; ?>" alt="">
                                </a>
                            </figure>
                        </div>
                        <div class="p-3 pt-0">
                        <div class="tp-blog-meta d-flex align-items-center justify-content-between pb-2">
                                 <div class="tp-blog-category category-color-1">
                                    <span><?=$published_by;?></span>
                                 </div>
                                 <div class="tp-blog-date">
                                    <span class="fs-14"><?=date('M d', strtotime($created_datetime))?></span>
                                 </div>
                              </div>    
                        <div class="post-item-body p-0">
                            <h2><a href="<?=get_absolute_url('blog', $ProductSlog, '')?>" class="blogwordswrp"><?=$title; ?></a></h2>
                            <p class="blogwordswrp"><?=$short_description; ?></p>
                        </div>
                        <div class="post-item-footer p-0 my-3">
                            <a href="<?=get_absolute_url('blog', $ProductSlog, '')?>" class="read-more-btn">read more</a>
                        </div>
                        </div>
                    </div>
                </div>
  <? } } ?>      
      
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
<script src="brindavan/file-brindavan/js/gsap.min.js"></script>
 
<script src="brindavan/file-brindavan/js/SplitText.js"></script>
<script src="brindavan/file-brindavan/js/ScrollTrigger.min.js"></script>
<script src="brindavan/file-brindavan/js/whatsapp.js"></script>
<script src="brindavan/file-brindavan/js/jquery.mb.YTPlayer.min.js"></script>
<script src="brindavan/file-brindavan/js/wow.js"></script>
<script src="brindavan/file-brindavan/js/function.js"></script>
</body>

</html>