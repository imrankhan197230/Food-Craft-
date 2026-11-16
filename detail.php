<?php
	session_start();
	require_once('inc/db.php');

	if(isset($_SESSION['user_id'])){
		$user_id = $_SESSION['user_id'];
			
		$select_user = "SELECT * FROM users WHERE `user_id` = '$user_id'";
		$run_user = mysqli_query($conn, $select_user);
		$row_user = mysqli_fetch_array($run_user);
		
		$user_name = $row_user['user_name'];
		$user_email = $row_user['user_email'];
		$user_password = $row_user['user_password'];
		$user_number = $row_user['user_number'];
		$user_image = $row_user['user_image'];
		$user_category = $row_user['user_category'];
	}
?>
<!DOCTYPE HTML>
<!--
	Aesthetic by gettemplates.co
	Twitter: http://twitter.com/gettemplateco
	URL: http://gettemplates.co
-->
<html>
	<?php require_once('inc/head.php');?>
	<body>
		
	<div class="gtco-loader"></div>
	
	<div id="page">

	
	<!-- <div class="page-inner"> -->
	<nav class="gtco-nav" role="navigation" id="navigation">
		<div class="gtco-container">
			
			<div class="row">
				<div class="col-sm-4 col-xs-12">
					<div id="gtco-logo"><a href="index.php"><img src="logo.png" width="25%" /> </a></div>
				</div>
				<div class="col-xs-8 text-right menu-1">
					<ul>
						<li><a href="menu.php">Menu</a></li>
						<li><a href="contact.php">Contact</a></li>
						<?php
							if(@!$_SESSION['user_id']){
						?>
						<li class="btn-cta"><a href="#" data-toggle="modal" data-target="#login"><span>login</span></a></li>
						<li class="btn-cta"><a href="#" data-toggle="modal" data-target="#signup"><span>Sign up</span></a></li>
						<?php
							}else{
						?>
						
							<a href="profile.php"><li class='profile_div'>
								<img src="uploads/<?php echo $user_image;?>" class='img-responsive' />
								<h6><?php echo $user_name;?></h6>
								<span><?php echo $user_email;?></span>
							</li></a>
						<?php
							}
						?>
					</ul>	
				</div>
			</div>
			
		</div>
	</nav>
			
			<div class="details container-fluid">
				<div class="row">
					<?php
						$services_id = $_GET['services_id'];
						if(isset($_GET['services_id'])){
							$select_services = "SELECT * FROM `services` WHERE services_id = $services_id";
							$select_services_run = mysqli_query($conn, $select_services);

								$update_view = "UPDATE `services` SET views=views+1 WHERE services_id = $services_id";
								$update_query = mysqli_query($conn, $update_view);
								$services_row = mysqli_fetch_array($select_services_run);
								$services_id = $services_row['services_id'];
								$user_id1 = $services_row['user_id'];
								$services_image = $services_row['services_image'];
								$services_name  = $services_row['services_name'];
								$services_category = $services_row['services_category'];
								$services_delivery_time = $services_row['services_delivery_time'];
								$services_price = $services_row['services_price'];
								$services_delivery_price = $services_row['services_delivery_price'];
										
						}
					?>
					<div class="col-md-8">
						<div class="details-image" style="background-image: url(uploads/<?php echo $services_image;?>)">
						</div>
						
						<div class="well detail-heading container">
							<div class="row">
								<div class="col-md-4">
									<h1><?php echo $services_name;?></h1>
								</div>
								<div class="col-md-8">
									<ul>
										<li><?php echo $services_category;?></li>
									</ul>
									
								</div>
							</div>
						</div>
						
						<div class="order-detail well">
							<h6><span>. . .</span>&ensp;PLEASE FILL THE CONFORMATION DETAILS&ensp;<span>. . .</span></h6>
						
							<ul>
								<li>
									<div class="row">
										<?php
											if(isset($_SESSION['user_id'])){
										?>
										<div class="col-md-10">									
											<h4>Order</h4><br/>
										</div>
										
										<div class="col-md-1">
											<h6>Rs <?php echo $services_price;?></h6>
										</div>
										
										<div class="col-md-1">
											<span class="glyphicon glyphicon-plus" data-toggle="modal" data-target="#order"></span>
										</div>
										<?php
											}else{
										?>
											<div class="col-md-12">									
												<h4 class="text-center" style="margin-top:30px;">Your are not logged in! Please try again than <a href="index.php?orderLogin=1"><strong style="font-size:14px; color:#337ab7;">Order Now</strong></a></h4>
											</div>
										<?php
											}
										?>	
									</div>
								</li>
							</ul>
							
						</div>
					</div>
					<div class="col-md-4">
						<div class="order-sidebar">
							<div class="top-bar text-center">
								<img src="images/delivery.JPG">
								<span><?php echo $services_delivery_time;?></span>
								<?php 
									if(@$user_category == 'Buyer'){
								?>
								<h5>Your order | <?php echo $services_name;?></h5>
								<p>You haven’t added anything to your cart yet! Start adding your favourite dishes</p>
								<?php
									}else{
										echo '';
									}
								?>
							</div>
							
								
							<div class="bottom-bar">
								<span>Subtotal</span>
								<span class="pull-right">PKR <?php echo $services_price;?></span>
								<br/>
								<span>Delivery Price</span>
								<span class="pull-right">PKR <?php echo $services_delivery_price;?></span>
								<br/>
								<hr/>
								<?php
									$total = $services_price+$services_delivery_price;
								?>
								<span>Total Price</span>
								<span class="pull-right">PKR <?php echo $total;?></span>
								<hr/>
								<?php 
									if(@$user_category == 'Buyer'){
								?>
								<a href="profile.php" class="btn btn-primary btn-block">Checkout</a>
								<?php
									}else{
										echo '';
									}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php require_once('inc/footer.php');?>
		</div>
	</body>
</html>

