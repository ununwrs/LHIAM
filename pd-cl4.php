<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 4;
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
    <title>H&M Ribbed T-shirt</title>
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
                    <option value="XXS">XXS</option>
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
        <div class="store-info">🏪 H&M Store</div>

                <!-- Store Details -->
                <div class="store-details">
            <div>
                <span>📍 Location</span>
                New York, USA
            </div>
            <div>
                <span>⭐ Ratings</span>
                4.3/5 (2.5K reviews)
            </div>
            <div>
                <span>📦 Products</span>
                127 Items
            </div>
            <div>
                <span>👥 Followers</span>
                17K Followers
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="product-details">
            <h3>Product Details</h3><br>
            <p>New Arrival Short, fitted T-shirt in ribbed, printed cotton jersey with flatlock seams for added comfort.</p><br>
            <p>- Polyester is a synthetic fibre made from crude oil (a fossil resource).</p>
            <p>- Cotton is a soft and versatile natural fibre harvested from the cotton plant.</p>
            <p>- Wool is a natural fibre obtained from sheep.</p><br>
            <h3>Care guide</h3>
            <p>- No dry clean</p>
            <p>- Only non-chlorine bleach when needed</p>
            <p>- Medium iron</p>
            <p>- Line dry</p>
            <p>- Do not iron on print</p>
        </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
