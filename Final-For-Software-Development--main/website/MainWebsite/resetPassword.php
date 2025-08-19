<?php
$servername = "159.89.189.19:3306";
$DBusername = "user11";
$password = "userpwd11";
$dbname = "Group11";

try {


    //add password validation
    $newPwd = password_hash($_POST['newpass'], PASSWORD_DEFAULT);
    $username = $_POST['username'];

    echo $newPwd;

  
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $DBusername, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("select password from users WHERE username = :username;");
    $stmt->bindParam(':username', $username, PDO::PARAM_STR, strlen($username));

    $stmt->execute();
    // set the resulting array to associative
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    //$json = json_encode($result);
    $storedPwd = $result[0]["password"];

    echo $storedPwd;


    $isPasswordCorrect = password_verify($_POST['oldpass'], $storedPwd);

    if ($isPasswordCorrect) {

        echo "Password was correct";
        //$conn = new PDO("mysql:host=$servername;dbname=$dbname", $DBusername, $password);
        //$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("UPDATE users SET password = :newpass WHERE username = :username");
        $stmt->bindParam(':newpass', $newPwd, PDO::PARAM_STR, strlen($newPwd));
        $stmt->bindParam(':username', $username, PDO::PARAM_STR, strlen($username));
    
        $stmt->execute();
    }

 

}
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
$conn = null;

//  Need to redirect back to the page
// header('Location: UserInfo.php');



?>