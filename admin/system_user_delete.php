<?php
    require_once "../config.php";

    $user_id = $_GET['id'];

    $userQuery = "DELETE FROM `users` WHERE user_id = '$user_id'";
    $result = mysqli_query($connect, $userQuery);
    
    if(!$result)
    {
        die("Could not successfully run the query $userQuery".mysqli_error($connect));
    }
    else
    {
        header("Location: system_user.php");
    }
?>