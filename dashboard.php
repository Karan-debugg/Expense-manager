<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config.php';
$user_id = $_SESSION['user_id'];
$username = $_SESSION['name'] ?? "User"; // fetch name from session

// Total expenses overall
$sql_total = "SELECT SUM(amount) as total FROM expenses WHERE user_id='$user_id'";
$total = $conn->query($sql_total)->fetch_assoc()['total'] ?? 0;

// Total expenses this month
$current_month = date("Y-m");
$sql_month = "SELECT SUM(amount) as month_total 
              FROM expenses 
              WHERE user_id='$user_id' 
              AND DATE_FORMAT(date, '%Y-%m') = '$current_month'";
$month_total = $conn->query($sql_month)->fetch_assoc()['month_total'] ?? 0;

// Category-wise breakdown
$sql_cat = "SELECT category, SUM(amount) as total 
            FROM expenses 
            WHERE user_id='$user_id' 
            GROUP BY category";
$cat_result = $conn->query($sql_cat);

$categories = [];
$values = [];
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row['category'];
    $values[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Expense Manager</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: Arial, sans-serif; margin: 50px; background: #f9f9f9; }
    h1 { text-align: center; }
    .cards { display: flex; justify-content: center; gap: 20px; margin: 30px 0; }
    .card {
      background: white; padding: 20px; border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: center; width: 200px;
    }
    .links { text-align: center; margin-top: 30px; }
    .links a {
      padding: 10px 20px; margin: 5px; border-radius: 5px;
      text-decoration: none; color: white;
      background: #007bff;
    }
    .links a:hover { background: #0056b3; }
    canvas { display: block; max-width: 600px; margin: 30px auto; }
  </style>
</head>
<body>
  <h1>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h1>

  <div class="cards">
    <div class="card">
      <h2>₹<?php echo number_format($total, 2); ?></h2>
      <p>Total Spent (All Time)</p>
    </div>
    <div class="card">
      <h2>₹<?php echo number_format($month_total, 2); ?></h2>
      <p>Total Spent (This Month)</p>
    </div>
  </div>

  <h2 style="text-align:center;">Category-wise Breakdown</h2>
  <canvas id="categoryChart"></canvas>

  <div class="links">
    <a href="add_expense.php">➕ Add Expense</a>
    <a href="expenses.php">📋 View Expenses</a>
    <a href="delete_expense.php">❌ Delete Expense</a>
    <a href="logout.php">🚪 Logout</a>
  </div>

  <script>
    const ctx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: <?php echo json_encode($categories); ?>,
        datasets: [{
          data: <?php echo json_encode($values); ?>,
          backgroundColor: ['#007bff','#28a745','#ffc107','#dc3545','#6f42c1','#17a2b8'],
        }]
      }
    });
  </script>
</body>
</html>
