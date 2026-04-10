<?php
session_start();
require_once 'config/db.php';
require_once 'includes/header.php';

// Handle Add to Cart from homepage
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $product_id = (int)$_POST['product_id'];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + 1;
    echo "<script>alert('Product added to cart!');</script>";
}
?>

<div class="container my-5">
    <h1 class="mb-4 text-center">Featured Products</h1>
    <div class="row">
        <?php
        $stmt = $pdo->query("SELECT * FROM products");
        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card product-card h-100 shadow-sm">
                <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>" style="height: 220px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                    <p class="card-text flex-grow-1"><?= htmlspecialchars($product['description']) ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <h4 class="text-success">Rs. <?= number_format($product['price'], 0) ?></h4>
                        <form method="POST">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <input type="hidden" name="action" value="add">
                            <button type="submit" class="btn btn-primary">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>