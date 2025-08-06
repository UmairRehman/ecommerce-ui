<!DOCTYPE html>
<html lang="en">
<head>
<title>Sign In! | Vero Express</title>
<?php include('../includes/meta.php'); ?>
</head>
<body>

<?php //include('../includes/header.php'); ?>

<section class="form-section">  
<div class="container-fluid">
  <div class="row">
	<div class="col-md-7">
		<div class="formrimg">
			<img src="<?php echo $siteurl; ?>assets/images/signin.jpg" alt="" >
		</div>
	</div>
	<div class="col-md-5">
	<div class="form-inn-sec">
	<div class="form-head">
	<img class="logo-b" src="<?php echo $siteurl; ?>assets/images/logo-b.svg" alt="" >
	<h4>Welcome to Vero1 Express! 👋</h4>
	<p>Please sign in to your account and start the adventure</p>
	</div>
	<div class="form-area">
		<form action="#">
		  <div class="form-group">
			<label>Phone Number</label>	
			<div class="field-wrap">
			<input type="text" class="form-control"  placeholder="+1 (908) 1234 567" id="fname">
			<i class="fa fa-mobile"></i>
		  </div>
		  </div>
		  <div class="form-text text-center">
		 <button type="submit" class="btn btn-green">Continue</button>
		  <p class="paras">Don’t have an account? <a href="javascript:;">Create an account</a></p>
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

<?php //include('../includes/footer.php'); ?>
<?php include('../includes/scripts.php'); ?>
</body>
</html>