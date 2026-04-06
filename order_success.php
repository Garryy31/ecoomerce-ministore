<?php
session_start();

$order = $_SESSION['order'] ?? null;

if(!$order){
    echo "<h2 style='text-align:center;'>❌ No order found!</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Confirmed</title>

<style>
body {
    font-family: Arial;
    background: #f0fff0;
}

.container {
    width: 400px;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
}

h1 {
    color: green;
}

.details {
    text-align: left;
    margin-top: 20px;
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

<div class="container">
    <h1>✅ Order Confirmed!</h1>

    <div class="details">
        <p><b>Product:</b> <?php echo $order['product']; ?></p>
        <p><b>Price:</b> $<?php echo $order['price']; ?></p>
        <p><b>Name:</b> <?php echo $order['name']; ?></p>
        <p><b>Address:</b> <?php echo $order['address']; ?></p>
        <p><b>Phone:</b> <?php echo $order['phone']; ?></p>
        <p><b>Payment:</b> <?php echo $order['payment']; ?></p>
    </div>

    <br>
    <a href="index.php">⬅ Back to Home</a>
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