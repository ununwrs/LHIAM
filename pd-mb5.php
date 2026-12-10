<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 45;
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
    <title><?php echo $product_name; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 1200px;
            padding: 20px;
            background-color: #f5f5f5;
            justify-self: center;
        }
        .store-info {
            text-align: center;
            background: #007bff;
            color: white;
            padding: 10px;
            font-size: 20px;
            font-weight: bold;
            border-radius: 10px;
        }
        .product {
            display: flex;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .product img {
            width: 300px;
            border-radius: 10px;
        }
        .product-info {
            margin-left: 20px;
            flex: 1;
        }
        .product-info h2 {
            margin: 0;
        }
        .sizes {
            margin: 10px 0;
        }
        .sizes select {
            padding: 5px;
            font-size: 16px;
        }
        .price {
            font-size: 24px;
            color: #d9534f;
            margin: 10px 0;
        }
        .quantity {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
        }
        .quantity input {
            width: 50px;
            padding: 5px;
            text-align: center;
        }
        .add-to-cart {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }
        .add-to-cart:hover {
            background: #218838;
        }
        .product-details {
            margin-top: 20px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .store-details {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .store-details div {
            text-align: center;
        }
        .store-details span {
            font-weight: bold;
            display: block;
        }
        p{
            margin-top: 10px;
        }
    </style>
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
                    <option value="64GB">64GB</option>
                    <option value="256GB">256GB</option>
                    <option value="512GB">512GB</option>
                </select>
                <div class="quantity">
                <label for="quantity">Quantity :</label>
                <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $stock_quantity; ?>" value="1">
                <label for="stock">In stock: <?php echo $stock_quantity; ?></label>
                </div>
            </div>
            <button type="submit" class="add-to-cart">Add to Cart</button>
        </div>
    </div><br>
    </form>
    <!-- Store Name -->
    <div class="store-info">🏪 Apple Official Store</div>

    <!-- Store Details -->
    <div class="store-details">
        <div>
            <span>📍 Location:</span>
            123 Tech Avenue, Cupertino, CA, USA
        </div>
        <div>
            <span>⭐ Ratings:</span>
            4.8/5 (from 1,000 reviews)
        </div>
        <div>
            <span>📦 Products:</span>
            652 Items
        </div>
        <div>
            <span>👥 Followers:</span>
            50 million+
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="product-details">
        <h3>Product Details</h3><br>
        <p>The iPad Air is a versatile tablet that combines performance and portability,featuring a sleek design and powerful capabilities.</p><br>
        <p>- **Display:** 10.9-inch Liquid Retina display with True Tone</p>
        <p>- **Processor:** Apple M2 chip</p>
        <p>- **Storage Options:** 64GB, 256GB, 512GB</p>
        <p>- **Camera System:** 12MP Wide back camera, 12MP Ultra Wide front camera with Center Stage</p>
        <p>- **Battery Life:** Up to 10 hours of surfing the web on Wi‑Fi or watching video</p>
        <p>- **Operating System:** iPadOS 18</p>
        <p>- **Dimensions:** 247.6 x 178.5 x 6.1 mm</p>
        <p>- **Weight:** 461 grams</p>
        <p>- **Colors Available:** Space Gray, Silver, Sky Blue, Rose Gold, Green</p>
    </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
