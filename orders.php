<?php
session_start();
require_once 'includes/db.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) { 
    echo "<p style='text-align:center; margin-top:50px;'>Login required. <a href='login.php'>Login here</a></p>"; 
    exit(); 
}

// Fetch orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders - BookSaw</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
        h1 { text-align: center; margin-bottom: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header a { margin: 0 15px; text-decoration: none; font-weight: bold; color: #333; }
        .header a:hover { color: #007BFF; }

        .orders-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; }
        .order-card {
            background: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            width: 250px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .order-card h3 { margin: 10px 0; }
        .order-card p { margin: 5px 0; font-size: 14px; }
        .status { font-weight: bold; color: #007BFF; }

        @media (max-width: 768px) { .order-card { width: 45%; } }
        @media (max-width: 480px) { .order-card { width: 90%; } }
    </style>
</head>
<body>

<h1>📦 My Orders</h1>

<div class="header">
    <a href="home.php">Home</a>
    <a href="cart.php">Cart</a>
    <a href="orders.php">My Orders</a>
    <a href="logout.php">Logout</a>
</div>

<?php if (empty($orders)): ?>
    <p style="text-align:center; margin-top:30px;">You haven’t placed any orders yet. <a href="home.php">Browse books</a></p>
<?php else: ?>
    <div class="orders-container">
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <h3>Order #<?= $order['id'] ?></h3>
                <p>Total: ₹<?= number_format($order['total'],2) ?></p>
                <p>Status: <span class="status"><?= htmlspecialchars($order['status']) ?></span></p>
                <p>Date: <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</body>
</html>
