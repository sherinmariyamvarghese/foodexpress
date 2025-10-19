<?php
session_start();
require_once 'classes/Database.php';
require_once 'classes/User.php';
require_once 'classes/Cart.php';
require_once 'classes/Order.php';

$db = new Database();
$user = new User($db);
$cart = new Cart($db);
$order = new Order($db);

if(!$user->isLoggedIn()){
    header("Location: login.php");
    exit();
}

// Add item to cart
if (isset($_POST['add_to_cart']) && isset($_POST['food_id'])) {
    $cart->add($_POST['food_id']);
    header("Location: cart.php");
    exit();
}

// Remove item
if (isset($_GET['remove'])) {
    $cart->remove($_GET['remove']);
    header("Location: cart.php");
    exit();
}

// Update quantity - increase by 1
if (isset($_POST['update_quantity']) && isset($_POST['food_id'])) {
    $food_id = $_POST['food_id'];
    
    // Add one more item to cart
    $_SESSION['cart'][] = $food_id;
    
    // Recalculate totals
    $items = $cart->getItems();
    $total = $cart->getTotal();
    
    header("Location: cart.php");
    exit();
}

// Decrease quantity
if (isset($_POST['decrease_quantity']) && isset($_POST['food_id'])) {
    $food_id = $_POST['food_id'];
    
    // Remove one item from cart
    $removed = false;
    foreach($_SESSION['cart'] as $key => $item) {
        if ($item == $food_id && !$removed) {
            unset($_SESSION['cart'][$key]);
            $removed = true;
        }
    }
    // Re-index array
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    
    // Recalculate totals
    $items = $cart->getItems();
    $total = $cart->getTotal();
    
    header("Location: cart.php");
    exit();
}

// Clear entire cart
if (isset($_GET['clear_cart'])) {
    $cart->clear();
    header("Location: cart.php");
    exit();
}

