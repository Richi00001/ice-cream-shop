<?php include 'connect.php'; 
$id = (int)($_GET['id'] ?? 0);
$ord = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id=$id"));
if(!$ord){ header("Location: index.php"); exit; }
$items = mysqli_query($conn, "SELECT oi.*, f.name FROM order_items oi JOIN flavors f ON f.id=oi.flavor_id WHERE order_id=$id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Placed</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>🎉 Thank you for your order!</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="invoice.php?id=<?php echo $id; ?>">View Invoice</a>
  </nav>
</header>

<div class="container">
  <p>Your order <strong>#<?php echo $id; ?></strong> has been placed successfully.</p>
  <h3>Order Summary</h3>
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
</div>

<footer>
  <p>&copy; 2025 Ice Cream Shop</p>
</footer>
</body>
</html>
