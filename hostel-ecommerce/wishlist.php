<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Add to cart from wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'], $_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product && (int)$product['stock'] > 0) {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $qty = min((int)$product['stock'], (int)$existing['quantity'] + 1);
            $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$qty, $existing['id']]);
        } else {
            $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)")->execute([$user_id, $product_id]);
        }
    }
    redirect('wishlist.php');
}

// Handle toggle wishlist via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $action = $_POST['wishlist_action'] ?? 'toggle';

    if ($action === 'remove' || isInWishlist($pdo, $user_id, $product_id)) {
        $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$user_id, $product_id]);
    } else {
        $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$user_id, $product_id]);
    }
    redirect('wishlist.php');
}

$wishlist_items = getWishlistItems($pdo, $user_id);

$page_title = 'My Wishlist';
include 'includes/header.php';
?>

<div class="wishlist-page">
    <h1><i class="fas fa-heart"></i> My Wishlist</h1>

    <?php if (empty($wishlist_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-heart" style="opacity:0.2;"></i>
            <h3>Your wishlist is empty</h3>
            <p>Save your favorite products to buy later!</p>
            <a href="index.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Browse Products</a>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($wishlist_items as $item): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php $imgUrl = getImageUrl($item['image']); ?>
                        <?php if ($imgUrl): ?>
                            <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <?php else: ?>
                            <i class="fas fa-box placeholder-icon"></i>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h3><a href="product-details.php?id=<?php echo $item['product_id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h3>
                        <div class="product-price"><?php echo formatPrice($item['price']); ?></div>
                        <div style="display:flex;gap:8px;">
                            <form method="POST" style="flex:1;">
                                <input type="hidden" name="add_to_cart" value="1">
                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                <button type="submit" class="add-to-cart-btn" <?php echo (int)$item['stock'] <= 0 ? 'disabled' : ''; ?>><i class="fas fa-cart-plus"></i></button>
                            </form>
                            <form method="POST">
                                <input type="hidden" name="wishlist_action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
