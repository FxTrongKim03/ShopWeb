<?php
session_start();
require_once "../config/db_connect.php";

// Kiểm tra nếu người dùng chưa đăng nhập
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Lấy thông tin người dùng
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
$stmt->bindParam(':username', $username, PDO::PARAM_STR);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$user_id = $user['id'] ?? 0;

// Xử lý xoá đơn hàng nếu có yêu cầu POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order_id'])) {
    $order_id_to_delete = $_POST['delete_order_id'];

    // Kiểm tra đơn hàng thuộc về user
    $stmt = $conn->prepare("SELECT id FROM orders WHERE id = :order_id AND user_id = :user_id");
    $stmt->execute([
        ':order_id' => $order_id_to_delete,
        ':user_id' => $user_id
    ]);

    if ($stmt->fetch()) {
        // Xoá các mục trong order_items trước
        $conn->prepare("DELETE FROM order_items WHERE order_id = :order_id")
             ->execute([':order_id' => $order_id_to_delete]);

        // Xoá đơn hàng
        $conn->prepare("DELETE FROM orders WHERE id = :order_id")
             ->execute([':order_id' => $order_id_to_delete]);

        echo "<script>alert('The order has been deleted.'); window.location.href = 'profile.php';</script>";
        exit;
    } else {
        echo "<script>alert('Order not found or you do not have permission to delete.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<header>
    <h1>User profile: <?= htmlspecialchars($username) ?></h1>
    <nav>
        <a href="dashboard.php">Return to home</a>
    </nav>
</header>
<main>
    <h2>Order list</h2>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Create at</th>
                <th>Total</th>
                <th>Detail</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($orders) {
            foreach ($orders as $order) {
                $order_id = $order['id'];

                // Tính tổng tiền từ order_items
                $stmt2 = $conn->prepare("SELECT SUM(price * quantity) AS total_amount FROM order_items WHERE order_id = :order_id");
                $stmt2->bindParam(':order_id', $order_id, PDO::PARAM_INT);
                $stmt2->execute();
                $total = $stmt2->fetch(PDO::FETCH_ASSOC);
                $total_amount = $total['total_amount'] ?? 0;

                echo "<tr>
                        <td>{$order['id']}</td>
                        <td>{$order['created_at']}</td>
                        <td>" . number_format($total_amount, 0, ',', '.') . " VND</td>
                        <td><a href='order_detail.php?order_id={$order['id']}'>View detail</a></td>
                        <td>
                            <form method='POST' onsubmit=\"return confirm('Are you sure you want to delete this order?');\">
                                <input type='hidden' name='delete_order_id' value='{$order['id']}'>
                                <button type='submit'>Delete</button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No orders.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</main>
</body>
</html>
