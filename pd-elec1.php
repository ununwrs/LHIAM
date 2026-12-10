<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 31;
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
                    <option value="Standard">Standard</option>
                    <option value="OLED">OLED</option>
                    <option value="Lite">Lite</option>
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
    <div class="store-info">🏪 Nintendo Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Gaming Street, Kyoto, Japan
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.8/5 (from 1,000 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            50 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            50 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The Nintendo Switch is a hybrid gaming console that allows you to play at home on a TV or on the go in handheld mode.</p><br>
        <p>- **Screen:** 6.2-inch LCD (Standard model), 7-inch OLED (OLED model), 5.5-inch LCD (Lite model)</p>
        <p>- **Resolution:** 1280 x 720 pixels</p>
        <p>- **Internal Storage:** 32GB (Standard and Lite models), 64GB (OLED model)</p>
        <p>- **Connectivity:** Wi-Fi, Bluetooth 4.1, NFC</p>
        <p>- **Battery Life:** 4.5-9 hours depending on game and usage</p>
        <p>- **Weight:** 297g (Standard), 398g (with Joy-Con attached), 420g (OLED model), 275g (Lite model)</p>
        <p>- **Available Colors:** Gray, Neon Red/Neon Blue, White (OLED model), Yellow, Turquoise, Gray, Coral Pink (Lite model)</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
