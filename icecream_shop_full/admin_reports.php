<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

// Simple aggregates
$total_orders = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$total_revenue = mysqli_fetch_row(mysqli_query($conn, "SELECT IFNULL(SUM(total),0) FROM orders"))[0];
$top_flavors = mysqli_query($conn, "SELECT f.name, SUM(oi.quantity) qty FROM order_items oi JOIN flavors f ON f.id=oi.flavor_id GROUP BY f.id ORDER BY qty DESC LIMIT 5");

$data_names=[]; $data_qty=[];
while($r=mysqli_fetch_assoc($top_flavors)){ 
    $data_names[] = $r['name']; 
    $data_qty[] = (int)$r['qty']; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reports</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<header>
  <h1>Reports</h1>
  <nav><a href="admin.php" class="btn">Back</a></nav>
</header>

<div class="container">
  <div class="flex">
    <div class="notice" style="flex:1;"><strong>Total Orders:</strong> <?php echo $total_orders; ?></div>
    <div class="notice" style="flex:1;"><strong>Total Revenue:</strong> <?php echo number_format($total_revenue,2); ?> Tk</div>
  </div>

  <h3>Top 5 Flavors</h3>
  <canvas id="chart1"></canvas>
</div>

<script>
const ctx = document.getElementById('chart1').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($data_names); ?>,
    datasets: [{ 
        label: 'Quantity Sold', 
        data: <?php echo json_encode($data_qty); ?>,
        backgroundColor: 'rgba(75, 192, 192, 0.6)'
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false },
      title: { display: true, text: 'Top 5 Selling Flavors' }
    }
  }
});
</script>
</body>
</html>
