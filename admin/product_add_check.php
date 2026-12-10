<?php
    require_once "../config.php";

    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock'];
    $category = $_POST['category'];
    $image_url = $_POST['image_url'];

    $userQuery = "INSERT INTO `product`(`product_id`, `name`, `description`, `price`, `stock_quantity`, `category`, `image_url`) 
                    VALUES ('$product_id','$name','$description','$price','$stock_quantity','$category','$image_url')";

    $result = mysqli_query($connect, $userQuery);
    if(!$result)
    {
        die("Could not successfully run the query $userQuery".mysqli_error($connect));
    }
    else
    {
        header("Location: product.php");
    }
?>