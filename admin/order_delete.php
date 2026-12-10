<?php
    require_once "../config.php";

    $order_id = $_GET['id'];

    $userQuery = "DELETE FROM orders WHERE order_id = '$order_id'";
    $result = mysqli_query($connect, $userQuery);
    
    if(!$result)
    {
        die("Could not successfully run the query $userQuery".mysqli_error($connect));
    }
    else
    {
        header("Location: order.php");
    }
?>