<?php
include 'connect.php';

if(isset($_POST['qty']) && is_array($_POST['qty'])){
  foreach($_POST['qty'] as $id=>$qty){
    $id=(int)$id; $qty=max(1,(int)$qty);
    if(isset($_SESSION['cart'][$id])){
      $_SESSION['cart'][$id]['qty']=$qty;
    }
  }
}
if(isset($_POST['remove'])){
  foreach($_POST['remove'] as $id){
    $id=(int)$id;
    unset($_SESSION['cart'][$id]);
  }
}
header("Location: cart.php");
exit;
