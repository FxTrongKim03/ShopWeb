<?php
ob_start(); // Start output buffering to prevent headers already sent errors
session_start();
require_once "../config/db_connect.php";

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Validate order ID
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || $_GET['id'] <= 0) {
    header("Location: view_orders.php?error=Invalid order ID");
    exit();
}

$order_id = (int)$_GET['id'];

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {
    // Fetch order details with username
    $stmt = $conn->prepare("
        SELECT o.*, u.username 
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.id = :order_id
    ");
    $stmt->execute([':order_id' => $order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        header("Location: view_orders.php?error=Order not found");
        exit();
    }

    // Fetch order items
    $stmt = $conn->prepare("
        SELECT oi.*, p.name
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = :order_id
    ");
    $stmt->execute([':order_id' => $order_id]);
    $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details #<?php echo htmlspecialchars($order_id); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Order Details #<?php echo htmlspecialchars($order_id); ?></h2>
        <a href="view_orders.php" class="btn btn-primary">Back to Orders</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['id']); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($order['username'] ?? 'Unknown User'); ?></p>
            <p><strong>Created At:</strong> <?php echo htmlspecialchars($order['created_at'] ?? 'N/A'); ?></p>
            <p><strong>Total Amount:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VND</p>
        </div>
    </div>

    <?php if (empty($order_items)): ?>
        <p>No items found for this order.</p>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                foreach ($order_items as $item):
                    $line_total = $item['price'] * $item['quantity'];
                    $grand_total += $line_total;
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> VND</td>
                        <td><?php echo number_format($line_total, 0, ',', '.'); ?> VND</td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Grand Total:</strong></td>
                    <td><strong><?php echo number_format($grand_total, 0, ',', '.'); ?> VND</strong></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php ob_end_flush(); // End output buffering ?>