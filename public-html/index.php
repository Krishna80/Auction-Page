<!--Krishna Karki_16418530 Auction Site-->
<?php
//connecting database
require '../connect/connect.php';
//define constants
require '../data/constants.php';
//basic database operation
require '../model/MySql.php';
//maintemplate of site
require '../function/startTemplate.php';
require '../function/tablegen.php';
require '../js/animation.js';
require '../js/active.js';
require '../js/slick.js';
if(!isset($_GET['page'])){
	$_GET['page']='home';
}
require '../controller/'.$_GET['page'].'.php';
$auctionVar =
[
	'title'=>$title,
	'content'=>$content,
	'deal'=>$deal
];
echo startTemplate('../views/mainStruct.php',$auctionVar);
?>