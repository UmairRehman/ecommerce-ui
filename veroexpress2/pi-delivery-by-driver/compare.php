<!DOCTYPE html>
<html lang="en">
<head>

	<?php include('../includes/meta.php'); ?>
	<title>Compare Product Details | Vero Express</title>
	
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
					<li><span>Compare Product</span></li>
				</ul>
		</div>
	</div>
</div>

<section class="comparpro">
	<div class="container">
		<div class="row row-compare">
			<div class="col-md-4">
				<h5>Selected Item</h5>
			
				<div class="compare-item">

					<a class="comp_img" href="javascript:;">
					<img src="<?php echo $siteurl; ?>assets/images/prod1.jpg" alt="" />
					</a>

					<a class="comp_cat" href="javascript:;">Women-Fashion</a>

					<a class="comp_title" href="javascript:;">Ladies Purse Bag - Original Leather</a>
					
					<div class="prod-star"><i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <span>4.8 (20 reviews)</span></div>
					
					<ul class="comp-select">
						<li>
							<label>Was:</label>
							<span><strike>USD 430.00</strike> <i>Inclusive of VAT</i></span>
						</li>
						<li>
							<label>Now:</label>
							<h6>USD 230.00</h6>
						</li>
						<li>
							<label>Saving:</label>
							<span>USD 230.00 <b>50%</b></span>
						</li>
					</ul>
					
				</div>
				</div>
			
			<div class="col-md-4">
			<h5>Selected Item</h5>
			<div class="compare-item form-group">
				<label>Search Item</label>
				<div class="cs_search_bar">
					<input type="text"  class="form-control" value="" placeholder="Search here...">
				</div>
			</div>
			</div>
		
			<div class="col-md-4">
			<h5>Selected Item</h5>
			<div class="compare-item form-group">
				<label>Search Item</label>
				<div class="cs_search_bar">
					<input type="text" class="form-control" value="" placeholder="Search here...">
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