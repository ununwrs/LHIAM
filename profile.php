<?php
require_once "header.php";
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM users WHERE user_id = '$user_id'";
$result = mysqli_query($connect, $sql);
$user = mysqli_fetch_assoc($result);

mysqli_close($connect);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="pro-signup.css">
</head>
<body>
    <section class="profile-container">
        <h1>User Profile</h1><br><br>
        <form class="profile-form" action="update-profile.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?= $user['username'] ?>" required>

            <label for="password">New Password (leave blank to keep current password):</label>
            <input type="password" id="password" name="password"><br><br>

            <label for="first-name">First Name:</label>
            <input type="text" id="first-name" name="first-name" value="<?= $user['first_name'] ?>" required>

            <label for="last-name">Last Name:</label>
            <input type="text" id="last-name" name="last-name" value="<?= $user['last_name'] ?>" required>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" value="<?= $user['address'] ?>" required>

            <label for="telephone">Telephone:</label>
            <input type="text" id="telephone" name="telephone" value="<?= $user['telephone'] ?>" required><br>

            <button type="submit">Update Information</button>
        </form>
    </section>
</body>
</html>

<?php require_once "footer.php"; ?>
