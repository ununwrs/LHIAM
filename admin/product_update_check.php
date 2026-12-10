<?php
    require_once "../config.php";

    $product_id = $_GET['id'];

    $product_id_naja = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock'];
    $category = $_POST['category'];
    $image_url = $_POST['image_url'];

    $userQuery = "UPDATE product SET product_id = '$product_id_naja',
                                    name = '$name',
                                    description = '$description',
                                    `price` = '$price',
                                    stock_quantity = '$stock_quantity',
                                    category = '$category',
                                    `image_url` = '$image_url'
                                WHERE product_id ='$product_id'";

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