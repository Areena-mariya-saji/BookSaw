<?php
require_once '../includes/db.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $order_id = $_POST['order_id'];
 $new_status = $_POST['status'];

 $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
 $stmt->execute([$new_status, $order_id]);
}

// Fetch all orders
$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
 <title>Admin: Orders</title>
 <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
 <h1>Admin: View & Update Orders 📦</h1>
 <table border="1" cellpadding="10">
   <tr>
     <th>Order ID</th>
     <th>User ID</th>
     <th>Total</th>
     <th>Status</th>
     <th>Date</th>
     <th>Update</th>
   </tr>
   <?php foreach ($orders as $order): ?>
     <tr>
       <td><?= $order['id'] ?></td>
       <td><?= $order['user_id'] ?></td>
       <td>₹<?= $order['total'] ?></td>
       <td><?= $order['status'] ?></td>
       <td><?= $order['created_at'] ?></td>
       <td>         <form method="POST">
           <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
           <select name="status">
             <option value="Pending" <?= $order['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
             <option value="Shipped" <?= $order['status'] === 'Shipped' ? 'selected' : '' ?>>Shipped</option>
             <option value="Delivered" <?= $order['status'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>
           </select>
           <button type="submit">Update</button>
         </form>
       </td>
     </tr>
   <?php endforeach; ?>
 </table>
</body>
</html>
