<?php
$showDeal = new MySql($pdo,'itemdetails');
if (isset($_GET['itemlotnumber'])) {
		$itemlotnumber = $_GET['itemlotnumber'];
		$detail = [
			'itemlotnumber' => $itemlotnumber,
			'status' => 'approved'
		];
		$deal = $showDeal->alter($detail, 'itemlotnumber');
	}
header('Location:auctionitem');