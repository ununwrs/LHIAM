<!DOCTYPE html>
<?php
require_once "header_admin.php";
require_once "../config.php";

$product_id = $_GET['id'];

    $userQuery = "SELECT * FROM product WHERE product_id ='$product_id'";
    $result = mysqli_query($connect, $userQuery);

    if(!$result)
        {
            die("Could not successfully run the query $userQuery".mysqli_error($connect));
        }
        else
        {
            while($row = mysqli_fetch_assoc($result))
            {
?>
<html>
    <head>
        <link rel="stylesheet" href="./admin.css">
    </head>
    <body>
        <div class="form-container">
        <h2 class="form-title">Edit Data</h2>
        
        <form action="./product_update_check.php?id=<?= $product_id?>" method="POST">
        <div class="form-group">
                <label for="product_id">Product id</label>
                <input type="text" id="product_id" name="product_id" placeholder="Enter your Product id" value="<?= $row['product_id'] ?>">
            </div>

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" value="<?= $row['name'] ?>">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" id="description" name="description" placeholder="Enter your description" value="<?= $row['description'] ?>">
            </div>

            <div class="form-group">
                <label for="price">price</label>
                <input type="text" id="price" name="price" placeholder="Enter your price" value="<?= $row['price'] ?>">
            </div>

            <div class="form-group">
                <label for="stock_quantity">Stock quantity</label>
                <input type="text" id="stock" name="stock" placeholder="Enter your stock_quantity" value="<?= $row['stock_quantity'] ?>">
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" placeholder="Enter your category" value="<?= $row['category'] ?>">
            </div>

            <div class="form-group">
                <label for="image_url">Image URL</label>
                <input type="text" id="image_url" name="image_url" placeholder="Enter your image_url" value="<?= $row['image_url'] ?>">
            </div>
            <button type="submit" class="submit-btn">edit</button>
        </form>
        </div>

    </body>
</html>

<?php           
            }
        }
?>