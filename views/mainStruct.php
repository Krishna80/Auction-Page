<!DOCTYPE html>
<html>
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" type="text/css" href="../css/main.css">
		<link rel="stylesheet" type="text/css" href="../css/social.css">
		<link rel="stylesheet" type="text/css" href="../css/slick.css">
		<title><?php echo $title; ?></title>
	</head>
	<body>
		<header>
			<section>
				<?php
				require 'navigation.php';
				require 'media.php';
				?>
			</section>
			<div class="logo">
				<a href="home">
					<img src="../images/logo.jpg" alt="home" />
				</a>
			</div>
			
		</div>
		<div class="sliderFrame">
			<div class="slider">
				<img src="../images/image-slider-1.jpg" class="img" alt="" />
				
				
				<img src="../images/image-slider-2.png" class= "img" alt="" />
				
				
				<img src="../images/image-slider-3.jpg" class="img" alt="" />
				
				
				<img src="../images/image-slider-4.jpg" class="img" alt="" />
				<img src="../images/image-slider-5.jpg" class="img" alt=""/>
			</div>
		</div>
	</header>
	<div id="admin">
		<div id="part1">
			<?php
			echo $deal;
			?>
		</div>
		<div id="part2">
			<?php
			echo $content;
			?>
		</div>
	</div>
	<footer>
		<div class="Copyright">
			<p>&copy; Copyright <?php echo date("Y"); ?></p>
		</div>
		<div class="author">
			
			<p>Powerd By KrishnaTech</p>
		</div>
	</footer>
</body>
</html>