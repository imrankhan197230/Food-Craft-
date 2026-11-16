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
<html>
	<?php require_once('inc/head.php');?>
	<body>
		
	<div class="gtco-loader"></div>
	
	<div id="page">

	
	<!-- <div class="page-inner"> -->
	<?php require_once('inc/navbar.php');?>
	<header id="gtco-header" class="gtco-cover gtco-cover-sm" role="banner" style="background-image: url(images/img_bg_1.jpg)" data-stellar-background-ratio="0.5">
		<div class="overlay"></div>
		<div class="gtco-container">
			<div class="row">
				<div class="col-md-12 col-md-offset-0 text-center">
					

					<div class="row row-mt-15em">
						<div class="col-md-12 mt-text animate-box" data-animate-effect="fadeInUp">
							<span class="intro-text-small">Happiness is Homemade Food <a href="http://gettemplates.co" target="_blank"></a></span>
							<h1 class="cursive-font">Deals as Desired!</h1>	
						</div>
						
					</div>
							
					
				</div>
			</div>
		</div>
	</header>

	
	<div class="gtco-section">
		<div class="gtco-container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center gtco-heading">
					<h2 class="cursive-font primary-color">Recent Dishes</h2>
					<p></p>
				</div>
			</div>
			<div class="row">
				<?php 
					$select_services = "SELECT * FROM `services` ORDER BY services_id DESC LIMIT 0,6";
					$select_services_query = mysqli_query($conn, $select_services);
					while($services_row = mysqli_fetch_array($select_services_query)){
						$services_id = $services_row['services_id'];
						$services_image = $services_row['services_image'];
						$services_name  = $services_row['services_name'];
						$services_category = $services_row['services_category'];
						$services_delivery_time = $services_row['services_delivery_time'];
						$services_price = $services_row['services_price'];
						$services_delivery_price = $services_row['services_delivery_price'];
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
							<p><span class="price cursive-font">$<?php echo $services_price;;?></span></p>
						</div>
					</a>
					<a href="detail.php?services_id=<?php echo $services_id;?>">
						<div class="well btn btn-primary btn-block">View</div>
					</a>
				</div>
				<?php
					}
				?>
			</div>
		</div>
	</div>

	<div class="gtco-cover gtco-cover-sm" style="background-image: url(images/img_bg_1.jpg)"  data-stellar-background-ratio="0.5">
		<div class="overlay"></div>
		<div class="gtco-container text-center">
			<div class="display-t">
				<div class="display-tc">
					<h1>&ldquo; Their high quality of service makes me back over and over again!&rdquo;</h1>
				</div>	
			</div>
		</div>
	</div>

	<div id="gtco-subscribe">
		<div class="gtco-container">
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center gtco-heading">
					<h2 class="cursive-font">Ask us at</h2>
					<p></p>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2">
				<h2 class="text-center" style="color:#FBB448;">contact@example.com</h2>
				</div>
			</div>
		</div>
	</div>

	<?php require_once('inc/footer.php');?>

	</body>
</html>

