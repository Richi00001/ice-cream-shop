<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Custom Ice Cream Builder</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Custom Builder</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="cart.php">Cart</a>
  </nav>
</header>

<div class="container">
  <form method="post" action="add_builder_to_cart.php">
    <label>Base Flavor</label>
    <select name="base" required>
      <?php
        $res = mysqli_query($conn, "SELECT * FROM flavors");
        while($f=mysqli_fetch_assoc($res)){
          echo '<option value="'.$f['id'].'" data-price="'.$f['price'].'">'.htmlspecialchars($f['name']).' (Tk '.number_format($f['price'],2).')</option>';
        }
      ?>
    </select>

    <label>Container</label>
    <select name="container" required>
      <option value="Cup" data-fee="0">Cup (Free)</option>
      <option value="Cone" data-fee="50">Cone (+Tk 50)</option>
      <option value="Waffle Cone" data-fee="100">Waffle Cone (+Tk 100)</option>
    </select>

    <label>Toppings (+Tk 50 each)</label>
    <div class="flex">
      <?php foreach(['Sprinkles','Choco Chips','Nuts','Caramel','Marshmallow'] as $t): ?>
        <label><input type="checkbox" name="toppings[]" value="<?php echo $t; ?>"> <?php echo $t; ?></label>
      <?php endforeach; ?>
    </div>

    <label>Quantity</label>
    <input type="number" name="qty" value="1" min="1">

    <button type="submit">Add Custom Ice Cream</button>
  </form>
</div>
</body>
</html>
