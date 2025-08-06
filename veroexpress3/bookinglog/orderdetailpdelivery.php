<!DOCTYPE html>
<html lang="en">
<head>

<title>Order Details Parcel delivery | Vero Express</title>

<?php include('../includes/meta.php'); ?>

</head>

<body class="dash-page">

	<?php include('../includes/header.php'); ?>

	<div class="dashboard">
	<div class="container-fluid">
	<div class="row">
	
	<div class="col-md-3 dash-left-area">
	<?php include('../includes/dash-menu.php'); ?>
	</div>
	
	<div class="col-md-9 dash-right-area">
		<div class="dash-9inn">

			<div class="dash-head">
			<h1>Order Details</h1>		
			</div>

			<div class="view-wallet-pane">
		
				<div class="wal_hd_bar">
					<a class="view_wall" href="javascript:;"><img src="<?php echo $siteurl; ?>assets/images/left-back.png" alt="" /> Order Details</a>
					<div class="order-wp">
					<a class="btn" href="javascript:;">Track Driver</a>
					<a class="btn btn-green" href="javascript:;">Call Driver</a>
					</div>
				</div>
				
				<div class="trans_form wh-box box-shd">
					<h5>Transaction Details</h5>
				
					<form action="#">
			
						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Transaction ID</label>
								<input type="text" id="" class="form-control" placeholder="P12345" />
							</div>
							<div class="form-group col-md-6">
								<label for="">Order Type</label>
								<input type="text" id="" class="form-control" placeholder="Item Purchase" />
							</div>
						</div>

						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Order ID</label>
								<input type="text" id="" class="form-control" placeholder="12346qqw" />
							</div>
							<div class="form-group col-md-6">
								<label for="">Credit/Debit</label>
								<input type="text" id="" class="form-control" placeholder="Debit" />
							</div>
						</div>

						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Transaction Date</label>
								<input type="text" id="" class="form-control" placeholder="11/30/2022 at 11:00 am GMT" />
							</div>
							<div class="form-group col-md-6">
								<label for="">Payment by</label>
								<input type="text" id="" class="form-control" placeholder="Card" />
							</div>
						</div>

						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Amount</label>
								<input type="text" id="" class="form-control" placeholder="$1200.00" />
							</div>
							<div class="form-group col-md-6">
								<label for="">Items Amount</label>
								<input type="text" id="" class="form-control" placeholder="$1100.00" />
							</div>
						</div>

						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Delivery Fees</label>
								<input type="text" id="" class="form-control" placeholder="$100.00" />
							</div>
							<div class="form-group col-md-6">
							</div>
						</div>

					</form>
				</div>

				<div class="trans_item_det wh-box">
				
						
					<div class="cart-products">
					<h5>Items details</h5>
		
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

				
				</div>
				
				<div class="trans_form wh-box box-shd">
					<h5>Driver Details</h5>
				
					<form action="#">

						<div class="row mb-3">
							<div class="col-md-2 group-pics">
							<img class="gpics_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="col-md-2 group-pics">
							<img class="gpics_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="col-md-2 group-pics">
							<img class="gpics_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="col-md-2 group-pics">
							<img class="gpics_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="col-md-2 group-pics">
							<img class="gpics_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="col-md-2 group-pics">
							<img class="gpics_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
						</div>
			
						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Driver Name</label>
								<input type="text" id="" class="form-control" placeholder="David Hunt" />
							</div>
							<div class="form-group col-md-6">
								<label for="">Driver Phone Number</label>
								<input type="text" id="" class="form-control" placeholder="+1 (908) 1234 567" />
							</div>
						</div>

						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Car Make</label>
								<input type="text" id="" class="form-control" placeholder="Toyota" />
							</div>
							<div class="form-group col-md-6">
								<label for="">Car Model</label>
								<input type="text" id="" class="form-control" placeholder="Corolla" />
							</div>
						</div>

					</form>
				</div>

				<div class="trans_form wh-box box-shd">
					<h5>Drop Off Details</h5>
				
					<form action="#">
						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Driver Name</label>
								<input type="text" id="" class="form-control" placeholder="12072 W McMillan Rd, Boise, IL - 87313" />
							</div>
							<div class="form-group col-md-6">
								<label for="">Driver Phone Number</label>
								<input type="text" id="" class="form-control" placeholder="+1 (908) 1234 567" />
							</div>
						</div>

						<div class="row">
							<div class="form-group col-md-6">
								<label for="">Boise</label>
								<input type="text" id="" class="form-control" placeholder="Toyota" />
							</div>
							<div class="form-group col-md-6">
								<label for="">Zip Code</label>
								<input type="text" id="" class="form-control" placeholder="87313" />
							</div>
						</div>

					</form>
				</div>
		</div>	
	</div>
	</div>

	</div>
	</div>
	</div>

  

<?php include('../includes/scripts.php'); ?>

</body>
</html>