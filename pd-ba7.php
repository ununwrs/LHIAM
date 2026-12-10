<?php require_once "header3.php";
        require_once __DIR__ . '/config.php';
$conn = $connect;
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        $product_id = 17;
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
        <!-- Product Details Section -->
        <div class="product-details">
            <h3>Product Details</h3><br>
            <p>A duffel bag with reflective hits, made in part with recycled materials.</p><br>
            <p>This duffel bag transitions easily from work to weekend. Made of durable ripstop material with metallic mesh details, it's built to handle anything. The spacious main compartment and side zip pockets keep essentials organised and within reach while reflective accents and contrast-colour 3-Stripes add that extra pop.This product is made with at least 50% recycled materials. By reusing materials that have already been created, we help to reduce waste and our reliance on finite resources and reduce the footprint of the products we make.</p><br>
            <p>- Dimensions: 14 cm x 24 cm x 14 cm</p>
            <p>- 100% polyester (recycled)</p>
            <p>- Zip main compartment</p>
            <p>- Side zip pockets</p>
            <p>- Reflective details</p>
            <p>- Adjustable strap</p>
            <p>- Colour: Lucid Pink / Black</p>
            <p>- Product code: IX7535</p>
        </div>
    </div><br><br>
</body>
</html>
<?php require_once"footer.php"?>
