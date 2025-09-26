<?php
session_start();
require_once "../config/db_connect.php";

// Kiểm tra quyền admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Kiểm tra ID sản phẩm
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$product_id = $_GET['id'];

// Lấy thông tin sản phẩm
$stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
$stmt->bindParam(":id", $product_id);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: dashboard.php");
    exit();
}

// Xử lý cập nhật sản phẩm
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];

    // Xử lý hình ảnh
    $image_url = $product['image_url'];
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $image_name;
        }
    }

    // Cập nhật sản phẩm
    $stmt = $conn->prepare("UPDATE products SET name = :name, price = :price, amount = :amount, description = :description, image_url = :image_url WHERE id = :id");
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":price", $price);
    $stmt->bindParam(":amount", $amount);
    $stmt->bindParam(":description", $description);
    $stmt->bindParam(":image_url", $image_url);
    $stmt->bindParam(":id", $product_id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../assets/css/admin-add-product.css">
</head>
<body>
    <header>
        <h2>Edit Product</h2>
        <nav>
            <a href="dashboard.php">Home</a>
            <a href="../auth/logout.php">Sign Out</a>
        </nav>
    </header>

    <main>
        <form method="POjjST" enctype="multipart/form-data">
            <label>Name:</label>
            <input type="text" name="product_name" value="<?= htmlspecialchars($product['name']) ?>" required>

            <label>Price:</label>
            <input type="number" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

            <label>Amount:</label>
            <input type="number" name="amount" value="<?= htmlspecialchars($product['amount']) ?>" required>

            <label>Description:</label>
            <textarea name="description" rows="4" cols="50" required><?= htmlspecialchars($product['description']) ?></textarea>

            <label>Image:</label>
            <input type="file" name="image">
            <p>Current Image: <?= htmlspecialchars($product['image_url'] ?: 'None') ?></p>

            <button type="submit">Update</button>
        </form>
        <br>
        <a href="dashboard.php">Return</a>
    </main>
</body>
</html>