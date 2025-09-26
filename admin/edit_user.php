<?php
session_start();
require_once "../config/db_connect.php";

// Kiểm tra quyền admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Kiểm tra ID người dùng
if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$user_id = $_GET['id'];

// Lấy thông tin người dùng
$stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = :id");
$stmt->bindParam(":id", $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user['username'] === $_SESSION['username']) {
    header("Location: manage_users.php");
    exit();
}

// Xử lý cập nhật người dùng
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET username = :username, role = :role WHERE id = :id");
    $stmt->bindParam(":username", $username);
    $stmt->bindParam(":role", $role);
    $stmt->bindParam(":id", $user_id);
    $stmt->execute();

    header("Location: manage_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="../assets/css/admin-add-product.css">
</head>
<body>
    <header>
        <h2>Edit User</h2>
        <nav>
            <a href="dashboard.php">Home</a>
            <a href="../auth/logout.php">Sign Out</a>
        </nav>
    </header>

    <main>
        <form method="POST">
            <label>Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

            <label>Role:</label>
            <select name="role" required>
                <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                <option value="shop_owner" <?= $user['role'] === 'shop_owner' ? 'selected' : '' ?>>Shop Owner</option>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>

            <button type="submit">Update</button>
        </form>
        <br>
        <a href="manage_users.php">Return</a>
    </main>
</body>
</html>