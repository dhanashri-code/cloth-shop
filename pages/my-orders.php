<?php 
if (session_status() === PHP_SESSION_NONE) session_start();
include('../config/db.php');
include('../includes/auth_check.php');
require_login();

$user_id = $_SESSION['user_id'];

// Get orders
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .order-card {
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 15px;
            background: #fff;
        }
        .order-status {
            font-weight: 600;
            text-transform: capitalize;
        }
        .order-status.pending {
            color: #ffc107;
        }
        .order-status.confirmed {
            color: #28a745;
        }
        .order-status.cancelled {
            color: #dc3545;
        }
        .product-list {
            margin-top: 10px;
        }
        .product-list li {
            font-size: 0.95rem;
            color: #555;
        }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container my-4">
    <h3 class="mb-4">My Orders</h3>

    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-success"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($orders) === 0): ?>
        <div class="alert alert-info">You have no orders.</div>
    <?php else: ?>
        <?php while ($o = mysqli_fetch_assoc($orders)): ?>
            <div class="order-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Order #<?= $o['id']; ?></h5>
                        <p class="mb-1 text-muted small"><?= date("F j, Y, g:i a", strtotime($o['created_at'])); ?></p>
                    </div>
                    <span class="order-status <?= strtolower($o['status']); ?>"><?= $o['status']; ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total:</strong> <span>₹<?= $o['total_amount']; ?></span>
                </div>

                <!-- Product List -->
                <ul class="product-list">
                    <?php
                    $order_id = $o['id'];
                    $itemsRes = mysqli_query($conn, "
                        SELECT p.name, oi.quantity 
                        FROM order_items oi 
                        JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = $order_id
                    ");
                    while ($item = mysqli_fetch_assoc($itemsRes)) {
                        echo "<li>{$item['name']} (x{$item['quantity']})</li>";
                    }
                    ?>
                </ul>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
