<!DOCTYPE html>
<html lang="en">
<head>
  <title>Add Personal Info  | Vero Express</title>
  <?php include('../includes/meta.php'); ?>
</head>
<body>

<?php include('../includes/header.php'); ?>

<div class="breadcrumb-bar">
	<div class="container">
		<div class="breadcrumb">
		<ul>
			<li><a href="/">Home</a></li>
			<li class="sep"></li>
			<li><a href="/">Parcel Delivery</a></li>
			<li class="sep"></li>
			<li><span>Add Parcel Info</span></li>
		</ul>
		</div>
		</div>
</div>

<section class="addfp-section">  
<div class="container">
		<div class="row">
			<div class="col-md-8">
				<div class="sign-form custom-nav">
				<ul class="nav nav-tabs">
					<li><a class="active" href="#tab1" data-active="step1" data-toggle="tab" data-image="<?php echo $siteurl; ?>assets/images/sinup-step1.jpg">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/item-step1.png" alt="" ></span>
					<b>Item Details</b> 
					<small>Item Details</small></a>
										<i class="fas fa-chevron-right"></i>

					</li>
					<li><a href="#tab2" data-toggle="tab" data-active="step2" data-image="<?php echo $siteurl; ?>assets/images/sinup-step2.jpg">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/sign-step2.png" alt="" ></span>
					<b>Delivery</b>
					<small>Delivery Method</small></a>
					
					<i class="fas fa-chevron-right"></i>
					</li>
					<li><a href="#tab3" data-toggle="tab" data-active="success" data-image="<?php echo $siteurl; ?>assets/images/sinup-thanks.jpg">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/sign-step3.png" alt="" ></span>
					<b>Payment</b>
					<small>Payment method</small></a>
					
					</li>
				</ul>
				
				</div>
			</div>

				<div class="col-md-12">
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
							<label>Parcel Type</label>
							<select class="form-control">
								<option>Please Select</option>
								<option>Male</option>
								<option>female</option>
							</select>
							</div>

							<div class="form-group col-md-6">
							<label>Item Quantity</label>
							<select class="form-control">
								<option>Please Select</option>
								<option>Quantity 1</option>
								<option>Quantity 2</option>
							</select>
							</div>
						
							</div>

							<div class="row">
							
							<div class="form-group col-md-6">
							<label>Parcel Description</label>
							<textarea type="text" name="fname" class="form-control" placeholder="Enter here..."></textarea>
							</div>

							<div class="form-group col-md-6">
							<label>Upload Images</label>
							<div class="upload-wrap">
							<input type="text" name="fname" class="form-control" placeholder="Upload Images" />
							</div>
							<div class="upload-image">
								<img src="<?php echo $siteurl; ?>assets/images/upload-img1.jpg" alt="" />
								<img src="<?php echo $siteurl; ?>assets/images/upload-img2.jpg" alt="" />
								<img src="<?php echo $siteurl; ?>assets/images/upload-img3.jpg" alt="" />
							</div>
							</div>
						
							</div>
								 
							<div class="row">
							
							<div class="form-group col-md-12">
							<label>Special Instructions</label>
							<textarea type="text" name="fname" class="form-control" placeholder="Enter here..."></textarea>
							</div>

							<div class="form-group col-md-12">
							<label>Delivery Preference</label>
							<textarea type="text" name="fname" class="form-control" placeholder="Enter here..."></textarea>
							</div>
						
							</div>	 
						</div>
						<div class="btn-nex-prev full">
							<a class="btn btn-grey btnNext" ><i class="fas fa-solid fa-arrow-left"></i> Previous </a>
							<a class="btn btn-primary btnPrevious">Continue</a>
						</div>
					</div>

					<div class="tab-pane" id="tab2">
						<div class="ttb-form">
							<div class="row">
							<div class="col-md-12">
							<h4>Recipient Information </h4>
							</div>
							</div>

							<div class="row">
							
							<div class="form-group col-md-6">
							<label>Select Store</label>
							<div class="field-wrap">
							<i class="fa fa-solid fa-globe"></i>
							<select class="form-control" name="country">
								<option>Select Store</option>
								<option>Select Store Emirate</option>
							</select>
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>Recipient Name</label>
							<div class="field-wrap">
							<i class="fa fas fa-home"></i>
							<input type="text" name="fname" class="form-control" placeholder="Simon" />
							</div>
							</div>
						
							</div>	 

							<div class="row">
							
							<div class="form-group col-md-6">
							<label>Contact No.</label>
							<div class="field-wrap">
							<i class="fa fa-solid fa-globe"></i>
							<input type="text" name="fname" class="form-control" placeholder="Enter" />
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>Address</label>
							<div class="field-wrap">
							<i class="fa fas fa-home"></i>
							<select class="form-control" name="country">
								<option>Select Address</option>
								<option>Address 1</option>
								<option>Address 2</option>
							</select>
							</div>
							</div>
						
							</div>	 

							<div class="row mt-5">
							<div class="col-md-12">
							<h4>Sender Information</h4>
							</div>
							</div>


							<div class="row">
							
							<div class="form-group col-md-6">
							<label>First Name</label>
							<div class="field-wrap">
							<i class="fa fas fa-city"></i>
							<input type="text" class="form-control" name="state" placeholder="Enter" />
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>Last Name</label>
							<div class="field-wrap">
							<i class="fa fas fa-file-archive"></i>
							<input type="text" class="form-control" name="state" placeholder="Enter" />
							</div>
							</div>
						
							</div>	 

							<div class="row">
							
							<div class="form-group col-md-6">
							<label>Contact No.</label>
							<div class="field-wrap">
							<i class="fa fas fa-city"></i>
							<input type="text" class="form-control" name="state" placeholder="Enter" />
							</div>
							</div>

							<div class="form-group col-md-6">
							<label>Address</label>
							<div class="field-wrap">
							<i class="fa fas fa-file-archive"></i>
							<input type="text" class="form-control" name="state" placeholder="Enter Address" />
							</div>
							</div>
						
							</div>

							<div class="row">
							
							<div class="form-group col-md-6">
							<label>Country.</label>
							<select class="form-control" name="country">
								<option>Please Select</option>
								<option>Address 1</option>
								<option>Address 2</option>
							</select>
							</div>

							<div class="form-group col-md-6">
							<label>State.</label>
							<select class="form-control" name="country">
								<option>Please Select</option>
								<option>State 1</option>
								<option>State 2</option>
							</select>
							</div>
						
							</div>

							<div class="row">
							
							<div class="form-group col-md-6">
							<label>City.</label>
							<select class="form-control" name="country">
								<option>Please Select</option>
								<option>State 1</option>
								<option>State 2</option>
							</select>
							</div>

							<div class="form-group col-md-6">
							<label>Zip Code</label>
							<div class="field-wrap">
							<i class="fa fas fa-file-archive"></i>
							<input type="text" class="form-control" name="ZipCode" placeholder="Zip Code" />
							</div>
							</div>
						
							</div>

							<div class="row mt-3">
							<div class="col-md-12">
							<h4 class="chk_h4">Delivery method</h4>
							</div>

							<div class="col-md-12">
								<h5>Available Shipping method</h5>
								
								<div class="parcel-mode">
									<div class="parmode">
									<div class="parmode-thumb">
									<img src="<?php echo $siteurl; ?>assets/images/asm-ico1.png" alt="" >
									</div>
									<div class="parmode-txt">
										<h6>Delivery by Driver <span>Delivery: 2-3 Working Days</span></h6>
										<label>Free <input type="checkbox" name="free" value="" /></label>
									</div>
									</div>
									<div class="parmode">
									<div class="parmode-thumb">
									<img src="<?php echo $siteurl; ?>assets/images/asm-ico2.png" alt="" >
									</div>
									<div class="parmode-txt">
										<h6>Delivery by Driver <span>Delivery: 2-3 Working Days</span></h6>
										<label>$12.00 <input type="checkbox" name="free" value="" /></label>
									</div>
									</div>
								</div>
								
							</div>

							<div class="col-md-12 mt-5">
	
								<h4 class="chk_h4">Order Information</h4>

								<h6>Damage Policy</h6>
								<p>This is our example return policy which is everything you need to know about our returns.</p>
								<label><input type="checkbox" name="free" value="" /> Save my card for future use</label>
							</div>
							
							</div>

						</div>
						<div class="btn-nex-prev full">
							<a class="btn btn-grey btnNext" ><i class="fas fa-solid fa-arrow-left"></i> Previous </a>
							<a class="btn btn-primary btnPrevious">Continue</a>
						</div>
					

					</div>

					<div class="tab-pane" id="tab3">
 
						<div class="aps-step3">
							<div class="row">
								<div class="col-md-8">
										
							<h5>Recipient Details</h5>

							<div class="delivery-list">
							
							<div class="delivery-blk">
									<div class="row">
										<div class="col-md-6">
											<h6>Walmart</h6>
											<p>Delivery Address: 12072 W McMillan Rd, Boise, IL - 87313</p>
										</div>
										<div class="col-md-6">
										<input type="checkbox" class="del_chk" placeholder="" />					
										</div>
									</div>
							</div>


							<h5>Sender Details</h5>
							
							<div class="delivery-blk">
									<div class="row">
										<div class="col-md-6">
											<h6>Walmart</h6>
											<p>Delivery Address: 12072 W McMillan Rd, Boise, IL - 87313</p>
										</div>
										<div class="col-md-6">
										 <a class="v_details" href="#">View details</a>
										</div>
									</div>
							</div>
							
							</div>
						

					<h4 class="chk_h4"> Payment method</h4>
		
					<div class="cart-picon">
					
					<ul class="pays-list">
						<li class="pactive"><img class="master" src="http://localhost/veroexpress/assets/images/master.png" alt=""></li>
						<li><img class="paypal" src="http://localhost/veroexpress/assets/images/paypal.png" alt=""></li>
						<li><img class="visa" src="http://localhost/veroexpress/assets/images/visa.png" alt=""></li>
						<li><img class="american" src="http://localhost/veroexpress/assets/images/american.png" alt=""></li>
					</ul>
					
					<a class="btn btn-green" href="javascript:;">Add New</a>
					</div>
		
					<div class="credit_card">
					
					<div class="row">
					
					<div class="form-group col-md-12">
						<label>Please select from saved cards</label>
						<div class="field-wrap">
						<i class="fa fas fa-home"></i>
						<select class="form-control" name="state">
							<option>Master</option>
							<option>Visa</option>
						</select>
						</div>
					</div>
					
					<div class="form-group col-md-6">
					<label>Cardholder Name</label>
					<div class="field-wrap">
					<i class="fa fa-regular fa-user"></i>
					<input type="text" name="cname" class="form-control" placeholder="Simon Lewis">
					</div>
					</div>

					<div class="form-group col-md-6">
					<label>Card Number</label>
					<div class="field-wrap">
					<i class="fa fa-regular fa-wallet"></i>
					<input type="text" name="cnumber" class="form-control" placeholder="5884 6841 4444 3333">
					</div>
					</div>
					
					<div class="form-group col-md-6">
					<label>Expiry Date</label>
					<div class="field-wrap">
					<i class="fa fa-regular fa-user"></i>
					<input type="text" name="expiredate" class="form-control" placeholder="12/30">
					</div>
					</div>

					<div class="form-group col-md-6">
					<label>CVV</label>
					<div class="field-wrap">
					<i class="fa fa-regular fa-wallet"></i>
					<input type="text" name="cvv" class="form-control" placeholder="123">
					</div>
					</div>
					
					<div class="form-group col-md-6">
					<label class="savemycard"><input type="checkbox" name="savemycard" class="form-control"> Save my card for future use</label>
					</div>
										
					</div>
					
					<div class="btn-nex-prev">
						<a class="btn btn-primary btnNext"><i class="fa fa-angle-left" aria-hidden="true"></i> Close</a>
						<a class="btn btn-primary btnPrevious" data-toggle="modal" data-target="#successpopup">Pay Now</a>
					</div>
					
										
					</div>	

					</div>


				<div class="col-md-4">
					
					<div class="cart-pbx">
						<h4>Order Summary</h4>
					
						<div class="cart-uls">
							<ul>
								<li><label>Type</label> <strong>Clothing</strong></li>
								<li><label>Quantity</label> <strong>2</strong></li>
								<li><label>Estimated Tax</label> <strong>$10.00</strong></li>
								<li class="total-images">
									<img src="<?php echo $siteurl; ?>assets/images/alter-img-1.jpg" alt="" >
									<img src="<?php echo $siteurl; ?>assets/images/alter-img-2.jpg" alt="" >
									<img src="<?php echo $siteurl; ?>assets/images/alter-img-3.jpg" alt="" >
									<img src="<?php echo $siteurl; ?>assets/images/alter-img-4.jpg" alt="" >
								</li>
								<li class="total-charges">
									<label><b>Total Charges </b>(Delivery by Driver)</label>
									<strong>$10.00</strong>								
								</li>
							</ul>
						</div>
					</div>
					
									
								
								</div>

					</div>
					
								</div>

							</div>
						
						
						</div>

					</div>
 
				</div>
 
				</div>	
		 
</section>


  <div class="modal success-popup" id="successpopup">
    <div class="modal-dialog">
      <div class="modal-content">
        <button type="button" class="close" data-dismiss="modal">×</button>
      
		<div class="modal-body">
			
			<img class="check-icon" src="<?php echo $siteurl; ?>assets/images/check-icon.png" alt="" >	
		
			<h4>Your order has been confirmed.</h4>
			
			<a href="javascript:;" class="btn btn-orange">Track Your Order</a>
			
        </div>
        
      </div>
    </div>
  </div> 
 
 
 
<?php include('../includes/bestseller.php'); ?>
<?php include('../includes/downapp.php'); ?>
<?php include('../includes/subscribe.php'); ?>
<?php include('../includes/faq.php'); ?>
<?php include('../includes/footer.php'); ?>
<?php include('../includes/scripts.php'); ?>
</body>
</html>