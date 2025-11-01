<!DOCTYPE html>
<html>
	<head>
		<title><?php echo $title ?></title>
		<link href="../css/main.css" rel="stylesheet" />
		<link rel="stylesheet" type="text/css" href="../css/custom.css">
	</head>
	<body>
		<header>
			<section>
				
				<?php require 'adminnavigation.php';?>
				
				
			</section>
			<div class="logo">
				<a href="home">
					<img src="../images/logo.jpg" alt="home" />
				</a>
			</div>
			
		</div>
		
		
	</header>
	
	<div class="dashboard">
		<div class="side">
			<h2>Dashboard</h2>
			<?php require 'side-panel.php'; ?>
		</div>
		
		
		<div class="main">
			<?php echo $content ?>
		</div>
	</div>
	<footer>
		<p>@Copyright <?php echo date("Y"); ?></p>
	</footer>
</body>
</html>