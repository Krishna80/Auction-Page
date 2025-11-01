<ul class="deals">
	<?php
	foreach ($accords as $auction) {
		$cat=$listdealM->look('category_id' , $auction['categoryid']);
		$category = $cat->fetch(PDO::FETCH_ASSOC);
		if($auction['status']=='approved'){
			echo '<li>';
				echo '<h2>Artist Name:' . $auction['artistname'] . '</h2>';
				echo '<div class="stline">';
					echo '<div class="vertline">';
						for($i = 1; $i<2; $i++){
							echo '<a href="../images/' .$i. 'img' . $auction['artistname'] . '.jpg"><img src="../images/' .$i. 'img' . $auction['artistname'] . '.jpg" /></a>';
						}
					echo'</div>';
				echo'</div>';
				echo '<div class="details">';
					echo '<h3>Type: ' . $category['name'] . '</h3>';
					echo '<h3>Estimate Price: £' . $auction['estimateprice'] . '</h3>';
					echo '<p>Description:' . $auction['description'] . '</p>';
					echo '<h3>Dimension(width X height): ' . $auction['dimension'] . '</h3>';
					echo '<h3>Auction Date: ' . $auction['auctiondate'] . '</h3>';
					echo '<h3>Producrion Year: ' . $auction['productionyear'] . '</h3>';
					
				echo '</div>';
			echo '</li>';
		}
	}
	?>
</ul>
<style type="text/css">
.stline {
	display: flex;
}
.vertline {
	flex: 100%;
	padding: 5px;
}
</style>