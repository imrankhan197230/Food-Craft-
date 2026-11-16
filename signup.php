<?php
	session_start();
	require_once('inc/db.php');
	
	if(isset($_POST['signup'])){
		
		$user_category = $_POST['user_category'];
		$user_name = $_POST['user_name'];
		$user_email = $_POST['user_email'];
		$user_password = md5($_POST['user_password']);
		$user_birth = $_POST['user_birth'];
		$user_number = $_POST['user_number'];
		$user_gender = $_POST['user_gender'];
		$user_image = $_FILES['user_image']['name'];
		$user_image_tmp = $_FILES['user_image']['tmp_name'];
		
		$image_path = "uploads/".$user_image;
		move_uploaded_file($user_image_tmp, $image_path);
		
		$insert = "INSERT INTO `users`(`user_category`, `user_name`, `user_email`, `user_password`, `user_birth`, `user_number`, `user_gender`, `user_image`) VALUES ('$user_category','$user_name','$user_email','$user_password','$user_birth','$user_number','$user_gender','$user_image')";
		$run = mysqli_query($conn, $insert);
		
		if($run){
			$_SESSION['message1'] = "alert('Successfuly');";
			header('location: index.php');
		}else{
			$_SESSION['message'] = "alert('Email or password is incorrect');";
			header('location: index.php');
		}
		
	}
?>