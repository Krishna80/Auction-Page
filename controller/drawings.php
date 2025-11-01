<?php
$electro=new MySql($pdo,'itemdetails');
$listdealM=new MySql($pdo,'category');
$accords = $electro->look('categoryid',1);
$auctionVar =[
'accords'=>$accords,
'listdealM'=>$listdealM
];
$title = "Electronics deal";
$content = startTemplate('../views/drawing-panel.php',$auctionVar);
$deal = startTemplate('../views/left-panel.php',$auctionVar);
?>