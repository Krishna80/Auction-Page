<?php
$bidOffer = new MySql($pdo,'painting');
$auctionVar = [
//'painting'=>$painting
];
$title = "Home Page";
$content = startTemplate('../views/home-panel.php',$auctionVar);
$deal = startTemplate('../views/dealofday.php',$auctionVar);
?>