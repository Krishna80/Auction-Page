<nav id="navigation">
	
	<div class="log">
		<?php $filename = 'index.php';
		if (file_exists($filename)) {
		echo "Last accessed: " . date("F d Y ", fileatime($filename));
		} ?>
		&nbsp; <a href="logout.php">Logout</a>
	</div>
</nav>