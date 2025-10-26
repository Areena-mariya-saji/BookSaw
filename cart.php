<?php
session_start();
require_once 'includes/db.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = $_POST['book_id'] ?? null;
    $action = $_POST['action'] ?? null;

    if ($book_id) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

        if ($action === 'remove') {
            unset($_SESSION['cart'][$book_id]);
        } elseif ($action === 'decrease') {
            $_SESSION['cart'][$book_id]--;
            if ($_SESSION['cart'][$book_id] <= 0) unset($_SESSION['cart'][$book_id]);
        } else {
            $_SESSION['cart'][$book_id] = ($_SESSION['cart'][$book_id] ?? 0) + 1;
        }

        header('Location: cart.php');
        exit();
    }
}

// Fetch cart items
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $book_id => $qty) {
        $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$book_id]);
        $book = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($book) {
            $book['quantity'] = $qty;
            $book['subtotal'] = $qty * $book['price'];
            $total += $book['subtotal'];
            $cart_items[] = $book;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - BookSaw</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
        h1 { text-align: center; margin-bottom: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header a { margin: 0 15px; text-decoration: none; font-weight: bold; color: #333; }
        .header a:hover { color: #007BFF; }

        .cart-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; }
        .cart-card {
            background: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            width: 220px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .cart-card img { width: 100%; height: auto; margin-bottom: 10px; border-radius: 4px; }
        .cart-card button {
            margin: 3px;
            padding: 5px 10px;
            cursor: pointer;
            border: none;
            background-color: #007BFF;
            color: white;
            border-radius: 4px;
            font-size: 14px;
        }
        .cart-card button:hover { background-color: #0056b3; }

        .quantity-controls { display: flex; justify-content: center; margin: 5px 0; flex-wrap: wrap; }

        .checkout-container {
            margin-top: 20px;
            text-align: center;
        }
        .checkout-container input[type="text"], .checkout-container textarea {
            width: 80%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        .checkout-button {
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .checkout-button:hover { background: #1e7e34; }

        @media (max-width: 768px) { .cart-card { width: 45%; } }
        @media (max-width: 480px) { 
            .cart-card { width: 90%; }
            .quantity-controls { flex-direction: column; }
            .quantity-controls button { margin: 5px 0; width: 60px; }
            .checkout-container input, .checkout-container textarea { width: 95%; }
        }
    </style>
</head>
<body>

<h1>🛒 Your Cart</h1>

<div class="header">
    <a href="home.php">Home</a>
    <a href="cart.php">Cart</a>
    <a href="orders.php">My Orders</a>
    <a href="logout.php">Logout</a>
</div>

<?php if (empty($cart_items)): ?>
    <p style="text-align:center; margin-top: 30px;">Your cart is empty. <a href="home.php">Browse books</a></p>
<?php else: ?>
    <div class="cart-container">
        <?php foreach ($cart_items as $item): ?>
            <div class="cart-card">
                <img src="assets/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                <h3><?= htmlspecialchars($item['title']) ?></h3>
                <p>Author: <?= htmlspecialchars($item['author']) ?></p>
                <p>Price: ₹<?= number_format($item['price'],2) ?></p>
                <p>Quantity: <?= $item['quantity'] ?></p>

                <div class="quantity-controls">
                    <form method="POST">
                        <input type="hidden" name="book_id" value="<?= $item['id'] ?>">
                        <button type="submit" name="action" value="decrease">-</button>
                    </form>
                    <form method="POST">
                        <input type="hidden" name="book_id" value="<?= $item['id'] ?>">
                        <button type="submit" name="action" value="add">+</button>
                    </form>
                    <form method="POST">
                        <input type="hidden" name="book_id" value="<?= $item['id'] ?>">
                        <button type="submit" name="action" value="remove">Remove</button>
                    </form>
                </div>

                <p><strong>Subtotal: ₹<?= number_format($item['subtotal'],2) ?></strong></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="checkout-container">
        <p><strong>Total: ₹<?= number_format($total,2) ?></strong></p>
        <form method="POST" action="checkout.php">
            <textarea name="address" placeholder="Enter your delivery address" required rows="3"></textarea><br>
            <button type="submit" class="checkout-button">Proceed to Checkout</button>
        </form>
    </div>
<?php endif; ?>

</body>
</html>
