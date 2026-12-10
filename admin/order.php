<?php
require_once "header_admin.php";
require_once "../config.php";
?>
<html>
    <head>
        <link rel="stylesheet" href="./admin.css">
    </head>
    <body>
        <?php
            $userQuery = "SELECT * FROM orders";
            $result = mysqli_query($connect,$userQuery);

            if(!$result)
            {
                die("Could not successfully run the query $userQuery ".mysqli_error($connect));
            }
            
            if(mysqli_num_rows($result)==0)
            {
                echo"No records were found with query $userQuery";
            }
            else
            {
                echo'<div class = "table-container"><table border=1>';
                echo"<tr><th>Order ID</th><th>User ID</th><th>Total Price</th><th>Status</th><th>Update</th><th>Delete</th></tr>";
                while($row = mysqli_fetch_assoc($result))
                {
                    echo"<tr><td>".$row['order_id']."</td>
                        <td>".$row['users_id']."</td>
                        <td>".$row['total_price']."</td>
                        <td>".$row['status']."</td>
                        <td><a href=\"order_update.php?id=".$row['order_id']."\">UPDATE</a></td>
                        <td><a href=\"order_delete.php?id=".$row['order_id']."\">DELETE</a></td></tr>";
                }
                echo'<tr><td colspan="10"><a href="order_add.php">Add new order</a></td></tr>';
                echo"</table></div>";
            }
        ?>
    </body>
</html>