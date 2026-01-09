<?php
session_start();
include 'connect.php';

$code = $_POST['code'] ?? '';
if($code){
    $res = mysqli_query($conn, "SELECT * FROM coupons WHERE code='$code' AND expiry_date >= CURDATE()");
    if($row = mysqli_fetch_assoc($res)){
        $subtotal = 0;
        foreach($_SESSION['cart'] ?? [] as $item){
            $subtotal += $item['price'] * $item['qty'];
        }
        $_SESSION['coupon'] = [
            'code' => $row['code'],
            'discount' => $row['discount'],
            'discount_amount' => $subtotal * ($row['discount']/100)
        ];
    } else unset($_SESSION['coupon']);
}

header("Location: cart.php");
exit;
?>
