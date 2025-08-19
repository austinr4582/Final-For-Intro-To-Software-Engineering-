<?php


$searchName = "";
if($_POST["searchid"])
{
    $searchName=$_POST["searchid"];
}

$servername = "localhost";
$username = "diverTestUser";
$password = "diverTest0!a";
$dbname = "DiveCompetition";



try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	
    $stmt = $conn->prepare("SELECT FullName, DiverID FROM Diver where DiverID = :searchid ");
    $stmt->bindParam(':searchid', $searchName);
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
