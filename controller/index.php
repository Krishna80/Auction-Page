<!--Krishna karki 16418530
THIS IS ADMIN PAGE INDEX PAGE
-->
<?php
require '../connect/connect.php';//connecting database
require '../model/MySql.php';//connecting class
require '../function/adminTemplate.php';//connecting template
require '../function/tablegen.php';
if(!isset($_GET['page'])){
$_GET['page'] = 'admin';
}
require'../controller/'.$_GET['page'].'.php';
//setting title and content for every page
$auctionVar=[
'title'=> $title,
'content'=> $content
];
echo adminTemplate('../views/admin-panel.php',$auctionVar);
?>