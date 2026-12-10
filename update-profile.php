<?php
require_once "config.php";
session_start();

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$username = $_POST["username"];
$password = $_POST["password"];
$first_name = $_POST["first-name"];
$last_name = $_POST["last-name"];
$address = $_POST["address"];
$telephone = $_POST["telephone"];

if (!empty($password)) {
    // $password = password_hash($password, PASSWORD_DEFAULT); --------hash
    $sql = "UPDATE users SET username='$username', password='$password', first_name='$first_name', last_name='$last_name', address='$address', telephone='$telephone' WHERE user_id=$user_id";
} else {
    $sql = "UPDATE users SET username='$username', first_name='$first_name', last_name='$last_name', address='$address', telephone='$telephone' WHERE user_id=$user_id";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Update</title>
    <style>
        /* Basic reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 85vh;
        }

        /* Main container */
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }

        /* Heading styling */
        h1 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }

        /* Message styling (success and error messages) */
        p {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
        }

        p[style*="color: green;"] {
            color: green;
        }

        p[style*="color: red;"] {
            color: red;
        }

        /* Button styling */
        button {
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            display: block;
            margin: 0 auto;
            margin-top: 20px;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 20px;
            }
        }
        a{
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Profile Update</h1>

        <?php
        // Check if the update was successful
        if (mysqli_query($connect, $sql)) {
            echo "<p style='color: green;'>Profile updated successfully!</p>";
            echo "<a href='profile.php'><button>Back to Profile</button></a>";
        } else {
            echo "<p style='color: red;'>Error updating profile: " . mysqli_error($connect) . "</p>";
            echo "<a href='profile.php'><button>Back to Profile</button></a>";
        }

        mysqli_close($connect);
        ?>
    </div>

</body>
</html>
