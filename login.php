<?php require_once "header.php";
    include_once "config.php"; ?>

<DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - TechStore</title>
    <link rel="stylesheet" href="login.css">

</head>
<body>
    <section class="profile-container">
        <div class=error>
            <?php if (isset($_SESSION['errors_msg']))
                    echo $_SESSION['errors_msg'];
                    unset($_SESSION['errors_msg']);
            ?>
        </div>
        <h1>User Profile</h1>
        <form class="profile-form" action="check-login.php" method="post">
        <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <div class="links">
                <a href="forget-password.php">Forgot Password?</a><br><br>
                <a href="signup.php">Create Account</a>
            </div>
        </form>
    </section>

</body>
</html>

<?php require_once "footer.php"; ?>

