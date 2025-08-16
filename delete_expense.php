<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "DELETE FROM expenses WHERE id='$id' AND user_id='$user_id'";

if ($conn->query($sql) === TRUE) {
    header("Location: expenses.php");
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}
?>
