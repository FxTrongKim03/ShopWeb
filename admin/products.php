<?php
session_start();
require_once "../config/db_connect.php";

// Kiểm tra quyền admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Lấy danh sách sản phẩm
$stmt = $conn->prepare("SELECT * FROM products");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-center">Product Management</h2>
        <div>
            <a href="../index.php" class="btn btn-primary">Home</a>
            <a href="view_orders.php" class="btn btn-info">View Orders</a> <!-- Nút xem đơn hàng -->
        </div>
    </div>

    <a href="add_product.php" class="btn btn-success mb-3">Add product</a>

    <table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th> <!-- Thêm mô tả -->
            <th>Price</th>
            <th>Amount</th> <!-- Ghi rõ hơn -->
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['id'] ?></td>
                <td><?= htmlspecialchars($product['name']) ?></td>
                <td><?= nl2br(htmlspecialchars($product['description'])) ?></td> <!-- Hiển thị mô tả -->
                <td><?= number_format($product['price']) ?> VNĐ</td>
                <td><?= $product['amount'] ?></td>
                <td>
                    <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_product.php?id=<?= $product['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
