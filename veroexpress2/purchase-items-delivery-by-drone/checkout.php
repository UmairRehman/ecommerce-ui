<!DOCTYPE html>
<html lang="en">
<head>

	<?php include('../includes/meta.php'); ?>
	<title>Checkout 3 Step Process  | Vero Express</title>
	
</head>
<body>
<?php include('../includes/header.php'); ?>

<div class="breadcrumb-bar">
	<div class="container">
		<div class="breadcrumb">
		<ul>
			<li><a href="/">Home</a></li>
			<li class="sep"></li>
			<li><a href="/">All Stores</a></li>
			<li class="sep"></li>
			<li><a href="/">Walmart</a></li>
			<li class="sep"></li>
			<li><a href="/">All Product</a></li>
			<li class="sep"></li>
			<li><a href="/">Product Details</a></li>
			<li class="sep"></li>
			<li><a href="/">Cart</a></li>
			<li class="sep"></li>
			<li><span>Checkout</span></li>
		</ul>
		</div>
		</div>
</div>

<section class="checkout-mg">
	<div class="container">
		<div class="row row-checkout">
				<div class="col-md-8">
						
				<div class="check-add custom-nav">
				
				<ul class="nav nav-tabs">
					<li><a  class="active" href="#shipping"  data-toggle="tab">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/sign-step1.png" alt="" ></span>
					<b>Shipping</b> 
					<span>Address Details</span></a>
					<i class="fas fa-chevron-right"></i>
					</li>
					<li><a href="#delivery" data-toggle="tab">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/sign-step2.png" alt="" ></span>
					<b>Delivery</b>
					<span>Delivery Method</span></a>
					<i class="fas fa-chevron-right"></i>
					</li>
					<li><a href="#payment" data-toggle="tab">
					<span class="sign-ico"><img src="<?php echo $siteurl; ?>assets/images/sign-step3.png" alt="" ></span>
					<b>Payment</b>
					<span>Payment method</span></a>
					</li>
				</ul>
	
				<div class="tab-content">
		
					<div class="tab-pane active" id="shipping">

					<h4 class="chk_h4">1. Shipping, arrives between Mon, May 16—Tue, May 24</h4>

					<div class="chk_list_add">
						
						<h5>Shipping address <span>Where should we deliver your order?</span></h5>
					
						<a class="btn btn-lgreen" href="javascript:;">+ Add New Address</a>
					
					</div>
					
					<div class="chk_blklist">
					
					<div class="chk_list_blk">
						<div class="chk_input_chk">
							<input type="checkbox" class="chk_chk" placeholder="" />					
							<h6>James Smith <span>12072 W McMillan Rd, Boise, IL - 87313</span></h6>
						</div>			
						<a class="chk_edit" href="javascript:;"><i class="fa fa-edit"></i> Edit</a> 
				 	</div>

					<div class="chk_list_blk">
						<div class="chk_input_chk">
							<input type="checkbox" class="chk_chk" placeholder="" />					
							<h6>James Smith <span>12072 W McMillan Rd, Boise, IL - 87313</span></h6>
						</div>			
						<a class="chk_edit" href="javascript:;"><i class="fa fa-edit"></i> Edit</a> 
				 	</div>

					<div class="chk_list_blk">
						<div class="chk_input_chk">
							<input type="checkbox" class="chk_chk" placeholder="" />					
							<h6>James Smith <span>12072 W McMillan Rd, Boise, IL - 87313</span></h6>
						</div>			
						<a class="chk_edit" href="javascript:;"><i class="fa fa-edit"></i> Edit</a> 
				 	</div>

					</div>		
				
			
					<div class="cart-products">
					<h4>Items details</h4>
		
					<div class="cart-prod-item">
							<div class="cart-thumb">
								<a href="javascript:;"><img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt=""></a>						
							</div>
							<div class="cart-text">
								<a class="cart_cat" href="javascript:;"><span>Women-Fashion</span></a>
								<a class="cart_title" href="javascript:;">Ladies Purse Bag - Original Leather</a>
								<h5 class="cart-pro-total">$30.00</h5>
								<h6 class="cart-stock">$47.00 | <b>In Stock</b></h6>
								<div class="cart-qty">
								<div class="qty-input">
									<button class="qty-count qty-count--minus" data-action="minus" type="button">-</button>
									<input class="product-qty" type="number" name="product-qty" min="0" max="10" value="1">
									<button class="qty-count qty-count--add" data-action="add" type="button">+</button>
								</div>
								<div class="cart_sv_de">
									<a class="cart_save" href="javascript:;"><i class="fa fa-heart"></i> Save</a>
									<a class="cart_del" href="javascript:;"><i class="fa fa-trash"></i> delete</a>
									</div>
								</div>
							</div>
						</div>
						
						<div class="cart-prod-item">
							<div class="cart-thumb">
								<a href="javascript:;"><img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt=""></a>						
							</div>
							<div class="cart-text">
								<a class="cart_cat" href="javascript:;"><span>Women-Fashion</span></a>
								<a class="cart_title" href="javascript:;">Ladies Purse Bag - Original Leather</a>
								<h5 class="cart-pro-total">$30.00</h5>
								<h6 class="cart-stock">$47.00 | <b>In Stock</b></h6>
								<div class="cart-qty">
								<div class="qty-input">
									<button class="qty-count qty-count--minus" data-action="minus" type="button">-</button>
									<input class="product-qty" type="number" name="product-qty" min="0" max="10" value="1">
									<button class="qty-count qty-count--add" data-action="add" type="button">+</button>
								</div>
								<div class="cart_sv_de">
									<a class="cart_save" href="javascript:;"><i class="fa fa-heart"></i> Save</a>
									<a class="cart_del" href="javascript:;"><i class="fa fa-trash"></i> delete</a>
									</div>
								</div>
							</div>
						</div>	
						
						<div class="cart-prod-item">
							<div class="cart-thumb">
								<a href="javascript:;"><img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt=""></a>						
							</div>
							<div class="cart-text">
								<a class="cart_cat" href="javascript:;"><span>Women-Fashion</span></a>
								<a class="cart_title" href="javascript:;">Ladies Purse Bag - Original Leather</a>
								<h5 class="cart-pro-total">$30.00</h5>
								<h6 class="cart-stock">$47.00 | <b>In Stock</b></h6>
								<div class="cart-qty">
								<div class="qty-input">
									<button class="qty-count qty-count--minus" data-action="minus" type="button">-</button>
									<input class="product-qty" type="number" name="product-qty" min="0" max="10" value="1">
									<button class="qty-count qty-count--add" data-action="add" type="button">+</button>
								</div>
								<div class="cart_sv_de">
									<a class="cart_save" href="javascript:;"><i class="fa fa-heart"></i> Save</a>
									<a class="cart_del" href="javascript:;"><i class="fa fa-trash"></i> delete</a>
									</div>
								</div>
							</div>
						</div>
						
					</div>

					<div class="btn-nex-prev">
						<a class="btn btn-primary btnNext"> <i class="fa fa-angle-left" aria-hidden="true"></i> Close</a>
						<a class="btn btn-primary btnPrevious" >Continue</a>
					</div>

				</div>

				<div class="tab-pane" id="delivery">

					<h4 class="chk_h4">1. Shipping, arrives between Mon, May 16—Tue, May 24</h4>

					<div class="delivery-list">
					
					<div class="delivery-blk">
							<div class="row">
								<div class="col-md-6">
									<h6>James Smith</h6>
									<p>12072 W McMillan Rd, Boise, IL - 87313</p>
								</div>
								<div class="col-md-6">
								<input type="checkbox" class="del_chk" placeholder="" />					
								</div>
							</div>
					</div>
					
					<div class="delivery-blk">
							<div class="row">
								<div class="col-md-6">
									<h6>James Smith</h6>
									<p>12072 W McMillan Rd, Boise, IL - 87313</p>
								</div>
								<div class="col-md-6">
								 <a class="v_details" href="#">View details</a>
								</div>
							</div>
					</div>
					
					</div>
				

					<h4 class="chk_h4">2. Shipping method</h4>
				
					<div class="delivery-sm">
					
					<h5>Available Shipping method</h5>
					
					<div class="delivery-grey">
						<div class="row">
							<div class="col-md-6">
							<div class="deliv-img">
							<img src="<?php echo $siteurl; ?>assets/images/ico-ship.png" alt="">
							</div>
							<div class="deliv-text">
								<h6>Delivery by Driver</h6>
								<p>Delivery: 2-3 Working Days</p>
							</div>
							</div>
							<div class="col-md-6">
							<label class="del-gr">Free <input type="checkbox" class="del_chk" placeholder="" /></label>
							</div>
						</div>
					</div>
					
					<div class="delivery-grey">
						<div class="row">
							<div class="col-md-6">
							<div class="deliv-img">
							<img src="<?php echo $siteurl; ?>assets/images/ico-fx.png" alt="">
							</div>
							<div class="deliv-text">
								<h6>Delivery by Driver</h6>
								<p>Delivery: 2-3 Working Days</p>
							</div>
							</div>
							<div class="col-md-6">
							<label class="del-gr">$12.00 <input type="checkbox" class="del_chk" placeholder="" /></label>
							</div>
						</div>
					</div>
									
					</div>
					
					<div class="btn-nex-prev">
						<a class="btn btn-primary btnNext"> <i class="fa fa-angle-left" aria-hidden="true"></i> Close</a>
						<a class="btn btn-primary btnPrevious" >Continue</a>
					</div>

				</div>

				<div class="tab-pane" id="payment">
				


					<h4 class="chk_h4">1. Shipping, arrives between Mon, May 16—Tue, May 24</h4>

					<div class="delivery-list">
					
					<div class="delivery-blk">
							<div class="row">
								<div class="col-md-6">
									<h6>James Smith</h6>
									<p>12072 W McMillan Rd, Boise, IL - 87313</p>
								</div>
								<div class="col-md-6">
								<input type="checkbox" class="del_chk" placeholder="" />					
								</div>
							</div>
					</div>
					
					<div class="delivery-blk">
							<div class="row">
								<div class="col-md-6">
									<h6>James Smith</h6>
									<p>12072 W McMillan Rd, Boise, IL - 87313</p>
								</div>
								<div class="col-md-6">
								 <a class="v_details" href="#">View details</a>
								</div>
							</div>
					</div>
					
					</div>
				

					<h4 class="chk_h4">2. Shipping method</h4>
				
					<div class="delivery-sm">
					
					<h5>Available Shipping method</h5>
					
					<div class="delivery-grey">
						<div class="row">
							<div class="col-md-6">
							<div class="deliv-img">
							<img src="<?php echo $siteurl; ?>assets/images/ico-ship.png" alt="">
							</div>
							<div class="deliv-text">
								<h6>Delivery by Driver</h6>
								<p>Delivery: 2-3 Working Days</p>
							</div>
							</div>
							<div class="col-md-6">
							<label class="del-gr">Free <input type="checkbox" class="del_chk" placeholder="" /></label>
							</div>
						</div>
					</div>
				 	
					</div>
	
					<h4 class="chk_h4">3. Payment method</h4>
		
					<div class="cart-picon">
					
					<ul class="pays-list">
						<li class="pactive"><img class="master" src="<?php echo $siteurl; ?>assets/images/master.png" alt=""></li>
						<li><img class="paypal" src="<?php echo $siteurl; ?>assets/images/paypal.png" alt=""></li>
						<li><img class="visa" src="<?php echo $siteurl; ?>assets/images/visa.png" alt=""></li>
						<li><img class="american" src="<?php echo $siteurl; ?>assets/images/american.png" alt=""></li>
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
					
					
					</div>


				</div>

				</div>
				
	 			<div class="col-md-4">
					<div class="cart-pbx">
						<div class="cart-uls">
							<ul>
								<li><label>Subtotal (items)</label> <strong>3</strong></li>
								<li><label>Price (Total)</label> <strong>$430.00</strong></li>
								<li><label>Delivery</label> <strong>$30.00</strong></li>
								<li class="total-cost"><label>Estimated Total</label> <strong>$669.00</strong></li>
							</ul>
							<button class="btn btn-ornage proceed_checkout">Proceed to Checkout</button>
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