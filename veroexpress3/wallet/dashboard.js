< !DOCTYPE html >
	<html lang="en">
		<head>

			<title>Dashboard | Vero Express</title>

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
									<h1>Dashboard</h1>
								</div>

								<?php include('../includes/dash-bar.php'); ?>

								<div class="dash-report">
									<div class="row">
										<div class="col-md-9">
											<div class="wh-box">
												<div class="wh-box-hd dash-arp">
													<h5>Dashboard</h5>
													<a class="amore" href="javascript:;">Advanced Report <img class="arrow-right" src="<?php echo $siteurl; ?>assets/images/arrow-right.png" alt="" ></a>
												</div>
												<img class="wh-dash-brd" src="<?php echo $siteurl;?>assets/images/wh-dash-brd.png" alt="" />
											</div>
										</div>
										<div class="col-md-3">
											<div class="wh-box">
												<div class="wh-box-hd dash-arp">
													<h5>Cart</h5>
												</div>

												<div class="dash-reuni-circle">
													<img class="dash-cir-reuni" src="<?php echo $siteurl;?>assets/images/dash-cir-reuni.png" alt="" />
												</div>

												<ul class="dash-reuni-ul">
													<li><b>Adandoned Cart</b> <span>720</span></li>
													<li><b>Adandoned Revenue</b> <span>$5,900</span></li>
												</ul>

											</div>
										</div>
									</div>
								</div>

								<div class="dash-reuni">
									<div class="row">
										<div class="col-md-6">
											<div class="wh-box">
												<div class="wh-box-hd dash-arp">
													<h5>Revenue by device</h5>
													<a class="amore" href="javascript:;">More <img class="arrow-right" src="<?php echo $siteurl; ?>assets/images/arrow-right.png" alt="" ></a>
												</div>
												<div class="wh-rev-ico">
													<img class="wh-rev-perc" src="<?php echo $siteurl;?>assets/images/wh-rev-perc.png" alt="" />
												</div>
												<div class="wh-rev-ul">
													<ul>
														<li class="wrev1"><label>Desktop</label> <b>$830.03</b> <span>64.2%</span></li>
														<li class="wrev2"><label>Tablet</label> <b>$550.81</b> <span>15.3%</span></li>
													</ul>
													<ul>
														<li class="wrev3"><label>Mobile</label> <b>$755.75</b> <span>48.6%</span></li>
														<li class="wrev4"><label>Unknown</label> <b>$150.84</b> <span>8.6%</span></li>
													</ul>
												</div>
											</div>
										</div>
										<div class="col-md-6">
											<div class="wh-box wh-box-traffic">
												<div class="wh-box-hd dash-arp">
													<h5>Traffic</h5>
													<a class="amore" href="javascript:;">More <img class="arrow-right" src="<?php echo $siteurl; ?>assets/images/arrow-right.png" alt="" ></a>
												</div>

												<div class="dash-4spot">
													<div class="row">
														<div class="col-md-6">
															<div class="dast-4item d41">
																<h5>Revenue <span>$7,825</span></h5>
																<div class="dash-4ico">
																	<strong>+ 22%</strong>
																	<img src="<?php echo $siteurl; ?>assets/images/dast-ico1.png" alt="" >
																</div>
															</div>
														</div>
														<div class="col-md-6">
															<div class="dast-4item d42">
																<h5>Orders <span>920</span></h5>
																<div class="dash-4ico">
																	<strong>- 22%</strong>
																	<img src="<?php echo $siteurl; ?>assets/images/dast-ico2.png" alt="" >
																</div>
															</div>
														</div>
													</div>
												</div>

												<div class="wh-rev-chart">
													<img src="<?php echo $siteurl; ?>assets/images/wh-rev-chart.png" alt="" >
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
		</body>
	</html >