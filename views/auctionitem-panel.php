<?php
require 'security.php';
?>
<section class="right">
	<h2> Auction Item</h2>
	<?php
	//Show all the pacts in table
	$showTable = new TableGen();
	$showTable->createCol(['itemlotnumber','Artist Name','Description','Auction Date','status','Edit','Delete']);
	
	while($pact = $listDeals->fetch(PDO::FETCH_ASSOC)){
		if($pact['status']=='hide'){
						$pact['artistname'] =$pact['artistname'];
			$pact['description'] = $pact['description'];
					$pact['auctiondate'] = $pact['auctiondate'];
			$dal['status']=$pact['status'];
			$edit = '<a href="edititem&itemlotnumber=' . $pact['itemlotnumber'] . '">Edit</a>';
			$remove = '<a href="deleteitem&itemlotnumber=' . $pact['itemlotnumber'] . '">Delete</a>';
			$show = '<a href="approved&itemlotnumber='. $pact['itemlotnumber']. '">Approve</a>';
			array_push($pact, $edit, $remove, $show);
			unset($pact['productionyear']);
			unset($pact['classify']);
			unset($pact['estimateprice']);
				unset($pact['categoryid']);
						unset($pact['medium']);
			unset($pact['framed']);
			unset($pact['dimension']);
			unset($pact['type']);
			unset($pact['Weight']);
			unset($pact['usersid']);
		
			
			$showTable->getRow($pact);
		}
	}
	
	echo $showTable->setHTML();
	?>
</section>