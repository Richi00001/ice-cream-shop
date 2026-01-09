<?php
include 'connect.php';
$msg = null;

if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $exists = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if(mysqli_num_rows($exists)>0){
        $msg = "Email already registered.";
    } else {
        mysqli_query($conn, "INSERT INTO users (name, email, password) VALUES ('$name','$email','$password')");
        $msg = "Registration successful. You can login now.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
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
  <h2>Create Account</h2>
  <?php if($msg) echo "<p class='notice'>$msg</p>"; ?>
  <form method="post">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Register</button>
  </form>
  <p>Already have an account? <a href="user_login.php">Login</a></p>
</div>
</body>
</html>
