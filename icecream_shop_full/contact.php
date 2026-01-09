<?php 
include 'connect.php';

$success = null;
if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO messages (name, email, message) VALUES ('$name','$email','$message')");
    $success = "Message sent successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact - Ice Cream Shop</title>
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

<section class="container contact">
  <h2>Contact Us</h2>
  <?php if($success) echo "<p class='notice'>$success</p>"; ?>
  <form method="post">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" placeholder="Your Message" required></textarea>
    <button type="submit" name="submit">Send Message</button>
  </form>
</section>

<footer>
  <p>&copy; 2025 Ice Cream Shop</p>
</footer>
</body>
</html>
