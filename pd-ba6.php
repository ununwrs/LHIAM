<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 16;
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
        <div class="store-info">🏪 Nike Store</div>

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
            <p>This tote bag is as multidimensional as you are. No matter what your fitness journey is, the Nike Gym Tote is made to handle it. Multiple deep pockets line the inside of this bag, both open and zipped for extra security. The front and back features pockets for the small things you want easy access to. And, the size of this tote is deceptive—the sides feature expandable fabric panels for extra space whenever you need it.</p><br>
            <p>- 41cm L x 33cm W x 13cm D (approx.)</p>
            <p>- 28L.</p>
            <p>- 100% polyester.</p>
            <p>- Spot clean.</p>
            <p>- Imported.</p>
            <p>- Colour Shown : Lilac Bloom/Vapour Green/Vapour Green.</p>
            <p>- Sku: DR7217-512.</p>
            <p>- Imported.</p>
            <p>- Imported.</p>
            <p>- Country/Region of Origin: China.</p>


        </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
