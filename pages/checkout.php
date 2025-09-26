<?php
ob_start(); // Start output buffering
session_start();
require_once "../config/db_connect.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
try {
    $stmt = $conn->prepare("
        SELECT p.id AS product_id, p.price, p.amount AS stock, c.quantity 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = :user_id
    ");
    $stmt->execute([':user_id' => $user_id]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($cartItems)) {
        header("Location: cart.php?error=Your shopping cart is empty");
        exit();
    }

    // Check stock availability
    foreach ($cartItems as $item) {
        if ($item['quantity'] > $item['stock']) {
            header("Location: cart.php?error=Insufficient stock for product ID " . $item['product_id']);
            exit();
        }
    }

    // Begin transaction
    $conn->beginTransaction();

    // Create new order
    $total_amount = 0;
    foreach ($cartItems as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (:user_id, :total_amount)");
    $stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);
    $stmt->bindParam(":total_amount", $total_amount, PDO::PARAM_STR);
    $stmt->execute();
    $order_id = $conn->lastInsertId();

    // Add order items
    foreach ($cartItems as $item) {
        $stmt = $conn->prepare("
            INSERT INTO order_items (order_id, product_id, quantity, price) 
            VALUES (:order_id, :product_id, :quantity, :price)
        ");
        $stmt->bindParam(":order_id", $order_id, PDO::PARAM_INT);
        $stmt->bindParam(":product_id", $item['product_id'], PDO::PARAM_INT);
        $stmt->bindParam(":quantity", $item['quantity'], PDO::PARAM_INT);
        $stmt->bindParam(":price", $item['price'], PDO::PARAM_STR);
        $stmt->execute();

        // Update product stock
        $stmt = $conn->prepare("UPDATE products SET amount = amount - :quantity WHERE id = :product_id");
        $stmt->bindParam(":quantity", $item['quantity'], PDO::PARAM_INT);
        $stmt->bindParam(":product_id", $item['product_id'], PDO::PARAM_INT);
        $stmt->execute();
    }

    // Clear cart
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = :user_id");
    $stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);
    $stmt->execute();

    // Commit transaction
    $conn->commit();

    // Redirect to dashboard with success message
    header("Location: ../user/dashboard.php?order_success=1");
    exit();
} catch (PDOException $e) {
    $conn->rollBack();
    header("Location: cart.php?error=Checkout failed: " . urlencode($e->getMessage()));
    exit();
}
ob_end_flush(); // End output buffering
?>