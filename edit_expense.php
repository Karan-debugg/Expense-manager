<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM expenses WHERE id='$id' AND user_id='$user_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Expense not found!";
    exit();
}
$expense = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $note = $_POST['note'];
    $date = $_POST['date'];

    $update = "UPDATE expenses SET amount='$amount', category='$category', note='$note', date='$date' WHERE id='$id' AND user_id='$user_id'";
    if ($conn->query($update) === TRUE) {
        header("Location: expenses.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Expense</title>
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
      background: #007BFF;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover { background: #0056b3; }
  </style>
</head>
<body>
  <h1>Edit Expense</h1>
  <form method="POST">
    <label>Amount:</label>
    <input type="number" step="0.01" name="amount" value="<?php echo $expense['amount']; ?>" required>

    <label>Category:</label>
    <select name="category" required>
      <option <?php if($expense['category']=="Food") echo "selected"; ?>>Food</option>
      <option <?php if($expense['category']=="Transport") echo "selected"; ?>>Transport</option>
      <option <?php if($expense['category']=="Shopping") echo "selected"; ?>>Shopping</option>
      <option <?php if($expense['category']=="Bills") echo "selected"; ?>>Bills</option>
      <option <?php if($expense['category']=="Other") echo "selected"; ?>>Other</option>
    </select>

    <label>Note:</label>
    <textarea name="note"><?php echo $expense['note']; ?></textarea>

    <label>Date:</label>
    <input type="date" name="date" value="<?php echo $expense['date']; ?>" required>

    <button type="submit">Update Expense</button>
  </form>
</body>
</html>
