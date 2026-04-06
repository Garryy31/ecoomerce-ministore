<?php
session_start();

$products = [
    1 => ["name"=>"Leather Jacket", "price"=>129.99],
    2 => ["name"=>"Sunglasses", "price"=>29.99],
    3 => ["name"=>"Running Shoes", "price"=>79.50],
    4 => ["name"=>"Smart Watch", "price"=>199.00],
    5 => ["name"=>"Backpack", "price"=>49.99],
    6 => ["name"=>"Headphones", "price"=>149.99]
];

$id = $_SESSION['buy_now'] ?? null;

if(!$id){
    echo "<h2 style='text-align:center;'>❌ No product selected!</h2>";
    exit;
}

$product = $products[$id];
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<style>
body {
    font-family: Arial;
    background: #f5f5f5;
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
    margin-bottom: 20px;
}

.price {
    color: green;
    font-size: 20px;
}

input {
    width: 90%;
    padding: 10px;
    margin: 8px 0;
}

button {
    background: orange;
    border: none;
    padding: 10px 20px;
    color: white;
    cursor: pointer;
}

.success {
    color: green;
    margin-top: 15px;
}
</style>

</head>
<body>

<div class="container">
    <h1>🧾 Checkout</h1>

    <h2><?php echo $product['name']; ?></h2>
    <p class="price">$<?php echo $product['price']; ?></p>

    <!-- ADDRESS FORM -->
    <form method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>

        <button type="submit" name="confirm">Place Order</button>
    </form>

<?php
if(isset($_POST['confirm'])){
    echo "<p class='success'>✅ Order Placed Successfully!</p>";
    unset($_SESSION['buy_now']);
}
?>

</div>

</body>
</html>