<?php
//Clearing any previous variables or information from the PHP
session_start();
session_unset();
session_destroy();

//Clearing any POST or GET calls
$_POST = [];
$_GET = [];

//Redirecting to log in page
header("Location: LogIn.html");
exit();
?>
