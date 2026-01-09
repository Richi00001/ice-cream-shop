<?php
include 'connect.php';
$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){ header("Location: cart.php"); exit; }

$name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
$city = mysqli_real_escape_string($conn, $_POST['city'] ?? '');
$phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
$area = mysqli_real_escape_string($conn, $_POST['delivery_area'] ?? '');

// Delivery fees now in Tk
$delivery_map = ['Zone A'=>100, 'Zone B'=>200, 'Zone C'=>300]; // Tk instead of $
$delivery_fee = $delivery_map[$area] ?? 0;

$subtotal = 0;
foreach($cart as $it){ $subtotal += $it['price']*$it['qty']; }

$discount_percent = isset($_SESSION['coupon']) ? floatval($_SESSION['coupon']['discount']) : 0;
$discount_amount = $subtotal * ($discount_percent/100.0);
$total = max(0, $subtotal - $discount_amount) + $delivery_fee;

$user_id = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : 'NULL';

mysqli_query($conn, "INSERT INTO orders (user_id, customer_name, email, address, city, phone, delivery_area, delivery_fee, subtotal, discount, total, status) VALUES ($user_id, '$name', '$email', '$address', '$city', '$phone', '$area', $delivery_fee, $subtotal, $discount_amount, $total, 'Pending')");
$order_id = mysqli_insert_id($conn);

foreach($cart as $it){
  $fid=(int)$it['id']; $qty=(int)$it['qty']; $price=(float)$it['price'];
  mysqli_query($conn, "INSERT INTO order_items (order_id, flavor_id, quantity, price) VALUES ($order_id, $fid, $qty, $price)");
}

unset($_SESSION['cart']); 
unset($_SESSION['coupon']);

header("Location: order_success.php?id=".$order_id);
exit;
