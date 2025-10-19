<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destroy the session
session_destroy();

// Redirect to index page
header("Location: index.php");
exit();
?>
