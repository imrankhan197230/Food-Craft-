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

	$services_update = $_GET['services_update'];
	$select_services = "SELECT * FROM `services` WHERE services_id = $services_update";
	$select_services_query = mysqli_query($conn, $select_services);
	$services_row = mysqli_fetch_array($select_services_query);
		$services_id = $services_row['services_id'];
		$services_image = $services_row['services_image'];
		$services_name  = $services_row['services_name'];
		$services_category = $services_row['services_category'];
		$services_delivery_time = $services_row['services_delivery_time'];
		$services_price = $services_row['services_price'];
		$services_delivery_price = $services_row['services_delivery_price'];
		$services_address = $services_row['services_address'];


	if(isset($_POST['services_update'])){
		
		$user_id = $_POST['user_id'];
		$services_image = $_FILES['services_image']['name'];
		$services_image_tmp = $_FILES['services_image']['tmp_name'];
		$services_name  = $_POST['services_name'];
		$services_category = $_POST['services_category'];
		$services_delivery_time = $_POST['services_delivery_time'];
		$services_price = $_POST['services_price'];
		$services_delivery_price = $_POST['services_delivery_price'];
		$services_address = $_POST['services_address'];
		
		$image_path = "uploads/".$services_image;
		move_uploaded_file($services_image_tmp, $image_path);
		
		$update_services = "UPDATE `services` SET `user_id`='$user_id',`services_image`='$services_image',`services_name`='$services_name',`services_category`='$services_category',`services_delivery_time`='$services_delivery_time',`services_price`='$services_price',`services_delivery_price`='$services_delivery_price',`services_address`='$services_address' WHERE services_id = $services_id";
		$query = mysqli_query($conn, $update_services);
		if($query){
			$_SESSION['message'] = "alert('Services Update Successfuly');";
			$services_id = $_GET['services_id'];
		  header('location: profile.php');
		}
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
		<nav class="gtco-nav" role="navigation" id="navigation">
			<div class="gtco-container">
				<div class="row">
					<div class="col-sm-4 col-xs-12">
						<div id="gtco-logo"><a href="index.php"><img src="logo.png" width="25%" /></a></div>
					</div>
					<div class="col-xs-8 text-right menu-1">
						<ul>
							<li><a href="menu.php">Menu</a></li>
							<li><a href="contact.php">Contact</a></li>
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
		
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h1>Update Services</h1>
				
					<form method="POST" action="" enctype="multipart/form-data">
							<input type="hidden" name="user_id" value="<?php echo $user_id;?>"/>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label>Services Image</label>
										<input type="file" name="services_image" class="form-control image" required />
									</div>
								</div>
								
								<div class="col-md-6">
									<div class="form-group">
										<label>Services Name</label>
										<input type="text" name="services_name"  class=	"form-control" value="<?php echo $services_name;?>" required />
									</div>
								</div>
								
								<div class="col-md-6">
									<div class="form-group">
										<label>Services Category</label>
										<input type="text" name="services_category" class="form-control" value="<?php echo $services_category;?>" required />
									</div>
								</div>
								
								<div class="col-md-6">
									<div class="form-group">
										<label>Services Delivery Time</label>
										<input type="text" name="services_delivery_time"  class="form-control" value="<?php echo $services_delivery_time;?>" required />
									</div>
								</div>
								
								<div class="col-md-6">
									<div class="form-group">
										<label>Services Price</label>
										<input type="text" name="services_price" class="form-control" value="<?php echo $services_price;?>" required />
									</div>
								</div>
								
								<div class="col-md-6">
									<div class="form-group">
										<label>Delivery Price</label>
										<input type="text" name="services_delivery_price" value="<?php echo $services_delivery_price;?>" class="form-control deliver_price" required />
									</div>
								</div>
								
								<div class="col-md-12">
									<div class="form-group">
										<label>Services Address</label>
										<input type="text" class="form-control input" name="services_address" id="autocomplete" value="<?php echo $services_address;?>" onFocus="geolocate()" required />
									</div>
								</div>
								
							</div>
							<input type="submit" name="services_update" class="btn btn-primary" value="Update Services">
						</form>
					</div>
					<div class="col-md-4">
						<img src="uploads/<?php echo $services_image;?>" class="img-fluid services_update_image"/>
					</di>	
				</div>
			</div>
		</div>
		<?php require_once('inc/footer.php');?>
	</div>
	</body>
</html>

