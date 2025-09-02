	<?php
$Pagename=basename($_SERVER['PHP_SELF']); 
if($Pagename == 'blog-details.php'){
$page_url= get_absolute_directory_path();
}else{
	$page_url='';
}
?>
<header class="main-header">
		<div class="header-sticky">
			<nav class="navbar navbar-expand-lg">
				<div class="container">
					<a class="navbar-brand" href="<?=$page_url; ?>index.php">
						<img src="<?=$page_url; ?>brindavan/image-brindavan/web-images/images/logo.png" alt="Logo">
					</a>
					<div class="collapse navbar-collapse main-menu header-white">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto <?php if($Pagename=='index.php') { ?>color-dark <?php } ?>" id="menu">
                                <li class="nav-item"><a class="nav-link <?php if($Pagename=='index.php') { ?>active <?php } ?>" href="<?=$page_url; ?>index.php">Home</a>
                                </li>                                
                                <li class="nav-item"><a class="nav-link <?php if($Pagename=='about.php') { ?>active <?php } ?>" href="<?=$page_url; ?>about.php">About Us</a></li>
                                <li class="nav-item"><a class="nav-link <?php if($Pagename=='bscf.php') { ?>active <?php } ?>" href="<?=$page_url; ?>bscf.php">Brindavan Homes</a></li>
                                <li class="nav-item submenu"><a class="nav-link <?php if($Pagename=='accommodation.php' || $Pagename=='brindavan-arcade.php'  || $Pagename=='brindavan-hill-view.php'  || $Pagename=='brindavan-palm-grove.php'  || $Pagename=='brindavan-paradise.php' || $Pagename=='brindavan-residency.php' ) { ?>active <?php } ?>" href="javascript:void(0)">Accommodation </a>
                                 <ul>                                        
                                        <li class="nav-item"><a class="nav-link <?php if($Pagename=='brindavan-arcade.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>brindavan-arcade.php">Brindavan Arcade<i class="fa-solid fa-map-pin ms-2"></i> </a></li>
                                        <li class="nav-item"><a class="nav-link <?php if($Pagename=='brindavan-hill-view.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>brindavan-hill-view.php">Brindavan Hill View<i class="fa-solid fa-map-pin ms-2"></i></a></li>
                                        <li class="nav-item"><a class="nav-link <?php if($Pagename=='brindavan-palm-grove.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>brindavan-palm-grove.php">Brindavan Palm Grove<i class="fa-solid fa-map-pin ms-2"></i></a></li>
                                        <li class="nav-item"><a class="nav-link <?php if($Pagename=='brindavan-paradise.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>brindavan-paradise.php">Brindavan Paradise<i class="fa-solid fa-map-pin ms-2"></i></a></li>
                                        <li class="nav-item"><a class="nav-link <?php if($Pagename=='brindavan-residency.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>brindavan-residency.php">Brindavan Residency<i class="fa-solid fa-map-pin ms-2"></i></a></li>
                                    </ul>
                                </li>
                                <li class="nav-item submenu"><a class="nav-link <?php if($Pagename=='food.php' || $Pagename=='guest-house.php' || $Pagename=='expense-guide.php' || $Pagename=='amenities.php') { ?>active <?php } ?>" href="javascript:void(0)">Facilities</a>
                                <ul>                                        
                                        <li class="nav-item"><a class="nav-link <?php if($Pagename=='food.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>food.php">Food<i class="fa-solid fa-map-pin ms-2"></i></a></li>
                                        <li class="nav-item"><a class="nav-link <?php if($Pagename=='guest-house.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>guest-house.php">Guest House<i class="fa-solid fa-map-pin ms-2"></i></a></li>

<li class="nav-item"><a class="nav-link <?php if($Pagename=='expense-guide.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>expense-guide.php">Expense Guide<i class="fa-solid fa-map-pin ms-2"></i></a></li>

<li class="nav-item"><a class="nav-link <?php if($Pagename=='amenities.php') { ?>sub-active <?php } ?>" href="<?=$page_url; ?>amenities.php">Amenities<i class="fa-solid fa-map-pin ms-2"></i></a></li>

                                         


                                    </ul>
                                </li>
                                <li class="nav-item"><a class="nav-link <?php if($Pagename=='gallery.php' || $Pagename=='video.php') { ?>active <?php } ?>" href="<?=$page_url; ?>gallery.php">Gallery</a>
                                </li>
                                <!-- <li class="nav-item"><a class="nav-link <?php if($Pagename=='projects.php') { ?>active <?php } ?>" href="<?=$page_url; ?>projects.php">Projects</a></li> -->
                                <li class="nav-item"><a class="nav-link <?php if($Pagename=='contact.php') { ?>active <?php } ?>" href="<?=$page_url; ?>contact.php">Contact Us</a></li>
                                <li class="nav-item mob-on"><a class="nav-link <?php if($Pagename=='appointment.php') { ?>active <?php } ?>" href="<?=$page_url; ?>appointment.php">Book Now</a></li>
                            </ul>
                        </div>
                        <div class="header-btn d-inline-flex">
                            <a href="<?=$page_url; ?>appointment.php" class="btn-default">book now</a>
                        </div>
                        
					</div>
					<div class="navbar-toggle"></div>
				</div>
			</nav>
			<div class="responsive-menu"></div>
		</div>
	</header>