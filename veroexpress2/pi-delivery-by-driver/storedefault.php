<!DOCTYPE html>
<html lang="en">
<head>

	<?php include('../includes/meta.php'); ?>
	<title>Store Default | Vero Express</title>
	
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
				<li><span>All Product</span></li>
			</ul>
			</div>
		</div>
			
</div>

<section class="strdef-banner">
	<div class="container">
		<div class="row">
			
			<div class="col-md-12">
				<div class="strdef-bann">
					<img class="str-banner" src="<?php echo $siteurl; ?>assets/images/store-banner.jpg" alt="">
					<div class="str-def-list">
						<div class="str-def-icon">
						<img src="<?php echo $siteurl; ?>assets/images/avatar.jpg" alt="">
						</div>
						<div class="str-def-txt">
							<h4>Walmart</h4>
							<ul>
								<li><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star-half"></i> <span>4.8 (133 Reviews)</span></li>
								<li><i class="fa fa-map"></i> <span>12072 W McMillan Rd, Boise, IL - 87313)</span></li>
								<li><i class="fa fa-date"></i> <span>Joined April 2021</span></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<section class="store-product">
	<div class="container">
		<div class="row">
			<div class="col-md-3">
				<div class="sf-filter">
					<h4>Filter</h4>			
					
					<select class="sf-placeholder form-control">
						<option>Placeholder 1</option>
						<option>Placeholder 2</option>
						<option>Placeholder 3</option>
						<option>Placeholder 4</option>
						<option>Placeholder 5</option>
					</select>
								
								
					<div class="sfil-blk">
						<h5>Special Offers</h5>
						<ul>
							<li><label><input type="checkbox" value="Free Shipping"/> Free Shipping</label></li>
							<li><label><input type="checkbox" value="On Sale" /> On Sale</label></li>
							<li><label><input type="checkbox" value="Best Sellers" /> Best Sellers</label></li>
						</ul>
					</div>
					
					<div class="sfil-blk">
						<h5>Price ($)</h5>
						<ul>
							<li><label><input type="checkbox" value="Free Shipping"/> Under USD 25</label></li>
							<li><label><input type="checkbox" value="On Sale" /> Under USD 50</label></li>
							<li><label><input type="checkbox" value="Best Sellers" /> Under USD 75</label></li>
							<li><label><input type="checkbox" value="Best Sellers" /> USD 50 to 100</label></li>
							<li><label><input type="checkbox" value="Best Sellers" /> Custom</label></li>
							<li>
								<div class="lowtohigh">
									<input class="form-control low" type="text" value="" placeholder="Low" />
									<label class="lwth">to</label>
									<input class="form-control high"  type="text" value="" placeholder="High" />
								</div>
							</li>
							</ul>
					</div>

					<div class="sfil-blk">
						<h5>Colors</h5>
						<ul>
							<li><label><input type="checkbox" value=""/> Black</label></li>
							<li><label><input type="checkbox" value="" /> White</label></li>
							<li><label><input type="checkbox" value="" /> Grey</label></li>
							<li><label><input type="checkbox" value="" /> Yellow</label></li>
							<li><label><input type="checkbox" value="" /> Orange</label></li>
							<li><label><input type="checkbox" value="" /> Red</label></li>
							<li><label><input type="checkbox" value="" /> Violet</label></li>
						</ul>
					</div>

					<div class="sfil-blk">
						<h5>Shop Location</h5>
						<ul>
							<li><label><input type="checkbox" value=""/> Any Where</label></li>
							<li><label><input type="checkbox" value="" /> United State</label></li>
							<li><label><input type="checkbox" value="" /> Custom</label></li>
							<li>
								<div class="lowtohigh">
									<input class="form-control low" type="text" value="" placeholder="Low" />
									<label class="lwth">to</label>
									<input class="form-control high"  type="text" value="" placeholder="High" />
								</div>
							</li>
						</ul>
					</div>

					<div class="sfil-blk">
						<h5>Shop Location</h5>
						<ul>
							<li><label><input type="checkbox" value=""/> Any Where</label></li>
							<li><label><input type="checkbox" value="" /> United State</label></li>
							<li><label><input type="checkbox" value="" /> Custom</label></li>
							<li>
							<div class="lowtohigh">
									<input class="form-control" type="text" value="" placeholder="Enter Location" />
								</div>
							</li>
						</ul>
					</div>

					<div class="sfil-blk">
						<h5>Ship to</h5>
						<ul>
							<li><div class="lowtohigh">
								<select class="form-control">
									<option>United State</option>
									<option>United Arab Emirates</option>
								</select>
								</div>
								<div class="reset-btns">
									<button class="btn btn-transparent">Reset</button>
									<button class="btn btn-orange">Apply</button>
								</div>
							</li>
						</ul>
					</div>

				</div>
			</div>
			<div class="col-md-9">
				<div class="row">
					<div class="col-md-12">
						<div class="sory_by_list">
						<div class="head_style">
							<h2>Lifestyle</h2>
							<p>Showing All 12 Results</p>
						</div>
						<div class="sory_by_pro">
							<label>Sort By:</label>
							<select class="sort_by_brand">
								<option>Brand: Apple</option>
								<option>Brand: Bnana</option>
								<option>Brand: Grapes</option>
							</select>
						</div>
						</div>
						
					</div>
				</div>

				<div class="row">

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="out_of_stock">Out Of Stock</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod1.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod2.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

				</div>
			
				<div class="row">

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod1.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod2.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

				</div>

				<div class="row">

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod1.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod2.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

				</div>

				<div class="row">

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod1.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod2.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

				</div>

				<div class="row">

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod1.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod2.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod3.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

				</div>

				<div class="row">

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod1.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>

					<div class="col-md-4">
						<div class="prod_item">
							<div class="prod_thumb">
								<span class="best_seller">Best Seller</span>
								<span class="wishlist"><i class="fa fa-heart"></i></span>
								<img class="prod_img" src="<?php echo $siteurl; ?>assets/images/prod2.jpg" alt="">
							</div>
							<div class="prod_txt">
								<a href="javascript:;" class="prod_title">Nike Aiforce Shoes</a>
								<span class="prod_cat">Men-Shoes</span>
								<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
								<h5>$230.00 <ins>$630.00</ins></h5>
								<a href="javascript:;" class="btn btn-orange add_to_cart">Add to Cart</a>
							</div>
						</div>
					</div>
 

				</div>
			</div>
		</div>
	</div>
</section>

<?php include('../includes/testimonial.php'); ?>
<?php include('../includes/downapp.php'); ?>
<?php include('../includes/subscribe.php'); ?>
<?php include('../includes/faq.php'); ?>
<?php include('../includes/footer.php'); ?>
<?php include('../includes/scripts.php'); ?>
</body>
</html>