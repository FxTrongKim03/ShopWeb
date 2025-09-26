<?php
session_start();
require_once "../config/db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["product_id"]) && isset($_POST["quantity"])) {
    $product_id = intval($_POST["product_id"]);
    $quantity = intval($_POST["quantity"]);
    $user_id = $_SESSION['user_id'];

    if ($quantity > 0) {
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity) ON DUPLICATE KEY UPDATE quantity = :quantity");
        $stmt->execute([':user_id' => $user_id, ':product_id' => $product_id, ':quantity' => $quantity]);
    } else {
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id");
        $stmt->execute([':user_id' => $user_id, ':product_id' => $product_id]);
    }
}

header("Location: cart.php");
exit();
?>