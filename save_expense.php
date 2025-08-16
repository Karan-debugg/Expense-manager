<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config.php';

$user_id = $_SESSION['user_id'];
$amount = $_POST['amount'];
$category = $_POST['category'];
$note = $_POST['note'];
$date = $_POST['date'];

$sql = "INSERT INTO expenses (user_id, amount, category, note, date) 
        VALUES ('$user_id', '$amount', '$category', '$note', '$date')";

if ($conn->query($sql) === TRUE) {
    header("Location: expenses.php"); // redirect to view all expenses
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
