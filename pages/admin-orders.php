<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include('../config/db.php');
include('../includes/auth_check.php');
require_admin();

$orders = mysqli_query($conn, "SELECT o.*, u.name as user_name 
                                FROM orders o 
                                JOIN users u ON o.user_id = u.id 
                                ORDER BY o.created_at DESC");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        
        .badge {
            font-size: 0.9rem;
        }
        .table thead {
            background: #0d6efd;
            color: white;
        }
        .table tbody tr:hover {
            background: #f1f1f1;
        }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container mt-4">
    
    <h3 class="mb-4">📦 All Orders</h3>

    <?php if (mysqli_num_rows($orders) === 0): ?>
        <div class="alert alert-info">No orders yet.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($o = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td><?= $o['id']; ?></td>
                        <td><?= htmlentities($o['user_name']); ?></td>
                        <td>₹<?= $o['total_amount']; ?></td>
                        <td>
                            <?php
                                $badgeClass = match($o['status']) {
                                    'pending'   => 'bg-warning text-dark',
                                    'confirmed' => 'bg-success',
                                    'cancelled' => 'bg-danger',
                                    default     => 'bg-secondary'
                                };
                            ?>
                            <span class="badge <?= $badgeClass; ?>"><?= ucfirst($o['status']); ?></span>
                        </td>
                        <td><?= $o['created_at']; ?></td>
                        <td>
                            <form method="post" action="../actions/update_order_status.php" class="d-flex gap-2">
                                <input type="hidden" name="order_id" value="<?= $o['id']; ?>">
                                <select name="status" class="form-select form-select-sm w-auto">
                                    <option value="pending"   <?= ($o['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?= ($o['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="cancelled" <?= ($o['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <button class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
