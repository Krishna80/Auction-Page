<!--Krishna karki 16418530-->
<?php
function adminTemplate($filename,$auctionVar){
	extract($auctionVar);
	ob_start();
	require $filename;
	$content = ob_get_clean();
	return $content;
	
}