<!DOCTYPE html>
<?php
require_once "header_admin.php";
require_once "../config.php";
?>
<html>
    <head>
        <link rel="stylesheet" href="./admin.css">
    </head>
    <body>
        <div class="form-container">
        <h2 class="form-title">Add Data</h2>
        
        <form action="./order_add_check.php" method="post">
            <div class="form-group">
                <label for="totalprice">Total price</label>
                <input type="text" id="totalprice" name="totalprice" placeholder="Enter your totalprice">
            </div>

            <div class="form-group">
                <label for="user_id">User ID</label>
                <input type="text" id="user_id" name="user_id" placeholder="Enter your user_id">
            </div>

            <div class="form-group">
                <label for="status">status</label>
                <select name="status" id="status">
                    <option value= "pending">pending</option>
                    <option value= "paid">paid</option>
                    <option value= "shipped">shipped</option>
                    <option value= "completed">completed</option>
                    <option value= "canceled">canceled</option>
                </select>
            </div>
            <button type="submit" class="submit-btn">Add</button>
        </form>
        </div>

    </body>
</html>