<!--krishna karki 16418530 auction site-->
<?php
function startTemplate($filename,$auctionVar){
	extract($auctionVar);
	ob_start();
	require $filename;
	$content =ob_get_clean();
	return $content;
}
?>