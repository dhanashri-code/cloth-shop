<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include('../config/db.php');
?>
<nav class="navbar navbar-expand-lg custom-navbar shadow-sm sticky-top" style="background: linear-gradient(135deg,#3a0ca3,#7209b7,#4361ee); padding:0.8rem 1rem; border-bottom:3px solid #4cc9f0;">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="index.php">🧥 Clothing Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="all-products.php">All Products</a></li>

        <?php if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin'): ?>

    <!-- Admin Navigation -->
    <li class="nav-item"><a class="nav-link text-white" href="manage-products.php">Manage Products</a></li>
    <li class="nav-item"><a class="nav-link text-white" href="admin-dashboard.php">Admin Dashboard</a></li>
    <li class="nav-item"><a class="nav-link text-white" href="admin-orders.php">Orders</a></li>
    <li class="nav-item"><a class="nav-link text-white" href="../actions/logout.php">
        Logout (<?php echo htmlentities($_SESSION['name']); ?>)
    </a></li>

<?php elseif (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'user'): ?>

    <!-- User Navigation -->
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
            Categories
        </a>
        <ul class="dropdown-menu">
            <?php
            $catQuery = "SELECT id, name FROM categories";
            $catResult = mysqli_query($conn, $catQuery);
            while ($cat = mysqli_fetch_assoc($catResult)) {
                echo '<li><a class="dropdown-item" href="single-category.php?id=' . $cat['id'] . '">' . $cat['name'] . '</a></li>';
            }
            ?>
        </ul>
    </li>
    <li class="nav-item"><a class="nav-link text-white" href="cart.php">Cart</a></li>
    <li class="nav-item"><a class="nav-link text-white" href="my-orders.php">My Orders</a></li>
    <li class="nav-item"><a class="nav-link text-white" href="../actions/logout.php">
        Logout (<?php echo htmlentities($_SESSION['name']); ?>)
    </a></li>

<?php else: ?>

    <!-- Guest Navigation -->
    <li class="nav-item"><a class="nav-link text-white" href="login.php">Login</a></li>
    <li class="nav-item"><a class="nav-link text-white" href="register.php">Register</a></li>

<?php endif; ?>

    </div>
  </div>
</nav>
