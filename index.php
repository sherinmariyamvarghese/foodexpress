<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'classes/Food.php';
$foodObj = new Food();
$foods = $foodObj->getAllFoods();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FoodExpress - Online Food Ordering</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #fff8f0;
            overflow-x: hidden;
        }

        header {
            background-color: #ff7043;
            color: white;
            text-align: center;
            padding: 20px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .container {
            text-align: center;
            padding: 20px;
        }

        .foods {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 40px;
        }

        .food-card {
            width: 220px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background: white;
            transition: 0.3s;
        }
        .food-card:hover {
            transform: scale(1.05);
        }
        .food-card img {
            width: 100%;
            height: 150px;
            border-radius: 15px 15px 0 0;
        }
        .food-card h3 {
            margin: 10px 0;
        }
        .food-card p {
            color: #333;
        }
        button, .login-btn {
            background-color: #ff7043;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            margin-bottom: 10px;
            text-decoration: none;
            display: inline-block;
        }
        button:hover, .login-btn:hover {
            background-color: #ff5722;
        }

        .marquee {
            margin-top: 60px;
            overflow: hidden;
            white-space: nowrap;
            background: #fff3e0;
            padding: 20px 0;
            position: relative;
        }
        .marquee img {
            display: inline-block;
            margin-right: 40px;
            animation: move 25s linear infinite;
        }
        @keyframes move {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .top-buttons {
            text-align: right;
            padding: 15px;
        }
        .top-buttons a {
            margin: 0 10px;
            text-decoration: none;
            background-color: #ff7043;
            color: white;
            padding: 8px 15px;
            border-radius: 10px;
        }
        .top-buttons a:hover {
            background-color: #ff5722;
        }

        h2 {
            margin-top: 10px;
            color: #444;
        }
    </style>
</head>
<body>

<header>
    <h1>🍕 Welcome to FoodExpress 🍔</h1>
</header>

<div class="top-buttons">
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php else: ?>
        <span style="color: #ff7043; font-weight: bold;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
        <a href="cart.php">🛒 My Cart</a>
        <a href="my_orders.php">📋 My Orders</a>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
</div>

<div class="container">
    <h2>Order Your Favorite Food</h2>
    <div class="foods">
        <?php while ($food = $foods->fetch_assoc()) : ?>
            <div class="food-card">
                <img src="<?php echo $food['image']; ?>" alt="">
                <h3><?php echo htmlspecialchars($food['name']); ?></h3>
                <p>₹<?php echo number_format($food['price'], 2); ?></p>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <form action="cart.php" method="post">
                        <input type="hidden" name="food_id" value="<?php echo $food['id']; ?>">
                        <button type="submit" name="add_to_cart">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="login-btn">Login to Add</a>
                <?php endif; ?>

            </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="marquee">
    <img src="images/pizza.jpg" width="120">
    <img src="images/burger.jpg" width="120">
    <img src="images/pasta.jpg" width="120">
    <img src="images/shake.jpg" width="120">
    <img src="images/pizza.jpg" width="120">
    <img src="images/burger.jpg" width="120">
    <img src="images/coldcoffee.jpg" width="120">
    <img src="images/chocolatecake.jpg" width="120">
    <img src="images/pizza.jpg" width="120">
    <img src="images/burger.jpg" width="120">
    <img src="images/pasta.jpg" width="120">
    <img src="images/shake.jpg" width="120">
    <img src="images/pizza.jpg" width="120">
    <img src="images/burger.jpg" width="120">

</div>

</body>
</html>
