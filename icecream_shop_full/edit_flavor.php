<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

$id = (int)$_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM flavors WHERE id=$id"));

if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = (float)$_POST['price']; // Price in Tk

    if($_FILES['image']['name']){
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image);
        $sql = "UPDATE flavors SET name='$name', description='$desc', price='$price', image='$image' WHERE id=$id";
    } else {
        $sql = "UPDATE flavors SET name='$name', description='$desc', price='$price' WHERE id=$id";
    }
    mysqli_query($conn, $sql);
    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Flavor</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Edit Flavor</h2>
  <form method="post" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required>
    <textarea name="description" required><?php echo htmlspecialchars($data['description']); ?></textarea>
    <input type="number" name="price" value="<?php echo number_format($data['price'],2); ?>" step="0.01" placeholder="Price (Tk)" required>
    <input type="file" name="image">
    <img src="images/<?php echo htmlspecialchars($data['image']); ?>" width="120" alt="current">
    <button type="submit" name="submit">Update Flavor</button>
  </form>
  <a href="admin.php" class="btn btn-outline">Back to Dashboard</a>
</div>
</body>
</html>
