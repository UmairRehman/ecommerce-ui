<!DOCTYPE html>
<html lang="en">
<head>
  <title>SignIn | Verojob</title>
  <?php include('includes/meta.php'); ?>
</head>
<body>

<?php include('includes/header.php'); ?>

<section class="form-section login-sec">  
<div class="container">
  <div class="row">
    <div class="col-md-5">
	<div class="form-area">
		<div class="form-head">
			<h1>Welcome</h1>
		</div>	
		<div class="form-soc">
		<form action="#">
		  <div class="form-group">
			<label for="email">Email address:</label>
			<div class="field-wrap">
			<input type="email" class="form-control" placeholder="Enter email" id="email">
			<i class="fa fa-envelope"></i>
		  </div>
		  </div>
		  <div class="form-group">
			<label for="pwd">Password:</label>
			<div class="field-wrap">
			<input type="password" class="form-control" placeholder="Enter password" id="pwd">
			<i class="fa fa-eye"></i>
		  </div>
		  </div>
		  <div class="form-group forgot-r">
			<a href="javascript:;">Forgot Password?</a>
		  </div>
		   <button type="submit" class="btn btn-primary">Sign In</button>
		  <p class="paras">Need to create a Account? <a href="javascript:;">Sign Up</a></p>
		</form>
		</div>	
	</div>	
	</div>   
	<div class="col-md-7">
		<div class="formrimg">
		<h3>Elevate Every Step of Your <br>  Journey with Unparalleled <br> Support</h3>
		<img src="<?php echo $siteurl; ?>assets/images/login1.jpg" alt="" >
		</div>
	</div>
  </div>
</div>
</section>

</body>
</html>