<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<link rel="stylesheet" href="HomePage.css">
	<title>User Home Page</title>
</head>

<body>
	<h1>Welcome <?php echo $_POST["username"] ?>!</h1>
	<div>
		<!--<form action="ViewEvents.php">
    		<input type="submit" value="View Events" />
		</form> -->
		<form method="post" action="ViewEvents.php">
			<input hidden name="username" value="<?php echo $_POST["username"] ?>"/> 
			<input type="submit" value="View Events"/>
		</form>  
		<form method="post" action="userEdit.php">
			<input hidden name="searchname" value="<?php echo $_POST["username"] ?>"/> 
			<input type="submit" value="Edit User"/>
		</form> 
		<!--<form action="../AdminViewPage/adminHomePage.html">
    		<input type="submit" value="Admin View" />
		</form>-->
		<!--<form action="userAdd.php">
			<input type="submit" value="Create Account" />
		</form>-->
		<form action="Logout.php">
    		<input type="submit" value="Log Out">
		</form> 
	
	</div>
	<script>


	//alert(<?php echo "'".$_POST["username"]."'" ?>);
	
</script>
</body>
</html>

