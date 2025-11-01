<?php
$listDeals = new MySql($pdo,'itemdetails');
$author = new MySql($pdo,'login');
$listDeals = $listDeals->lookAll();
$auctionVar = [
	'listDeals'=>$listDeals,
	'author' =>$author
	
];
//setting title and content
$title = "Auction item";
$content = adminTemplate('../views/auctionitem-panel.php',$auctionVar);
?>