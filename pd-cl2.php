<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 2;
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
    <title>STUSSY</title>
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
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                        <option value="XXL">XXL</option>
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
        <div class="store-info">🏪 Adidas Store</div>

                <!-- Store Details -->
                <div class="store-details">
            <div>
                <span>📍 Location</span>
                New York, USA
            </div>
            <div>
                <span>⭐ Ratings</span>
                4.6/5 (1K reviews)
            </div>
            <div>
                <span>📦 Products</span>
                221 Items
            </div>
            <div>
                <span>👥 Followers</span>
                334K Followers
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="product-details">
            <h3>Product Details</h3><br>
            <p>
A modern t-shirt with a design inspired by '70s sportswear.
Inspired by popular adidas designs from the '70s, this t-shirt is made from soft, lightweight cotton jersey.</p><br>
            <p>- short sleeve</p>
            <p>- 100% cotton single jersey</p>
            <p>- The fabric is soft and light.</p>
            <p>- Adidas joins with the Better Cotton </p>
            <p>- friendly production process.</p>
            <p>- Color: Collegiate Green</p>
            <p>- Product code: ED5956</p>
        </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
