<!DOCTYPE html>
<?php
require_once "header_admin.php";
require_once "../config.php";

$order_id = $_GET['id'];

    $userQuery = "SELECT * FROM orders WHERE order_id ='$order_id'";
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
        
        <form action="./order_update_check.php?id=<?= $order_id?>" method="POST">
            <div class="form-group">
                <label for="totalprice">Total price</label>
                <input type="text" id="totalprice" name="totalprice" placeholder="Enter your totalprice" value="<?= $row['total_price'] ?>">
            </div>

            <div class="form-group">
                <label for="status">status</label>
                <select name="status" id="status">
                    <div class="statusword">
                    <?php
                        $statuses = ["pending", "paid", "shipped", "completed", "canceled"];
                        foreach ($statuses as $status) 
                        {
                            $selected = ($row['status'] == $status) ? 'selected' : '';
                            echo "<option value='$status' $selected>" . ucfirst($status) . "</option>";
                        }
                    ?>
                    </div>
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