<?php
    require_once "../config.php";

    $order_id = $_GET['id'];

    $total_price = $_POST['totalprice'];
    $status = $_POST['status'];


    $userQuery = "UPDATE orders SET total_price = '$total_price',
                                    status = '$status'
                                WHERE order_id ='$order_id'";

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