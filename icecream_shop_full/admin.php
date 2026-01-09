<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }
$result = mysqli_query($conn, "SELECT * FROM flavors");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Ice Cream Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Admin Panel 🍦</h1>
  <nav>
    <a href="add_flavor.php" class="btn">Add New Flavor</a>
    <a href="admin_orders.php" class="btn">Orders</a>
    <a href="admin_coupons.php" class="btn">Coupons</a>
    <a href="admin_messages.php" class="btn">Messages</a>
    <a href="admin_reports.php" class="btn">Reports</a>
    <a href="logout.php" class="btn">Logout</a>
  </nav>
</header>

<section class="container admin-dashboard">
  <h2>Manage Flavors</h2>
  <table>
    <tr>
      <th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Image</th><th>Actions</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)){ ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo htmlspecialchars($row['name']); ?></td>
      <td><?php echo htmlspecialchars($row['description']); ?></td>
      <td><?php echo number_format($row['price'],2) . " Tk"; ?></td> <!-- Changed from $ to Tk -->
      <td><img src="images/<?php echo htmlspecialchars($row['image']); ?>" width="50"></td>
      <td>
        <a href="edit_flavor.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_flavor.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</section>
</body>
</html>
