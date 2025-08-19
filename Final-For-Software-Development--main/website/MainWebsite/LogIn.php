
<!doctype html>
<html>
<body>


<?php
//Database connection details
$servername = "159.89.189.19:3306";
$DBusername = "user11";
$password = "userpwd11";
$dbname = "Group11";

try {
    //Set variables for entered fields
    $enteredPwd = $_POST['password']; //entered password from log in
    $username = $_POST['username']; //entered username from log in


  
    //query the salt from the database
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $DBusername, $password); //establish connection
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //enable error handling
    $stmt = $conn->prepare("select password from users WHERE username = :username;"); //SQL statement to query
    $stmt->bindParam(':username', $username, PDO::PARAM_STR, strlen($username)); //bind username to said query

    $stmt->execute(); //execute query
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC); //fetch results
    $storedPwd = $result[0]["password"]; //retrieve the hashed password

    //check if the entered password matches the hashed password
    if (password_verify($enteredPwd, $storedPwd)) {
        //if yes continue onto the UserHomePage
        echo "<br>Password was correct";
    }
    else{
        //if no redirect back to a cleared Log In page
        echo "<br>Password is not correct";
        header('Location: Logout.php');
    }
}
catch(PDOException $e) {
    //catch the enabled error if needed
    echo "Error: " . $e->getMessage();
}
//close database conecntion
$conn = null;
?>

<!-- Button directing towards userhome page which passes the entered username along via POST-->
<form id="myForm" action="UserHomePage.php" method="post">
<input type="hidden" name="username" value="<?php echo $_POST['username'] ?>">
</form>

<!--Submit the form automatically-->
<script type="text/javascript">
 document.getElementById('myForm').submit();
</script>
</body>
</html>
