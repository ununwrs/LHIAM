<?php require_once"header3.php"?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="payment.css">
    <title>Payment Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .hidden {
            display: none;
        }
        .container {
            width: 400px;
            margin: auto;
            margin-top: 130px;
            margin-bottom: 130px;
        }
        input, select, button {
            width: 100%;
            margin: 5px 0;
            padding: 10px;
        }
        button {
            background-color: green;
            color: white;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Complete Your Payment</h2>
        <form action="checkout.php" method="post">
        <label for="payment-method">Select Payment Method</label>
        <select id="payment-method" name="payment_method">
            <option value="credit_card">Credit Card</option>
            <option value="paypal">PayPal</option>
            <option value="bank_transfer">Bank Transfer</option>
        </select>

        <div id="credit-card-form">
            <label>Card Number</label>
            <input type="text" name="cartnumber" placeholder="ex.1234 5678 9876 5432">

            <label>Expiration Date</label>
            <input type="text" name="expire" placeholder="ex.MM/YY">

            <label>CVV</label>
            <input type="text" name="cvv" placeholder="ex.123">
        </div>

        <div id="paypal-form" class="hidden">
            <label>PayPal Email</label>
            <input type="email" name="paypalemail" placeholder="example@mail.com">
        </div>

        <div id="bank-transfer-form" class="hidden">
            <label>Bank Account Number</label>
            <input type="text" name="banknumber" placeholder="ex.1234567890">
        </div>

        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Enter your Full Name">

        <label>Email Address</label>
        <input type="email" name="emailadd" placeholder="example@mail.com">

        <button onclick="submitPayment()">Complete Payment</button>
    </div>

    <script>
        const paymentMethod = document.getElementById('payment-method');
        const creditCardForm = document.getElementById('credit-card-form');
        const paypalForm = document.getElementById('paypal-form');
        const bankTransferForm = document.getElementById('bank-transfer-form');

        paymentMethod.addEventListener('change', function() {
            creditCardForm.classList.add('hidden');
            paypalForm.classList.add('hidden');
            bankTransferForm.classList.add('hidden');

            if (this.value === 'credit_card') {
                creditCardForm.classList.remove('hidden');
            } else if (this.value === 'paypal') {
                paypalForm.classList.remove('hidden');
            } else if (this.value === 'bank_transfer') {
                bankTransferForm.classList.remove('hidden');
            }
        });

        function submitPayment() {
            alert("Payment processed successfully!");
        }
    </script>
</body>
</html>

