<?php
session_start();
require_once "../config/db_connect.php";

// Kiểm tra đăng nhập
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Lấy ID đơn hàng từ URL
if (!isset($_GET['order_id'])) {
    header("Location: profile.php"); // hoặc trang khác phù hợp
    exit();
}

$order_id = $_GET['order_id'];

// Lấy thông tin đơn hàng
$stmt = $conn->prepare("
    SELECT oi.*, p.name, p.image_url
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = :order_id
");
$stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
$stmt->execute();
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order details #<?= htmlspecialchars($order_id) ?></title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
<header>
    <h1>Order details #<?= htmlspecialchars($order_id) ?></h1>
    <nav>
        <a href="profile.php">Return to Profile</a>
    </nav>
</header>
<main>
    <?php if (count($order_items) > 0): ?>
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Amount</th>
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
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td>
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="../assets/images/<?= htmlspecialchars($item['image_url']) ?>" width="80">
                            <?php else: ?>
                                No Photo Available
                            <?php endif; ?>
                        </td>
                        <td><?= number_format($item['price'], 0, ',', '.') ?> VND</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($line_total, 0, ',', '.') ?> VND</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3>Total: <?= number_format($grand_total, 0, ',', '.') ?> VND</h3>
    <?php else: ?>
        <p>Order details not found.</p>
    <?php endif; ?>
</main>
</body>
</html>
