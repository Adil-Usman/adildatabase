<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
session_start();

// Hardcoded credentials
$valid_username = "adilusman";
$valid_password = "database";

// Get input
$username = $_POST['username'];
$password = $_POST['password'];

if ($username === $valid_username && $password === $valid_password) {
    $_SESSION['loggedin'] = true;
    header("Location: admin.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid username or password.";
    header("Location: index.php");
    exit();
}