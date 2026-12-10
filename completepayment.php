<?php require_once"header3.php"?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Your Payment</title>
    <style>
        /* General styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.thank-you-container {
    max-width: 800px;
    margin: 130px auto 170px auto;
    background-color: #fff;
    padding: 50px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    text-align: center;
    height: 450px;
    justify-content: unset;
    align-items: center;
}

h2 {
    margin-top: 80px;
    color: #4CAF50;
    margin-bottom: 20px;
}

.order-summary {
    background-color: #f9f9f9;
    padding: 10px;
    border-radius: 4px;
    border: 1px solid #ddd;
    margin-top: 20px;
}

.order-summary p {
    margin: 5px 0;
    color: #555;
}

.back-button {
    display: inline-block;
    background-color: #4CAF50;
    color: white;
    padding: 12px 24px;
    font-size: 16px;
    text-decoration: none;
    border-radius: 4px;
    margin-top: 20px;
    transition: background-color 0.3s;
}

.back-button:hover {
    background-color: #45a049;
}

@media (max-width: 480px) {
    .thank-you-container {
        width: 90%;
    }
}

    </style>
</head>
<body>
    <div class="thank-you-container">
        <h2>Thank You for Your Payment!</h2><br>
        <p>Your payment has been successfully processed. We appreciate your purchase!</p>
        <!-- Button to go back to store page -->
        <a href="shop.php" class="back-button">Back to Store</a>
    </div>
</body>
</html>
<?php require_once"footer.php"?>
