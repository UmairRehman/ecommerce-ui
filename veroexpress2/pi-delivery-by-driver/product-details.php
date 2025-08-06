<!DOCTYPE html>
<html lang="en">
<head>

	<?php include('../includes/meta.php'); ?>
	<title>Product Details | Vero Express</title>
	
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
				<li><span>Product Details</span></li>
			</ul>
			</div>
	</div>			
</div>


<section class="product-banner">
	<div class="container">
		<div class="row row-product">
			<div class="col-md-5">
			 <div class="slider-img">
				<div class="main-image">
				  <img id="display-image" src="<?php echo $siteurl; ?>assets/images/prod-detail-1.jpg" alt="">
				</div>
				<div class="thumbnails">
				  <img src="<?php echo $siteurl; ?>assets/images/prod-detail-2.jpg" alt="" onclick="changeImage('<?php echo $siteurl; ?>assets/images/prod-detail-2.jpg')">
				  <img src="<?php echo $siteurl; ?>assets/images/prod-detail-3.jpg" alt="" onclick="changeImage('<?php echo $siteurl; ?>assets/images/prod-detail-3.jpg')">
				  <img src="<?php echo $siteurl; ?>assets/images/prod-detail-4.jpg" alt="" onclick="changeImage('<?php echo $siteurl; ?>assets/images/prod-detail-4.jpg')">
				  <img src="<?php echo $siteurl; ?>assets/images/prod-detail-5.jpg" alt="" onclick="changeImage('<?php echo $siteurl; ?>assets/images/prod-detail-5.jpg')">
				  <img src="<?php echo $siteurl; ?>assets/images/prod-detail-6.jpg" alt="" onclick="changeImage('<?php echo $siteurl; ?>assets/images/prod-detail-6.jpg')">
				</div>
			  </div>				
			</div>
			<div class="col-md-7">
				<div class="prod-detail">
					<h5>Women-Fashion</h5>
					<h1>Ladies Purse Bag - Original Leather</h1>
					
					<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
					
					<ul class="price-select">
						<li>
							<label>Was:</label>
							<span><strike>USD 430.00</strike> <i>Inclusive of VAT</i></span>
						</li>
						<li>
							<label>Now:</label>
							<h4>USD 230.00</h4>
						</li>
						<li>
							<label>Size:</label>
							<b>XL</b>
							<div class="sise-label">
								<label><input type="radio" name="sizes"> <span>XL</span></label>
								<label><input type="radio" name="sizes"> <span>L</span></label>
								<label><input type="radio" name="sizes"> <span>M</span></label>
								<label><input type="radio" name="sizes"> <span>S</span></label>
							</div>
						</li>
						<li>
							<label>Color:</label>
							<b>Black</b>
							<div class="sise-label">
								<label><input type="radio" name="sizes"> <span class="blue"></span></label>
								<label><input type="radio" name="sizes"> <span class="orange"></span></label>
								<label><input type="radio" name="sizes"> <span class="red"></span></label>
								<label><input type="radio" name="sizes"> <span class="green"></span></label>
								<label><input type="radio" name="sizes"> <span class="black"></span></label>
							</div>
						</li>
					</ul>
					
					
				<div class="qty-input-add">
				<div class="qty-input">
					<button class="qty-count qty-count--minus" data-action="minus" type="button">-</button>
					<input class="product-qty" type="number" name="product-qty" min="0" max="10" value="1">
					<button class="qty-count qty-count--add" data-action="add" type="button">+</button>
				</div>
					<button class="btn btn-orange btn-add-to-cart" type="button">Add to cart</button>
				</div>
				
				<div class="function-btn">
					<a class="btn btn-black view_cart" href="#viewcart">View Cart</a>
					<a class="btn btn-green compare_product" href="#compareproducts">Compare Products</a>
					<a class="btn btn-red add_to_wishlist" href="#addtowishlist">Add to Wishlist</a>
	
				</div>
				</div>
			</div>
		</div>

		<div class="row row-product-tabs">
			<div class="col-md-12">
				<div class="pt-tabs-inn">
					<ul class="nav nav-pills">
					  <li><a  class="active" data-toggle="pill" href="#description">Description</a></li>
					  <li><a data-toggle="pill" href="#features">Features</a></li>
					  <li><a data-toggle="pill" href="#reviews">Reviews (1000)</a></li>
					</ul>

					<div class="tab-content">
					  <div id="description" class="tab-pane fade in active show">
						<p>Redefine your expectation of comfort and style at work with Genuine Dickies Women’s Stretch Twill Straight Leg Pants. The straight construction sits close to the body through the hip and thigh, providing the perfect feminine fit and clean appearance for the ultimate professional look. The stretch twill fabrication is rinsed for extra softness and offers premium stretch and added comfort, keeping you moving freely through your dynamic workday. Plus, the built-in tummy panel means the days of a gapping waistband are behind you. With two functional rear welt pockets, you’ll find storage for your cards or cellphone, making these pants a closet essential that will stand up to every shift.</p>

						<ul class="pt_dec">
							<li><label>Style:</label> <strong>Modern</strong></li>
							<li><label>Warranty:</label> <strong>2 years</strong></li>
							<li><label>Brand:</label> <strong>Ingrid Lauritz</strong></li>
							<li><label>Set:</label> <strong>1 set</strong></li>
							<li><label>Weight:</label> <strong>50kg</strong></li>
							<li><label>Variant:</label> <strong>Gunsmoke</strong></li>
							<li><label>Material:</label> <strong>Cotton, Wood</strong></li>
						</ul>
	
					  </div>
					  <div id="features" class="tab-pane fade">
	
						<ul class="pt_dec">
							<li><label>Style:</label> <strong>Modern</strong></li>
							<li><label>Warranty:</label> <strong>2 years</strong></li>
							<li><label>Brand:</label> <strong>Ingrid Lauritz</strong></li>
							<li><label>Set:</label> <strong>1 set</strong></li>
							<li><label>Weight:</label> <strong>50kg</strong></li>
							<li><label>Variant:</label> <strong>Gunsmoke</strong></li>
							<li><label>Material:</label> <strong>Cotton, Wood</strong></li>
						</ul>
	
					</div>
				    <div id="reviews" class="tab-pane fade">
						
						 <div class="list-group">
						<div class="list-group-item">
						  <h5 class="mb-1">Clean, responsive, and easy to integrate!</h5>
						  <p class="mb-1">"Great for organizing sections of a website. Highly recommend!"</p>
						  <small class="text-muted">⭐️⭐️⭐️⭐️☆ – Web Developer</small>
						</div>
						<div class="list-group-item">
						  <h5 class="mb-1">Perfect for organizing complex pages.</h5>
						  <p class="mb-1">"Made my application look professional and user-friendly."</p>
						  <small class="text-muted">⭐️⭐️⭐️⭐️⭐️ – UX Designer</small>
						</div>
						<div class="list-group-item">
						  <h5 class="mb-1">Simple and efficient!</h5>
						  <p class="mb-1">"Quick to implement and works flawlessly on all devices."</p>
						  <small class="text-muted">⭐️⭐️⭐️⭐️⭐️ – Frontend Developer</small>
						</div>
						</div>

					</div>
				    <div id="similar" class="tab-pane fade">
