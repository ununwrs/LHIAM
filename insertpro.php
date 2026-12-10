<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $quantity = $_POST['quantity'];

    // Insert product into the database
    $sql = "INSERT INTO products (name, price, description, stock) VALUES ('$name', '$price', '$description', '$stock')";
    
    if ($conn->query($sql) === TRUE) {
        $product_id = $conn->insert_id; // Get last inserted product ID

        // Insert product into the cart
        $sql_cart = "INSERT INTO cart (product_id, quantity) VALUES ('$product_id', '$quantity')";
        
        if ($conn->query($sql_cart) === TRUE) {
            echo "Product added successfully and added to cart! <a href='view_cart.php'>View Cart</a>";
        } else {
            echo "Error adding to cart: " . $conn->error;
        }
    } else {
        echo "Error adding product: " . $conn->error;
    }

    $conn->close();
}
?>
