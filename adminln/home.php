<?php

function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';


$sel_total_active = mysqli_query($conn,"select * from blogs where status = '1' order by id desc");
$total_active = mysqli_num_rows($sel_total_active);

$sel_total_inactive = mysqli_query($conn,"select * from blogs where status = '0' order by id desc");
$total_inactive = mysqli_num_rows($sel_total_inactive);

$sel_photos_active = mysqli_query($conn,"select * from gallery where status = '1' and type='Photo' order by id desc");
$photos_active = mysqli_num_rows($sel_photos_active);

$sel_photos_inactive = mysqli_query($conn,"select * from gallery where status = '0' and type='Photo' order by id desc");
$photos_inactive = mysqli_num_rows($sel_photos_inactive);

$sel_videos_active = mysqli_query($conn,"select * from gallery where status = '1' and type='Video' order by id desc");
$videos_active = mysqli_num_rows($sel_videos_active);

$sel_videos_inactive = mysqli_query($conn,"select * from gallery where status = '0' and type='Video' order by id desc");
$videos_inactive = mysqli_num_rows($sel_videos_inactive);

// $sel_total_anc = mysqli_query($conn,"select * from announcement order by id desc");
// $total_anc = mysqli_num_rows($sel_total_anc);
?>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">

<!-- <div class="col">
<div class="card radius-10 bg-success Order">
<div class="card-body"><a href="manage-student.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Total Student</p>
<h4 class="my-1 text-white"><?=$total_std; ?></h4>

</div>
<div class="widgets-icons bg-white text-success ms-auto"><i class="fadeIn animated bx bx-comment-add"></i>
</div>
</div></a>
</div>
</div>
</div> -->



<div class="col">
<div class="card radius-10  Order bg-gradient">
<div class="card-body">
<a href="list-blog.php?status=1">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Active Blogs</p>
<h4 class="my-1 text-white"><?=$total_active?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-book-open"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-danger  Packed2 bg-gradient">
<div class="card-body">
<a href="list-blog.php?status=0">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Inactive Blogs</p>
<h4 class="my-1 text-white"><?=$total_inactive ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-book-open"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-a7008e bg-gradient">
<div class="card-body">
<a href="add-gallery.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Active Photos</p>
<h4 class="my-1 text-white"><?=$photos_active; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-image"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-primary  Shipped bg-gradient">
<div class="card-body">
<a href="add-gallery.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Inactive Photos</p>
<h4 class="my-1 text-white"><?=$photos_inactive; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-image"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-primary  Packed bg-gradient">
<div class="card-body">
<a href="add-video.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Active Videos</p>
<h4 class="my-1 text-white"><?=$videos_active; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-book-open"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 Cancelled bg-gradient">
<div class="card-body">
<a href="add-video.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Inactive Videos</p>
<h4 class="my-1 text-white"><?=$videos_inactive ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-image"></i>
</div>
</div></a>
</div>
</div>
</div>

</div>
   <?php
   
}

include 'template.php';

?>