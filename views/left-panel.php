<!-- gettig all name of categories-->
<section class="left">
	<img src="../images/category.png">
	<?php
	//$listdealM=new MySql($pdo,'category');
	$print = $listdealM->lookAll();
	
	
	//making the link of added categories
	foreach ($print as $line) {
		
	//checking the existense of file
		$name=$line['name'];
		$filename= '../controller/'.$line['name'].'.php';
		if(file_exists($filename)){
			$link='<div class="verse"><a href="'.$name.'">'.$name.'</a></div>';
		echo '<li>';
			echo $link;
			}
				else{
		//using alert box for not avaiable deals
			$link='<div class="verse"><a href="javascript:AlertMsg();">'.$name.'</a></div>';
			echo '<li>';
				echo $link;
			
				
				}
				
			}
			echo '<ul>';
				?>
			</section>