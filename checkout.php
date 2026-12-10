<?php
session_start();
require_once __DIR__ . '/config.php';
$conn = $connect;

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ตรวจสอบว่าผู้ใช้ล็อกอินหรือยัง
if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$user_id = $_SESSION['user_id'];
$methodadd = $_POST['payment_method'];
$order_query = "SELECT * FROM orders WHERE users_id = $user_id AND status = 'pending'";
$order_result = mysqli_query($conn, $order_query);

if ($order = mysqli_fetch_assoc($order_result)) {
    $order_id = $order['order_id'];
    $total_price = $order['total_price'];

    // บันทึกข้อมูลการชำระเงิน
    $insert_payment = "INSERT INTO payment (order_id, method, payment_status) VALUES ($order_id,'$methodadd', 'completed')";
    mysqli_query($conn, $insert_payment);

    // อัปเดตสถานะ order เป็น complete
    $update_order = "UPDATE orders SET status = 'completed' WHERE order_id = $order_id";
    mysqli_query($conn, $update_order);?>
    <div class="success">
    Payment successful! Your order is complete</div><?php
} else {
    echo "<div class='success'>No pending orders found.</div>";
}


mysqli_close($conn);
?>
<html>
    <head>
        <style>
            .success{
                margin-top: 300px;
                color: green;
                font-size: 26px;
                text-align: center;
            }
             button {
                width:  400px;
                padding: 10px;
                background-color: #1877f2;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                margin: auto;
                margin-top: 20px;
                align-items: center;
                justify-content: center;
                display: flex;

            }
             button:hover {
                background-color: #155db2;
            }
            a{
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <a href="shop.php"><button>Go back to shop</button>
    </body>  
</html>