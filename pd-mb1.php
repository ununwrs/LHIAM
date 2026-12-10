<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 41;
        $sql = "SELECT * FROM product WHERE product_id = $product_id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $product_name = $row["name"];
            $product_description = $row["description"];
            $product_price = $row["price"];
            $stock_quantity = $row["stock_quantity"];
            $category = $row["category"];
            $image_url = $row["image_url"];
        } else {
            die("Product not found");
        }
        $conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="product.css">
    <title><?php echo $product_name; ?></title>
</head>
<body>

<div class="container">

    <!-- Product Section -->
    <form action="addtocart.php" method="POST">
    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
    <input type="hidden" name="product_name" value="<?php echo $product_name; ?>">
    <input type="hidden" name="product_price" value="<?php echo $product_price; ?>">

    <div class="product">
        <img src="<?php echo $image_url; ?>" alt="Product Image">
        <div class="product-info"><br>
            <h2><?php echo $product_name; ?></h2><br><br>
            <p class="price"><?php echo number_format($product_price, 2); ?> THB</p>

            <!-- Size Selection -->
            <div class="sizes">
                <label for="size">Size :</label>
                <select id="size" name="size">
                    <option value="128GB">128GB</option>
                    <option value="256GB">256GB</option>
                </select>
            </div>
            <div class="quantity">
                <label for="quantity">Quantity :</label>
                <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $stock_quantity; ?>" value="1">
                <label for="stock">In stock: <?php echo $stock_quantity; ?></label>
            </div>
            <button type="submit" class="add-to-cart">Add to Cart</button>
        </div>
    </div><br>
    </form>
    <!-- Store Name -->
    <div class="store-info">🏪 Official Store</div>

    <!-- Product Details Section -->
    <div class="product-details">
            <h3>Product Details</h3><br>
            <p>The Samsung Galaxy Tab S9 is a premium tablet designed for both productivity and entertainment.</p><br>
            <p>- **Display:** 11.0-inch Dynamic AMOLED 2X, 120Hz refresh rate</p>
            <p>- **Processor:** Qualcomm Snapdragon 8 Gen 2</p>
            <p>- **RAM:** 8GB or 12GB</p>
            <p>- **Storage:** 128GB or 256GB, expandable via microSDXC</p>
            <p>- **Battery:** 8,400mAh with 45W fast charging</p>
            <p>- **Camera:** 13MP rear, 12MP front</p>
            <p>- **Operating System:** Android 13 with One UI 6</p>
            <p>- **Water Resistance:** IP68 rating</p>
            <p>- **Dimensions:** 254.3 x 165.8 x 5.9 mm</p>
            <p>- **Weight:** 498g</p>
            <p>- **Colors Available:** Beige, Graphite</p>
        </div>
</div><br><br>

</body>
</html>

<?php require_once "footer.php"; ?>