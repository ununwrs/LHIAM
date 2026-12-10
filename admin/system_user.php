<?php
require_once "header_admin.php";
require_once "../config.php";
?>
<html>
    <head>
        <link rel="stylesheet" href="./admin.css">
    </head>
    <body>
        <div class="maincon">
        <?php
            $userQuery = "SELECT * FROM `users`";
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
                echo"<tr>
                        <th>User ID</th>
                        <th>User Name</th> 
                        <th>Emil</th>
                        <th>Password</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>role</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>";
                while($row = mysqli_fetch_assoc($result))
                {
                    echo"<tr><td>".$row['user_id']."</td>
                        <td>".$row['username']."</td>
                        <td>".$row['email']."</td>
                        <td>".$row['password']."</td>
                        <td>".$row['first_name']."</td>
                        <td>".$row['last_name']."</td>
                        <td>".$row['telephone']."</td>
                        <td>".$row['address']."</td>
                        <td>".$row['role']."</td>
                        <td><a href=\"system_user_update.php?id=".$row['user_id']."\">UPDATE</a></td>
                        <td><a href=\"system_user_delete.php?id=".$row['user_id']."\">DELETE</a></td></tr>";
                }
                echo'<tr><td colspan="10"><a href="system_user_add.php">Add new user</a></td></tr>';
                echo"</table></div>";
            }
        ?>
        </div>
    </body>
</html>