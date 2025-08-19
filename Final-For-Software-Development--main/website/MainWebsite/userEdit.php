<!doctype html>
<html>
<body>
	<!-- go back to home -->
	<form action="UserHomePage.php" method="post">
		<input hidden name="username" value="<?php echo $_POST["searchname"] ?>"/> 
    	<input type="submit" value="Back to Home" />
	</form> 
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<h2>User Edit</h2>

<br>
<br>


<form method="post" action="./userChange.php">
<!-- pre-populate with first and last name and username, only allow to change first and last name -->
	New First Name: <input name="firstName" id="firstName" value="test"/> 
	New Last Name: <input name="lastName" id="lastName" value="test"/>
	Username: <input disabled name="displayUsername" id="displayUsername" value="test"/>
	<input hidden name="username" id="username" value="test" />
	<input type=submit name="Update User Data"  >
</form>

<script>

//alert(<?php echo "'".$_POST["searchname"]."'" ?>);
//use userretireve.php to grab needed information from database
$.ajax({
type: "POST",
url: "./userRetrieve.php",
data: "searchname=<?php echo $_POST["searchname"]?>"


})
// find the correct username(pk) and corresponding information
.done(function( response ) {
	var users = $.parseJSON(response);
	for (var i = 0; i < users.length; i++) {
	    document.getElementById("firstName").value = users[i]["firstName"];
	    document.getElementById("lastName").value = users[i]["lastName"];
	    document.getElementById("username").value = users[i]["username"];
		document.getElementById("displayUsername").value = users[i]["username"];
	}

});
</script>
<br>

<div id="result"></div>
<body>
<html>