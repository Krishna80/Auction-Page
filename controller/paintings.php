<?php
$electro=new MySql($pdo,'itemdetails');
$listdealM=new MySql($pdo,'category');
$accords = $electro->look('categoryid',2);
$auctionVar =[
'accords'=>$accords,
'listdealM'=>$listdealM
];
$title = "Paintings";
$content = startTemplate('../views/painting-panel.php',$auctionVar);
$deal = startTemplate('../views/left-panel.php',$auctionVar);
?>