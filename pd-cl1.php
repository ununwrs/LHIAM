<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 1;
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
    <title>Adidas</title>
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
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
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
        <div class="store-info">🏪 STUSSY Store</div>

                <!-- Store Details -->
                <div class="store-details">
            <div>
                <span>📍 Location</span>
                New York, USA
            </div>
            <div>
                <span>⭐ Ratings</span>
                4.8/5 (1.2K reviews)
            </div>
            <div>
                <span>📦 Products</span>
                77 Items
            </div>
            <div>
                <span>👥 Followers</span>
                12K Followers
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="product-details">
            <h3>Product Details</h3><br>
            <p>fluorescent yellow cotton blend jersey texture logo print to the front logo print to the rear crew neck long sleeves ribbed cuffs and hem</p><br>
            <p>- Flat Shipping Fee varies depending on the size & weight</p>
            <p>- Delivery time: 2-7 days</p>
            <p>- Delivery time (DHL Express): 3-7 days</p>
            <p>- Delivery time (UPS Express Saver): 3-7 days</p>
            <p>- Price shown has included all tax and duties</p>
            <p>- Returns can be made within seven days of delivery. Exclusions apply.See our return guidelines for more details.</p>
            <p>- Free return & exchange</p>
        </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
