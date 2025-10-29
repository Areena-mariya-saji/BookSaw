<?php
session_start();

// 🔒 Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit();
}

require_once 'includes/db.php';

// Fetch books from database
$stmt = $pdo->query("SELECT * FROM books");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>BookSaw - Home</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        .header {
            background: #000DFF;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header a {
            color: #fff;
            text-decoration: none;
            margin: 0 10px;
            font-weight: bold;
        }

        .header a:hover {
            text-decoration: underline;
        }

        h1 {
            text-align: center;
            margin: 20px 0;
            color: #000DFF;
        }

        .book-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }

        .book-card {
            background: #fff;
            width: 200px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            padding: 15px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .book-card img {
            width: 120px;
            height: 180px;
            object-fit: cover;
            border-radius: 5px;
        }

        .book-card h3 {
            margin: 10px 0 5px;
            font-size: 1.1rem;
            color: #000DFF;
        }

        .book-card p {
            margin: 5px 0;
            font-size: 0.9rem;
        }

        .book-card button {
            margin-top: 10px;
            padding: 8px 15px;
            background: #000DFF;
            color: #fff;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
        }

        .book-card button:hover {
            background: #3333ff;
        }

        @media (max-width: 500px) {
            .book-card {
                width: 150px;
                padding: 10px;
            }

            .book-card img {
                width: 100px;
                height: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</div>
        <div>
            <a href="home.php">Home</a>
            <a href="cart.php">Cart</a>
            <a href="orders.php">My Orders</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <h1>Available Books</h1>

    <div class="book-list">
        <?php if (!empty($books)): ?>
            <?php foreach ($books as $book): ?>
                <div class="book-card">
                    <img src="assets/images/<?= htmlspecialchars($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
                    <h3><?= htmlspecialchars($book['title']) ?></h3>
                    <p>Author: <?= htmlspecialchars($book['author']) ?></p>
                    <p>Price: ₹<?= number_format($book['price'], 2) ?></p>
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                        <button type="submit">Add to Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; width:100%;">No books available right now.</p>
        <?php endif; ?>
    </div>

    <!-- 🧠 JS to prevent cached page showing on Back -->
    <script>
        window.addEventListener("pageshow", function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
