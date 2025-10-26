<?php
session_start();
require_once '../includes/db.php';

// Optional: Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php'); exit();
}

// Handle Add Book with image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];

    // Handle image upload
    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/$imageName");
    }

    $stmt = $pdo->prepare("INSERT INTO books (title, author, price, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $author, $price, $imageName]);
}

// Handle Delete Book
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($book && !empty($book['image']) && file_exists("../assets/images/" . $book['image'])) {
        unlink("../assets/images/" . $book['image']);
    }

    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$id]);
}

// Fetch books
$books = $pdo->query("SELECT * FROM books")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
        h1, h2 { text-align: center; color: #007BFF; text-shadow: 1px 1px #ccc; margin-bottom: 20px; }

        /* Back button */
        .back-btn {
            display: inline-block;
            margin: 15px 0;
            padding: 10px 20px;
            background-color: #555;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .back-btn:hover { background-color: #333; }

        form input, form button {
            margin: 5px 0;
            padding: 8px;
            width: 100%;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        form button {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        form button:hover { background-color: #0056b3; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }
        table th, table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        table th { background-color: #007BFF; color: #fff; }
        table tr:hover { background-color: #f1f1f1; }

        .delete-btn {
            display: inline-block;
            padding: 5px 10px;
            background-color: #dc3545;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .delete-btn:hover { background-color: #a71d2a; }

        table img { max-width: 80px; height: auto; border-radius: 5px; }
    </style>
</head>
<body>

<h1>📚 Manage Books</h1>
<a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

<h2> Add New Book</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit" name="add">Add Book</button>
</form>

<h2> Book List</h2>
<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Price</th>
    <th>Image</th>
    <th>Action</th>
</tr>
<?php foreach ($books as $b): ?>
<tr>
    <td><?= $b['id'] ?></td>
    <td><?= htmlspecialchars($b['title']) ?></td>
    <td><?= htmlspecialchars($b['author']) ?></td>
    <td>₹<?= number_format($b['price'], 2) ?></td>
    <td>
        <?php if (!empty($b['image']) && file_exists("../assets/images/".$b['image'])): ?>
            <img src="../assets/images/<?= $b['image'] ?>" alt="<?= $b['title'] ?>">
        <?php else: ?>
            No image
        <?php endif; ?>
    </td>
    <td><a href="?delete=<?= $b['id'] ?>" class="delete-btn" onclick="return confirm('Delete this book?')">Delete</a></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html> 