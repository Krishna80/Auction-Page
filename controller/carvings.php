<?php
$electro=new MySql($pdo,'itemdetails');
$listdealM=new MySql($pdo,'category');
$accords = $electro->look('categoryid',5);
$auctionVar =[
'accords'=>$accords,
'listdealM'=>$listdealM
];
$title = "Carvings";
$content = startTemplate('../views/carvings-panel.php',$auctionVar);
$deal = startTemplate('../views/left-panel.php',$auctionVar);
?>