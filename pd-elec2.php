<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 32;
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
                <label for="size">Capacity :</label>
                <select id="size" name="size">
                    <option value="1L">1.0 Liter</option>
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
    <div class="store-info">🏪 TOSHIBA Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Appliance Avenue, Bangkok, Thailand
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.8/5 (from 500 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            350 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            20 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The TOSHIBA Rice Cooker RC-T10JH(W) is designed for efficient and convenient cooking, featuring a 1.0-liter capacity suitable for small to medium-sized families.</p><br>
        <p>- **Inner Pot Coating:** Healthy Flon non-stick coating for easy cleaning.</p>
        <p>- **Inner Pot Thickness:** 1.0 mm for even heat distribution.</p>
        <p>- **Power Consumption:** 500 Watts for cooking and warming.</p>
        <p>- **Keep Warm Function:** Automatically keeps rice warm for up to 8 hours.</p>
        <p>- **Detachable Inner Lid:** For easy cleaning and maintenance.</p>
        <p>- **Dimensions:** 250 x 240 x 254 mm (WxDxH).</p>
        <p>- **Net Weight:** 1.9 kg.</p>
        <p>- **Color:** White with floral pattern design.</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
