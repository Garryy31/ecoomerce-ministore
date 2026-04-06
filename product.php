<?php
session_start();

$products = [
    1 => ["name"=>"Leather Jacket", "price"=>129.99, "image"=>"images/jacket.jpg.webp", "desc"=>"Premium quality leather jacket for stylish look."],
    2 => ["name"=>"Sunglasses", "price"=>29.99, "image"=>"images/sunglasses.jpg.webp", "desc"=>"Cool sunglasses to protect your eyes."],
    3 => ["name"=>"Running Shoes", "price"=>79.50, "image"=>"images/shoes.jpg.webp", "desc"=>"Comfortable running shoes for daily use."],
    4 => ["name"=>"Smart Watch", "price"=>199.00, "image"=>"images/watch.jpg.webp", "desc"=>"Track your fitness and notifications."],
    5 => ["name"=>"Backpack", "price"=>49.99, "image"=>"images/backpack.jpg.webp", "desc"=>"Durable backpack for travel and college."],
    6 => ["name"=>"Headphones", "price"=>149.99, "image"=>"images/headphones.jpg.webp", "desc"=>"High-quality sound experience."]
];

// GET PRODUCT ID
$id = $_GET['id'] ?? 0;

// INVALID CHECK
if(!isset($products[$id])){
    echo "Product not found!";
    exit;
}

// ADD TO CART
if(isset($_GET['add'])){
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: cart.php");
    exit;
}

// BUY NOW
if(isset($_GET['buy'])){
    $_SESSION['buy_now'] = $id;
    header("Location: checkout.php");
    exit;
}

$product = $products[$id];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $product['name']; ?> | CoolShop</title>

<style>
body {
    font-family: Arial;
    background: #f5f5f5;
}

.product-page {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 40px;
}

.product-details {
    display: flex;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    gap: 20px;
}

.product-details img {
    width: 250px;
    border-radius: 10px;
}

.info {
    max-width: 300px;
}

.price {
    color: green;
    font-size: 22px;
}

.buttons {
    margin-top: 15px;
}

.buy {
    background: orange;
    padding: 10px;
    color: white;
    text-decoration: none;
}

.cart {
    background: green;
    padding: 10px;
    color: white;
    text-decoration: none;
    margin-left: 10px;
}

section {
    padding: 40px;
    text-align: center;
    background: #f9f9f9;
    margin-top: 20px;
}

footer {
    background: #222;
    color: #fff;
    text-align: center;
    padding: 15px;
}
</style>

</head>
<body>

<header>
    <h1 style="text-align:center;">🛒 CoolShop</h1>
</header>

<div class="product-page">
    <div class="product-details">

        <!-- IMAGE -->
        <img src="<?php echo $product['image']; ?>" alt="">

        <!-- INFO -->
        <div class="info">
            <h2><?php echo $product['name']; ?></h2>
            <p class="price">$<?php echo number_format($product['price'],2); ?></p>
            <p><?php echo $product['desc']; ?></p>

            <div class="buttons">
                <a href="?id=<?php echo $id; ?>&buy=1" class="buy">Buy Now</a>
                <a href="?id=<?php echo $id; ?>&add=1" class="cart">Add to Cart</a>
            </div>

            <br><br>
            <a href="index.php">⬅ Back to Home</a>
        </div>

    </div>
</div>

<!-- ABOUT -->
<section>
    <h2>About Us</h2>
    <p>CoolShop is an online shopping platform offering quality products at affordable prices.</p>
</section>

<!-- CONTACT -->
<section>
    <h2>Contact Us</h2>
    <p>Email: support@coolshop.com</p>
    <p>Phone: +91 XXXXXXXX</p>
</section>

<!-- FOOTER -->
<footer>
    <p>© 2026 CoolShop | All Rights Reserved</p>
    <p>Created by Sejal - Shraddha - Anuja</p>
</footer>

</body>
</html>