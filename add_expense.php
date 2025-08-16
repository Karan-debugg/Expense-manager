<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Expense</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 50px; }
    h1 { text-align: center; }
    form { max-width: 400px; margin: auto; }
    label { display: block; margin-top: 15px; }
    input, select, textarea {
      width: 100%; padding: 10px; margin-top: 5px;
      border: 1px solid #ccc; border-radius: 5px;
    }
    button {
      margin-top: 20px;
      padding: 10px;
      width: 100%;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover { background: #218838; }
  </style>
</head>
<body>
  <h1>Add Expense</h1>
  <form action="save_expense.php" method="POST">
    <label>Amount:</label>
    <input type="number" step="0.01" name="amount" required>

    <label>Category:</label>
    <select name="category" required>
      <option value="Food">Food</option>
      <option value="Transport">Transport</option>
      <option value="Shopping">Shopping</option>
      <option value="Bills">Bills</option>
      <option value="Other">Other</option>
    </select>

    <label>Note:</label>
    <textarea name="note"></textarea>

    <label>Date:</label>
    <input type="date" name="date" required>

    <button type="submit">Save Expense</button>
  </form>
</body>
</html>
