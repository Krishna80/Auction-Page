<?php
$bidOffer = new MySql($pdo,'categories');
$auctionVar = [
//'painting'=>$painting
];
$title = "Item Category";
$content = startTemplate('../views/cate-panel.php',$auctionVar);
$deal = startTemplate('../views/dealofday.php',$auctionVar);
?>