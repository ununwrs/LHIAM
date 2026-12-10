<!DOCTYPE html>
<?php
require_once "header_admin.php";
require_once "../config.php";
?>
<html>
    <head>
        <link rel="stylesheet" href="./admin.css">
    </head>
    <body>
        <div class="form-container">
        <h2 class="form-title">Add Data</h2>
        
        <form action="./product_add_check.php" method="POST">
        <div class="form-group">
                <label for="product_id">Product id</label>
                <input type="text" id="product_id" name="product_id" placeholder="Enter your product id">
            </div>

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" id="description" name="description" placeholder="Enter your description">
            </div>

            <div class="form-group">
                <label for="price">price</label>
                <input type="text" id="price" name="price" placeholder="Enter your price">
            </div>

            <div class="form-group">
                <label for="stock_quantity">Stock quantity</label>
                <input type="text" id="stock_quantity" name="stock" placeholder="Enter your stock_quantity">
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" placeholder="Enter your category">
            </div>

            <div class="form-group">
                <label for="image_url">Image URL</label>
                <input type="text" id="image_url" name="image_url" placeholder="Enter your image_url">
            </div>
            <button type="submit" class="submit-btn">Add</button>
        </form>
        </div>

    </body>
</html>