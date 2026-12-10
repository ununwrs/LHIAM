<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LHIAM</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    }

body {
    font-family: 'Oswald', sans-serif;
    background: linear-gradient(110deg, #000000, #150022, #350249);
    height: 100vh;
    margin: 0;
    color: white;
    }

    .hero {
        height: 100vh;
        padding: 20px;
        position: relative;
    }
 
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 50px;
    }

    .logo {
        font-size: 30px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .nav-links {
        list-style: none;
        display: flex;
        gap: 20px;
    }

    .nav-links li a {
        text-decoration: none;
        color: white;
        font-size: 50px;
        transition: 0.3s;
    }

    .nav-links li a:hover,
    .nav-links .active {
        color: #D0FF52; /* Neon Yellow Highlight */
        font-weight: bold;
    }

    .signup-btn {
        background: #D0FF52;
        color: black;
        border: none;
        padding: 10px 20px;
        border-radius: 20px;
        cursor: pointer;
        font-weight: bold;
    }

    .hero-content {
        position: absolute;
        top: 40%;
        left: 10%;
    }

    .hero-content h1 {
        font-size: 70px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 3px;
    }

    .shop-btn {
        margin-top: 20px;
        background: #D0FF52;
        border: none;
        padding: 15px 30px;
        font-size: 18px;
        font-weight: bold;
        border-radius: 25px;
        cursor: pointer;
        transition: 0.3s;
    }

    .shop-btn:hover {
        background: #b4e44f;
    }
    .nav-links {
        list-style: none;
        display: flex;
        gap: 20px;
    }

    .nav-links li a {
        text-decoration: none;
        color: white;
        font-size: 18px;
        padding: 10px 15px;
        border-radius: 50px; /* Makes the buttons rounded */
        transition: 0.3s;
        background: transparent; /* Optional: Add a background color */
    }

    .nav-links li a:hover,
    .nav-links .active {
        background: #D0FF52; /* Neon Yellow Background */
        color: black;
        font-weight: bold;
    }

    .signup-btn {
        background: #D0FF52;
        color: black;
        border: none;
        padding: 12px 20px;
        border-radius: 50px; /* Fully rounded button */
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
        font-size: 16px;
           }

    .signup-btn:hover {
        background: #b4e44f;
    }
    </style>
</head>
<body>
    <header class="hero">
        <nav class="navbar">
            <div class="logo">LHIAM</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="cat.php">Categories</a></li>
                <li><a href="service.php">Service</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="profile.php">Profile</a></li>
            </ul>
            <a href="login.php">
            <button class="signup-btn">LOG IN</button>
            </a>
        </nav>
        <div class="hero-content">
            <h1>Click, Shop, Enjoy  <br> WITH LHIAM</h1>
            <a href="shop.php">
                <button class="shop-btn" href="shop.php">Shop Now</button>
            </a>
        </div>
    </header>
</body>
</html>
