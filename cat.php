<?php
require_once "header.php";

require_once __DIR__ . '/config.php';
$conn = $connect;
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$sql = "SELECT * FROM product";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Selling Products</title>
    <link rel="stylesheet" href="cat.css">
    <script>
        function searchProducts() {
            let input = document.getElementById("searchInput").value.toLowerCase();
            let products = document.getElementsByClassName("product");

            for (let i = 0; i < products.length; i++) {
                let productName = products[i].getElementsByTagName("h3")[0].innerText.toLowerCase();
                if (productName.includes(input)) {
                    products[i].style.display = "block";  // Show matching products
                } else {
                    products[i].style.display = "none";   // Hide non-matching products
                }
            }
        }
    </script>
</head>
<body>
    <div class="container">
    
    <!-- Search Bar (Search in the Same Page) -->
    <div class="search">
        <input type="text" id="searchInput" onkeyup="searchProducts()" placeholder="Search for products...">
    </div>
    <h1>Categories</h1>
        <div class="categories">
            <a href="cat.php"><button class="category-button active ">All</button></a>
            <a href="clothes.php"><button class="category-button">Clothes</button></a>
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
            if ($row["category"] == 'Clothes'){$cat = 'cl' . $row["product_id"];}
            if ($row["category"] == 'Bags'){$cat = 'ba' . $row["product_id"]-10;}
            if ($row["category"] == 'Watches'){$cat = 'watch' . $row["product_id"]-20;}
            if ($row["category"] == 'Electronics'){$cat = 'elec' . $row["product_id"]-30;}
            if ($row["category"] == 'Mobile'){$cat = 'mb' . $row["product_id"]-40;}
            echo '<a href="pd-' . $cat . '.php">';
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