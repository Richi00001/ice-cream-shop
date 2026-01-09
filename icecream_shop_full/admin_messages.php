<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }
$res = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Messages</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Contact Messages</h1>
  <nav><a href="admin.php" class="btn">Back</a></nav>
</header>
<div class="container">
  <table>
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th></tr>
    <?php while($m=mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?php echo $m['id']; ?></td>
        <td><?php echo htmlspecialchars($m['name']); ?></td>
        <td><?php echo htmlspecialchars($m['email']); ?></td>
        <td style="text-align:left;"><?php echo nl2br(htmlspecialchars($m['message'])); ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>
