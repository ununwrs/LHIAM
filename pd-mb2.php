<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 42;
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
    <div class="store-info">🏪 Samsung Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Tech Avenue, Seoul, South Korea
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.8/5 (from 1,000 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            533 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            50 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The Samsung Galaxy A55 5G is a mid-range smartphone that offers a premium feel with a sleek design and impressive camera quality. It features a 6.6-inch Super AMOLED display, an octa-core processor, and a 5,000mAh battery that provides long-lasting usage. The device also supports 5G connectivity, ensuring fast and reliable internet speeds.</p><br>
        <p>- **Display:** 6.6-inch Super AMOLED, 120Hz refresh rate</p>
        <p>- **Processor:** Exynos 1480</p>
        <p>- **RAM:** 8GB or 12GB</p>
        <p>- **Storage:** 128GB or 256GB</p>
        <p>- **Battery:** 5,000mAh</p>
        <p>- **Camera:** Triple-camera setup with 50MP main sensor</p>
        <p>- **Operating System:** Android 14</p>
        <p>- **Water Resistance:** IP67 rating</p>
        <p>- **Dimensions:** 161.1 x 77.4 x 8.2 mm</p>
        <p>- **Weight:** 213g</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
