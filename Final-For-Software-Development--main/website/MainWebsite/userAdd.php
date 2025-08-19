<?php
// Database Connection
$servername = "localhost:3306";
$dbusername = "user11";
$password = "userpwd11";
$dbname = "Group11";

try {
    // Retrieve form data from the POST request
    $firstName = $_POST['firstName']; // First name of the user
    $lastName = $_POST['lastName']; // Last name of the user
    $email = $_POST['email']; // Email of the user
    $username = $_POST['username']; // Username of the user
    // Hash the user's password for secure storage
    $userPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);



    // Create a new PDO connection to the database
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbusername, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Set error reporting mode

    // Prepare the SQL statement to insert user data into the "users" table
    $stmt = $conn->prepare("INSERT INTO users (FirstName, LastName, Email, Username, Password) VALUES (:firstName, :lastName, :email, :username, :password )");

    // Bind the form data to the SQL statement using named parameters
    $stmt->bindParam(':firstName', $firstName, PDO::PARAM_STR, strlen($firstName));
    $stmt->bindParam(':lastName', $lastName, PDO::PARAM_STR, strlen($lastName));
    $stmt->bindParam(':email', $email, PDO::PARAM_STR, strlen($email));
    $stmt->bindParam(':username', $username, PDO::PARAM_STR, strlen($username));
    $stmt->bindParam(':password', $userPassword, PDO::PARAM_STR, strlen($userPassword));

    

    // Execute the SQL statement to insert the data
    $stmt->execute();

#  }
}
catch(PDOException $e) {
  // IF an exception occurs, display the error message
    echo "Error: " . $e->getMessage();
}

// close the database connection
$conn = null;

// Redirect the user to "userAdd.html" page after successful execution
header('Location: userAdd.html');


?>
