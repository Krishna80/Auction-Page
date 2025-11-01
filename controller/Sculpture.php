<?php
$electro=new MySql($pdo,'itemdetails');
$listdealM=new MySql($pdo,'category');
$accords = $electro->look('categoryid',4);
$auctionVar =[
'accords'=>$accords,
'listdealM'=>$listdealM
];
$title = "Sculpture";
$content = startTemplate('../views/sculpture-panel.php',$auctionVar);
$deal = startTemplate('../views/left-panel.php',$auctionVar);
?>