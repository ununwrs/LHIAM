<?php
require_once "header.php";

require_once __DIR__ . '/config.php';
$conn = $connect;
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ดึงข้อมูลสินค้าจากตาราง product
$sql = "SELECT * FROM product WHERE category= 'clothes'";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Selling Products</title>
    <link rel="stylesheet" href="cat.css">
</head>
<body>
    <div class="container">
    <h1>Categories</h1>
        <div class="categories">
            <a href="cat.php"><button class="category-button">All</button></a>
            <a href="clothes.php"><button class="category-button active ">Clothes</button></a>
            <a href="bag.php"><button class="category-button">Bags</button></a>
            <a href="watches.php"><button class="category-button">Watches & Glasses</button></a>
            <a href="electro.php"><button class="category-button">Electronics</button></a>
            <a href="mobile.php"><button class="category-button">Mobile & Tablets</button></a>
        </div>
    <section class="featured-products">
    <div class="new-arrivals">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<a href="pd-cl' . $row["product_id"] . '.php">';
            echo '<div class="product">';
            echo '<img src="' . $row["image_url"] . '" alt="' . $row["name"] . '">';
            echo '<h3>' . $row["name"] . '</h3>';
            echo '<p>Price : ' . $row["price"] . ' THB</p>';
            echo '</div>';
            echo '</a>';
        }
    } else {
        echo "<p>No products found in this category.</p>";
    }
    ?>
    </div>

<?php
$conn->close();
?>
    </section>
    </div>
</body>
</html>

<?php require_once"footer.php" ?>