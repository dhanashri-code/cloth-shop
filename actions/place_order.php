<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include('../config/db.php');
include('../includes/auth_check.php');
require_login();
$user_id = $_SESSION['user_id'];

// get cart id and items
$cartRes = mysqli_query($conn, "SELECT id FROM cart WHERE user_id = $user_id");
if (mysqli_num_rows($cartRes) === 0) {
    header('Location: ../pages/cart.php');
    exit;
}
$cart = mysqli_fetch_assoc($cartRes);
$cart_id = $cart['id'];
$itRes = mysqli_query($conn, "SELECT ci.product_id, ci.quantity, p.price FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.cart_id = $cart_id");

$total = 0;
$items = [];
while ($r = mysqli_fetch_assoc($itRes)) {
    $items[] = $r;
    $total += $r['price'] * $r['quantity'];
}

// create order
mysqli_query($conn, "INSERT INTO orders (user_id, total_amount, status) VALUES ($user_id, $total, 'pending')");
$order_id = mysqli_insert_id($conn);

// insert order_items
foreach ($items as $it) {
    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, {$it['product_id']}, {$it['quantity']}, {$it['price']})");
}

// clear cart items
mysqli_query($conn, "DELETE FROM cart_items WHERE cart_id = $cart_id");

$_SESSION['flash'] = 'Order placed successfully.';
header('Location: ../pages/my-orders.php');
exit;
?>