<p>Redefine your expectation of comfort and style at work with Genuine Dickies Women’s Stretch Twill Straight Leg Pants. The straight construction sits close to the body through the hip and thigh, providing the perfect feminine fit and clean appearance for the ultimate professional look. The stretch twill fabrication is rinsed for extra softness and offers premium stretch and added comfort, keeping you moving freely through your dynamic workday. Plus, the built-in tummy panel means the days of a gapping waistband are behind you. With two functional rear welt pockets, you’ll find storage for your cards or cellphone, making these pants a closet essential that will stand up to every shift.</p>
					<p>Redefine your expectation of comfort and style at work with Genuine Dickies Women’s Stretch Twill Straight Leg Pants. The straight construction sits close to the body through the hip and thigh, providing the perfect feminine fit and clean appearance for the ultimate professional look. The stretch twill fabrication is rinsed for extra softness and offers premium stretch and added comfort, keeping you moving freely through your dynamic workday. Plus, the built-in tummy panel means the days of a gapping waistband are behind you. With two functional rear welt pockets, you’ll find storage for your cards or cellphone, making these pants a closet essential that will stand up to every shift.</p>
					
					</div>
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
<script>
function changeImage(imageSrc) {
  const displayImage = document.getElementById("display-image");
  displayImage.src = imageSrc;
}
</script>

</body>
</html>