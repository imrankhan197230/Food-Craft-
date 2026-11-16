	<footer id="gtco-footer" role="contentinfo" style="background-image: url(images/img_bg_1.jpg)" data-stellar-background-ratio="0.5">
		<div class="overlay"></div>
		<div class="gtco-container">
			<div class="row row-pb-md">

				

				
				<div class="col-md-12 text-center">
					<div class="gtco-widget">
						<h3>Get In Touch</h3>
						<ul class="gtco-quick-contact">
							<li><a href="#"><i class="icon-phone"></i> +00 000 0000000 </a></li>
							<li><a href="#"><i class="icon-mail2"></i> contact@example.com</a></li>
							<li><a href="#"><i class="icon-chat"></i> your-chat-handle</a></li>
						</ul>
						<ul class="gtco-quick-contact">
							<li><a href="#"><i class="icon-phone"></i> +00 000 0000000 </a></li>
							<li><a href="#"><i class="icon-mail2"></i> contact@example.com</a></li>
							<li><a href="#"><i class="icon-chat"></i> your-chat-handle</a></li>
						</ul>
						<ul class="gtco-quick-contact">
							<li><a href="#"><i class="icon-phone"></i> +00 000 0000000 </a></li>
							<li><a href="#"><i class="icon-mail2"></i> contact@example.com</a></li>
							<li><a href="#"><i class="icon-chat"></i> your-chat-handle</a></li>
						</ul>
					</div>
					<div class="gtco-widget">
						<h3>Get Social</h3>
						<ul class="gtco-social-icons">
							<li><a href="#"><i class="icon-twitter"></i></a></li>
							<li><a href="#"><i class="icon-facebook"></i></a></li>
							<li><a href="#"><i class="icon-linkedin"></i></a></li>
							<li><a href="#"><i class="icon-dribbble"></i></a></li>
						</ul>
					</div>
				</div>

				<div class="col-md-12 text-center copyright">
					<p><small class="block">Copyright &copy; 2022 Imran Khan and Team. All rights reserved.</small>
						<small class="block">Theme: <a href="http://gettemplates.co/" target="_blank" rel="noopener noreferrer">Aesthetic by GetTemplates.co</a></small></p>
				</div>

			</div>

			

		</div>
	</footer>
	</div>

	<!-- Login Modal -->
	<div class="modal fade" id="login" tabindex="-1" role="dialog" aria-labelledby="mymodallabel">
		<div class="modal-dialog modal-md" role="document">
			<div class="modal-content login">
				<div class="modal-header">
					<button class="close" type="button" data-dismiss="modal" area-label="close"><span area-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="mymodal">LOGIN</h4>
				</div>
				
				<div class="modal-body">
					<form method="POST" action="login.php">
						<div class="form-group">
							<label>Email</label>
							<input type="text" name="user_email" placeholder="Emial" class="form-control" required />
						</div>
						<div class="form-group">
							<label>Password</label>
							<input type="password" name="user_password" placeholder="password" class="form-control" required />
						</div>
						<hr/>
						<input type="submit" name="login" class="btn btn-primary" value="Login">
					</form>
				</div>
			</div>
		</div>
	</div>
	
	<!-- Signup Modal -->
	<div class="modal fade" id="signup" tabindex="-1" role="dialog" aria-labelledby="mymodallabel">
		<div class="modal-dialog modal-md" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<button class="close" type="button" data-dismiss="modal" area-label="close"><span area-hidden="true">&times;</span></button>
					<h4 class="modal-title" id="mymodal">Sign UP</h4>
				</div>
				
				<div class="modal-body">
					<form method="POST" action="signup.php" enctype="multipart/form-data">
					
						<div class="row">
						
							<div class="col-md-6">
								<div class="form-group">
									<label>Category</label>
									<select class="form-control" name="user_category" required >
										<option>Buyer</option>
										<option>Seller</option>
									</select>
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Full name</label>
									<input type="text" name="user_name" placeholder="Full name" class="form-control" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Email</label>
									<input type="text" name="user_email" placeholder="Emial" class="form-control" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Password</label>
									<input type="password" name="user_password" placeholder="password" class="form-control" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Date of Birth</label>
									<input type="date" name="user_birth" class="form-control" required />
								</div>
							</div>
							
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Number</label>
									<input type="text" name="user_number" class="form-control" maxlength="11" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label>Gender</label><br/>
									<input type="checkbox" name="user_gender" value="Male"/> <span class="text-white">Male</span>
									<input type="checkbox" name="user_gender" value="Female"/> <span class="text-white">Female</span>
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group">
									<label class="btn btn-primary btn-block"><span class="glyphicon glyphicon-camera"></span> Profile Picture
										<input type="file" name="user_image" style="display:none;" required />
									</label>
								</div>
							</div>
							
						</div>						
						<hr/>
						<input type="submit" name="signup" class="btn btn-primary" value="Signup">
					</form>
				</div>
			</div>
		</div>
	</div>
	
	<!-- Order modal -->
	<div id="order" class="modal fade" role="dialog">
		<div class="modal-dialog">
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title text-white">Order Details</h4>
				</div>
				<div class="modal-body">
					<form action="order.php?services_id=<?php echo $services_id;?>" method="POST">
						<h6 class="text-white">Conform Order</h6>
						<div class="row">
							<input type="hidden" name="services_delivery_price" class="form-control" value="<?php echo $services_delivery_price;?>"/>
							<input type="hidden" name="user_id" class="form-control" value="<?php echo $user_id;?>"/>
							<input type="hidden" name="service_user_id" class="form-control" value="<?php echo $user_id1;?>"/>
							<div class="col-md-6">
								<label>Your Dish</label>
								<input type="text" class="form-control readonly" name="order_choose_dish" value="<?php echo $services_name;?>" readonly />
							</div>
							<div class="col-md-6">
								<label>Choose Your Soft Drink</label>
								<select class="form-control choose" name="order_choose_drink">
									<option>Coke</option>
									<option>Sprite</option>
								</select>
							</div>
						
							<div class="col-md-6">
								<div class="form-group"> 
									<label>Quantity</label><br/>
									<input type="number" class="form-control" name="order_quantity" value="1"/>
								</div>
							</div>
							
							<div class="col-md-6">
								<div class="form-group"> 
									<label>Full name</label><br/>
									<input type="text" class="form-control" name="order_user_name"/>
								</div>
							</div>
							
							<div class="col-md-12">
								<div class="form-group"> 
									<label>Delivery Address</label><br/>
									<input type="text" class="form-control input" name="order_delivery_address" id="autocomplete" placeholder="Services Address" onFocus="geolocate()" required />
								</div>
							</div>
							
							<div class="col-md-6">
								<label>Deliver Status</label>
								<select class="form-control choose" name="order_delivery_status">
									<option>Deliver By Food Craft</option>
									<option>Deliver By Yourself</option>
								</select>
							</div>
							
							<div class="col-md-6">
								<label>Total Prize</label>
								<input type="text" class="form-control readonly" name="order_prize" value="<?php echo $services_price;?>" readonly />
							</div>
						</div>
						<hr/>
						<button class="btn btn-primary btn-block conform" name="conform_order">Conform Order</button>
					</form>
				</div>
			</div>
		</div>
	</div>
	
	
	
	
	
	
	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
	</div>
	
	<!-- jQuery -->
	<script src="js/jquery.min.js"></script>
	<!-- jQuery Easing -->
	<script src="js/jquery.easing.1.3.js"></script>
	<!-- Bootstrap -->
	<script src="js/bootstrap.min.js"></script>
	<!-- Waypoints -->
	<script src="js/jquery.waypoints.min.js"></script>
	<!-- Carousel -->
	<script src="js/owl.carousel.min.js"></script>
	<!-- countTo -->
	<script src="js/jquery.countTo.js"></script>

	<!-- Stellar Parallax -->
	<script src="js/jquery.stellar.min.js"></script>

	<!-- Magnific Popup -->
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/magnific-popup-options.js"></script>
	
	<script src="js/moment.min.js"></script>
	<script src="js/bootstrap-datetimepicker.min.js"></script>


	<!-- Main -->
	<script src="js/main.js"></script>
	<?php
		// The Google Maps / Places API key is read from inc/config.php (local only, not committed).
		// Copy inc/config.example.php to inc/config.php and set your own key.
		// If no key is configured, the Maps script is not loaded and the address
		// fields keep working as plain text inputs.
		if(file_exists(__DIR__ . '/config.php')){
			require_once(__DIR__ . '/config.php');
		}
		$google_maps_api_key = defined('GOOGLE_MAPS_API_KEY') ? trim(GOOGLE_MAPS_API_KEY) : '';
		if($google_maps_api_key == 'YOUR_GOOGLE_MAPS_API_KEY'){
			$google_maps_api_key = '';
		}
		if($google_maps_api_key != ''){
	?>
	<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo urlencode($google_maps_api_key);?>&libraries=places&callback=initAutocomplete" async defer></script>
	<?php
		}
	?>
	
	<script src="js/bootstrap3-typeahead.min.js"></script>
	<script>

	$(document).ready(function(){

		<?php
			if(isset($_SESSION['message1'])){
				echo $_SESSION['message1'];
				
				unset($_SESSION['message1']);
				?>
				$('#login').modal('show');
				<?php
			}

			if(isset($_GET['orderLogin'])){
				?>
				$('#login').modal('show');
				<?php
			}
		?> 
		
		<?php
			if(isset($_SESSION['message'])){
				echo $_SESSION['message'];
				
				unset($_SESSION['message']);
			}
		?> 
		

		$('#search').typeahead({
			source: function(query, result)
			{
				$.ajax({
					url:"fetch_search.php",
					method:"POST",
					data:{query:query},
					dataType:"json",
					success:function(data)
					{
						result($.map(data, function(item){
						return item;
						}));
					}
				})
			}
		});
	});
	</script>
	
	<script>

	  // This example displays an address form, using the autocomplete feature
	  // of the Google Places API to help users fill in the information.
	  // This example requires the Places library. Include the libraries=places
	  // parameter when you first load the API. For example:
	  // <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places">
	  var placeSearch, autocomplete;
	  var componentForm = {
		street_number: 'short_name',
		route: 'long_name',
		locality: 'long_name',
		administrative_area_level_1: 'short_name',
		country: 'long_name',
		postal_code: 'short_name'
	  };
	  
	  function initAutocomplete() {
		// Create the autocomplete object, restricting the search to geographical
		// location types.
		autocomplete = new google.maps.places.Autocomplete(
			/** @type {!HTMLInputElement} */(document.getElementById('autocomplete')),
			{types: ['geocode']});
		// When the user selects an address from the dropdown, populate the address
		// fields in the form.
		autocomplete.addListener('place_changed', fillInAddress);
	  }
	  
	  function fillInAddress() {
		// Get the place details from the autocomplete object.
		var place = autocomplete.getPlace();
		for (var component in componentForm) {
		  document.getElementById(component).value = '';
		  document.getElementById(component).disabled = false;
		}
		// Get each component of the address from the place details
		// and fill the corresponding field on the form.
		for (var i = 0; i < place.address_components.length; i++) {
		  var addressType = place.address_components[i].types[0];
		  if (componentForm[addressType]) {
			var val = place.address_components[i][componentForm[addressType]];
			document.getElementById(addressType).value = val;
		  }
		}
	  }
	  
	  // Bias the autocomplete object to the user's geographical location,
	  // as supplied by the browser's 'navigator.geolocation' object.
	  function geolocate() {
		// Do nothing when the Google Maps script is not loaded (no API key configured).
		if (typeof google === 'undefined' || !autocomplete) {
		  return;
		}
		if (navigator.geolocation) {
		  navigator.geolocation.getCurrentPosition(function(position) {
			var geolocation = {
			  lat: position.coords.latitude,
			  lng: position.coords.longitude
			};
			var circle = new google.maps.Circle({
			  center: geolocation,
			  radius: position.coords.accuracy
			});
			autocomplete.setBounds(circle.getBounds());
		  });
		}
	  }
	  
	  
	  
	  
	</script>