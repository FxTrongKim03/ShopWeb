<?php
session_start();
require_once "config/db_connect.php";

// Kiểm tra nếu người dùng chưa đăng nhập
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
    <title>Cart</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>

<header>
    <h1>Cart</h1>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="../pages/cart.php">Cart</a>
        <a href="../index.php">Sign Out</a>
    </nav>
</header>

<main>
    <section class="cart">
        <?php
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "<p>Your cart is empty.</p>";
        } else {
            $cart = $_SESSION['cart'];
            $total = 0;

            echo "<table>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Cost</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>";

            foreach ($cart as $product_id => $quantity) {
                $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = :product_id");
                $stmt->bindParam(":product_id", $product_id, PDO::PARAM_INT);
                $stmt->execute();
                $product = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($product) {
                    $subtotal = $product['price'] * $quantity;
                    $total += $subtotal;

                    echo "<tr>
                            <td>" . htmlspecialchars($product['name']) . "</td>
                            <td>
                                <form action='update_cart.php' method='POST'>
                                    <input type='hidden' name='product_id' value='$product_id'>
                                    <input type='number' name='quantity' value='$quantity' min='1'>
                                    <button type='submit'>Update</button>
                                </form>
                            </td>
                            <td>" . number_format($product['price'], 0, ',', '.') . " VND</td>
                            <td>" . number_format($subtotal, 0, ',', '.') . " VND</td>
                            <td>
                                <a href='remove_from_cart.php?id=$product_id'>Delete</a>
                            </td>
                          </tr>";
                }
            }

            echo "<tr>
                    <td colspan='3'><strong>Total:</strong></td>
                    <td><strong>" . number_format($total, 0, ',', '.') . " VND</strong></td>
                    <td></td>
                  </tr>
                </table>";

            echo "<form action='checkout.php' method='POST'>
                    <button type='submit' name='checkout'>Pay</button>
                  </form>";
        }
        ?>
    </section>

    <!-- Nút quay lại cửa hàng -->
    <div class="back-to-store">
        <a href="../dashboard.php" class="btn">⬅ Return to shop</a>
    </div>
</main>

</body>
</html>
