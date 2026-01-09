<?php
include 'connect.php';
if(!isset($_SESSION['user'])){ header("Location: user_login.php"); exit; }
$uid = (int)$_SESSION['user']['id'];
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$uid ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Orders</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>My Orders</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="user_logout.php">Logout</a>
  </nav>
</header>
<div class="container">
  <table>
    <tr><th>ID</th><th>Date</th><th>Status</th><th>Total</th><th>Invoice</th></tr>
    <?php while($o=mysqli_fetch_assoc($orders)): ?>
      <tr>
        <td>#<?php echo $o['id']; ?></td>
        <td><?php echo htmlspecialchars($o['created_at']); ?></td>
        <td><?php echo htmlspecialchars($o['status']); ?></td>
        <td><?php echo number_format($o['total'],2); ?> Tk</td>
        <td><a class="btn btn-outline" href="invoice.php?id=<?php echo $o['id']; ?>">View</a></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
