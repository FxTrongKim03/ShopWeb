<?php
session_start();
require_once "../config/db_connect.php";

// Kiểm tra nếu người dùng chưa đăng nhập, chuyển hướng đến trang đăng nhập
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
    <style>
        .products {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .product {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 15px;
            width: 200px;
            text-align: center;
        }

        .product img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }

        .price {
            font-weight: bold;
            color: orange;
        }

        .add-to-cart {
            margin-top: 10px;
            padding: 8px 12px;
            background-color: orange;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        header {
            background: orange;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            color: white;
        }

        nav a {
            margin: 0 10px;
            color: white;
            text-decoration: none;
        }

        form {
            margin: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="../pages/cart.php">Cart</a>
        <a href="profile.php">Profile</a> 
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
                    $imagePath = "../assets/images/" . htmlspecialchars($row['image_url']);
                    echo "<div class='product'>
                            <img src='$imagePath' alt='" . htmlspecialchars($row['name']) . "' 
                                 onerror=\"this.onerror=null; this.src='../assets/images/user.png';\">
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

            fetch("../pages/add_to_cart.php", {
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
