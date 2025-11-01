<link rel="stylesheet" type="text/css" href="..//css/form.css">
<div class="bg-pic"></div>
<div class="signin">
	<h2>Log in</h2>
	<!-- form for login into admin panel-->
	<form action="" method="post" style="padding: 40px">
		<label>*Enter Username</label>
		<input type="text" name="fullname" required><br><br>
		<label>*Enter Password</label>
		<input type="password" name="password" required><br><br>
		<input type="submit" class="button" name="login" value="login"><br><br>
		<a href  ="../public-html/">Back To Front End</a>
	</form>
</div>
<?php
session_start();
if(isset($_SESSION['sessUserId'])){
	header('Location:../controller/index.php');
}
if(isset($_POST['login'])){
	require '../connect/connect.php';
	$username=$_POST['Fullname'];
	$password=$_POST['password'];
	$statement=$pdo->prepare("SELECT * FROM login
		WHERE fullname=:fullname AND password=:password
		");
	unset($_POST['login']);
	$statement->execute($_POST);
	if($statement->rowCount()>0){
		$user=$statement->fetch();
		$_SESSION['sessUserId']=$user['id'];
		header('Location:../controller/index.php');
	}
	else{
?>
<!-- alert text if username and password  is wrong-->
<script type = "text/Javascript">
	alert("Sorry , wrong username or password");
	setTimeout("location.href = '../public-html/index.php';");
</script>
<?php
}
}
?>