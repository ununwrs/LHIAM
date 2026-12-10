<!DOCTYPE html>
<?php
require_once "header_admin.php";
require_once "../config.php";

$user_id = $_GET['id'];

    $userQuery = "SELECT * FROM `users` WHERE user_id ='$user_id'";
    $result = mysqli_query($connect, $userQuery);

    if(!$result)
        {
            die("Could not successfully run the query $userQuery".mysqli_error($connect));
        }
        else
        {
            while($row = mysqli_fetch_assoc($result))
            {
?>
<html>
    <head>
        <link rel="stylesheet" href="./admin.css">
    </head>
    <body>
        <div class="form-container">
        <h2 class="form-title">Edit Data</h2>
        
        <form action="./system_user_update_check.php?id=<?= $user_id?>" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" value="<?= $row['username'] ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" value="<?= $row['email'] ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" value="<?= $row['password'] ?>">
            </div>

            <div class="form-group">
                <label for="first_name">First name</label>
                <input type="text" id="first_name" name="first_name" placeholder="Enter your first_name" value="<?= $row['first_name'] ?>">
            </div>

            <div class="form-group">
                <label for="last_name">Last name</label>
                <input type="text" id="last_name" name="last_name" placeholder="Enter your last_name" value="<?= $row['last_name'] ?>">
            </div>

            <div class="form-group">
                <label for="telephone">telephone</label>
                <input type="text" id="telephone" name="telephone" placeholder="Enter your telephone" value="<?= $row['telephone'] ?>">
            </div>

            <div class="form-group">
                <label for="address">address</label>
                <input type="text" id="address" name="address" placeholder="Enter your address" value="<?= $row['address'] ?>">
            </div>

            <div class="form-group">
                <label for="role">role</label>
                <select name="role" id="role">
                    <?php 
                        if($row['role']=="customer")
                        {
                            echo '<option value="customer" selected>Customer</option>
                                <option value="admin">Admin</option>';
                        }
                        else
                        {
                            echo '<option value="customer">Customer</option>
                                <option value="admin" selected>Admin</option>';
                        }
                    ?>
                </select>
            </div>

            <button type="submit" class="submit-btn">edit</button>
        </form>
        </div>

    </body>
</html>

<?php           
            }
        }
?>