<?php
require_once "header.php";
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $first_name = $_POST["first-name"];
    $last_name = $_POST["last-name"];
    $address = $_POST["address"];
    $telephone = $_POST["telephone"];

    $checkEmailQuery = "SELECT email FROM users WHERE email = '$email'";
    $checkEmailResult = mysqli_query($connect, $checkEmailQuery);

    if (mysqli_num_rows($checkEmailResult) > 0) {
        echo "<p style='color: red;'>Error: This email is already in use.</p>";
        echo "<a href='Signup.php'>Go back to the signup page</a>";
    } else {
        $userQuery = "INSERT INTO users (username, password, first_name, last_name, email, address, telephone, role) 
                      VALUES ('$username', '$password', '$first_name', '$last_name', '$email', '$address', '$telephone', 'customer')";
        $result = mysqli_query($connect, $userQuery);
        
        if (!$result) {
            die("Could not successfully run the query: " . mysqli_error($connect));
        } else {
            echo "<p style='color: green; text-align: center; font-size: 26px;' >Account created successfully!</p>";
            echo "<a style='color: white; text-align: center; font-size: 22px; ' href='login.php'>Go back to login</a>";
        }
    }
    
    mysqli_close($connect);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="pro-signup.css">
</head>
<body>
    <section class="profile-container">
        <h1>Register</h1><br><br><br>
        <form class="profile-form" method="POST">
            <label for="username">Username :</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br><br>

            <label for="first-name">First Name:</label>
            <input type="text" id="first-name" name="first-name" required>

            <label for="last-name">Last Name:</label>
            <input type="text" id="last-name" name="last-name" required>
            
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" required>

            <label for="address">address:</label>
            <input type="text" id="address" name="address" required>
            
            <label for="telephone">Telephone:</label>
            <input type="text" id="telephone" name="telephone" required><br>

            <button type="submit">Create Account</button>
        </form>
    </section>
</body>
</html>

<?php require_once "footer.php"; ?>