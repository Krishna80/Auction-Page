<?php
$electro=new MySql($pdo,'itemdetails');
$listdealM=new MySql($pdo,'category');
$accords = $electro->look('categoryid',3);
$auctionVar =[
'accords'=>$accords,
'listdealM'=>$listdealM
];
$title = "Photographics Image";
$content = startTemplate('../views/photographics-panel.php',$auctionVar);
$deal = startTemplate('../views/left-panel.php',$auctionVar);
?>