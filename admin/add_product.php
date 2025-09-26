<?php
session_start();
require_once "../config/db_connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];

    $image_url = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $image_name;
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, price, amount, description, image_url) VALUES (:name, :price, :amount, :description, :image_url)");
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":price", $price);
    $stmt->bindParam(":amount", $amount);
    $stmt->bindParam(":description", $description);
    $stmt->bindParam(":image_url", $image_url);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add product</title>
    <link rel="stylesheet" href="../assets/css/admin-add-product.css">
</head>
<body>
    <header>
        <h2>Add Product</h2>
        <nav>
            <a href="<?php echo ($_SESSION['role'] === 'admin') ? 'dashboard.php' : '../index.php'; ?>">Home</a>
            <a href="../auth/logout.php">Sign Out</a>
        </nav>
    </header>

    <main>
        <form method="POST" enctype="multipart/form-data">
            <label>Name:</label>
            <input type="text" name="product_name" required>

            <label>Price:</label>
            <input type="number" name="price" required>

            <label>Amount:</label>
            <input type="number" name="amount" required>

            <label>Description:</label>
            <textarea name="description" rows="4" cols="50" required></textarea>

            <label>Image:</label>
            <input type="file" name="image">

            <button type="submit">Submit</button>
        </form>
        <br>
        <a href="dashboard.php">Return</a>
    </main>
</body>
</html>