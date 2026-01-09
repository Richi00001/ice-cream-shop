<?php
include 'connect.php';
session_start();

$base_id = (int)($_POST['base'] ?? 0);
$container = $_POST['container'] ?? 'Cup';
$toppings = $_POST['toppings'] ?? [];
$qty = max(1, (int)($_POST['qty'] ?? 1));

// Fetch base flavor
$base = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM flavors WHERE id=$base_id"));
if(!$base){ header("Location: builder.php"); exit; }

// Container fees in Tk
$container_fee = 0;
if($container === 'Cone') $container_fee = 50;       // Tk
if($container === 'Waffle Cone') $container_fee = 100; // Tk

// Topping fees in Tk (50 Tk each)
$top_count = count($toppings);
$top_fee = 50 * $top_count;

// Build name
$name = "Custom: ".$base['name']." + ".($top_count>0 ? implode(", ", $toppings) : "No toppings")." in $container";

// Unit price in Tk
$unit_price = $base['price'] + $container_fee + $top_fee;

// Add to cart
if(!isset($_SESSION['cart'])) $_SESSION['cart']=[];
$key = "CUST".time().rand(100,999);
$_SESSION['cart'][$key] = [
    'id'=>$base['id'],
    'name'=>$name,
    'price'=>$unit_price,
    'image'=>$base['image'],
    'qty'=>$qty
];

header("Location: cart.php");
exit;
