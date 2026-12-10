<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 39;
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
                <label for="size">Color :</label>
                <select id="size" name="size">
                    <option value="Pink">Pink</option>
                    <option value="Black">Black</option>
                    <option value="Red">Red</option>
                    <option value="White">White</option>
                </select>
            </div> 

            <!-- Quantity Selection -->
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
    <div class="store-info">🏪 JBL Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Audio Avenue, Los Angeles, CA
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.8/5 (from 1,200 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            640 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            15 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The JBL Go 4 is an ultra-portable Bluetooth speaker that delivers clear, loud JBL Pro Sound with rich, punchy bass. Its compact design and integrated loop make it easy to carry, while its IP67 waterproof and dustproof rating ensures durability in various environments. Enjoy up to 7 hours of playtime on a single charge, with the option to extend battery life by up to 2 hours using the Playtime Boost feature. Pair two Go 4 speakers for stereo sound or connect multiple JBL Auracast-enabled speakers for an enhanced audio experience.</p><br>
        <p>- **Dimensions:** 9.4 x 7.8 x 4.2 cm (3.7 x 3.0 x 1.7 inches)</p>
        <p>- **Weight:** 0.19 kg (0.42 lbs)</p>
        <p>- **Battery Life:** Up to 7 hours; extendable by up to 2 hours with Playtime Boost</p>
        <p>- **Charging Time:** Approximately 3 hours</p>
        <p>- **Bluetooth Version:** 5.3</p>
        <p>- **Waterproof and Dustproof Rating:** IP67</p>
        <p>- **Color Options:** Black, Blue, Red, White, Purple, Camo</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
