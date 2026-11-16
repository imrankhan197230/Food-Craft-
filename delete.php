<?php
	require_once('inc/db.php');
	session_start();
	ob_start();
	$user_id = $_SESSION['user_id'];
	if(!isset($_SESSION['user_email'])){
		header('Location: index.php');
	}

	if(isset($_GET['delete_order_id'])){
		$delete_order_id = $_GET['delete_order_id'];
    $sql = "DELETE FROM `services_order` WHERE order_id = '$delete_order_id'";
    $run = mysqli_query($conn, $sql);

		if($run){
			$_SESSION['message'] = "alert('Order Delete Successfuly');";
		header('location: profile.php');
		}else{
			$_SESSION['message'] = "alert('Failed to Delete the Order');";
		header('location: profile.php');
		}
	}else{
		$delete_services_id = $_GET['delete_services_id'];
    $sql = "DELETE FROM `services` WHERE services_id = '$delete_services_id'";
    $run = mysqli_query($conn, $sql);

		if($run){
			$_SESSION['message'] = "alert('Services Delete Successfuly');";
		header('location: profile.php');
		}else{
			$_SESSION['message'] = "alert('Failed to Delete the Services');";
		header('location: profile.php');
		}
	}
	
?>