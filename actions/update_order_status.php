<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include('../config/db.php');
include('../includes/auth_check.php');
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = $order_id");
}
header('Location: ../pages/admin-orders.php');
exit;
?>
