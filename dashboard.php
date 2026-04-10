<?php
session_start();
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get all orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
    <h2>My Orders</h2>
    <?php if (empty($orders)): ?>
        <div class="alert alert-info">No orders yet. <a href="index.php">Shop now</a></div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="card mb-4">
                <div class="card-header">
                    Order #<?= $order['id'] ?> | <?= $order['created_at'] ?> | 
                    <strong>Total: Rs. <?= number_format($order['total_price'], 0) ?></strong>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead>
                        <tbody>
                            <?php
                            $item_stmt = $pdo->prepare("
                                SELECT p.name, oi.quantity, p.price 
                                FROM order_items oi 
                                JOIN products p ON oi.product_id = p.id 
                                WHERE oi.order_id = ?
                            ");
                            $item_stmt->execute([$order['id']]);
                            while ($item = $item_stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td>Rs. <?= number_format($item['price']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>