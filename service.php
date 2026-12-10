<?php require_once "header.php"; ?>
<?php
require_once __DIR__ . '/config.php';
$conn = $connect;

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];
    $sql = "INSERT INTO report (report_name, report_email, report_message) 
            VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Message sent successfully!'); window.location.href='service.php';</script>";
    } else {
        echo "<script>alert('Error sending message!');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Page</title>
    <link rel="stylesheet" href="servcss.css">
</head>
<body>
    <div class="service-container">
        <h2>Services</h2>
        <p>We provide high-quality services to meet your needs. Contact us for more details.</p>
        <h3>Contact Us</h3>
        <form action="#" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button><br>
        </form>
    </div>
</body>
</html>

<?php require_once "footer.php"; ?>