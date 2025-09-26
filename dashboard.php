<?php
session_start();
require_once "config/db_connect.php";

// Check if user is not logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mystore</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

<header>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="../pages/cart.php">Cart</a>
        <a href="../index.php">Sign Out</a>
    </nav>
</header>

<main>
    <form method="GET">
        <input type="text" name="search" placeholder="Searching product..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit">Search</button>
    </form>

    <section class="products">
        <?php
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

            if ($products) {
                foreach ($products as $row) {
                    echo "<div class='product'>
                            <img src='" . htmlspecialchars($row['image_url']) . "' alt='" . htmlspecialchars($row['name']) . "'>
                            <h2>" . htmlspecialchars($row['name']) . "</h2>
                            <p>" . htmlspecialchars($row['description']) . "</p>
                            <p class='price'>" . number_format($row['price'], 0, ',', '.') . " VND</p>
                            <button class='add-to-cart' data-id='" . $row['id'] . "'>Add to cart</button>
                        </div>";
                }
            } else {
                echo "<p>No products found.</p>";
            }
        } catch (PDOException $e) {
            echo "<p>Query error: " . $e->getMessage() . "</p>";
        }
        ?>
    </section>
</main>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".add-to-cart").forEach(button => {
        button.addEventListener("click", function() {
            let productId = this.getAttribute("data-id");

            fetch("../views/add_to_cart.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "product_id=" + productId
            })
            .then(response => response.json())
            .then(data => alert(data.message))
            .catch(error => console.error("Error:", error));
        });
    });
});
</script>

</body>
</html>
