<?php
session_start();
require_once 'includes/db.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo "<p style='text-align:center; margin-top:50px;'>Login required. <a href='login.php'>Login here</a></p>";
    exit();
}

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    echo "<p style='text-align:center; margin-top:50px;'>Your cart is empty. <a href='home.php'>Go back to Home</a></p>";
    exit();
}

// Get address
$address = trim($_POST['address'] ?? '');
if (empty($address)) {
    echo "<p style='text-align:center; margin-top:50px;'>Address is required. <a href='cart.php'>Go back to Cart</a></p>";
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $book_id => $qty) {
    $stmt = $pdo->prepare("SELECT price FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    $total += $book['price'] * $qty;
}

// Insert order
$stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status, address, created_at) VALUES (?, ?, 'Pending', ?, NOW())");
$stmt->execute([$user_id, $total, $address]);

// Optionally, save order items in another table (if you have an order_items table)
// foreach ($_SESSION['cart'] as $book_id => $qty) {
//     $stmt = $pdo->prepare("INSERT INTO order_items (order_id, book_id, quantity) VALUES (?, ?, ?)");
//     $stmt->execute([$pdo->lastInsertId(), $book_id, $qty]);
// }

// Clear cart
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Placed - BookSaw</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; text-align: center; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: inline-block; margin-top: 50px; }
        h1 { color: #28a745; margin-bottom: 20px; }
        p { font-size: 16px; margin: 10px 0; }
        a { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 5px; transition: background 0.3s; }
        a:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h1>🎉 Order Placed Successfully!</h1>
    <p><strong>Total:</strong> ₹<?= number_format($total,2) ?></p>
    <p><strong>Delivery Address:</strong> <?= htmlspecialchars($address) ?></p>
    <a href="home.php">Back to Home</a>
</div>

</body>
</html>
