<?php
$host = "localhost";
$user = "root";   // default for XAMPP
$pass = "";       // default no password
$db   = "expense-manager";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>
