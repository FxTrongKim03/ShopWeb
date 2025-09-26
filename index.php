<?php
session_start();
require_once "config/db_connect.php";

// Xử lý tìm kiếm sản phẩm
try {
    $query = "SELECT * FROM products";
    if (!empty($_GET['search'])) {
        $search = "%" . $_GET['search'] . "%";
        $query .= " WHERE name LIKE :search";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':search', $search, PDO::PARAM_STR);
    } else {
        $stmt = $conn->prepare($query);
    }
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p>Query error: " . $e->getMessage() . "</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hina's Store</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo-container">
            <a href="index.php">
                <img src="assets/images/logo.png" alt="Hina's Store Logo" class="logo">
            </a>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="auth/logout.php">Sign Out</a>
            <?php else: ?>
                <a href="auth/login.php">Sign In</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <div class="search-bar">
            <form method="GET">
                <input type="text" name="search" placeholder="Search products..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <section class="products">
            <?php if (empty($products)): ?>
                <p>No products found.</p>
            <?php else: ?>
                <?php foreach ($products as $row): ?>
                    <div class="product">
                        <div class="product-image">
                            <img src="assets/images/<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" 
                                 onerror="this.onerror=null; this.src='assets/images/default-product.png';">
                        </div>
                        <h2><?= htmlspecialchars($row['name']) ?></h2>
                        <p class="description"><?= htmlspecialchars($row['description']) ?></p>
                        <p class="price"><?= number_format($row['price'], 0, ',', '.') ?> VND</p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>© 2025 Hina's Store. All rights reserved.</p>
    </footer>
</body>
</html>