<?php
	session_start();
	require_once('inc/db.php');
	
	if(isset($_POST['login'])){
		$user_email = $_POST['user_email'];
		$user_password = md5($_POST['user_password']);
		
		$select_user = "SELECT * FROM `users` WHERE user_email = '$user_email' && user_password = '$user_password'";
		$run = mysqli_query($conn, $select_user);
		
		
		if(mysqli_num_rows($run) > 0){
			$row = mysqli_fetch_array($run);
			$user_id = $row['user_id'];
			$_SESSION['user_id'] = $user_id;
			$_SESSION['user_email'] = $user_email;
			$update = "UPDATE `users` SET user_status = 1 WHERE user_id = '$user_id'";
			$run_status = mysqli_query($conn, $update);
			header('location: profile.php');
		}else{
			$_SESSION['message'] = "alert('Your password or email is invalid!');";
			header('location: index.php');
		}
	}
?>