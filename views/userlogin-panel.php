<?php
session_start();
if(isset($_SESSION['sessUserId'])){
	header('Location:../public-html/index.php');
}
if(isset($_POST['users'])){
	require '../connect/connect.php';
	$username=$_POST['username'];
	$password=$_POST['password'];
	$statement=$pdo->prepare("SELECT * FROM users
		WHERE username=:username AND password=:password
		");
	unset($_POST['users']);
	$statement->execute($_POST);
	if($statement->rowCount()>0){
		$user=$statement->fetch();
		$_SESSION['sessUserId']=$user['id'];
		header('Location:../public-html/index.php');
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
<link rel="stylesheet" type="text/css" href="../css/form.css">
<title>User Login</title>
<div class="bg-pic"></div>
<div class="signin">
	<h2>User Login</h2>
	<form action="" method="post" style="padding: 40px">
		<label>*Username</label>
		<input type="text" name="username" placeholder="username" class="input"><br><br>
		<label>*Password</label>
		<input type="password" name="password" placeholder="password" data-type="password"><br><br>
		<input type="checkbox" class="check" checked>
		<label ><span class="icon"></span> Keep me Signed in</label><br><br>
		<input type="submit" class="button" name=users value="Sign In"><br><br>
		<a href="#forgot">Forgot Password?</a>
	</form>
</div>