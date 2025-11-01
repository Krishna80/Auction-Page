<section class="right">
	<h2> Auction Item</h2>
	<?php
	//Show all the pacts in table
	$showTable = new TableGen();
	$showTable->createCol(['itemlotnumber','Artist Name','Description','Auction Date','status','Edit','Delete']);
	
	while($pact = $listDeals->fetch(PDO::FETCH_ASSOC)){
		if($pact['status']=='approved'){
						$pact['artistname'] =$pact['artistname'];
			$pact['description'] = $pact['description'];
					$pact['auctiondate'] = $pact['auctiondate'];
			$dal['status']=$pact['status'];
			$edit = '<a href="edititem&itemlotnumber=' . $pact['itemlotnumber'] . '">Edit</a>';
			$remove = '<a href="delitem&itemlotnumber=' . $pact['itemlotnumber'] . '">Delete</a>';
			
			array_push($pact,$edit, $remove);
			unset($pact['productionyear']);
			unset($pact['classify']);
			unset($pact['estimateprice']);
				unset($pact['categoryid']);
						unset($pact['medium']);
			unset($pact['framed']);
			unset($pact['dimension']);
			unset($pact['type']);
			unset($pact['weight']);
		
			
			$showTable->getRow($pact);
		}
	}
	
	echo $showTable->setHTML();
	?>
</section>