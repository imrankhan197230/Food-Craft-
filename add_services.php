<?php
	session_start();
	require_once('inc/db.php');
	
	if(isset($_POST['add_services'])){
		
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
		
		$insert_service = "INSERT INTO `services`(`user_id`,`services_image`, `services_name`, `services_category`, `services_delivery_time`, `services_price`, `services_delivery_price`, `services_address`) VALUES ('$user_id','$services_image','$services_name','$services_category','$services_delivery_time','$services_price','$services_delivery_price','$services_address')";
		$run = mysqli_query($conn, $insert_service);
		
		if($run){
			echo "<script>alert('Add Sevices Successfully!');</script>";
			header('location: profile.php');
		}else{
			echo "<script>alert('Add Sevices not Successfully!')</script>";
			
		}
		
	}
?>