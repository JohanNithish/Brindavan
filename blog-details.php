<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$Test = $_GET['slug_url'];
$url = str_replace('-',' ',$Test);

$select_product_id=mysqli_query($conn,"select * from blogs where url='$url' limit 1"); 
$rows_R=mysqli_fetch_array($select_product_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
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
	<link rel="shortcut icon" type="image/x-icon" href="<?=get_absolute_directory_path()?>brindavan/image-brindavan/web-images/images/favicon.ico">
	<link href="<?=get_absolute_directory_path()?>brindavan/file-brindavan/css/bootstrap.min.css" rel="stylesheet" media="screen">
	<link href="<?=get_absolute_directory_path()?>brindavan/file-brindavan/css/slicknav.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?=get_absolute_directory_path()?>brindavan/file-brindavan/css/swiper-bundle.min.css">
	<link href="<?=get_absolute_directory_path()?>brindavan/file-brindavan/css/all.css" rel="stylesheet" media="screen">
	<link href="<?=get_absolute_directory_path()?>brindavan/file-brindavan/css/animate.css" rel="stylesheet">
	<link rel="stylesheet" href="<?=get_absolute_directory_path()?>brindavan/file-brindavan/css/magnific-popup.css">
	<link href="<?=get_absolute_directory_path()?>brindavan/file-brindavan/css/custom.css" rel="stylesheet" media="screen">
</head>
<body>
<?php include "header.php";?>
<section>
<div class="page-header">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="page-header-box">
						<h1 class="text-anime-style-2" data-cursor="-opaque">Blog</h1>
						<nav class="wow fadeInUp">
							<ol class="breadcrumb ">
								<li class="breadcrumb-item"><a href="<?=get_absolute_directory_path()?>index.php">home</a> <i class="fa fa-angle-right"></i> </li>
								<li class="breadcrumb-item active " aria-current="page">Blog</li>
							</ol>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section>
 <div class="page-service-single">
        <div class="container">
            <div class="row">
            
                <div class="page-service-single">
        <div class="container">
            <div class="row">
                

                <div class="col-lg-8">
                    <!-- Service Single Content Start -->
                    <div class="service-single-content">
                        <!-- Service Featured Image Start -->
                        <div class="service-featured-image">
                            <figure class="reveal image-anime">
                                <img src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" alt="">
                            </figure>
                        </div>
                        <!-- Service Featured Image End -->

                        <!-- Service Entry Content Start -->
                        <div class=" blog-content">

<div class="tp-blog-meta d-flex align-items-center gap-3">
                                 <div class="tp-blog-category category-color-1">
                                    <span><?=$published_by; ?></span>
                                 </div>
                                 <div class="tp-blog-date">
                                    <span class="fs-14"><?=date('M d', strtotime($created_datetime))?></span>
                                 </div>
                              </div>
                            <h3 class="wow fadeInUp mt-3"><?=$title; ?></h3>
                            <p class="wow fadeInUp" data-wow-delay="0.2s"><?=$content; ?></p>
                            <? if($pdf !=''){?>
                                   <a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$pdf; ?>" download target="_blank">Download PDF</a><? } ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <!-- Service Sidebar Start -->
                    <div class="service-sidebar">
                        <!-- Service Categories List Start -->
                        <div class="service-catagery-list wow fadeInUp">
                            <h3>Recent Posts</h3>
                                <? 
$select_blog = mysqli_query($conn,"select * from blogs where status=1 and url !='$url' order by id desc limit 4");
if(mysqli_num_rows($select_blog) >> 0){
while($rows_blog = mysqli_fetch_array($select_blog)){
                     $blog_id=$rows_blog['id'];
                     $title=$rows_blog['title'];
                     $url=$rows_blog['url'];
                     $published_by=$rows_blog['published_by'];
                      $short_description=$rows_blog['short_description'];
                     $image1=$rows_blog['image1'];
                     $created_datetime=$rows_blog['created_datetime'];
                      $ProductSlog = str_replace(' ','-',$url);
?> 
                            <div class="recent-post-single">
<div class="thumbnail col-4">
<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>"><img src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" alt="Blog_post"></a>
</div>
<div class="content-area text-start col-8">
<div class="user">
<span class="fa fa-book"></span>
<span class="ms-1"><?=date('M d', strtotime($created_datetime))?></span>
</div>
<a class="post-title" href="<?=get_absolute_url('blog', $ProductSlog, '')?>">
<h6 class="title blogwordswrp2"><?=$title; ?></h6>
</a>
</div>
</div>
  <? } } ?>                      </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
            </div>
        </div>
    </div>
</section>
<?php include "footer.php";?>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/jquery-3.7.1.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/bootstrap.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/validator.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/jquery.slicknav.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/swiper-bundle.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/jquery.waypoints.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/jquery.counterup.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/jquery.magnific-popup.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/SmoothScroll.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/parallaxie.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/gsap.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/SplitText.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/ScrollTrigger.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/jquery.mb.YTPlayer.min.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/wow.js"></script>
<script src="<?=get_absolute_directory_path()?>brindavan/file-brindavan/js/function.js"></script>
</body>

</html>