<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>🛒 Your Cart</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="checkout.php">Checkout</a>
  </nav>
</header>

<div class="container">
  <?php $cart = $_SESSION['cart'] ?? []; if(empty($cart)): ?>
    <p>Your cart is empty. <a href="menu.php">Shop now</a></p>
  <?php else: 
    $subtotal = 0;
  ?>
  <form method="post" action="update_cart.php">
    <table>
      <tr><th>Item</th><th>Price</th><th>Qty</th><th>Total</th><th>Remove</th></tr>
      <?php foreach($cart as $id=>$item): 
        $line = $item['price'] * $item['qty']; $subtotal += $line; ?>
        <tr>
          <td class="flex" style="align-items:center;">
            <img src="images/<?php echo htmlspecialchars($item['image']); ?>" width="60" style="border-radius:8px;">
            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
          </td>
          <td><?php echo number_format($item['price'],2) . " Tk"; ?></td>
          <td><input type="number" name="qty[<?php echo $id; ?>]" value="<?php echo (int)$item['qty']; ?>" min="1" style="max-width:80px;"></td>
          <td><?php echo number_format($line,2) . " Tk"; ?></td>
          <td><input type="checkbox" name="remove[]" value="<?php echo $id; ?>"></td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="3" class="right"><strong>Subtotal</strong></td>
        <td colspan="2"><strong><?php echo number_format($subtotal,2) . " Tk"; ?></strong></td>
      </tr>
    </table>
    <div class="flex" style="justify-content:space-between; margin-top:10px;">
      <div>
        <form method="post" action="apply_coupon.php">
          <input type="text" name="code" placeholder="Coupon code">
          <button type="submit">Apply</button>
        </form>
        <?php if(isset($_SESSION['coupon'])): $c=$_SESSION['coupon']; ?>
          <p class="notice">Applied coupon: <strong><?php echo htmlspecialchars($c['code']); ?></strong> (<?php echo $c['discount']; ?>% off)</p>
        <?php endif; ?>
      </div>
      <div>
        <button type="submit">Update Cart</button>
        <a class="btn" href="checkout.php">Proceed to Checkout</a>
      </div>
    </div>
  </form>
  <?php endif; ?>
</div>

<footer>
  <p>&copy; 2025 Ice Cream Shop</p>
</footer>
</body>
</html>
