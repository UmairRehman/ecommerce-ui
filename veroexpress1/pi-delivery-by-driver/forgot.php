<!DOCTYPE html>
<html lang="en">
<head>
  <title>Forgot Password | Verojob</title>
  <?php include('includes/meta.php'); ?>
</head>
<body>

<?php include('includes/header.php'); ?>

<section class="form-section forg-sec">  
<div class="container">
  <div class="row">
    <div class="col-md-5">
	<div class="form-area">
		<div class="form-head">
			<h1>Forgot Password</h1>
			<p>Kindly enter your email address, we will send you a reset password link..</p>
		</div>	
		<div class="welcome-soc">
		<form action="#">
		  <div class="form-group">
			<label for="email">Email address:</label>
			<div class="field-wrap">
			<input type="email" class="form-control" placeholder="Enter your Email..." id="email">
			<i class="fa fa-envelope"></i>
		  </div>
		  </div>
		 <button type="submit" class="btn btn-primary">Submit</button>
		  <p class="paras">Already have an account? <a href="javascript:;">Sign In</a></p>
		</form>
		</div>	
	</div>	
	</div>   
	<div class="col-md-7">
		<div class="formrimg">
		<h3>Elevate Every Step of Your <br>  Journey with Unparalleled <br> Support</h3>
		<img src="<?php echo $siteurl; ?>assets/images/bannerthumb.jpg" alt="" >
		</div>
	</div>
  </div>
</div>
</section>

</body>
</html>