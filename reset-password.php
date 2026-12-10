<?php
require_once "config.php";
session_start();

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot-password.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION['reset_email'];
    $new_password = $_POST["new_password"];

    $updatePassword = "UPDATE users SET password = '$new_password' WHERE email = '$email'";
    mysqli_query($connect, $updatePassword);

    unset($_SESSION['reset_email']); 
    $success_message = "Password has been reset successfully.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f7f7f7;
        }

        /* Success Message Box */
        .message-box {
            background-color: #e6ffe6;
            border: 1px solid #2d862d;
            color: #2d862d;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            width: 100%;
            max-width: 350px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }

        .message-box p {
            display: block;
            margin-top: 10px;
            font-size: 16px;
            color:rgb(0, 0, 0);
            text-decoration: none;
            font-weight: bold;
        }
        /* Login Link inside the message box */
        .message-box a {
            display: block;
            margin-top: 10px;
            font-size: 16px;
            color: #2d862d;
            text-decoration: none;
            font-weight: bold;
        }

        .message-box a:hover {
            text-decoration: underline;
            color: #1e5e1e;
        }

        /* Reset Password Form */
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
            color: #333;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            color: #333;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            box-sizing: border-box;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<?php if (isset($success_message)): ?>
    <div class="message-box">
        <p>Password has been reset successfully.</p>
        <a href="login.php">Login here</a>
    </div>
<?php endif; ?>

<form method="POST">
    <label>New Password:</label>
    <input type="password" name="new_password" required>
    <button type="submit">Reset Password</button>
</form>

</body>
</html>
