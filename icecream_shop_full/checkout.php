<?php include 'connect.php'; 
$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){ header("Location: cart.php"); exit; }

$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Checkout</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="cart.php">Cart</a>
  </nav>
</header>

<div class="container">
  <div class="flex">
    <div style="flex:2;">
      <h3>Billing Details</h3>
      <form method="post" action="place_order.php">
        <input type="text" name="name" placeholder="Full Name" value="<?php echo $user['name'] ?? ''; ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?php echo $user['email'] ?? ''; ?>" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="city" placeholder="City" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <select name="delivery_area" required>
          <option value="">Select Delivery Area</option>
          <option value="Zone A">Zone A (+Tk 100)</option>
          <option value="Zone B">Zone B (+Tk 200)</option>
          <option value="Zone C">Zone C (+Tk 300)</option>
        </select>
        <button type="submit">Place Order</button>
      </form>
    </div>
    <div style="flex:1;">
      <h3>Order Summary</h3>
      <table>
        <tr><th>Item</th><th>Total</th></tr>
        <?php 
        $subtotal=0; 
        foreach($cart as $it){ 
          $line=$it['price']*$it['qty']; 
          $subtotal+=$line; 
        ?>
          <tr>
            <td><?php echo htmlspecialchars($it['name']); ?> × <?php echo (int)$it['qty']; ?></td>
            <td><?php echo number_format($line,2) . " Tk"; ?></td>
          </tr>
        <?php } ?>
        <tr>
          <td><strong>Subtotal</strong></td>
          <td><strong><?php echo number_format($subtotal,2) . " Tk"; ?></strong></td>
        </tr>
        <?php 
          $coupon = $_SESSION['coupon'] ?? null;
          $discount = $coupon ? ($subtotal * ($coupon['discount']/100.0)) : 0;
        ?>
        <?php if($coupon): ?>
          <tr>
            <td>Coupon (<?php echo htmlspecialchars($coupon['code']); ?>)</td>
            <td>- <?php echo number_format($discount,2) . " Tk"; ?></td>
          </tr>
        <?php endif; ?>
        <tr>
          <td>Delivery (area-based)</td>
          <td>Calculated on submit</td>
        </tr>
      </table>
    </div>
  </div>
</div>

<footer>
  <p>&copy; 2025 Ice Cream Shop</p>
</footer>
</body>
</html>
