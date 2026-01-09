<?php
session_start();
include 'connect.php';

if(isset($_POST['flavor_id'])){
    $fid = (int)$_POST['flavor_id'];
    $qty = max(1, (int)$_POST['qty']);

    // Fetch flavor info
    $res = mysqli_query($conn, "SELECT id, name, price, image FROM flavors WHERE id=$fid");
    if($row = mysqli_fetch_assoc($res)){
        if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

        // Ensure price is in Tk (assumes 'price' in DB is Tk)
        $price_tk = (float)$row['price'];

        if(isset($_SESSION['cart'][$fid])){
            $_SESSION['cart'][$fid]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$fid] = [
                'id' => $fid,
                'name' => $row['name'],
                'price' => $price_tk,
                'image' => $row['image'],
                'qty' => $qty
            ];
        }
    }
}

// Redirect to cart
header("Location: cart.php");
exit;
