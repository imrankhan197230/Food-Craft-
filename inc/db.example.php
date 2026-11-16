<?php
	// Example database configuration for Food Craft.
	//
	// 1. Copy this file to inc/db.php
	// 2. Set the credentials for your own local MySQL/MariaDB server.
	// 3. Import sql-files/schema.sql (and optionally sql-files/seed.sql) into the database below.
	//
	// inc/db.php is excluded from Git and must never be committed.

	define('DB_HOST' , 'localhost');
	define('DB_USER' , 'your_database_user');
	define('DB_PASS' , 'your_database_password');
	define('DB_NAME' , 'food_finder');

	$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
	if(!$conn){
		echo "Failed to connect Database";
	}
?>