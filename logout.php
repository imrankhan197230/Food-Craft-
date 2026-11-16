<?php
	session_start();
	require_once('inc/db.php');
	if(!$_SESSION['user_email']){
		header('location: index.php');
	}
	$user_id = $_SESSION['user_id'];
	$update = "UPDATE `users` SET user_status = 0 WHERE user_id = '$user_id'";
	$run_status = mysqli_query($conn, $update);
	session_destroy();
	
	header('location: index.php');
?>