<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 35;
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
                    <option value="White">White</option>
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
    <div class="store-info">🏪 SONY Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Electronics Avenue, Tokyo, Japan
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.8/5 (from 1,648 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            1,658 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            30 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The SONY WH-1000XM5 Wireless Noise Canceling Headphones offer industry-leading noise cancellation with two processors controlling eight microphones. They feature a specially designed 30mm driver unit for exceptional sound quality and up to 30 hours of battery life for all-day listening.</p><br>
        <p>- **Driver Unit:** 30mm dynamic drivers</p>
        <p>- **Frequency Response (Bluetooth® Communication):** 20 Hz–20,000 Hz (44.1 kHz Sampling), 20 Hz–40,000 Hz (LDAC 96 kHz Sampling)</p>
        <p>- **Battery Life:** Up to 30 hours with noise canceling on; up to 40 hours with noise canceling off</p>
        <p>- **Charging Time:** Approximately 3.5 hours</p>
        <p>- **Weight:** Approximately 250 grams</p>
        <p>- **Color:** Silver</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
