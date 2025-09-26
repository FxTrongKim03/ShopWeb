<?php
session_start();
require_once "../config/db_connect.php";

// Kiểm tra quyền admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Xử lý xóa người dùng
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id AND id != (SELECT id FROM users WHERE username = :admin_username LIMIT 1)");
    $stmt->bindParam(":id", $delete_id);
    $stmt->bindParam(":admin_username", $_SESSION['username']);
    $stmt->execute();
    header("Location: manage_users.php");
    exit();
}

// Lấy danh sách người dùng
$stmt = $conn->prepare("SELECT id, username, role FROM users");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="../assets/css/admin-dashboard.css">
</head>
<body>
    <header>
        <h1>Manage Users</h1>
        <nav>
            <a href="dashboard.php">Home</a>
            <a href="../auth/logout.php">Sign Out</a>
        </nav>
    </header>

    <main>
        <div class="container">
            <h2>User Management</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="4">No users found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                                <td>
                                    <?php if ($user['username'] !== $_SESSION['username']): ?>
                                        <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-edit">Edit</a>
                                        <a href="?delete_id=<?= $user['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                    <?php else: ?>
                                        <span>Admin (Cannot Edit/Delete)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>