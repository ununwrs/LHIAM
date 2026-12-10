<?php
    require_once "../config.php";

    $user_id = $_GET['id'];

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $telephone = $_POST['telephone'];
    $address = $_POST['address'];
    $role = $_POST['role'];


    $userQuery = "UPDATE `users` SET username = '$username',
                                    email = '$email',
                                    `password` = '$password',
                                    `first_name` = '$first_name',
                                    `last_name` = '$last_name',
                                    `telephone` = '$telephone',
                                    `address` = '$address',
                                    `role` = '$role'
                                WHERE user_id ='$user_id'";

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