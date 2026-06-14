<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' && isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if (!$product || (int)$product['stock'] <= 0) {
            redirect('cart.php');
        }

        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $qty = min((int)$product['stock'], (int)$existing['quantity'] + 1);
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$qty, $existing['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $stmt->execute([$user_id, $product_id]);
        }
        redirect('cart.php');
    }

    if ($action === 'update' && isset($_POST['cart_id'], $_POST['quantity'])) {
        $cart_id = (int)$_POST['cart_id'];
        $qty = max(1, (int)$_POST['quantity']);
        $stmt = $pdo->prepare("SELECT p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.user_id = ?");
        $stmt->execute([$cart_id, $user_id]);
        $stock = (int)($stmt->fetchColumn() ?: 1);
        $qty = min($qty, $stock);
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$qty, $cart_id, $user_id]);
        redirect('cart.php');
    }

    if ($action === 'remove' && isset($_POST['cart_id'])) {
        $cart_id = (int)$_POST['cart_id'];
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $user_id]);
        redirect('cart.php');
    }
}

$cart_items = getCartItems($pdo, $user_id);
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$page_title = 'Cart';
include 'includes/header.php';
?>

<div class="cart-page">
    <h1><i class="fas fa-shopping-cart"></i> Shopping Cart</h1>

    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Your cart is empty</h3>
            <p>Start shopping and add some products to your cart!</p>
            <a href="index.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-container">
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-img">
                            <?php $imgUrl = getImageUrl($item['image']); ?>
                            <?php if ($imgUrl): ?>
                                <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                                <i class="fas fa-box"></i>
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-details">
                            <h3><a href="product-details.php?id=<?php echo $item['product_id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h3>
                            <div class="item-price"><?php echo formatPrice($item['price']); ?></div>
                        </div>
                        <div class="cart-item-actions">
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <div class="qty-control">
                                    <button type="submit" name="quantity" value="<?php echo $item['quantity'] - 1; ?>" class="qty-minus" <?php echo $item['quantity'] <= 1 ? 'disabled' : ''; ?>><i class="fas fa-minus"></i></button>
                                    <input type="text" value="<?php echo $item['quantity']; ?>" readonly>
                                    <button type="submit" name="quantity" value="<?php echo $item['quantity'] + 1; ?>" class="qty-plus" <?php echo $item['quantity'] >= $item['stock'] ? 'disabled' : ''; ?>><i class="fas fa-plus"></i></button>
                                </div>
                            </form>
                            <form method="POST" style="display:inline;" onsubmit="return confirmDelete('Remove this item from cart?')">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="remove-btn"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-row">
                    <span>Items (<?php echo count($cart_items); ?>)</span>
                    <span><?php echo formatPrice($subtotal); ?></span>
                </div>
                <div class="summary-row">
                    <span>Delivery</span>
                    <span>Free</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?php echo formatPrice($subtotal); ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary btn-block checkout-btn">
                    <i class="fas fa-lock"></i> Proceed to Checkout
                </a>
                <a href="index.php" class="btn btn-outline btn-block" style="margin-top:12px;">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
