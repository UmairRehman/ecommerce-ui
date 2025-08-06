< !DOCTYPE html >
	<html lang="en">
		<head>

			<title>Wallet | Vero Express</title>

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
									<h1>Wallet</h1>
								</div>

								<div class="dash-nav">

									<ul class="nav nav-pills" role="tablist">
										<li class="nav-item"><a class="nav-link active" data-toggle="pill" href="#walletspending">Wallet Spending</a></li>
										<li class="nav-item"><a class="nav-link" data-toggle="pill" href="#managecards">Manage Cards</a></li>
										<li class="nav-item"><a class="nav-link" data-toggle="modal" href="#addcreditcard">Add credit Card</a></li>
										<li class="nav-item"><a class="nav-link" data-toggle="modal" href="#lescreditcard">Less credit Card</a></li>
										<li class="nav-item"><a class="nav-link" data-toggle="modal" data-target="#successpopup" href="javascript:;">Success Cards</a></li>
										<li class="nav-item"><a class="nav-link" data-toggle="modal" data-target="#walletamntupdate" href="javascript:;">Wallet Update</a></li>
									</ul>

								</div>

								<div class="tab-content">
									<div id="walletspending" class="tab-pane active">

										<?php include('../includes/dash-bar.php'); ?>

										<div class="dash-table wh-box">

											<h5>Wallet Spending</h5>

											<table class="table-list">

												<tr>
													<th>Transaction ID</th>
													<th>Order Type</th>
													<th>Amount</th>
													<th>Credit/Debit</th>
													<th>Date and Time</th>
													<th>Status</th>
													<th>Action</th>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span pending">Pending</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
													</td>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span completed">Completed</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
													</td>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span completed">Completed</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
													</td>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span cancelled">Cancelled</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
													</td>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span completed">Completed</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span completed">Completed</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span pending">Pending</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
													</td>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span completed">Completed</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
													</td>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span completed">Completed</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
													</td>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span cancelled">Cancelled</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
													</td>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span completed">Completed</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
												</tr>

												<tr>
													<td>VE12345</td>
													<td>Item Purchase</td>
													<td><span class="lprice">$265.00</span></td>
													<td>Debit</td>
													<td>11/30/2022 at 11:00am GMT</td>
													<td><span class="dt-span completed">Completed</span></td>
													<td class="ellipse-anch"><i class="fa fa-eye"></i>
												</tr>

											</table>


										</div>


									</div>


									<div id="managecards" class="tab-pane fade">

										<div class="wallet-list">
											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
												</div>
											</div>

											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item grn">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
												</div>
											</div>

											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item blue">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
												</div>
											</div>

											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item red">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
												</div>
											</div>

											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
												</div>
											</div>

											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item blue">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
												</div>
											</div>

											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item grn">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
												</div>
											</div>

											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item red">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
												</div>
											</div>


											<div class="col-md-4">
												<a class="wallet-cls" href="javascript:;"></a>
												<div class="wallet-item">
													<img class="wallet_i" src="<?php echo $siteurl; ?>assets/images/vero-logo.png" alt="" />
													<img class="wallet_chip" src="<?php echo $siteurl; ?>assets/images/chip.png" alt="" />
													<h4>****   ****   8344   9876</h4>
													<ul>
														<li><label>Card Holder Name</label> <span>Simon Lewis</span></li>
														<li><label>Expiry Date</label> <span>02 / 20</span></li>
													</ul>
													<img class="wallet_ico" src="<?php echo $siteurl; ?>assets/images/wallet_ico.png" alt="" />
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


			<div class="modal modal-padd" id="addcreditcard">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title">Add Credit or Debit Card</h5>
							<button type="button" class="close" data-dismiss="modal">&times;</button>
						</div>
						<div class="modal-body">
							<div class="cart-picon">
								<ul class="pays-list">
									<li class="pactive"><img class="master" src="<?php echo $siteurl; ?>assets/images/master.png" alt=""></li>
									<li><img class="paypal" src="<?php echo $siteurl; ?>assets/images/paypal.png" alt=""></li>
									<li><img class="visa" src="<?php echo $siteurl; ?>assets/images/visa.png" alt=""></li>
									<li><img class="american" src="<?php echo $siteurl; ?>assets/images/american.png" alt=""></li>
								</ul>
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
									<div class="form-mod-btn col-md-12">
										<button class="btn btn-primary"> Submit</button>
										<button class="btn btn-primary btnCancel">Cancel</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="modal modal-padd" id="lescreditcard">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<h5>Add Balance</h5>
							<button type="button" class="close" data-dismiss="modal">&times;</button>
						</div>

						<div class="modal-body">

							<div class="form-group col-md-12">
								<label>Select Card</label>
								<div class="field-wrap">
									<i class="fa fa-regular fa-user"></i>
									<select class="form-control" name="state">
										<option>Master</option>
										<option>Visa</option>
									</select>
								</div>
							</div>
							<div class="form-group col-md-12">
								<label>CVV</label>
								<div class="field-wrap">
									<i class="fa fa-regular fa-wallet"></i>
									<input type="text" name="cvv" class="form-control" placeholder="Enter Amount">
								</div>
							</div>
							<div class="form-mod-btn col-md-12">
								<button class="btn btn-primary"> Add Amount </button>
								<button class="btn btn-primary btnCancel">Cancel</button>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="modal success-popup" id="successpopup">
				<div class="modal-dialog">
					<div class="modal-content">
						<button type="button" class="close" data-dismiss="modal">×</button>

						<div class="modal-body">

							<img class="check-icon" src="<?php echo $siteurl; ?>assets/images/check-icon.png" alt="" >

								<h4>Your card has been added, you can view <br> it in manage card section</h4>

								<a href="javascript:;" class="btn btn-orange">Click to Continue</a>

						</div>

					</div>
				</div>
			</div>

			<div class="modal success-popup" id="walletamntupdate">
				<div class="modal-dialog">
					<div class="modal-content">
						<button type="button" class="close" data-dismiss="modal">×</button>

						<div class="modal-body">

							<img class="check-icon" src="<?php echo $siteurl; ?>assets/images/check-icon.png" alt="" >

								<h4>Your wallet amount has been updated. <br> You can view it in my wallet section.</h4>

								<a href="javascript:;" class="btn btn-orange">Click to Continue</a>

						</div>

					</div>
				</div>
			</div>

			<?php include('../includes/scripts.php'); ?>

		</body>
	</html>