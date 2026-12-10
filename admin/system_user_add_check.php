<?php
    require_once "../config.php";

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $telephone = $_POST['telephone'];
    $address = $_POST['address'];
    $role = $_POST['role'];


    $userQuery = "INSERT INTO `users`(`username`, `email`, `password`, `first_name`, `last_name`, `telephone`, `address`, `role`) 
                    VALUES ('$username','$email','$password','$first_name','$last_name','$telephone','$address','$role')";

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