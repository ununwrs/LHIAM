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
            $userQuery = "SELECT * FROM product";
            $result = mysqli_query($connect,$userQuery);

            if(!$result)
            {
                die("Could not successfully run the query $userQuery ".mysqli_error($connect));
            }
            
            if(mysqli_num_rows($result)==0)
            {
                echo"No recoeds were found with query $userQuery";
            }
            else
            {
                echo'<div class = "table-container"><table border=1>';
                echo"<tr><th>Product ID</th><th>Name</th><th>Description</th><th>Price</th><th>Stock Quantity</th><th>Category</th><th>IMG URL</th><th>Update</th><th>Delete</th></tr>";
                while($row = mysqli_fetch_assoc($result))
                {
                    echo"<tr><td>".$row['product_id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['description']."</td>
                        <td>".$row['price']."</td>
                        <td>".$row['stock_quantity']."</td>
                        <td>".$row['category']."</td>
                        <td>".$row['image_url']."</td>
                        <td><a href=\"product_update.php?id=".$row['product_id']."\">UPDATE</a></td>
                        <td><a href=\"product_delete.php?id=".$row['product_id']."\">DELETE</a></td></tr>";
                }
                echo'<tr><td colspan="10"><a href="product_add.php">Add new product</a></td></tr>';
                echo"</table></div>";
            }
        ?>
    </body>
</html>