<?php
    require_once "../config.php";

    $total_price = $_POST['totalprice'];
    $status = $_POST['status'];
    $user_id = $_POST['user_id'];


    $userQuery = "INSERT INTO `orders`(`user_id`, `total_price`, `status`) 
                    VALUES ('$user_id','$total_price','$status')";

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