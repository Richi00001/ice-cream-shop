<?php
session_start(); // ✅ Start session at the very beginning
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ice Cream Shop</title>
  <!-- ✅ Cache-busting added so CSS always reloads -->
  <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
<header>
  <h1>🍦 Ice Cream Shop</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="contact.php">Contact</a>
    <a href="cart.php">Cart 
      <span class="badge">
        <?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0; ?>
      </span>
    </a>
    <?php if(isset($_SESSION['user'])): ?>
      <a href="profile.php">My Orders</a>
      <a href="user_logout.php">Logout</a>
    <?php else: ?>
      <a href="user_login.php">Login</a>
      <a href="user_register.php">Register</a>
    <?php endif; ?>
    <a href="admin_login.php">Admin</a>
  </nav>
</header>

<section class="hero">
  <div class="container">
    <h2>Welcome to Our Ice Cream Shop!</h2>
    <p>Delicious ice creams waiting for you.</p>
    <a href="menu.php" class="btn">View Full Menu</a>
  </div>
</section>

<section class="container">
  <h2 class="center">Our Flavors</h2>
  <div class="flavor-list">
    <?php
      $result = mysqli_query($conn, "SELECT * FROM flavors LIMIT 3");
      while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="flavor">';
        echo '<img src="images/'.htmlspecialchars($row['image']).'" alt="'.htmlspecialchars($row['name']).'">';
        echo '<h3>'.htmlspecialchars($row['name']).'</h3>';
        echo '<p>'.htmlspecialchars($row['description']).'</p>';
        echo '<p>Tk '.number_format($row['price'], 2).'</p>'; // ✅ Tk instead of $
        echo '<form method="post" action="add_to_cart.php">';
        echo '<input type="hidden" name="flavor_id" value="'.(int)$row['id'].'">';
        echo '<input type="number" name="qty" value="1" min="1">';
        echo '<button type="submit">Add to Cart</button>';
        echo '</form>';
        echo '</div>';
      }
    ?>
  </div>
</section>

<footer>
  <p>&copy; 2025 Ice Cream Shop</p>
</footer>
</body>
</html>
