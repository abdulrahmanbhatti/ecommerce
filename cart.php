<?php
session_start();
require_once 'config/db.php';
require_once 'includes/header.php';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    
    $action = $_POST['action'];
    $pid = (int)$_POST['product_id'];
    
    if ($action === 'update') {
        $qty = max(1, (int)$_POST['quantity']);
        $_SESSION['cart'][$pid] = $qty;
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$pid]);
    }
    header("Location: cart.php");
    exit;
}

// Get cart products
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $p) {
        $qty = $_SESSION['cart'][$p['id']];
        $subtotal = $p['price'] * $qty;
        $total += $subtotal;
        $cart_items[] = array_merge($p, ['qty' => $qty, 'subtotal' => $subtotal]);
    }
}
?>

<div class="container my-5">
    <h2>Your Cart</h2>
    <?php if (empty($cart_items)): ?>
        <div class="alert alert-info">Your cart is empty. <a href="index.php">Browse products</a></div>
    <?php else: ?>
        <table class="table table-bordered">
            <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>Rs. <?= number_format($item['price'], 0) ?></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <input type="number" name="quantity" value="<?= $item['qty'] ?>" min="1" style="width:70px;" class="form-control d-inline">
                            <button class="btn btn-sm btn-outline-primary">Update</button>
                        </form>
                    </td>
                    <td>Rs. <?= number_format($item['subtotal'], 0) ?></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <button class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="text-end">
            <h4>Total: Rs. <?= number_format($total, 0) ?></h4>
            <a href="checkout.php" class="btn btn-success btn-lg">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>