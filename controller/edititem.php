<?php
$updeal = new MySQl($pdo,'itemdetails');
$cateG = new MySql($pdo,'category');
$accords = $cateG->lookAll(PDO::FETCH_ASSOC);
$pact = $updeal->look('itemlotnumber',$_GET['itemlotnumber'])->fetch();
$auctionVar =[
	'accords'=>$accords,
	'pact'=>$pact
];
if (isset($_POST['submit'])) {
	
	unset($_POST['submit']);
	$accords=$updeal->protect($_POST,'itemlotnumber');
}
//setting title and content
$title='Edit Auction';
$content=adminTemplate('../views/edititem-panel.php',$auctionVar);
?>