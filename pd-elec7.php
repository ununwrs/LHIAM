<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 37;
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
                    <option value="Normal">Normal</option>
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
    <div class="store-info">🏪 Dyson Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Innovation Drive, Malmesbury, United Kingdom
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.6/5 (from 2,345 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            350 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            10 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The Dyson AM07 Bladeless Tower Fan utilizes Air Multiplier™ technology to create a powerful stream of uninterrupted airflow without fast-spinning blades, making it safe and easy to clean. Its sleek design and quiet operation make it ideal for any home or office setting.</p><br>
        <p>- **Airflow Technology:** Air Multiplier™ technology for smooth, powerful airflow.</p>
        <p>- **Noise Level:** Engineered to be quieter than previous models.</p>
        <p>- **Oscillation Control:** One-touch oscillation for direct airflow where needed.</p>
        <p>- **Remote Control:** Includes a curved and magnetized remote for easy storage.</p>
        <p>- **Sleep Timer:** Programmable sleep timer with preset intervals ranging from 15 minutes to 9 hours.</p>
        <p>- **Dimensions:** 39.6 x 7.5 x 4.3 inches (H x W x D).</p>
        <p>- **Weight:** 6.3 pounds.</p>
        <p>- **Color:** Iron/Blue.</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
