<?php
$listDeals = new MySql($pdo,'itemdetails');
$author = new MySql($pdo,'login');
$listDeals = $listDeals->lookAll();
$auctionVars = [
	'listDeals'=>$listDeals,
	'author' =>$author
	
];
//setting title and content
$title = "Auction item";
$content = startTemplate('../views/userauctionitem-panel.php',$auctionVars);
$deal = "";
?>