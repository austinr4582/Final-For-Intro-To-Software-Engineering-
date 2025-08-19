<?php
$servername = "159.89.189.19:3306";
$DBusername = "user11";
$password = "userpwd11";
$dbname = "Group11";

try {


    //add password validation
    $newPwd = password_hash("Hyrule1$", PASSWORD_DEFAULT);
    $username = "GreenMan";

    echo $newPwd;

  
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $DBusername, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


        echo "Password was correct";
        //$conn = new PDO("mysql:host=$servername;dbname=$dbname", $DBusername, $password);
        //$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("UPDATE users SET password = :newpass WHERE username = :username");
        $stmt->bindParam(':newpass', $newPwd, PDO::PARAM_STR, strlen($newPwd));
        $stmt->bindParam(':username', $username, PDO::PARAM_STR, strlen($username));
    
        $stmt->execute();

 echo "UPDATE users SET password = ".$newPwd." WHERE username = ".$username;

}
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$conn = null;

//  Need to redirect back to the page
// header('Location: UserInfo.php');



?>