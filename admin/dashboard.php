<?php
session_start();
require_once '../includes/db.php';

// 🚫 Prevent browser caching (strong version)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// 🚫 Session check — ensure admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// ✅ Fetch summary data
$bookCount = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE TRIM(LOWER(status))='pending'")->fetchColumn();
$completedOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE TRIM(LOWER(status))='completed'")->fetchColumn();
$deliveredOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE TRIM(LOWER(status))='delivered'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - BookSaw</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; text-align: center; }
        h1 { margin-bottom: 20px; }

        /* Top navigation buttons */
        .dashboard-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }
        .dashboard-buttons a {
            display: inline-block;
            text-decoration: none;
            background-color: #007BFF;
            color: #fff;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.2s;
        }
        .dashboard-buttons a:hover { background-color: #0056b3; }

        /* Summary cards */
        .dashboard-summary {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .summary-card {
            background: #fff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            min-width: 180px;
        }
        .summary-card h2 { margin: 0; font-size: 2em; color: #007BFF; }
        .summary-card p { margin: 5px 0 0; font-weight: bold; color: #333; }

        /* Color coding for orders */
        .pending h2 { color: #FF4C4C; }      /* Red */
        .completed h2 { color: #28A745; }    /* Green */
        .delivered h2 { color: #FFA500; }    /* Orange */

        @media (max-width: 600px) {
            .dashboard-summary, .dashboard-buttons { flex-direction: column; gap: 15px; }
            .dashboard-buttons a { width: 100%; }
        }
    </style>
</head>
<body>

<h1>Admin Dashboard</h1>

<!-- Top navigation buttons -->
<div class="dashboard-buttons">
    <a href="manage-books.php">Manage Books</a>
    <a href="orders.php">View / Update Orders</a>
    <a href="../logout.php">Logout</a>
</div>

<!-- Summary cards -->
<div class="dashboard-summary">
    <div class="summary-card">
        <h2><?= $bookCount ?></h2>
        <p>Total Books</p>
    </div>
    <div class="summary-card">
        <h2><?= $totalOrders ?></h2>
        <p>Total Orders</p>
    </div>
    <div class="summary-card pending">
        <h2><?= $pendingOrders ?></h2>
        <p>Pending Orders</p>
    </div>
    <div class="summary-card completed">
        <h2><?= $completedOrders ?></h2>
        <p>Completed Orders</p>
    </div>
    <div class="summary-card delivered">
        <h2><?= $deliveredOrders ?></h2>
        <p>Delivered Orders</p>
    </div>
</div>

</body>
</html>
