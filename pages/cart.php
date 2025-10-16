<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once('../config/db.php');

// Redirect if not logged in
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = intval($_SESSION['user_id']);
$items = [];

// Get user's cart
$cartRes = mysqli_query($conn, "SELECT id FROM cart WHERE user_id = $user_id LIMIT 1");
if ($cartRes && mysqli_num_rows($cartRes) > 0) {
    $cart_id = mysqli_fetch_assoc($cartRes)['id'];

    // Fetch cart items with product details
    $itRes = mysqli_query($conn, "
        SELECT ci.product_id, ci.quantity, p.name, p.price, p.image
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.id
        WHERE ci.cart_id = $cart_id
    ");

    while ($r = mysqli_fetch_assoc($itRes)) {
        $items[] = $r;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset='utf-8'>
    <title>My Cart</title>
    <link rel='stylesheet' href='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>
</head>
<body class='bg-light'>

<?php include('navbar.php'); ?>

<div class='container-fluid mt-6'>
    <div class="shadow-lg">
        <div class="md-4">
            <h3 class="mb-0">🛒 My Cart</h3>
        </div>
        <div class="card-body">

            <?php if (count($items) === 0): ?>
                <div class='alert alert-info text-center'>Your cart is empty.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class='table table-bordered table-hover'>
                        <thead class="thead-dark">
                            <tr>
                                <th>Product</th>
                                <th>Image</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $grand = 0; foreach ($items as $it): ?>
                            <?php $total = $it['price'] * $it['quantity']; $grand += $total; ?>
                            <tr>
                                <td><strong><?php echo htmlentities($it['name']); ?></strong></td>
                                <td><img src="../assets/images/<?php echo $it['image']; ?>" class="img-thumbnail" width='70'></td>
                                <td>₹<?php echo number_format($it['price']); ?></td>
                                <td><?php echo $it['quantity']; ?></td>
                                <td>₹<?php echo number_format($total); ?></td>
                                <td>
                                    <a href="../actions/remove_from_cart_db.php?id=<?php echo $it['product_id']; ?>" 
                                       class='btn btn-sm btn-danger'>Remove</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                            <tr class="table-secondary">
                                <td colspan='4' class="text-right"><strong>Grand Total</strong></td>
                                <td colspan="2"><strong>₹<?php echo number_format($grand); ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-right">
                    <form method='post' action='../actions/place_order.php'>
                        <button class='btn btn-success btn-lg'>✅ Place Order</button>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>


