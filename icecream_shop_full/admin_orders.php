<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Orders</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Orders</h1>
  <nav>
    <a href="admin.php" class="btn">Back</a>
  </nav>
</header>
<div class="container">
  <table>
    <tr><th>ID</th><th>Date</th><th>Customer</th><th>Status</th><th>Total</th><th>Actions</th></tr>
    <?php while($o=mysqli_fetch_assoc($orders)): ?>
      <tr>
        <td>#<?php echo $o['id']; ?></td>
        <td><?php echo htmlspecialchars($o['created_at']); ?></td>
        <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($o['status']); ?></td>
        <td><?php echo number_format($o['total'],2); ?> Tk</td>
        <td>
          <a href="admin_view_order.php?id=<?php echo $o['id']; ?>">View</a> |
          <a href="invoice.php?id=<?php echo $o['id']; ?>" target="_blank">Invoice</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
