<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price']; // Price in Tk
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    if($image){
        move_uploaded_file($tmp, "images/".$image);
    }
    mysqli_query($conn, "INSERT INTO flavors (name, description, price, image) VALUES ('$name','$desc','$price','$image')");
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Flavor</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Add New Flavor</h2>
  <form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Flavor Name" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <input type="number" name="price" placeholder="Price (Tk)" step="0.01" required>
    <input type="file" name="image" required>
    <button type="submit" name="submit">Add Flavor</button>
  </form>
  <a href="admin.php" class="btn btn-outline">Back to Dashboard</a>
</div>
</body>
</html>
