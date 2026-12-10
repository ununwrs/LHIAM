<?php require_once "header.php" ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOP</title>
    <link rel="stylesheet" href="shop.css">

</head>
<body>
    <section class="categories">
        <h1>SHOP BY CATEGORY</h1>
        <div class="category-list">
            <div class="category"><a href="cat.php"><p>All</p></a></div>
            <div class="category"><a href="clothes.php"><p>Clothes</p></a></div>
            <div class="category"><a href="bag.php"><p>Bags</p></a></div>
            <div class="category"><a href="watches.php"><p>Watches & Glasses</p></a></div>
            <div class="category"><a href="electro.php"><p>Electronics </p></a></div>
            <div class="category"><a href="mobile.php"><p>Mobile & Tablets</p></a></div>
        </div>
    </section>

    <section class="featured-products">
        <h1>Best Selling Products</h1>
        <div class="carousel">
            <a href="pd-cl8.php">
            <div class="product">
                <img src="pic/clothes/clo8.png" alt="Nike Sports Air Max">
                <h3>Apichat Farm TaeBanswn</h3>
                <p>1,690.00 THB</p>
            </div>
            </a>
            <a href="pd-cl3.php">
            <div class="product">
                <img src="pic/clothes/clo3.png" alt="Armour F8 Gloves">
                <h3>Nike Sportswear</h3>
                <p>2,500.00 THB</p>
            </div>
            </a>

            <a href="pd-ba7.php">
            <div class="product">
                <img src="pic/bag/b07.png" alt="Fang Mouth Guard">
                <h3>Adidas Duffel Bag</h3>
                <p>1,300.00 THB</p>
            </div>
            </a>

            <a href="pd-cl7.php">
            <div class="product">
                <img src="pic/clothes/clo7.png" alt="Fang Mouth Guard">
                <h3>MLB - New York Yankees</h3>
                <p>3,450.00 THB</p>
            </div>
            </a>

            <a href="pd-ba1.php">
                <div class="product">
                    <img src="pic/bag/b01.png" alt="STUSSY">
                    <h3>Adidas Shoulder Bag</h3>
                    <p>1,800.00 THB</p>
                </div>
            </a>
        </div>
    </section>

    <section class="new-arrivals">
        <h1>NEW ARRIVAL'S</h1>
        <div class="carousel">
            <a href="pd-ba8.php">
            <div class="product">
                <img src="pic/bag/b08.png" alt="Nike Sports Air Max">
                <h3>GENTLEWOMAN NAVYETOTE</h3>
                <p>990.00 THB</p>
            </div>
            </a>
            <a href="pd-ba3.php">
                <div class="product">
                    <img src="pic/bag/b03.png" alt="Armour F8 Gloves">
                    <h3>Longchamp LE PLIAGE</h3>
                    <p>6,300.00 THB</p>
                </div>
            </a>
            <div class="product">
                <img src="pic/clothes/clo5.png" alt="Steelbird Legguard Pad">
                <h3>Work, Work, Work</h3>
                <p>389.00 THB</p>
            </div>
            <a href="pd-ba5.php">
            <div class="product">
                <img src="pic/bag/b05.png" alt="Steelbird Legguard Pad">
                <h3>COACH HOUSTON FLIGHT</h3>
                <p>5,850.00 THB</p>
            </div>
            </a>


            </div>
        </div>
    </section>
</body>
</html>

<?php  require_once "footer.php"?>