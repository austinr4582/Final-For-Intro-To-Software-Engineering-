<?php

    $searchName = "%";
    if($_POST["searchname"])
    {
        echo "Searching for: ".$_POST["searchname"];
        $searchName="%".$_POST["searchname"]."%";
    } else {
        echo "No search name given";
    }


$servername = "localhost:3306";
$username = "user11";
$password = "userpwd11";
$dbname = "Group11";



try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT firstName, lastName, email, username FROM users where firstName like :searchname or lastName like :searchname");
    $stmt->bindParam(':searchname', $searchName);
    $stmt->execute();

    // set the resulting array to associative
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $json = json_encode($result);

    echo $json;

}
catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$conn = null;

?>