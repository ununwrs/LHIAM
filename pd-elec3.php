<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 33;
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
                    <option value="4.2L">4.2 Liters</option>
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
    <div class="store-info">🏪 TEFAL Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Kitchen Avenue, Paris, France
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.7/5 (from 600 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            865 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            15 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The TEFAL Oil-Free Fryer 2 IN 1 Model EY505D66 allows you to fry, grill, and bake food with little to no oil, providing healthier meals with great taste.</p><br>
        <p>- **Capacity:** 4.2 Liters, suitable for family use.</p>
        <p>- **Power Consumption:** 1400 Watts.</p>
        <p>- **Technology:** Hot air circulation for even cooking.</p>
        <p>- **Cooking Modes:** Frying, grilling, roasting, baking.</p>
        <p>- **Temperature Range:** 80°C - 200°C.</p>
        <p>- **Timer:** Up to 60 minutes with auto shut-off.</p>
        <p>- **Non-Stick Basket:** Easy to clean and dishwasher safe.</p>
        <p>- **Color:** Stainless steel with black finish.</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
