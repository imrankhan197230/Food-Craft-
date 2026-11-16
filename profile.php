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
		
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-3">
					<div class="side_bar">
						<ul class="sidebar_nav">
							<li class="active"><a data-toggle="tab" href="#profile">Profile Settings</a></li>
							<?php 
								if($user_category == 'Seller'){
							?>
							<li><a data-toggle="tab" href="#my-services">My Services</a></li>
							<?php
								}else{
									echo '';
								}
							?>
							<li><a data-toggle="tab" href="#order">Order Details</a></li>
							<li><a href="logout.php">Log out</a></li>
						</ul>
					</div>
				</div>
				<div class="col-md-8">
					<div class="tabs">
						<ul class="nav nav-tabs">
							<li class="active"><a data-toggle="tab" href="#profile">Profile Settings</a></li>
							<?php 
								if($user_category == 'Seller'){
							?>
							<li><a data-toggle="tab" href="#my-services">My Services</a></li>
							<?php
								}else{
									echo '';
								}
							?>
							<li><a data-toggle="tab" href="#order">Order Details</a></li>
						</ul>

						<div class="tab-content detail">
							<div id="profile" class="tab-pane fade in active">
								<h5>My Profile</h5>
								<form method="POST" action="profile_update.php" enctype="multipart/form-data">
									<div class="form-group">
										<label>Email</label>
										<input type="email" name="user_email" class="form-control" value="<?php echo $user_email;?>"/>
									</div>
									
									<div class="form-group">
										<label>Password</label>
										<input type="password" name="user_password" class="form-control" value="<?php echo $user_password;?>"/>
									</div>
									
									<div class="form-group">
										<label>Full name</label>
										<input type="text" name="user_name" class="form-control" value="<?php echo $user_name;?>"/>
									</div>
									
									<div class="form-group">
										<label>Mobile Number</label>
										<input type="text" name="user_number" class="form-control" value="<?php echo $user_number;?>"/>
									</div>
									
									<div class="form-group">
										<label>Profile</label>
										<input type="file" name="user_image" class="form-control image"/>
									</div>
									
									<button class="btn btn-primary" name="update_profile">Continue</button>
									
								</form>
							</div>
							
							<div id="my-services" class="tab-pane fade">
								<h5>My Services</h5>
								<div class="row">
									<?php 
										if($user_category == 'Seller'){
									?>
									<div class="col-md-12 col-lg-10">
										<form action="services_search.php" method="POST" class="form-inline">
											<div class="form-group">
												<input class="form-control search mr-sm-2" type="text" id="search" autocomplete="off" name="services_name" placeholder="Search" aria-label="Search">
											</div>
											
											<button class="btn btn-primary search" name="service_search_btn">Search</button>
										</form>
									</div>
									
									<div class="col-md-2 col-lg-2">
										<button class="btn btn-primary add-services" data-toggle="modal" data-target="#services_add">Add Services</button>
									</div>
									<?php
										}else{
											echo '';
										}
									?>
								</div>
								<br/>
								<div class="row">
									<?php
										
										$select_services = "SELECT * FROM `services` INNER JOIN `users` ON services.user_id = users.user_id WHERE users.user_id = $user_id";
										$select_services_run = mysqli_query($conn, $select_services);
										if(mysqli_num_rows($select_services_run) > 0){
											while($services_row = mysqli_fetch_array($select_services_run)){
											$services_id = $services_row['services_id'];
											$services_image = $services_row['services_image'];
											$services_name  = $services_row['services_name'];
											$services_category = $services_row['services_category'];
											$services_delivery_time = $services_row['services_delivery_time'];
											$services_price = $services_row['services_price'];
											$services_delivery_price = $services_row['services_delivery_price'];
										
									?>
									
									<div class="col-xs-12 col-sm-6 col-md-4 col-lg-3">
										<a href="detail.php?services_id=<?php echo $services_id;?>">
											<div class="services">
												<div class="service_image">
													<img src="uploads/<?php echo 
														$services_image;?>" class="img-responsive"/>
													<div class="time">
														<span><?php echo $services_delivery_time;?></span><br/>
													</div>
												</div>
												<div class="service_details">
													<h5><?php echo $services_name;?></h5>
													<small class="budget-symbol-filled">$$$,</small>
													<span class="category"><?php echo substr($services_category,0,30);?>...</span>
													<h6>Rs <?php echo $services_price?></h6>
													<h6 class="categories">Delivery <span><?php echo $services_delivery_price?></span></h6>
												</div>
												
											</div>
										</a>
										<div class="well action">
											<a href="services_update.php?services_update=<?php echo $services_id;?>" class="update">Update</a>
											<a href="delete.php?delete_services_id=<?php echo $services_id;?>" class="del">Delete</a>
										</div>
									</div>
									
									
									<?php
											}
										}else{
											echo "<h3 class='text-center' style='margin-top:60px; font-weight:600;'>No Services</h3>";
										}
									?>
								</div>
							</div>
							
							<div id="order" class="tab-pane fade">
								<h5>Order Details</h5>
								<table class="table table-bordered table-responsive">
									<tr>
										<th>Full name</th>
										<th>Email</th>
										<th>Number</th>
										<th>Client Order</th>
										<th>Quantity</th>
										<th>Time & Date</th>
										<th>Delivery Address</th>
										<th>Delivery Status</th>
										<th>Total Price</th>
										<th>Delete</th>
									</tr>
									
									<?php
									if($user_category == 'Seller'){
										$select_order_details = "SELECT * FROM `services_order` INNER JOIN `users` ON services_order.user_id = users.user_id WHERE services_order.service_user_id = '$user_id' ORDER BY order_id DESC";
									}else{
										$select_order_details = "SELECT * FROM `services_order` INNER JOIN `users` ON services_order.user_id = users.user_id WHERE services_order.user_id = '$user_id' ORDER BY order_id DESC";
									}
									$run_query = mysqli_query($conn, $select_order_details);
									$count = mysqli_num_rows($run_query);
									if(mysqli_num_rows($run_query) > 0){
									while($order_row = mysqli_fetch_array($run_query)){
										$order_id = $order_row ['order_id'];
										$user_name = $order_row ['order_user_name'];
										$user_email = $order_row ['user_email'];
										$user_number = $order_row ['user_number'];
										$order_choose_dish = $order_row ['order_choose_dish'];
										$order_choose_drink = $order_row ['order_choose_drink'];
										
										$dish = $order_choose_dish.' , '.$order_choose_drink;
										
										$order_quantity = $order_row ['order_quantity'];
										$order_date = $order_row ['order_date'];
										$order_delivery_address = $order_row ['order_delivery_address'];
										$order_delivery_status = $order_row ['order_delivery_status'];
										$order_prize = $order_row ['order_prize'];
									?>
									<tr>
										<td><?php echo $user_name;?></td>
										<td><?php echo $user_email;?></td>
										<td><?php echo $user_number;?></td>
										<td><?php echo $dish;?></td>
										<td><?php echo $order_quantity;?></td>
										<td><?php echo $order_date;?></td>
										<td><?php echo $order_delivery_address;?></td>
										<td><?php echo $order_delivery_status;?></td>
										<td><?php echo $order_prize;?></td>
										<td><a href="delete.php?delete_order_id=<?php echo $order_id;?>"><i class="icon-trash" aria-hidden="true"></i></a></td>
									</tr>
									<?php
											}
										}
									?>
									
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	<!-- Services add modal -->
	<div class="modal fade" id="services_add" tabindex="-1" role="dialog" aria-labelledby="mymodallabel">
		<div class="modal-dialog modal-md" role="document">
			<div class="modal-content login">
				<div class="modal-header">
					<button class="close" type="button" data-dismiss="modal" area-label="close"><span area-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="mymodal">Add Services</h4>
				</div>
				
				<div class="modal-body">
					<form method="POST" action="add_services.php" enctype="multipart/form-data">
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
									<input type="text" name="services_name" placeholder="Service Name" class=	"form-control" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Services Category</label>
									<input type="text" name="services_category" placeholder="Service Category" class="form-control" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Services Delivery Time</label>
									<input type="text" name="services_delivery_time" placeholder="Service Delivery Time" class="form-control" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Services Price</label>
									<input type="text" name="services_price" placeholder="Service Price" class="form-control" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Delivery Price</label>
									<input type="text" name="services_delivery_price" placeholder="Delivery Price" class="form-control deliver_price" required />
								</div>
							</div>
							
							<div class="col-md-12">
								<div class="form-group">
									<label>Services Address</label>
									<input type="text" class="form-control input" name="services_address" id="autocomplete" placeholder="Services Address" onFocus="geolocate()" required />
								</div>
							</div>
							
						</div>
						<hr/>
						<input type="submit" name="add_services" class="btn btn-primary" value="Add Services">
					</form>
				</div>
			</div>
		</div>
	</div>
		<?php require_once('inc/footer.php');?>
	</div>
	</body>
</html>

