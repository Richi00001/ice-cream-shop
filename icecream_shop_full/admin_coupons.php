<?php
session_start();
include 'connect.php';

// Ensure admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$msg = null;

// Handle coupon creation
if(isset($_POST['create'])){
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $discount = (float)$_POST['discount'];
    $expiry = mysqli_real_escape_string($conn, $_POST['expiry_date']);

    mysqli_query($conn, "INSERT INTO coupons (code, discount, expiry_date) VALUES ('$code',$discount,'$expiry')");
    $msg = "Coupon created.";
}

// Handle coupon deletion
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM coupons WHERE id=$id");
    $msg = "Coupon deleted.";
}

// Fetch all coupons
$list = mysqli_query($conn, "SELECT * FROM coupons ORDER BY id DESC");

// Example subtotal for demonstration
$example_subtotal = 1000; // Tk
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coupons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Coupons</h1>
    <nav><a href="admin.php" class="btn">Back</a></nav>
</header>

<div class="container">
    <?php if($msg) echo "<p class='notice'>".htmlspecialchars($msg)."</p>"; ?>

    <section>
        <h3>Create Coupon</h3>
        <form method="post" class="flex">
            <input type="text" name="code" placeholder="CODE e.g. ICE20" required>
            <input type="number" name="discount" placeholder="Discount %" step="0.01" required>
            <input type="date" name="expiry_date" required>
            <button type="submit" name="create">Create</button>
        </form>
    </section>

    <section style="margin-top:20px;">
        <h3>All Coupons</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Discount %</th>
                <th>Example Amount (Tk)</th>
                <th>Expiry</th>
                <th>Actions</th>
            </tr>
            <?php while($c = mysqli_fetch_assoc($list)): 
                // Calculate example discount in Tk
                $discount_amount = $example_subtotal * ($c['discount']/100);
            ?>
                <tr>
                    <td><?php echo $c['id']; ?></td>
                    <td><?php echo htmlspecialchars($c['code']); ?></td>
                    <td><?php echo number_format($c['discount'],2); ?>%</td>
                    <td>- <?php echo number_format($discount_amount,2); ?> Tk</td>
                    <td><?php echo htmlspecialchars($c['expiry_date']); ?></td>
                    <td>
                        <a href="?delete=<?php echo $c['id']; ?>" onclick="return confirm('Delete coupon?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        <p style="margin-top:10px; font-size:0.9em; color:#555;">
            *Example discount calculated for a subtotal of <?php echo number_format($example_subtotal,2); ?> Tk
        </p>
    </section>
</div>
</body>
</html>
