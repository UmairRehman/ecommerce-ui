<!DOCTYPE html>
<html lang="en">
<head>
  <title>Sign Up | Vero Express</title>
  <?php include('../includes/meta.php'); ?>
</head>
<body>

<?php //include('includes/header.php'); ?>

<section class="form-section" id="formclass">  
<div class="container-fluid">
		<div class="row">
			<div class="col-md-5">
			<div class="formrimg">
				<img id="pic_update" src="<?php echo $siteurl; ?>assets/images/sinup-step1.jpg" alt="" >
			</div>
			</div>
			<div class="col-md-7">
				<div class="form-head">
				<img class="logo-b" src="<?php echo $siteurl; ?>assets/images/logo-b.svg" alt="" >
				<h4>Welcome to Vero1 Express! 👋</h4>
				<p>Please sign in to your account and start the adventure</p>
				</div>

				<div class="sign-form custom-nav">
				<ul class="nav nav-tabs">
					<li class="active"><a href="#tab1" data-active="step1" data-toggle="tab" data-image="<?php echo $siteurl; ?>assets/images/sinup-step1.jpg">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/sign-step1.png" alt="" ></span>
					<b>Personal</b> 
					<small>Personal Details</small></a>
										<i class="fas fa-chevron-right"></i>

					</li>
					<li><a href="#tab2" data-toggle="tab" data-active="step2" data-image="<?php echo $siteurl; ?>assets/images/sinup-step2.jpg">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/sign-step2.png" alt="" ></span>
					<b>Address</b>
					<small>Address Information</small></a>
					
					<i class="fas fa-chevron-right"></i>
					</li>
					<li><a href="#tab3" data-toggle="tab" data-active="success" data-image="<?php echo $siteurl; ?>assets/images/sinup-thanks.jpg">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/sign-step3.png" alt="" ></span>
					<b>Verification</b>
					<small>Verify your Account</small></a>
					
					</li>
				</ul>
				<div class="tab-content">

					<div class="tab-pane active" id="tab1">
						<div class="ttb-form">
							<div class="row">
							<div class="col-md-12">
							<h3>Personal Information <span>Enter Your Personal Details</span></h3>
							</div>
							</div>
								 
							<div class="row">
							
							<div class="form-group col-md-6">
							<label>First Name</label>
							<div class="field-wrap">
							<i class="fa fa-regular fa-user"></i>
							<input type="text" name="fname" class="form-control" placeholder="Simon" />
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>Last Name</label>
							<div class="field-wrap">
							<i class="fa fa-regular fa-user"></i>
							<input type="text" name="fname" class="form-control" placeholder="Lewis" />
							</div>
							</div>
						
							</div>

							<div class="row">
							
							<div class="form-group col-md-6">
							<label>Email Address</label>
							<div class="field-wrap">
							<i class="fa fa-regular fa-envelope"></i>
							<input type="text" name="fname" class="form-control" placeholder="Simon.lewis@gmail.com" />
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>Phone Number</label>
							<div class="field-wrap">
							<i class="fa fa-mobile"></i>
							<input type="text" name="fname" class="form-control" placeholder="+1 (908) 1234 567" />
							</div>
							</div>
						
							</div>
								 
							<div class="row">
							
							<div class="form-group col-md-6">
							<label>Gender</label>
							<div class="field-wrap">
							<i class="fa fa-user"></i>
							<select class="form-control">
								<option>Male</option>
								<option>female</option>
							</select>
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>Password</label>
							<div class="field-wrap">
							<i class="fa fa-lock"></i>
							<input type="password" name="pwd" class="form-control" placeholder="+1 (908) 1234 567" />
							</div>
							</div>
						
							</div>	 
						</div>
						<div class="btn-nex-prev full">
							<a class="btn btn-grey btnNext" ><i class="fas fa-solid fa-arrow-left"></i> Previous </a>
							<a class="btn btn-green btnNext" >Next <i class="fas fa-arrow-right"></i></a>
						</div>
						<div class="extr-pr">
						<p>Already have an account? <a href="javascript:;">Sign In</a></p>
						</div>
					</div>

					<div class="tab-pane" id="tab2">
						<div class="ttb-form">
							<div class="row">
							<div class="col-md-12">
							<h3>Address <span>Enter Your Personal Details</span></h3>
							</div>
							</div>
					
							<div class="row">
							
							<div class="form-group col-md-12">
							<label>Address</label>
							<div class="field-wrap">
							<i class="fa fa-regular fa-map"></i>
							<input type="text" name="fname" class="form-control" placeholder="Simon" />
							</div>
							</div>
 
							</div>
 								 
							<div class="row">
							
							<div class="form-group col-md-6">
							<label>Country</label>
							<div class="field-wrap">
							<i class="fa fa-solid fa-globe"></i>
							<select class="form-control" name="country">
								<option>United States</option>
								<option>United Arab Emirate</option>
							</select>
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>State</label>
							<div class="field-wrap">
							<i class="fa fas fa-home"></i>
							<select class="form-control" name="state">
								<option>il</option>
								<option>ca</option>
							</select>
							</div>
							</div>
						
							</div>	 


							<div class="row">
							
							<div class="form-group col-md-6">
							<label>City</label>
							<div class="field-wrap">
							<i class="fa fas fa-city"></i>
							<select class="form-control" name="country">
								<option>Boise</option>
								<option>Boise 1</option>
							</select>
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>Zip Code</label>
							<div class="field-wrap">
							<i class="fa fas fa-file-archive"></i>
							<input type="text" class="form-control" name="state" placeholder="83704" />
							</div>
							</div>
						
							</div>	 


						</div>
						<div class="btn-nex-prev full">
							<a class="btn btn-grey btnNext" ><i class="fas fa-solid fa-arrow-left"></i> Previous </a>
							<a class="btn btn-green btnNext" >Next <i class="fas fa-arrow-right"></i></a>
						</div>
						<div class="extr-pr">
						<p>Already have an account? <a href="javascript:;">Sign In</a></p>
						</div>

					</div>

					<div class="tab-pane" id="tab3">

						<div class="success-area">
							<img src="<?php echo $siteurl; ?>assets/images/success.gif" alt="" >
							<h3>Successfully Registered!</h3>
							<p>Thank you for registering, now you can book your <br> deliveries  from Vero1 Express.</p>
						</div>	

					</div>
 
				</div>
 
				</div>	
			</div>
		</div>
	</div>
</section>


<?php //include('includes/footer.php'); ?>
<?php include('../includes/scripts.php'); ?>

<script>
$(document).ready(function() {

});
</script>
</body>
</html>