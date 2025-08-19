<?php

//set user to search for as the passed in username from userChange.php
$searchName = "";
if($_POST["searchname"])
{
    $searchName=$_POST["searchname"];
}
//database connection
$servername = "localhost:3306";
$username = "user11";
$password = "userpwd11";
$dbname = "Group11";



try {
    //connection
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //inquiry to database
    $stmt = $conn->prepare("SELECT firstName, lastName, email, username FROM users where username = :searchname ");
    $stmt->bindParam(':searchname', $searchName);
    $stmt->execute();
    // set the resulting array to associative
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($result);

    echo $json;

}
//user not found
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$conn = null;

?>