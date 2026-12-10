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
$product_id = $_POST['product_id'] ?? null;
$product_name = $_POST['product_name'] ?? null;
$product_price = $_POST['product_price'] ?? null;
$quantity = $_POST['quantity'] ?? 1;
$size = $_POST['size'] ?? 'M'; // ค่าเริ่มต้นเป็น M

$cart_key = $product_id . "_" . $size;

// เพิ่มสินค้าเข้า session
if (!isset($_SESSION['cart'][$cart_key])) {
    $_SESSION['cart'][$cart_key] = [
        'name' => $product_name,
        'price' => $product_price,
        'quantity' => $quantity,
        'size' => $size
    ];
} else {
    $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
}

if ($product_id) {
    // ค้นหา order ที่ยังไม่ complete
    $order_query = "SELECT order_id FROM orders WHERE users_id = $user_id AND status != 'completed'";
    $order_result = mysqli_query($conn, $order_query);
    
    if ($row = mysqli_fetch_assoc($order_result)) {
        $order_id = $row['order_id'];
    } else {
        // ถ้ายังไม่มี order ให้สร้างใหม่
        $insert_order = "INSERT INTO orders (users_id, total_price, status) VALUES ($user_id, 0, 'pending')";
        mysqli_query($conn, $insert_order);
        $order_id = mysqli_insert_id($conn);
    }

    // ค้นหาว่ามีสินค้าอยู่แล้วใน orderitems หรือไม่
    $item_query = "SELECT order_item_id FROM orderitems WHERE order_id = $order_id AND product_id = $product_id AND size = '$size'";
    $item_result = mysqli_query($conn, $item_query);

    if ($row = mysqli_fetch_assoc($item_result)) {
        // อัปเดตจำนวนสินค้า
        $update_item = "UPDATE orderitems SET quantity = quantity + $quantity 
                        WHERE order_id = $order_id AND product_id = $product_id AND size = '$size'";
        mysqli_query($conn, $update_item);
    } else {
        // เพิ่มสินค้าใหม่เข้าไป
        $insert_item = "INSERT INTO orderitems (order_id, product_id, quantity, size, price) 
                        VALUES ($order_id, $product_id, $quantity, '$size', 
                        (SELECT price FROM product WHERE product_id = $product_id))";
        mysqli_query($conn, $insert_item);
    }

    // อัปเดตราคา total ของ order
    $update_total = "UPDATE orders 
                     SET total_price = (SELECT SUM(quantity * price) FROM orderitems WHERE order_id = $order_id) 
                     WHERE order_id = $order_id";
    mysqli_query($conn, $update_total);
}

$_SESSION['order_id'] = $order_id;
$_SESSION['product_id'] = $product_id;
$_SESSION['size'] = $size;

$referer = $_SERVER['HTTP_REFERER']; // URL ของหน้าก่อนหน้า
    header("Location: $referer"); // ส่งผู้ใช้กลับไปยังหน้าก่อนหน้า
    exit();
?>
