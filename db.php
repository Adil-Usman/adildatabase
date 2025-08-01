<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
$host = 'sql313.infinityfree.com';
$user = 'if0_39508108';      // update if needed
$pass = 'adilbhai12345';          // update if needed
$db   = 'if0_39508108_users';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>