<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 40;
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
                    <option value="One size">One size</option>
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
                123 Innovation Street, Paris, France
            </div>
            <div>
                <span>⭐ Ratings:</span>
                4.7/5 (from 1,500 reviews)
            </div>
            <div>
                <span>📦 Products:</span>
                654 Items
            </div>
            <div>
                <span>👥 Followers:</span>
                12 million+
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="product-details">
            <h3>Product Details</h3><br>
            <p>The TEFAL Mix & Move Portable Blender is designed for on-the-go blending. With a compact and portable design, it's perfect for making smoothies, shakes, and other beverages wherever you are. It features a powerful motor that ensures smooth results, even for tough ingredients. The easy-to-use one-button operation and rechargeable battery make it convenient and efficient for daily use. Take it anywhere with its lightweight and stylish design.</p><br>
            <p>- **Powerful Motor:** Smooth blending for fruits, vegetables, and ice.</p>
            <p>- **Capacity:** 350 ml (12 oz).</p>
            <p>- **Battery Life:** Rechargeable battery with up to 15 uses per charge.</p>
            <p>- **Ease of Use:** One-button operation for simple blending.</p>
            <p>- **Portability:** Compact design with a carry handle for easy transport.</p>
            <p>- **Color Options:** Black, White, Red.</p>
        </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
