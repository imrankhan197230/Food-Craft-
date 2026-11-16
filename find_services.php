<?php
	require_once('inc/db.php');
	session_start();
	ob_start();
	
	if(isset($_POST['search_btn'])){
		$services_address = $_POST['services_address'];
		
		$select_services = "SELECT * FROM `services` WHERE services_address = '".$services_address."'";
		$services_query = mysqli_query($conn, $select_services);
		$count = mysqli_num_rows($services_query); 
	}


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
	<?php require_once('inc/navbar.php');?>
	
	<header id="gtco-header" class="gtco-cover gtco-cover-md" role="banner" style="background-image: url(images/img_bg_1.jpg)" data-stellar-background-ratio="0.5">
		<div class="overlay"></div>
		<div class="gtco-container">
			<div class="row">
				<div class="col-md-12 col-md-offset-0 text-left">
					

					<div class="row row-mt-15em">
						<div class="col-md-7 mt-text animate-box" data-animate-effect="fadeInUp">
							<h1 class="cursive-font"> Happiness is Homemade Food! </h1>	
							<h1 class="cursive-font"> Deal as Desired! </h1>	
						</div>
						<div class="col-md-4 col-md-push-1 animate-box" data-animate-effect="fadeInRight">
						
							<div class="form-wrap">
								<div class="tab">
									<div class="tab-content">
										<div class="tab-content-inner active" data-content="signup">
											<h3 class="cursive-font">Search Nearby Food Supplier</h3>
											
											<form action="find_services.php" method="POST">
												<div class="row form-group">
													<div class="col-md-12">
														<label>Where</label>
														<input type="text" class="form-control input" name="services_address" id="autocomplete" placeholder="Services Address" onFocus="geolocate()"/> 
													</div>
												</div>
												<div class="row form-group">
													<div class="col-md-12">
														<input type="submit" name="search_btn" class="btn btn-primary btn-block" value="Search Now">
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
			</div>
		</div>
	</header>

	
	
	<div class="gtco-section">
		<div class="gtco-container">
			<div class="row">
				<?php
					if(mysqli_num_rows($services_query) > 0){
						while($services_row = mysqli_fetch_array($services_query)){
						$services_id = $services_row['services_id'];
						$services_name = $services_row['services_name'];
						$services_image = $services_row['services_image'];
						$services_category = $services_row['services_category'];
						$services_price = $services_row['services_price'];
				?>
				<div class="col-lg-4 col-md-4 col-sm-6">
					<a href="uploads/<?php echo $services_image;?>" class="fh5co-card-item image-popup">
						<figure>
							<div class="overlay"><i class="ti-plus"></i></div>
							<img src="uploads/<?php echo $services_image;?>" alt="Image" class="img-responsive">
						</figure>
						
						<div class="fh5co-text">
							<h2><?php echo substr($services_name,0,30);?>...</h2>
							<p><?php echo substr($services_category,0,30);?>...</p>
							<p><span class="price cursive-font">$<?php echo $services_price;?></span></p>
						</div>
					</a>
					<a href="detail.php?services_id=<?php echo $services_id;?>">
					<div class="well btn btn-primary btn-block">View</div>
					</a>
				</div>
				<?php
						}
					}else{
						echo "<h4 class='text-center'>No Services Availaible</h4>";
					}
				?>
			</div>
		</div>
	</div>


	</div>

	<?php require_once('inc/footer.php');?>
	</body>
</html>


