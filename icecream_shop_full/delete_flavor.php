<?php
session_start();
include 'connect.php';
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM flavors WHERE id=$id");
header("Location: admin.php");
exit;
?>
