<?php
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Disable browser caching
header("Cache-Control: no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booksaw Dashboard</title>
</head>
<body>
    <h1>Booksaw Project Links</h1>
    <ul>
        <li><a href="index.php">Homepage</a></li>
        <li><a href="cart.php">Cart</a></li>
        <li><a href="checkout.php">Checkout</a></li>
        <li><a href="orders.php">User Orders</a></li>
        <li><a href="admin/manage-book.php">Admin: Manage Books</a></li>
        <li><a href="admin/orders.php">Admin: View Orders</a></li>
    </ul>

    <form action="logout.php" method="post">
        <button type="submit">Logout</button>
    </form>
</body>
</html>
