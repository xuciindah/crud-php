<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // default XAMPP kosong
$db   = 'crud';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
