<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }
$id = (int)($_POST['id'] ?? 0);
$status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'Pending');
mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
header("Location: admin_view_order.php?id=".$id);
exit;
