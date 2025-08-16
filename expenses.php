<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM expenses WHERE user_id='$user_id' ORDER BY date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Expenses</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 50px; }
    h1 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
    th { background: #007BFF; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
    a.btn {
      padding: 5px 10px; border-radius: 5px;
      text-decoration: none; color: white;
    }
    .edit { background: #ffc107; }
    .edit:hover { background: #e0a800; }
    .delete { background: #dc3545; }
    .delete:hover { background: #c82333; }
    .back { display: inline-block; margin-top: 20px; background: #28a745; }
    .back:hover { background: #218838; }
  </style>
</head>
<body>
  <h1>My Expenses</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>Amount</th>
      <th>Category</th>
      <th>Note</th>
      <th>Date</th>
      <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['amount']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td><?php echo $row['note']; ?></td>
        <td><?php echo $row['date']; ?></td>
        <td>
          <a class="btn edit" href="edit_expense.php?id=<?php echo $row['id']; ?>">Edit</a>
          <a class="btn delete" href="delete_expense.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <div style="text-align:center;">
    <a class="btn back" href="dashboard.php">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