$items = $cart->getItems();
$total = $cart->getTotal();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - FoodExpress</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: linear-gradient(135deg, #fff8f3 0%, #ffe1d6 100%);
            min-height: 100vh;
        }
        
        .cart-header {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px 0;
            background: linear-gradient(135deg, #ff5e57, #ff8a80);
            border-radius: 20px;
            color: white;
            box-shadow: 0 8px 25px rgba(255, 94, 87, 0.3);
        }
        
        .cart-header h1 {
            font-size: 2.5rem;
            margin: 0;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .cart-header p {
            font-size: 1.1rem;
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .cart-items {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            padding: 20px 0;
            border-bottom: 2px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .cart-item:hover {
            background: #fafafa;
            border-radius: 15px;
            padding: 20px;
            margin: 0 -20px;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 15px;
            object-fit: cover;
            margin-right: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin: 0 0 5px 0;
        }
        
        .item-price {
            font-size: 1.1rem;
            color: #ff5e57;
            font-weight: 600;
            margin: 0;
        }
        
        .quantity-controls {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            margin: 0 20px;
        }
        
        .quantity-display {
            text-align: center;
        }
        
        .quantity-label {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
        }
        
        .quantity-buttons {
            display: flex;
            gap: 5px;
        }
        
        .quantity-btn {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 50%;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .increase-btn {
            background: #4CAF50;
            color: white;
        }
        
        .increase-btn:hover {
            background: #66bb6a;
            transform: scale(1.1);
        }
        
        .decrease-btn {
            background: #ff9800;
            color: white;
        }
        
        .decrease-btn:hover:not(:disabled) {
            background: #ffb74d;
            transform: scale(1.1);
        }
        
        .decrease-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .item-total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333;
            min-width: 80px;
            text-align: right;
        }
        
        .remove-btn {
            background: #ff4444;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .remove-btn:hover {
            background: #ff6666;
            transform: translateY(-2px);
        }
        
        .cart-summary {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        
        .summary-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
            margin: 0 0 20px 0;
            text-align: center;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .summary-row.total {
            font-size: 1.3rem;
            font-weight: 700;
            color: #ff5e57;
            border-bottom: 2px solid #ff5e57;
            margin-top: 20px;
        }
        
        .cart-actions {
            display: flex;
            gap: 15px;
            margin: 30px 0;
            justify-content: center;
        }
        
        .action-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .clear-btn {
            background: #ff4444;
            color: white;
        }
        
        .clear-btn:hover {
            background: #ff6666;
            transform: translateY(-2px);
        }
        
        .add-more-btn {
            background: #4CAF50;
            color: white;
        }
        
        .add-more-btn:hover {
            background: #66bb6a;
            transform: translateY(-2px);
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .empty-cart h2 {
            color: #666;
            margin-bottom: 20px;
        }
        
        .empty-cart p {
            color: #999;
            margin-bottom: 30px;
        }
        
        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
            }
            
            .quantity-controls {
                margin: 15px 0;
            }
        }
    </style>
</head>
<body>
<div class="cart-container">
    <div class="cart-header">
        <h1>🛍️ Your Shopping Cart</h1>
        <p>Review your items and proceed to checkout</p>
    </div>

<?php if(empty($items)) { ?>
    <div class="empty-cart">
        <h2>🛒 Your cart is empty</h2>
        <p>Looks like you haven't added any delicious food items yet!</p>
        <a href="index.php" class="action-btn add-more-btn">🍕 Browse Menu</a>
    </div>
<?php } else { ?>
    <div class="cart-content">
        <div class="cart-items">
            <?php 
            $item_counts = array_count_values($_SESSION['cart']);
            $displayed_items = [];
            foreach($items as $i){
                if(!in_array($i['id'], $displayed_items)) {
                    $displayed_items[] = $i['id'];
                    $quantity = $item_counts[$i['id']];
                    $item_total = $i['price'] * $quantity;
            ?>
            <div class="cart-item">
                <img src="<?php echo $i['image']; ?>" alt="<?php echo htmlspecialchars($i['name']); ?>" class="item-image">
                <div class="item-details">
                    <h3 class="item-name"><?php echo htmlspecialchars($i['name']); ?></h3>
                    <p class="item-price">₹<?php echo number_format($i['price'], 2); ?> each</p>
                </div>
                <div class="quantity-controls">
                    <div class="quantity-display">
                        <span class="quantity-label">Qty: <?php echo $quantity; ?></span>
                    </div>
                    <div class="quantity-buttons">
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="food_id" value="<?php echo $i['id']; ?>">
                            <button type="submit" name="decrease_quantity" class="quantity-btn decrease-btn" <?php echo $quantity <= 1 ? 'disabled' : ''; ?>>-</button>
                        </form>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="food_id" value="<?php echo $i['id']; ?>">
                            <button type="submit" name="update_quantity" class="quantity-btn increase-btn">+</button>
                        </form>
                    </div>
                </div>
                <div class="item-total">₹<?php echo number_format($item_total, 2); ?></div>
                <a href="?remove=<?php echo $i['id']; ?>" class="remove-btn" onclick="return confirm('Remove this item from cart?')">Remove</a>
            </div>
            <?php 
                }
            } 
            ?>
        </div>
        
        <div class="cart-summary">
            <h3 class="summary-title">📋 Order Summary</h3>
            <div class="summary-row">
                <span>Items (<?php echo $cart->getUniqueItemCount(); ?> types, <?php echo $cart->getTotalItemCount(); ?> total)</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Delivery Fee</span>
                <span>₹0.00</span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span>₹<?php echo number_format($total, 2); ?></span>
            </div>
        </div>
    </div>
    
    <div class="cart-actions">
        <a href="?clear_cart=1" class="action-btn clear-btn" onclick="return confirm('Are you sure you want to clear your cart?')">🗑️ Clear Cart</a>
        <a href="my_orders.php" class="action-btn" style="background: #2196f3; color: white;">📋 My Orders</a>
        <a href="index.php" class="action-btn add-more-btn">➕ Add More Food</a>
    </div>
    <!-- Address Collection Form -->
    <div class="address-container" style="max-width: 800px; margin: 30px auto; padding: 40px;">
        <h3 style="text-align: center; font-size: 1.8rem; color: #333; margin-bottom: 30px;">📋 Delivery Address</h3>
        <form id="addressForm" style="display: grid; gap: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label for="full_name" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo $_SESSION['user_name']; ?>" required 
                           style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease;">
                </div>
                
                <div>
                    <label for="phone" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required 
                           style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease;" 
                           placeholder="Enter your phone number">
                </div>
            </div>
            
            <div>
                <label for="address" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Complete Address</label>
                <textarea id="address" name="address" required 
                          style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; height: 100px; resize: vertical; transition: all 0.3s ease;" 
                          placeholder="Enter your complete delivery address"></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label for="city" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">City</label>
                    <input type="text" id="city" name="city" required 
                           style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease;" 
                           placeholder="Enter your city">
                </div>
                
                <div>
                    <label for="pincode" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Pincode</label>
                    <input type="text" id="pincode" name="pincode" required 
                           style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease;" 
                           placeholder="Enter pincode">
                </div>
            </div>
            
            <button type="button" id="payButton" 
                    style="width: 100%; padding: 15px; background: linear-gradient(135deg, #ff5e57, #ff8a80); color: white; border: none; border-radius: 15px; font-size: 1.2rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; margin-top: 20px;">
                💳 Proceed to Payment
            </button>
        </form>
    </div>

    <script>
        // Add focus effects to form inputs
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.borderColor = '#ff5e57';
                    this.style.boxShadow = '0 0 0 3px rgba(255, 94, 87, 0.1)';
                });
                
                input.addEventListener('blur', function() {
                    if (this.value.trim()) {
                        this.style.borderColor = '#4CAF50';
                    } else {
                        this.style.borderColor = '#e0e0e0';
                    }
                    this.style.boxShadow = 'none';
                });
            });
        });

        document.getElementById('payButton').onclick = function(e){
            // Add loading state
            this.innerHTML = '⏳ Processing...';
            this.disabled = true;
            
            // Validate form
            var form = document.getElementById('addressForm');
            var formData = new FormData(form);
            
            // Check if all required fields are filled
            var requiredFields = ['full_name', 'phone', 'address', 'city', 'pincode'];
            var isValid = true;
            
            requiredFields.forEach(function(field) {
                var input = document.getElementById(field);
                if (!input.value.trim()) {
                    input.style.borderColor = '#ff4444';
                    input.style.boxShadow = '0 0 0 3px rgba(255, 68, 68, 0.1)';
                    isValid = false;
                } else {
                    input.style.borderColor = '#4CAF50';
                    input.style.boxShadow = 'none';
                }
            });
            
            if (!isValid) {
                alert('Please fill in all required fields');
                // Reset button
                document.getElementById('payButton').innerHTML = '💳 Proceed to Payment';
                document.getElementById('payButton').disabled = false;
                return;
            }
            
            // Store address in session (you might want to save this to database)
            var addressData = {
                full_name: formData.get('full_name'),
                phone: formData.get('phone'),
                address: formData.get('address'),
                city: formData.get('city'),
                pincode: formData.get('pincode')
            };
            
            // Store in sessionStorage for now (in real app, save to database)
            sessionStorage.setItem('delivery_address', JSON.stringify(addressData));
            
            var options = {
                "key": "rzp_test_1TSGXPk46TbXBv", // your test key
                "amount": "<?php echo $total * 100; ?>",
                "currency": "INR",
                "name": "FoodExpress",
                "description": "Order Payment",
                "image": "images/burger.jpg",
                "handler": function (response){
                    // Redirect to success page with address data
                    var address = sessionStorage.getItem('delivery_address');
                    window.location.href = "success.php?payment_id=" + response.razorpay_payment_id + "&address=" + encodeURIComponent(address);
                },
                "prefill": {
                    "name": formData.get('full_name'),
                    "email": "test@example.com",
                    "contact": formData.get('phone')
                },
                "theme": {
                    "color": "#ff5e57"
                }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
            
            // Reset button after opening payment
            document.getElementById('payButton').innerHTML = '💳 Proceed to Payment';
            document.getElementById('payButton').disabled = false;
            e.preventDefault();
        }
    </script>

<?php } ?>
</div>
</body>
</html>
