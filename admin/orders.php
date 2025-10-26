<?php
session_start();
require_once '../includes/db.php';

// Ensure admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $order_id]);
}

// Fetch orders with user info
$orders = $pdo->query("
    SELECT o.*, u.name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin: Manage Orders - BookSaw</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
        h1 { text-align: center; margin-bottom: 20px; }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #555;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .back-btn:hover { background: #007BFF; }

        .orders-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .order-card {
            background: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 20px;
            width: 280px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .order-card h3 { margin: 10px 0; font-size: 18px; }
        .order-card p { margin: 5px 0; font-size: 14px; }
        .status { font-weight: bold; color: #007BFF; }

        select, button {
            padding: 5px 8px;
            border-radius: 4px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover { background-color: #218838; }

        @media (max-width: 768px) { .order-card { width: 45%; } }
        @media (max-width: 480px) { .order-card { width: 90%; } }
    </style>
</head>
<body>

<h1>Manage Orders</h1>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

<?php if (empty($orders)): ?>
    <p style="text-align:center; margin-top:30px;">No orders have been placed yet.</p>
<?php else: ?>
    <div class="orders-container">
        <?php foreach ($orders as $o): ?>
            <div class="order-card">
                <h3>Order #<?= $o['id'] ?></h3>
                <p><strong>User:</strong> <?= htmlspecialchars($o['name']) ?> (<?= htmlspecialchars($o['email']) ?>)</p>
                <p><strong>Address:</strong> <?= htmlspecialchars($o['address']) ?></p>
                <p><strong>Total:</strong> ₹<?= number_format($o['total'],2) ?></p>
                <p><strong>Status:</strong> <span class="status"><?= htmlspecialchars($o['status']) ?></span></p>
                <p><strong>Date:</strong> <?= date('d M Y, H:i', strtotime($o['created_at'])) ?></p>

                <form method="POST">
                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                    <select name="status">
                        <option value="Pending" <?= $o['status']=='Pending'?'selected':'' ?>>Pending</option>
                        <option value="Shipped" <?= $o['status']=='Shipped'?'selected':'' ?>>Shipped</option>
                        <option value="Delivered" <?= $o['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                    </select>
                    <button type="submit">Update</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</body>
</html>
