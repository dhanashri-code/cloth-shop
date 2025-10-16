<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once('../config/db.php');

// Require login (DB cart is tied to a user)
if (empty($_SESSION['user_id'])) {
    header('Location: ../pages/login.php');
    exit;
}

// Must be POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method');
}

// Accept either product_id or id (for backward compatibility)
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id'])
             : (isset($_POST['id']) ? intval($_POST['id']) : 0);
$quantity   = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($product_id <= 0) { die('No product selected'); }
if ($quantity < 1)    { $quantity = 1; }

$user_id = intval($_SESSION['user_id']);

// Make sure the product exists (prevents foreign key errors)
$prodRes = mysqli_query($conn, "SELECT id FROM products WHERE id = $product_id");
if (!$prodRes || mysqli_num_rows($prodRes) === 0) {
    die('Invalid product');
}

// Get or create the user’s cart (single cart per user)
$cartRes = mysqli_query($conn, "SELECT id FROM cart WHERE user_id = $user_id LIMIT 1");
if ($cartRes && mysqli_num_rows($cartRes) > 0) {
    $cart_id = mysqli_fetch_assoc($cartRes)['id'];
} else {
    $ins = mysqli_query($conn, "INSERT INTO cart (user_id) VALUES ($user_id)");
    if (!$ins) { die('Failed to create cart: ' . mysqli_error($conn)); }
    $cart_id = mysqli_insert_id($conn);
}

// Upsert cart item
$checkRes = mysqli_query($conn, "SELECT id, quantity FROM cart_items WHERE cart_id = $cart_id AND product_id = $product_id");
if ($checkRes && mysqli_num_rows($checkRes) > 0) {
    $item   = mysqli_fetch_assoc($checkRes);
    $newQty = intval($item['quantity']) + $quantity;
    mysqli_query($conn, "UPDATE cart_items SET quantity = $newQty WHERE id = {$item['id']}");
} else {
    mysqli_query($conn, "INSERT INTO cart_items (cart_id, product_id, quantity) VALUES ($cart_id, $product_id, $quantity)");
}

header('Location: ../pages/cart.php');
exit;
