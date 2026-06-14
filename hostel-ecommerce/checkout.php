<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$cart_items = getCartItems($pdo, $user_id);

if (empty($cart_items)) {
    redirect('cart.php');
}

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$user_stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);

    if (empty($address) || empty($phone)) {
        $error = 'Please fill in delivery address and phone number.';
    } else {
        try {
            $pdo->beginTransaction();

            foreach ($cart_items as $item) {
                $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
                $stmt->execute([$item['product_id']]);
                $stock = (int)$stmt->fetchColumn();

                if ($stock < (int)$item['quantity']) {
                    throw new Exception('Insufficient stock for ' . $item['name']);
                }
            }

            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, address, phone) VALUES (?, ?, 'pending', ?, ?)");
            $stmt->execute([$user_id, $subtotal, $address, $phone]);
            $order_id = $pdo->lastInsertId();

            foreach ($cart_items as $item) {
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$order_id, $item['product_id'], $item['name'], $item['quantity'], $item['price']]);
                $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?")->execute([$item['quantity'], $item['product_id']]);
            }

            $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);

            $pdo->commit();
            redirect("order-confirmation.php?order_id=$order_id");
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage() ?: 'Something went wrong. Please try again.';
        }
    }
}

$page_title = 'Checkout';
include 'includes/header.php';
?>

<div class="checkout-page">
    <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 32px; display: flex; align-items: center; gap: 12px;">
        <i class="fas fa-credit-card"></i> Checkout
    </h1>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>

    <div class="checkout-container">
        <div>
            <form method="POST">
                <div class="auth-card" style="max-width:100%;">
                    <h3 style="margin-bottom:20px;">Delivery Details</h3>
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['name']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" required placeholder="+91 98765 43210" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Delivery Address *</label>
                        <textarea name="address" required placeholder="Enter your hostel address, room number, landmark etc."></textarea>
                    </div>
                    <button type="submit" name="place_order" class="btn btn-success btn-block">
                        <i class="fas fa-check-circle"></i> Place Order (<?php echo formatPrice($subtotal); ?>)
                    </button>
                </div>
            </form>
        </div>

        <div class="checkout-summary">
            <h3 style="margin-bottom:20px; font-size:1.2rem;">Order Summary</h3>
            <?php foreach ($cart_items as $item): ?>
                <div class="checkout-item">
                    <div>
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                        <br><small>Qty: <?php echo $item['quantity']; ?></small>
                    </div>
                    <span><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="summary-row" style="margin-top:16px;"><span>Subtotal</span><span><?php echo formatPrice($subtotal); ?></span></div>
            <div class="summary-row"><span>Delivery</span><span>Free</span></div>
            <div class="summary-row total"><span>Total</span><span><?php echo formatPrice($subtotal); ?></span></div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
