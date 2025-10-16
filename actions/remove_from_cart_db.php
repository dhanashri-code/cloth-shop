<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) { header('Location: ../pages/login.php'); exit; }
if (!isset($_GET['id'])) { header('Location: ../pages/cart.php'); exit; }
$product_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];
$cartRes = mysqli_query($conn, "SELECT id FROM cart WHERE user_id = $user_id");
if (mysqli_num_rows($cartRes) > 0) {
    $cart = mysqli_fetch_assoc($cartRes);
    $cart_id = $cart['id'];
    mysqli_query($conn, "DELETE FROM cart_items WHERE cart_id = $cart_id AND product_id = $product_id");
}
header('Location: ../pages/cart.php');
exit;
?>
