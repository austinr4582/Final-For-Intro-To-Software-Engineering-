<!doctype html>
<html>
<body>

<?php
$servername = "159.89.189.19:3306";
$DBusername = "user11";
$password = "userpwd11";
$dbname = "Group11";

try {
    //grabbing passed in changes
    $newFirstName = $_POST['firstName'];
    $newLastName = $_POST['lastName'];
    $username = $_POST['username'];
    //connect to database
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $DBusername, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //set information based on passed in information 
        //(information is pre-filled out with current information in the DB, so if the text was unchanged there will be no change DB)
    $stmt = $conn->prepare("UPDATE users SET firstName = :firstName, lastName = :lastName WHERE username = :username;");
    $stmt->bindParam(':firstName', $newFirstName, PDO::PARAM_STR, strlen($newFirstName));
    $stmt->bindParam(':lastName', $newLastName, PDO::PARAM_STR, strlen($newLastName));
    $stmt->bindParam(':username', $username, PDO::PARAM_STR, strlen($username));

    $stmt->execute();

}
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$conn = null;
?>

<!--build a form for the redirect to maintain the post parmater-->
<form id="myForm" action="userEdit.php" method="post">
    <input type="hidden" name="searchname" value="<?php echo $_POST['username'] ?>">
</form>
<script type="text/javascript">
    document.getElementById('myForm').submit();
</script>
</body>
</html>

