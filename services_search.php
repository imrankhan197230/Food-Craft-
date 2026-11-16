<?php
	session_start();
	require_once('inc/db.php');
	$user_id = $_SESSION['user_id'];
	if(!$_SESSION['user_email']){
		header('location: index.php');
	}
	
	$select_user = "SELECT * FROM users WHERE user_id = $user_id";
	$run_user = mysqli_query($conn, $select_user);
	$row_user = mysqli_fetch_array($run_user);
	
	$user_name = $row_user['user_name'];
	$user_email = $row_user['user_email'];
	$user_password = $row_user['user_password'];
	$user_number = $row_user['user_number'];
	$user_image = $row_user['user_image'];
	$user_category = $row_user['user_category'];
	
	
	if(isset($_POST['service_search_btn'])){
		$services_name = $_POST['services_name'];
		$select_services = "SELECT * FROM `services` INNER JOIN `users` ON services.user_id = users.user_id AND users.user_id = $user_id WHERE  services_name LIKE '".$services_name."'";
		$services_query = mysqli_query($conn, $select_services);
		$count = mysqli_num_rows($services_query); 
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
		
		<div class="pro_set" style="background-image: url(images/a.jpg)">
			<div class="overlay"></div>
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<div class="profile">
							<div class="profile_image">
								<img src="uploads/<?php echo $user_image;?>" class="img-respnsive"/>
							</div>
							<div class="username">
								<h4><?php echo $user_name;?></h4>
								<h6><?php echo $user_email;?></h6>
								<span class="badge badge-primary"><?php echo $user_category;?></span>
								<a href="logout.php" class="btn btn-primary logout">Logout</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-3">
					<div class="side_bar">
						<ul class="sidebar_nav">
							<li><a href="profile.php">Go Back!</a></li>
						</ul>
					</div>
				</div>
				<div class="col-md-8">
					<div class="tabs">
						<ul class="nav nav-tabs">
							<li class="active"><a data-toggle="tab" href="#my-services">My Services</a></li>
						</ul>

						<div class="tab-content detail">
							<div id="my-services" class="tab-pane fade in active">
								<h5>My Services</h5>
								<div class="row">
									<?php 
										if($user_category == 'Buyer'){
									?>
									<div class="col-md-10">
										<form action="services_search.php" method="POST" class="form-inline">
											<div class="form-group">
												<input class="form-control search mr-sm-2" type="text" id="search" autocomplete="off" name="services_name" placeholder="Search" aria-label="Search">
											</div>
											
											<button class="btn btn-primary search" name="service_search_btn">Search</button>
										</form>
									</div>
									
									<div class="col-md-2">
										<button class="btn btn-primary add-services" data-toggle="modal" data-target="#services_add">Add Services</button>
									</div>
									<?php
										}else{
											echo '';
										}
									?>
								</div>
								<br/>
								<div class="row">
									<?php
										if(mysqli_num_rows($services_query) > 0){
											while($services_row = mysqli_fetch_array($services_query)){
												$services_id = $services_row['services_id'];
												$services_image = $services_row['services_image'];
												$services_name  = $services_row['services_name'];
												$services_category = $services_row['services_category'];
												$services_delivery_time = $services_row['services_delivery_time'];
												$services_price = $services_row['services_price'];
												$services_delivery_price = $services_row['services_delivery_price'];
											
										?>
									<a href="detail.php?services_id=<?php echo $services_id;?>">
										<div class="col-md-3">
											<div class="services">
											<div class="service_image">
													<img src="uploads/<?php echo 
														$services_image;?>" class="img-responsive"/>
													<div class="time">
														<span><?php echo $services_delivery_time;?></span><br/>
													</div>
												</div>
												<div class="service_details">
													<h5><?php echo $services_name;?></h5>
													<small class="budget-symbol-filled">$$$,</small>
													<span class="category"><?php echo $services_category;?></span>
													<h6>Rs <?php echo $services_price?></h6>
													<h6 class="categories">Delivery <span><?php echo $services_delivery_price?></span></h6>
												</div>
											</div>
										</div>
									</a>
									<?php
											}
										}else{
											echo "<h3 class='text-center' style='margin-top:60px; font-weight:600;'>No Services</h3>";
										}
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	
		<?php require_once('inc/footer.php');?>
	</div>
	</body>
</html>

