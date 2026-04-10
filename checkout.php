<?php
session_start();
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Handle order placement
$order_placed = false;
$order_id = null;
$total = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Calculate total
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $p) {
        $total += $p['price'] * $_SESSION['cart'][$p['id']];
    }
    
    // Insert order
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $total]);
    $order_id = $pdo->lastInsertId();
    
    // Insert order items
    $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $stmt_item->execute([$order_id, $pid, $qty]);
    }
    
    // Clear cart
    unset($_SESSION['cart']);
    $order_placed = true;
}
?>

<div class="container my-5">
    <?php if ($order_placed): ?>
        <div class="alert alert-success text-center">
            <h3>🎉 Order Placed Successfully!</h3>
            <p>Order ID: <strong>#<?= $order_id ?></strong></p>
            <p>Total Amount: Rs. <?= number_format($total, 0) ?></p>
            <a href="dashboard.php" class="btn btn-primary">View My Orders</a>
        </div>
    <?php else: ?>
        <h2>Checkout</h2>
        <!-- Cart summary (same logic as cart.php) -->
        <?php 
        // Reuse the same cart display logic (shortened for space)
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
        <table class="table">
            <!-- Same table as cart.php but without update/remove -->
            <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>Rs. <?= number_format($item['price']) ?></td>
                    <td>Rs. <?= number_format($item['subtotal']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="text-end">
            <h4>Grand Total: Rs. <?= number_format($total, 0) ?></h4>
            <form method="POST">
                <button type="submit" name="place_order" class="btn btn-success btn-lg">Place Order & Pay (Cash on Delivery)</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>