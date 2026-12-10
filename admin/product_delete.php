<?php
    require_once "../config.php";

    $product_id = $_GET['id'];

    $userQuery = "DELETE FROM product WHERE product_id = '$product_id'";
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