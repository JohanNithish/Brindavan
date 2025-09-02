<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
$Date=date('Y-m-d h:m:s',time());
if(isset($_POST['Submit']))
{    
    

        $messages= '<table width="683" border="0" align="left" style="font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px">
 <tbody>
   <tr>
     <td width="677"><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="font-size:22px; font-weight:bold; color:#6d3795;"><strong>Brindavan</strong></td>
           </tr>
            <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="color:#3e3e3e;font-size:16px;font-weight:bold"><strong> Website Enquiry Details From '.$name.' </strong></td>
           </tr>

         
          <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Name</strong></td>
             <td width="70%">'.$name.'</td>
           </tr>
         
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Mobile Number </strong></td>
             <td width="70%">'.$phone.'</td>
           </tr>
         
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Appointment Date </strong></td>
             <td width="70%">'.date('d-m-Y', strtotime($date)).'</td>
           </tr>
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Place </strong></td>
             <td width="70%">'.$place.'</td>
           </tr>
           
            <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Message </strong></td>
             <td width="70%">'.$message.'</td>
           </tr>
              
           
         </tbody>
       </table></td>
   </tr>
   <tr>
     <td><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td>Warm Regards, </td>
             <td>&nbsp;</td>
           </tr>
           <tr>
             <td height="40">&nbsp;&nbsp;</td>
 <td><a href="https://brindavan.mistcareer.com" target="_blank" style="color: #3e3e3e;"><strong> Brindavan</strong></a></td>
             <td>&nbsp;</td>
           </tr>
         </tbody>
       </table></td>
   </tr>
 </tbody>
</table>';
        $subject="Enquiry Details From ".$name;
        $to="r.parthasarathy1946@gmail.com";
    
        // Additional headers
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $headers .= 'Sender: <noreply@mistcareer.com>' . "\r\n";
        $headers .= 'From: '.$name.' <noreply@mistcareer.com>' . "\r\n";
        $headers .= 'Reply-To: '.$name.' <'.$email.'>' . "\r\n";
            
        $res1=mail($to , $subject, $messages, $headers, '-fnoreply@mistcareer.com');
       if($res1)
{
  $alert_msg="Thank you for contacting Brindavan. We will get back you shortly !!!";
  header('location:appointment.php?alert_msg='.$alert_msg);
  
   
}
else
{
    $errors = "Error Occured.Try Once Again";
 
}
}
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
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Join Community </h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home <i class="fa fa-angle-right"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Join Community</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="position-relative">
    <img src="brindavan/image-brindavan/web-images/images/contact/book-now.png" class="enquiry-img">
    <div id="leaves">
<?php for ($x = 0; $x <= 15; $x++) {?><i></i><?php } ?>
</div>
    <div class="page-book-appointment">
        <div class="container">
            <div class="book-appointment-form">
                <div class="row section-row mb-4">
                    <div class="col-lg-12">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Enquiry</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque"><span>Mail</span> Us</h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <? if($alert_msg !=''){ ?><div class="text-center mb-5">
<div class="alert alert-success mt-3" role="alert"><?=$alert_msg; ?></div>
</div>

<? } ?>
<? if($errors !=''){ ?><div class="text-center mb-5">
<div class="alert alert-danger mt-3" role="alert"><?=$errors; ?></div>
</div>
<? } ?>
                        <div class="appointment-form wow fadeInUp">
                            <!-- Form Start -->
                            <form action="appointment.php" method="POST" data-toggle="validator">
                                <div class="row">
                                    <div class="form-group text-start col-md-6 mb-4">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" id="name" placeholder="Enter Name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group text-start col-md-6 mb-4">
                                        <label>Phone Number</label>
                                        <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone Number" aria-required="true" pattern="[0-9]{10}" oninput="this.value=this.value.replace(/[^0-9]/g,'');" maxlength="10" min="10"  required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group text-start col-md-6 mb-4">
                                        <label>Date</label>
                                        <input type="date" name="date" class="form-control" id="date" required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                    <div class="form-group text-start col-md-6 mb-4">
                                        <label>Place</label>
                                        <input type="text" name ="place" class="form-control" id="place" placeholder="Enter Place" required>
                                        <div class="help-block with-errors"></div>
                                    </div>

                                    <div class="form-group text-start col-md-12 mb-5">
                                       <textarea id="message" class="form-control" rows="5" name="message" placeholder="Enter Your message" required=""></textarea>
                                    </div>

                                    <div class="col-md-12">
                                        <input type="submit" name="Submit" class="btn-send" value="Send Enquiry">
                                        <div id="msgSubmit" class="h3 hidden"></div>
                                    </div>
                                </div>
                            </form>
                            <!-- Form End -->
                        </div>
                    </div>
                </div>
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
<script type="text/javascript">

</script>
</body>
</html>

