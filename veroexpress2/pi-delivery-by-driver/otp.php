<!DOCTYPE html>
<html lang="en">
<head>
  <title>OTP | Vero Express</title>
  <?php include('../includes/meta.php'); ?>
</head>
<body>


<section class="form-section">  
<div class="container-fluid">
  <div class="row">
	<div class="col-md-7">
		<div class="formrimg">
			<img src="<?php echo $siteurl; ?>assets/images/otp.jpg" alt="" >
		</div>
	</div>
	<div class="col-md-5">
	<div class="form-inn-sec">

	<div class="form-head">
	<img class="logo-b" src="<?php echo $siteurl; ?>assets/images/logo-b.svg" alt="" >
	<h4>OTP Verification</h4>
	<p>Please enter the 6-digit code sent on your phone number <br> +190****1 <a href="javascript:;">Change Number</a></p>
	</div>

	<div class="form-area">
		<form action="#">

		<div class="form-group">
			<label>Type your 6 digit security code</label>	
			
		<div class="otp-group">
			<input type="text" class="form-control" >
			<input type="text" class="form-control" >
			<input type="text" class="form-control" >
			<input type="text" class="form-control" >
			<input type="text" class="form-control" >
			<input type="text" class="form-control" >
		  </div>
		  </div>
		<div class="form-text text-center">
				<button class="btn btn-green">Verify</button>
		</div>

		<div class="form-text text-center">
		<p class="paras">Didn't get the code? <a href="javascript:;">Resend</a></p>
		</div>	

		</form>
	</div>	

	<div class="form-or"><span>OR</span></div>
	
	<div class="form-soc">
	
		<ul class="social form-soci">
		<li><a class="fb" href="javascript:;"><i class="fab fa-facebook"></i></a></li>
		<li><a class="tw" href="javascript:;"><i class="fab fa-twitter"></i></a></li>
		<li><a class="link" href="javascript:;"><i class="fab fa-linkedin"></i></a></li>
		</ul>				
	</div>  

	
	</div>   
	</div>   
  </div>
</div>
</section>

<?php include('../includes/scripts.php'); ?>
</body>
</html>