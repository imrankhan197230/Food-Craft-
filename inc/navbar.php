	
	<nav class="gtco-nav" role="navigation">
		<div class="gtco-container">
			
			<div class="row">
				<div class="col-sm-4 col-xs-12">
					<div id="gtco-logo"><a href="index.php"><img src="logo.png" width="25%" /> </a></div>
				</div>
				<div class="col-xs-8 text-right menu-1">
					<ul>
						<li><a href="menu.php">Menu</a></li>
						<li><a href="contact.php">Contact</a></li>
						<?php
							if(@!$_SESSION['user_id']){
						?>
						<li class="btn-cta"><a href="#" data-toggle="modal" data-target="#login"><span>login</span></a></li>
						<li class="btn-cta"><a href="#" data-toggle="modal" data-target="#signup"><span>Sign up</span></a></li>
						<?php
							}else{
						?>
						
							<a href="profile.php"><li class='profile_div'>
								<img src="uploads/<?php echo $user_image;?>" class='img-responsive' />
								<h6><?php echo $user_name;?></h6>
								<span><?php echo $user_email;?></span>
							</li></a>
						<?php
							}
						?>
					</ul>	
				</div>
			</div>
			
		</div>
	</nav>
	 