<?php
//killing session
session_start();
session_unset();
session_destroy();
header('location:../public-html/index.php');
 ?>