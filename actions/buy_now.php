<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include('../config/db.php');
include('../includes/auth_check.php');
require_login();

$user_id    = intval($_SESSION['user_id']);
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$quantity   = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($product_id <= 0 || $quantity < 1) {
    die("Invalid request");
}

// Fetch product price
$pRes = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
if (mysqli_num_rows($pRes) === 0) {
    die("Product not found");
}
$product = mysqli_fetch_assoc($pRes);
$total   = $product['price'] * $quantity;

// Create order
mysqli_query($conn, "INSERT INTO orders (user_id, total_amount, status) VALUES ($user_id, $total, 'pending')");
$order_id = mysqli_insert_id($conn);

// Insert order item
mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
    VALUES ($order_id, $product_id, $quantity, {$product['price']})");

$_SESSION['flash'] = "Order placed successfully!";
header("Location: ../pages/my-orders.php");
exit;
?>
