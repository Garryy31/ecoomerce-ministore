<?php
session_start();

$products = [
    1 => ["name"=>"Leather Jacket", "price"=>129.99, "image"=>"images/jacket.jpg.webp", "category"=>"Fashion"],
    2 => ["name"=>"Sunglasses", "price"=>29.99, "image"=>"images/sunglasses.jpg.webp", "category"=>"Fashion"],
    3 => ["name"=>"Running Shoes", "price"=>79.50, "image"=>"images/shoes.jpg.webp", "category"=>"Fashion"],
    4 => ["name"=>"Smart Watch", "price"=>199.00, "image"=>"images/watch.jpg.webp", "category"=>"Electronics"],
    5 => ["name"=>"Backpack", "price"=>49.99, "image"=>"images/backpack.jpg.webp", "category"=>"Accessories"],
    6 => ["name"=>"Headphones", "price"=>149.99, "image"=>"images/headphones.jpg.webp", "category"=>"Electronics"]
];

// ADD TO CART
if(isset($_GET['add'])){
    $id = (int)$_GET['add'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location:index.php");
    exit;
}

// BUY NOW
if(isset($_GET['buy'])){
    $id = (int)$_GET['buy'];
    $_SESSION['buy_now'] = $id;
    header("Location:checkout.php");
    exit;
}

// SEARCH
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CoolShop</title>
<link rel="stylesheet" href="style.css">

<style>
.buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
}

.buy {
    background: orange;
}

.cart {
    background: green;
    color: white;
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

/* 🔥 clickable product */
.product a {
    text-decoration: none;
    color: black;
}
</style>

</head>
<body>

<header class="navbar">
    <h1 class="logo">🛒 CoolShop</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart(<?php echo array_sum($_SESSION['cart'] ?? []); ?>)</a>
    </nav>
</header>

<div class="container">
<?php foreach($products as $id=>$p): 

if($search && stripos($p['name'], $search) === false) continue;
if($category && $p['category'] != $category) continue;

?>
<div class="product">

    <!-- 🔥 CLICKABLE PRODUCT -->
    <a href="product.php?id=<?php echo $id; ?>">
        <img src="<?php echo $p['image'];?>" alt="">
        <h2><?php echo $p['name'];?></h2>
    </a>

    <p>$<?php echo number_format($p['price'],2);?></p>

    <div class="buttons">
        <a href="?buy=<?php echo $id;?>" class="btn buy">Buy Now</a>
        <a href="?add=<?php echo $id;?>" class="btn cart">Add to Cart</a>
    </div>

</div>
<?php endforeach; ?>
</div>

<!-- ABOUT -->
<section class="about">
    <h2>About Us</h2>
    <p>CoolShop is an online shopping platform offering quality products at affordable prices.</p>
</section>

<!-- CONTACT -->
<section class="contact">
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