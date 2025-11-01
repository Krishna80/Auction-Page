<?php
$deldeal = new MySql($pdo,'itemdetails');
// if(isset($_GET['itemlotnumber'])){
	$deldeal->delete('itemlotnumber',$_GET['itemlotnumber']);
// }
header('Location:auctionitem');