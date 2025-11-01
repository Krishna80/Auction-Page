<?php
$addauction = new MySql($pdo,'itemdetails');
$listCat = new MySql($pdo,'category');
$listUser = new MySql($pdo,'users');
$susu = $listUser->lookAll();
$accords = $listCat->lookAll();
$auctionVars = [
    'accords'=>$accords,
'susu'=>$susu
];
if (isset($_POST['submit'])) {
    unset($_POST['submit']);
    $folder='../images/';//file path
if($folder[strlen($folder)-1]!='/')
$folder=$folder.'/';
$sum=0;
foreach ($_FILES['image']['name'] as $file)
{
    $filename = $_POST['artistname'].'.jpg';
    $temp=$folder;
$tmp=$_FILES['image']['tmp_name'][$sum];
$sum=$sum + 1;
$temp=$temp.$sum.'img'.$filename;
move_uploaded_file($tmp,$temp);
$temp='';
$tmp='';
}
    //$_POST['imgsumer'] = $imgsumer;
    $addauction->push($_POST);
    echo 'Your Auction has been placed and need to approve';
}
    //setting title and content
$title = "Add Auction Items";
$content = startTemplate('../views/additem-panel.php',$auctionVars);
$deal = startTemplate('../views/yourauction.php',$auctionVars);
?>