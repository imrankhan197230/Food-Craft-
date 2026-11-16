<?php
	require_once('inc/db.php');
	session_start();
	ob_start();
	
	if(isset($_POST['search_btn'])){
		$services_address = $_POST['services_address'];
		
		$select_services = "SELECT * FROM `services` INNER JOIN `users` ON services.user_id = users.user_id WHERE services_address LIKE '".$services_address."'";
		$services_query = mysqli_query($conn, $select_services);
		$count = mysqli_num_rows($services_query); 
	}

?>