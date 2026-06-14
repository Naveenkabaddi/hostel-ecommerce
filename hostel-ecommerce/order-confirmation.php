<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('index.php');
}

$order_items = getOrderItems($pdo, $order_id);

$page_title = 'Order Confirmed';
include 'includes/header.php';
?>

<div class="confirmation-page">
    <div class="success-icon"><i class="fas fa-check-circle"></i></div>
    <h1>Order Placed Successfully! 🎉</h1>
    <p>Your order has been placed and is pending confirmation. You will receive a notification soon.</p>

    <div class="auth-card" style="max-width:500px;margin:0 auto;text-align:left;">
        <h3 style="margin-bottom:16px;">Order #<?php echo $order['id']; ?></h3>
        <p><strong>Status:</strong> <span class="status-badge pending">Pending</span></p>
        <p><strong>Total:</strong> <?php echo formatPrice($order['total_amount']); ?></p>
        <p><strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
        <p><strong>Delivery:</strong> <?php echo htmlspecialchars($order['address']); ?></p>

        <h4 style="margin:20px 0 12px;">Items Ordered</h4>
        <?php foreach ($order_items as $item): ?>
            <div class="checkout-item">
                <span><?php echo htmlspecialchars($item['product_name']); ?> x<?php echo $item['quantity']; ?></span>
                <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top:32px;">
        <a href="index.php" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
