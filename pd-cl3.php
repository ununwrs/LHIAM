<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 3;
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
    <title>Nike Sportswear</title>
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
                        <option value="XS">XS</option>
                        <option value="S">S</option>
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
        <div class="store-info">🏪 NIKE Store</div>

                <!-- Store Details -->
                <div class="store-details">
            <div>
                <span>📍 Location</span>
                New York, USA
            </div>
            <div>
                <span>⭐ Ratings</span>
                4.6/5 (13.2K reviews)
            </div>
            <div>
                <span>📦 Products</span>
                644 Items
            </div>
            <div>
                <span>👥 Followers</span>
                502K Followers
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="product-details">
            <h3>Product Details</h3><br>
            <p>Basics of style, comfort and versatility. This classic hoodie delivers all-day warmth and comfort from soft, yet structured, medium-heavy French terry. Plus, oversized details. (Like an oversized cut and longer ribbed band) they also give you an on-trend look.</p><br>
            <p>- Color shown : Elemental Pink/Elemental Pink</p>
            <p>- Style : FZ7197-699</p>
            <p>- Country/Region of Manufacture : China</p>
        </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
