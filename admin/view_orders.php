<?php
ob_start(); // Start output buffering to prevent headers already sent errors
session_start();
require_once "../config/db_connect.php";

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch orders with username from users table
try {
    $stmt = $conn->prepare("
        SELECT o.*, u.username 
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
    ");
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-center">Order List</h2>
        <div>
            <a href="dashboard.php" class="btn btn-primary">Home</a>
        </div>
    </div>

    <?php if (empty($orders)): ?>
        <p>No orders found.</p>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['id']); ?></td>
                        <td><?php echo htmlspecialchars($order['username'] ?? 'Unknown User'); ?></td>
                        <td><?php echo htmlspecialchars($order['created_at'] ?? 'N/A'); ?></td>
                        <td>
                            <a href="view_order_items.php?id=<?php echo htmlspecialchars($order['id']); ?>" class="btn btn-info btn-sm">View Details</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>
<?php ob_end_flush(); // End output buffering ?>