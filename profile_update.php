<?php
	require_once('inc/db.php');
	session_start();
	ob_start();
	$user_id = $_SESSION['user_id'];
	if(!isset($_SESSION['user_email'])){
		header('Location: index.php');
	}
	
	if(isset($_POST['update_profile'])){
		
		$user_email = $_POST['user_email'];
		$user_password = md5($_POST['user_password']);
		$user_name = $_POST['user_name'];
		$user_number = $_POST['user_number'];
		
		$user_image = $_FILES['user_image']['name'];
		$user_image_tmp = $_FILES['user_image']['tmp_name'];
		
		$image_path = "uploads/".$user_image;
		move_uploaded_file($user_image_tmp, $image_path);
		
		
		$update_profile = "UPDATE `users` SET `user_email`= '$user_email',`user_password`= '$user_password',`user_name`= '$user_name',`user_number`= '$user_number',`user_image`= '$user_image' WHERE user_id = $user_id";
		
		$query = mysqli_query($conn, $update_profile);
		
		if($query){
			$_SESSION['message'] = "alert('Profile Update Successfuly');";
		  header('location: profile.php');
		}
	}
?>