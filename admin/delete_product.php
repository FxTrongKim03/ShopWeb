<?php
session_start();
require_once "../config/db_connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Xóa các bản ghi liên quan trong bảng order_items
    $stmt = $conn->prepare("DELETE FROM order_items WHERE product_id = :id");
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    // Xóa sản phẩm khỏi bảng products
    $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
    $stmt->bindParam(":id", $id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit();
?>
