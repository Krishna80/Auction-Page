<div id = "navigation">
	<ul>
		<li><a class="hover active" href="home">Home</a></li>
		<li><a class="hover" href="categories">Categories</a></li>
		<li><a class="hover" href="home">About Us</a></li>
		<li><a class="hover" href="home">Blog</a></li>
		<li><a class="hover" href="home">Contact Us</a></li>
		<!-- Only visible to users which is extra navigation bar-->
		<?php
		session_start();
		if(isset($_SESSION['sessUserId'])){
		//only display these navigation when user is login
		echo '
		<li><a href="userlogout">Log Out</a></li>';
		echo '
		<li><a href="additem">Add Item</a></li>';
		echo '
		<li><a href="userauctionitem">Your Auction</a></li>';
		
		}
		else {
		echo '
		<li><a class="hover" href="../views/login-html.php">Admin Login</a></li>';
		echo '
		<li><a class="hover" href="../views/userlogin-panel.php">User Login</a></li>';
		echo '<li><a class="hover" href="home">Request To Join</a></li>';
		}
		?>
		
	</ul>
	<div class="search">
		<!-- making simple search bar -->
		<input  type="text" name="search" placeholder="search">
	</div>
	
</div>