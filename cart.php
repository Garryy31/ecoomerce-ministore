<?php
session_start();

$products = [
    1 => ["name"=>"Leather Jacket", "price"=>129.99, "image"=>"images/jacket.jpg.webp"],
    2 => ["name"=>"Sunglasses", "price"=>29.99, "image"=>"images/sunglasses.jpg.webp"],
    3 => ["name"=>"Running Shoes", "price"=>79.50, "image"=>"images/shoes.jpg.webp"],
    4 => ["name"=>"Smart Watch", "price"=>199.00, "image"=>"images/watch.jpg.webp"],
    5 => ["name"=>"Backpack", "price"=>49.99, "image"=>"images/backpack.jpg.webp"],
    6 => ["name"=>"Headphones", "price"=>149.99, "image"=>"images/headphones.jpg.webp"]
];

// REMOVE
if(isset($_GET['remove'])){
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// QTY
if(isset($_GET['inc'])){
    $_SESSION['cart'][(int)$_GET['inc']]++;
}
if(isset($_GET['dec'])){
    $id = (int)$_GET['dec'];
    if($_SESSION['cart'][$id] > 1){
        $_SESSION['cart'][$id]--;
    }
}

// DIRECT CHECKOUT
if(isset($_GET['checkout'])){
    $_SESSION['buy_now'] = (int)$_GET['checkout'];
    header("Location: checkout.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart | CoolShop</title>
<link rel="stylesheet" href="style.css">

<style>
.cart-box {
    width: 85%;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
}

.cart-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #ddd;
    padding: 15px 0;
}

.cart-item img {
    width: 80px;
    border-radius: 10px;
}

.qty-btn {
    padding: 5px 10px;
    background: #555;
    color: white;
    text-decoration: none;
}

.remove {
    background: red;
    padding: 5px 10px;
    color: white;
    text-decoration: none;
}

.checkout-btn {
    background: orange;
    padding: 6px 12px;
    color: white;
    text-decoration: none;
}

.final-checkout {
    background: green;
    color: white;
    padding: 12px 20px;
    float: right;
    text-decoration: none;
}
</style>

</head>
<body>

<header class="navbar">
    <h1>🛒 CoolShop</h1>
    <a href="index.php">Home</a>
</header>

<div class="cart-box">
<h2>Your Cart</h2>

<?php if(empty($cart)): ?>
    <p>🛒 Cart is empty</p>
<?php else: ?>

<?php foreach($cart as $id => $qty): 
$item = $products[$id];
$subtotal = $item['price'] * $qty;
$total += $subtotal;
?>

<div class="cart-item">

    <!-- IMAGE -->
    <img src="<?php echo $item['image']; ?>">

    <!-- NAME + PRICE -->
    <div>
        <h3><?php echo $item['name']; ?></h3>
        <p>$<?php echo $item['price']; ?></p>
    </div>

    <!-- QTY -->
    <div>
        <a href="?dec=<?php echo $id; ?>" class="qty-btn">-</a>
        <?php echo $qty; ?>
        <a href="?inc=<?php echo $id; ?>" class="qty-btn">+</a>
    </div>

    <!-- SUBTOTAL -->
    <div>
        <p>$<?php echo number_format($subtotal,2); ?></p>
    </div>

    <!-- ACTIONS -->
    <div>
        <a href="?checkout=<?php echo $id; ?>" class="checkout-btn">Buy Now</a>
        <a href="?remove=<?php echo $id; ?>" class="remove">Remove</a>
    </div>

</div>

<?php endforeach; ?>

<h2>Total: $<?php echo number_format($total,2); ?></h2>

<a href="checkout.php" class="final-checkout">Proceed All</a>

<?php endif; ?>

</div>


</body>
</html>