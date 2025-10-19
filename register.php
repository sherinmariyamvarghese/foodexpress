<?php
require_once 'classes/Database.php';
require_once 'classes/User.php';
$db = new Database();
$user = new User($db);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if($user->register($_POST['name'], $_POST['email'], $_POST['password'])){
        header("Location: login.php");
        exit();
    } else {
        $error = "Error registering user!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - FastBite</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-container">
    <h2>🍕 Create Your Account</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" class="btn">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
