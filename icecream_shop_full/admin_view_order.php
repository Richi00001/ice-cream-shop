<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ 
    header("Location: admin_login.php"); 
    exit; 
}

$id = (int)($_GET['id'] ?? 0);
$ord = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id=$id"));
$items = mysqli_query($conn, "SELECT oi.*, f.name FROM order_items oi JOIN flavors f ON f.id=oi.flavor_id WHERE order_id=$id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order #<?php echo $id; ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Order #<?php echo $id; ?></h1>
  <nav>
    <a href="admin_orders.php" class="btn">Back</a>
  </nav>
</header>
<div class="container">
  <?php if(!$ord): ?>
    <p>Order not found.</p>
  <?php else: ?>
    <p><strong>Status:</strong> <?php echo htmlspecialchars($ord['status']); ?></p>
    <form method="post" action="admin_update_status.php" class="flex">
      <input type="hidden" name="id" value="<?php echo $id; ?>">
      <select name="status">
        <?php foreach(['Pending','Preparing','On the way','Delivered','Cancelled'] as $s): ?>
          <option value="<?php echo $s; ?>" <?php if($ord['status']==$s) echo 'selected'; ?>><?php echo $s; ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Update Status</button>
    </form>

    <h3>Items</h3>
    <table>
      <tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr>
      <?php while($it=mysqli_fetch_assoc($items)): 
        $line = $it['price'] * $it['quantity']; 
      ?>
        <tr>
          <td><?php echo htmlspecialchars($it['name']); ?></td>
          <td><?php echo (int)$it['quantity']; ?></td>
          <td><?php echo number_format($it['price'],2); ?> Tk</td>
          <td><?php echo number_format($line,2); ?> Tk</td>
        </tr>
      <?php endwhile; ?>
    </table>

    <h4>Subtotal: <?php echo number_format($ord['subtotal'],2); ?> Tk</h4>
    <h4>Discount: -<?php echo number_format($ord['discount'],2); ?> Tk</h4>
    <h4>Delivery: <?php echo number_format($ord['delivery_fee'],2); ?> Tk</h4>
    <h3>Total: <?php echo number_format($ord['total'],2); ?> Tk</h3>

  <?php endif; ?>
</div>
</body>
</html>
