<!DOCTYPE html>
<html lang="en">
<head>

	<?php include('../includes/meta.php'); ?>
	<title>My Cart  | Vero Express</title>
	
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
			<li><span>Cart</span></li>
		</ul>
		</div>
		</div>
</div>

<section class="product-banner">
	<div class="container">
		<div class="row row-cart">
				<div class="col-md-8">
					<div class="cart-products">
						<div class="cart-prod-item">
							<div class="cart-thumb">
								<a href="javascript:;"><img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod1.jpg" alt=""></a>						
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
								<a href="javascript:;"><img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod2.jpg" alt=""></a>						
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
					<div class="car-left-total">
						<div class="row">
							<div class="col-md-6">
								<a class="backtoshop" href="javascript:;"><i class="fa fa-angle-left" aria-hidden="true"></i> Continue Shopping</a>
							</div>
							<div class="col-md-6">
								<ul>
									<li><label>Subtotal:</label><b>$439.00</b></li>
									<li><label>Delivery:</label><b>$10.00</b></li>
									<li class="clt-total"><label>Total:</label><b>$449.00</b></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="cart-pbx">
						<div class="cart-promo-bx">
						<label>Promo Code</label>
						<div class="promo-bx">
						<input type="text" class="form-control" placeholder="Enter Promo Code">
							<button class="promo-apply">Apply</button></div>
						</div>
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
					
					<div class="cart-gift">
					<div class="cart-img">
					<img class="cart_gift" src="<?php echo $siteurl; ?>assets/images/gift_ico.png" alt="">
					</div>
					<div class="cart-txt">
						<h5>Send this order as a gift.</h5>
						<p>Available items will be shipped to your gift recipient.</p>
					</div>
					</div>
				
				</div>
		</div>
	</div>
</section>
 

<?php include('../includes/bestseller.php'); ?>
<?php include('../includes/downapp.php'); ?>
<?php include('../includes/subscribe.php'); ?>
<?php include('../includes/faq.php'); ?>
<?php include('../includes/footer.php'); ?>
<?php include('../includes/scripts.php'); ?>
</body>
</html>