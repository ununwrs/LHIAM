<?php
session_start();
include_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($connect, $sql);

    if (!$result) {
        die("Could not successfully run the query: " . mysqli_error($connect));
    }

    if (mysqli_num_rows($result) == 0) {
        $_SESSION['errors_msg'] = "Username or Password is incorrect.";
        header("Location: login.php");
        exit();
    } else {
        $row = mysqli_fetch_assoc($result);
        
        if ($password == $row['password']) { // ควรใช้ password_verify() ถ้าใช้ password_hash()
            $_SESSION['user_id'] = $row['user_id']; // เพิ่ม user_id ลงใน session
            $_SESSION['username'] = $row['username'];
            $_SESSION['first_name'] = $row['first_name'];
            $_SESSION['last_name'] = $row['last_name'];
            $_SESSION['level'] = $row['role'];
            if ($_SESSION['level'] == "admin")
            {
                header("Location: ./admin/system_user.php");
            }
            else
            {
                header("Location: shop.php"); // เปลี่ยนเป็น profile.php
            }

            exit();
        } else {
            $_SESSION['errors_msg'] = "Username or Password is incorrect.";
            header("Location: login.php");
            exit();
        }
    }
}
?>
