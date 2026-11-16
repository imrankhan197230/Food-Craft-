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
	
	<header id="gtco-header" class="gtco-cover gtco-cover-sm" role="banner">
	<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115348.16399380188!2d68.29669407888207!3d25.383709933085875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x394c70f6d444f3c3%3A0xc00bbc183d41e285!2sHyderabad%2C+Sindh%2C+Pakistan!5e0!3m2!1sen!2s!4v1546705112915" width="100%" height="100%" frameborder="0" style="border:0" allowfullscreen></iframe>
		<div class="gtco-container">
			<div class="row">
				<div class="col-md-12 col-md-offset-0 text-center">

					<div class="row row-mt-15em">
						<div class="col-md-12 mt-text animate-box" data-animate-effect="fadeInUp">
							<span class="intro-text-small">  <a href="#" target="_blank"></a></span>
							<h1 class="cursive-font"></h1>	
						</div>
						
					</div>
					
				</div>
			</div>
		</div>
	</header>
	
	
	<div class="gtco-section">
		<div class="gtco-container">
			<div class="row">
				<div class="col-md-12">
					<div class="col-md-6 animate-box">
					<h3>Get In Touch</h3>
					<form action="#">
						<div class="row form-group">
							<div class="col-md-12">
								<label class="sr-only" for="name">Name</label>
								<input type="text" id="name" class="form-control" placeholder="Your firstname">
							</div>
							
						</div>

						<div class="row form-group">
							<div class="col-md-12">
								<label class="sr-only" for="email">Email</label>
								<input type="text" id="email" class="form-control" placeholder="Your email address">
							</div>
						</div>
						<div class="row form-group">
							<div class="col-md-12">
								<label class="sr-only" for="message">Message</label>
								<textarea name="message" id="message" cols="30" rows="10" class="form-control" placeholder="Write us something"></textarea>
							</div>
						</div>
						<div class="form-group">
							<input type="submit" value="Send Message" class="btn btn-primary">
						</div>

					</form>		
				</div>
				<div class="col-md-5 col-md-push-1 animate-box">
					
					<div class="gtco-contact-info">
						<h3>Contact Information</h3>
						<ul>
							<li class="address">Hyderabad Sindh <br> Pakistan</li>
							<li class="phone"><a href="tel:+000000000000">+00 000 0000000</a></li>
							<li class="email"><a href="mailto:contact@example.com">contact@example.com</a></li>
							<li class="url"><a href="http://FreeHTML5.co">www.FoodCraft.com</a></li>
						</ul>
					</div>


				</div>
				</div>
			</div>
		</div>
	</div>

	<?php require_once('inc/footer.php');?>

	</body>
</html>

