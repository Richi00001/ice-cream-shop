<?php
session_start();
include 'connect.php';
$msg = null;

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Check if password is exactly 6 digits
    if(!preg_match('/^\d{6}$/', $password)){
        $msg = "Password must be exactly 6 digits.";
    } else {
        $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
        if($row = mysqli_fetch_assoc($res)){
            $_SESSION['user'] = ['id'=>$row['id'], 'name'=>$row['name'], 'email'=>$row['email']];
            header("Location: index.php");
            exit;
        } else {
            $msg = "Invalid credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>🍦 Ice Cream Shop</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="contact.php">Contact</a>
  </nav>
</header>
<div class="container login-form">
  <h2>User Login</h2>
  <?php if($msg) echo "<p class='notice'>$msg</p>"; ?>
  <form method="post">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="6-digit Password" required>
    <button type="submit" name="login">Login</button>
  </form>
  <p>No account? <a href="user_register.php">Register</a></p>
</div>
</body>
</html>
