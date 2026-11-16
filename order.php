<?php
	session_start();
	require_once('inc/db.php');
	
	if(isset($_POST['conform_order'])){
		
		$user_id = $_POST['user_id'];
		$service_user_id = $_POST['service_user_id'];
		$order_choose_dish = $_POST['order_choose_dish'];
		$order_choose_drink = $_POST['order_choose_drink'];
		$order_quantity = $_POST['order_quantity'];
		$order_user_name = $_POST['order_user_name'];
		$order_delivery_address = $_POST['order_delivery_address'];
		$order_delivery_status = $_POST['order_delivery_status'];
		$services_delivery_price = $_POST['services_delivery_price'];

		$order_prize = $_POST['order_prize'];
		
		$order_prize = $order_prize*$order_quantity;
		
		if($_POST['order_delivery_status'] == "Deliver By Food Craft"){
			$order_prize1 = $order_prize+$services_delivery_price;
		}else{
			$order_prize1 = $order_prize;
		}
		
		$insert_order = "INSERT INTO `services_order`(`user_id`, `service_user_id`, `order_choose_dish`, `order_choose_drink`, `order_quantity`, `order_user_name`, `order_delivery_address`, `order_delivery_status`, `order_prize`) VALUES ('$user_id', '$service_user_id','$order_choose_dish','$order_choose_drink','$order_quantity','$order_user_name','$order_delivery_address','$order_delivery_status','$order_prize1')";
		
		$run = mysqli_query($conn, $insert_order);
		
		if($run){
			$_SESSION['message'] = "alert('Your order Submit');";
			$services_id = $_GET['services_id'];
			header('location:detail.php?services_id='.$services_id.'');
		}else{
			echo "Your order not conform";
		}
	}
?>