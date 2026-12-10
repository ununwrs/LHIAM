<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 36;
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
                <label for="size">Suitable for Room Size:</label>
                <select id="size" name="size">
                    <option value="78">Up to 78 m²</option>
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
    <div class="store-info">🏪 PHILIPS Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Health Avenue, Amsterdam, Netherlands
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.7/5 (from 850 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            548 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            40 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The PHILIPS Air Purifier 1000i Series is designed to purify rooms up to 78 m², delivering a clean air delivery rate (CADR) of 300 m³/h. It effectively removes 99.97% of particles as small as 0.003 microns, including allergens, bacteria, and viruses.</p><br>
        <p>- **Filtration System:** HEPA, Active Carbon, Pre-filter</p>
        <p>- **Air Quality Sensor:** PM2.5 particle sensor</p>
        <p>- **Noise Level:** 15 dB (Sleep mode) to 50 dB (Turbo mode)</p>
        <p>- **Power Consumption:** 27 W (Max), ≤2 W (Standby)</p>
        <p>- **Dimensions:** 273 x 273 x 486 mm</p>
        <p>- **Weight:** 4.1 kg</p>
        <p>- **Connectivity:** Wi-Fi enabled, compatible with Air+ app for real-time monitoring and control</p>
        <p>- **Color:** White</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
