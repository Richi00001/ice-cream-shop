<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Menu - Ice Cream Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>🍦 Ice Cream Shop</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="contact.php">Contact</a>
    <a href="cart.php">Cart <span class="badge"><?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0; ?></span></a>
  </nav>
</header>

<section class="container">
  <h2>Our Full Menu</h2>
  <input type="text" id="search" placeholder="Search flavor...">
  <div class="flavor-list" id="flavors">
    <?php
      $result = mysqli_query($conn, "SELECT * FROM flavors");
      while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="flavor" data-name="'.htmlspecialchars(strtolower($row['name'])).'">';
        echo '<img src="images/'.htmlspecialchars($row['image']).'" alt="'.htmlspecialchars($row['name']).'">';
        echo '<h3>'.htmlspecialchars($row['name']).'</h3>';
        echo '<p>'.htmlspecialchars($row['description']).'</p>';
        echo '<p>Tk '.number_format($row['price'], 2).'</p>'; // Changed from $ to Tk
        echo '<form method="post" action="add_to_cart.php" class="flex">';
        echo '<input type="hidden" name="flavor_id" value="'.(int)$row['id'].'">';
        echo '<input type="number" name="qty" value="1" min="1" style="max-width:100px;">';
        echo '<button type="submit">Add to Cart</button>';
        echo '</form>';
        echo '</div>';
      }
    ?>
  </div>
</section>

<script>
const searchInput = document.getElementById('search');
searchInput.addEventListener('keyup', function(){
  const filter = searchInput.value.toLowerCase();
  document.querySelectorAll('#flavors .flavor').forEach(card => {
    const name = card.dataset.name;
    card.style.display = name.includes(filter) ? '' : 'none';
  });
});
</script>

<footer>
  <p>&copy; 2025 Ice Cream Shop</p>
</footer>
</body>
</html>
