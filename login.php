<?php

session_start();

// Get form data
$email = $_POST["email"];
$password = $_POST["password"];

// Store data in session
$_SESSION["email"] = $email;
$_SESSION["password"] = $password;

// Redirect to dashboard
header("Location: dashboard.php");

?>