<?php  
include('../config/db.php');

// Get product ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 0) {
        echo "<script>alert('Product not found'); window.location.href='all-products.php';</script>";
        exit;
    }

    $product = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Product not found'); window.location.href='all-products.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlentities($product['name']); ?> | Clothing Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f5f5f5;
      font-family: 'Poppins', sans-serif;
    }
    .product-container {
      background: #ffffff;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    h2.product-title {
      font-weight: 700;
      font-size: 2rem;
      color: #343a40;
    }
    .product-price {
      color: #00b894;
      font-size: 1.8rem;
      font-weight: 600;
      margin-bottom: 15px;
    }
    .product-desc {
      font-size: 1rem;
      color: #6c757d;
      line-height: 1.6;
    }
    .stock-info {
      color: #555;
      font-weight: 500;
      margin-top: 15px;
      font-size: 1.1rem;
    }
    .btn-buy {
      background-color: #ff6b6b;
      border: none;
      padding: 10px 25px;
      font-weight: 600;
      color: white;
    }
    .btn-buy:hover {
      background-color: #ff4757;
    }
    .btn-back {
      font-weight: 500;
    }
    .img-fluid {
      border-radius: 12px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<?php include("navbar.php"); ?>

<!-- Product Detail -->
<div class="container my-4">
  <div class="row product-container align-items-center">
    <div class="col-md-4">
      <img src="../assets/images/<?php echo htmlentities($product['image']); ?>" alt="<?php echo htmlentities($product['name']); ?>" class="img-fluid shadow-sm">
    </div>
    <div class="col-md-7">
      <h2 class="product-title mb-3"><?php echo htmlentities($product['name']); ?></h2>
      <p class="product-price">₹<?php echo $product['price']; ?></p>
      <p class="product-desc"><?php echo htmlentities($product['description']); ?></p>
      <p class="stock-info">Stock Available: <strong><?php echo $product['stock']; ?></strong></p>

      <div class="mt-4">
        <!-- Add to Cart Form -->
        <form action="../actions/add_to_cart_db.php" method="POST" class="d-flex align-items-center">
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control me-2" style="width:80px;">
          <button type="submit" class="btn btn-warning">Add to Cart</button>
        </form>
<br>
        <form action="../actions/buy_now.php" method="POST" class="d-inline ms-2">
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="btn btn-success">🛒 Buy Now</button>
        </form>
</div>
        <br><br>
        <a href="all-products.php" class="btn btn-outline-dark btn-back">← Back to Products</a>
      </div>

    </div>
  </div>
</div>

<!-- Footer -->
<?php include("footer.php"); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
