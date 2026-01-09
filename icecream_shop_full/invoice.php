<?php
include 'connect.php';
$id = (int)($_GET['id'] ?? 0);
$ord = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id=$id"));
if(!$ord){ die("Invoice not found."); }
$items = mysqli_query($conn, "SELECT oi.*, f.name FROM order_items oi JOIN flavors f ON f.id=oi.flavor_id WHERE order_id=$id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Invoice #<?php echo $id; ?></title>
  <link rel="stylesheet" href="style.css">
  <style>
    .invoice { background:#fff; padding:20px; border-radius:8px; }
    @media print { .no-print { display:none; } }
  </style>
</head>
<body>
<div class="container invoice">
  <h2>Invoice #<?php echo $id; ?></h2>
  <p><strong>Date:</strong> <?php echo htmlspecialchars($ord['created_at']); ?></p>
  <p><strong>Customer:</strong> <?php echo htmlspecialchars($ord['customer_name']); ?> (<?php echo htmlspecialchars($ord['email']); ?>)</p>
  <p><strong>Address:</strong> <?php echo htmlspecialchars($ord['address']." ".$ord['city']); ?> | <strong>Phone:</strong> <?php echo htmlspecialchars($ord['phone']); ?></p>
  <hr>
  <table>
    <tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr>
    <?php $sum=0; while($it=mysqli_fetch_assoc($items)): $line=$it['price']*$it['quantity']; $sum+=$line; ?>
      <tr>
        <td><?php echo htmlspecialchars($it['name']); ?></td>
        <td><?php echo (int)$it['quantity']; ?></td>
        <td><?php echo number_format($it['price'],2) . " Tk"; ?></td>
        <td><?php echo number_format($line,2) . " Tk"; ?></td>
      </tr>
    <?php endwhile; ?>
    <tr><td colspan="3" class="right">Subtotal</td><td><?php echo number_format($ord['subtotal'],2) . " Tk"; ?></td></tr>
    <tr><td colspan="3" class="right">Discount</td><td>- <?php echo number_format($ord['discount'],2) . " Tk"; ?></td></tr>
    <tr><td colspan="3" class="right">Delivery</td><td><?php echo number_format($ord['delivery_fee'],2) . " Tk"; ?></td></tr>
    <tr><td colspan="3" class="right"><strong>Total</strong></td><td><strong><?php echo number_format($ord['total'],2) . " Tk"; ?></strong></td></tr>
  </table>
  <button class="no-print" onclick="window.print()">Print / Save PDF</button>
</div>
</body>
</html>
