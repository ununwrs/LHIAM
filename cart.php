<?php
require_once "header.php";

require_once __DIR__ . '/config.php';
$conn = $connect;
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
} else {
    $user_id = $_SESSION['user_id'];

    // Retrieve the latest cart from the database
    $sql = "SELECT o.order_id, p.name, ot.size, ot.quantity, p.price, ot.product_id
            FROM orders o
            JOIN orderitems ot ON o.order_id = ot.order_id
            JOIN product p ON ot.product_id = p.product_id
            WHERE o.users_id = '$user_id' AND o.status = 'pending'";
    $result = $conn->query($sql);

    $_SESSION['cart'] = [];
    while ($row = $result->fetch_assoc()) {
        $_SESSION['cart'][] = $row;
    }
}

$cartItems = $_SESSION['cart'] ?? [];

// Remove item from cart logic
if (isset($_GET['remove'])) {
    list($product_id, $size) = explode("_", $_GET['remove']);

    $order_id_query = "SELECT order_id FROM orders WHERE users_id = '$user_id' AND status = 'pending'";
    $order_result = mysqli_query($conn, $order_id_query);
    $order_row = mysqli_fetch_assoc($order_result);
    $order_id = $order_row['order_id'] ?? null;

    if ($order_id) {
        $delete_sql = "DELETE FROM orderitems WHERE order_id = '$order_id' AND product_id = '$product_id' AND size = '$size'";
        mysqli_query($conn, $delete_sql);

        $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], function ($item) use ($product_id, $size) {
            return !($item['product_id'] == $product_id && $item['size'] == $size);
        }));
    }

    $check_items = "SELECT * FROM orderitems WHERE order_id = '$order_id'";
    $result = mysqli_query($conn, $check_items);

    if (mysqli_num_rows($result) == 0) { 
        $delete_order_sql = "DELETE FROM orders WHERE order_id = '$order_id'";
        mysqli_query($conn, $delete_order_sql);
        unset($_SESSION['order_id']);
    }else{$update_total = "UPDATE orders 
        SET total_price = (SELECT SUM(quantity * price) FROM orderitems WHERE order_id = '$order_id') 
        WHERE order_id = '$order_id'";
        mysqli_query($conn, $update_total);}
    header("Location: cart.php");
    exit();
}

// Clear the cart functionality
if (isset($_GET['clear'])) {
    $delete_order = "DELETE FROM orders WHERE users_id = '$user_id' AND status = 'pending'";
    mysqli_query($conn, $delete_order);

    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <style>/* styles.css */
body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    color: #333;
    margin: 0;
    padding: 20px;
}
.container {
    max-width: 800px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}
table, th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
.btn {
    padding: 8px 12px;
    text-decoration: none;
    color: white;
    border-radius: 5px;
    display: inline-block;
}
.remove { background: red; }
.checkout { background: green; }
.clear { background: orange; }</style>
</head>
<body>
<div class="container">
    <h2>Shopping Cart</h2><br>
    <?php if (!empty($cartItems)): ?>
    <table>
        <tr>
            <th>Product Name</th>
            <th>Size</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        <?php $total = 0;
        foreach ($cartItems as $item):
            $item_total = $item['price'] * $item['quantity'];
            $total += $item_total;
        ?>
        <tr>
            <td><?php echo $item['name']; ?></td>
            <td><?php echo $item['size']; ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td><?php echo number_format($item['price'], 2); ?> THB</td>
            <td><?php echo number_format($item_total, 2); ?> THB</td>
            <td>
                <a href="cart.php?remove=<?php echo $item['product_id'] . '_' . $item['size']; ?>" class="btn remove">Remove</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <h3>Total: <?php echo number_format($total, 2); ?> THB</h3><br>
    <a href="payment.php" class="btn checkout">Proceed to Checkout</a>
    <br><br>
    <a href="cart.php?clear=true" class="btn clear">Clear Cart</a>
    <?php else: ?><br>
    <p>Your cart is empty.</p>
    <?php endif; ?>
</div>
</body>
</html>

