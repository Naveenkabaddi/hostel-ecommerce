<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($pdo, $product_id);

if (!$product) {
    redirect('index.php');
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review']) && isLoggedIn()) {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $product_id, $rating, $comment]);

        // Update product average rating
        $avg = getAverageRating($pdo, $product_id);
        $pdo->prepare("UPDATE products SET rating = ? WHERE id = ?")->execute([$avg, $product_id]);

        $review_success = true;
    }
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart']) && isLoggedIn()) {
    $stock = max(0, (int)$product['stock']);
    $qty = min($stock, max(1, (int)($_POST['quantity'] ?? 1)));

    if ($qty <= 0) {
        $cart_error = 'This product is out of stock.';
    } else {
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $product_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $new_qty = min($stock, (int)$existing['quantity'] + $qty);
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$new_qty, $existing['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $product_id, $qty]);
        }
        $cart_added = true;
    }
}

$reviews = getProductReviews($pdo, $product_id);

$page_title = $product['name'];
include 'includes/header.php';
?>

<div class="product-detail">
    <?php if (isset($cart_added)): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Product added to cart! <a href="cart.php" style="color:var(--success);font-weight:600;">View Cart</a></div>
    <?php endif; ?>
    <?php if (isset($cart_error)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $cart_error; ?></div>
    <?php endif; ?>
    <?php if (isset($review_success)): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Review submitted successfully!</div>
    <?php endif; ?>

    <div class="product-detail-grid">
        <div class="product-detail-image">
            <?php $imgUrl = getImageUrl($product['image']); ?>
            <?php if ($imgUrl): ?>
                <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php else: ?>
                <i class="fas fa-box"></i>
            <?php endif; ?>
        </div>
        <div class="product-detail-info">
            <span class="product-category"><i class="fas <?php echo $product['category_icon']; ?>"></i> <?php echo $product['category_name']; ?></span>
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <div class="price"><?php echo formatPrice($product['price']); ?></div>
            <div class="product-rating" style="font-size:1.2rem;">
                <span class="stars"><?php echo displayStars($product['rating']); ?></span>
                <span>(<?php echo $product['rating']; ?> / 5)</span>
            </div>
            <p class="description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <div class="product-meta">
                <span><i class="fas fa-user"></i> Seller: <?php echo htmlspecialchars($product['seller_name']); ?></span>
                <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($product['seller_email']); ?></span>
                <span><i class="fas fa-calendar"></i> Listed: <?php echo timeAgo($product['created_at']); ?></span>
            </div>

            <?php if (isLoggedIn() && $_SESSION['user_id'] !== $product['user_id'] && (int)$product['stock'] > 0): ?>
                <form method="POST" class="product-actions">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <label style="font-weight:600;">Qty:</label>
                        <div class="qty-control">
                            <button type="button" class="qty-minus" onclick="this.parentElement.querySelector('input').stepDown()"><i class="fas fa-minus"></i></button>
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo (int)$product['stock']; ?>" style="width:60px;">
                            <button type="button" class="qty-plus" onclick="this.parentElement.querySelector('input').stepUp()"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn btn-primary" style="font-size:1.05rem;padding:14px 36px;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </form>
            <?php elseif ((int)$product['stock'] <= 0): ?>
                <button type="button" class="btn btn-outline" style="font-size:1.05rem;padding:14px 36px;" disabled>
                    <i class="fas fa-ban"></i> Out of Stock
                </button>
            <?php elseif (!isLoggedIn()): ?>
                <a href="login.php" class="btn btn-primary" style="font-size:1.05rem;padding:14px 36px;">
                    <i class="fas fa-cart-plus"></i> Login to Buy
                </a>
            <?php endif; ?>

            <?php if (isLoggedIn() && $_SESSION['user_id'] === $product['user_id']): ?>
                <p style="color:var(--text-light);margin-top:16px;"><i class="fas fa-info-circle"></i> This is your own listing.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="reviews-section">
        <h3><i class="fas fa-star"></i> Reviews & Ratings (<?php echo count($reviews); ?>)</h3>

        <?php if (isLoggedIn() && $_SESSION['user_id'] !== $product['user_id']): ?>
            <div class="auth-card" style="max-width:100%;margin-bottom:24px;">
                <h4 style="margin-bottom:12px;">Write a Review</h4>
                <form method="POST">
                    <div class="form-group">
                        <label>Rating</label>
                        <select name="rating" required style="padding:10px 16px;border:2px solid var(--border);border-radius:var(--radius-sm);font-size:1rem;background:var(--bg);color:var(--text);">
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Terrible</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Your Review</label>
                        <textarea name="comment" required placeholder="Share your experience with this product..." style="min-height:80px;"></textarea>
                    </div>
                    <button type="submit" name="submit_review" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit Review</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (empty($reviews)): ?>
            <p style="color:var(--text-light);padding:20px 0;">No reviews yet. Be the first to review!</p>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="review-header">
                        <span class="review-user"><i class="fas fa-user"></i> <?php echo htmlspecialchars($review['user_name']); ?></span>
                        <span class="review-stars"><?php echo displayStars($review['rating']); ?></span>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                    <small class="review-date"><?php echo timeAgo($review['created_at']); ?></small>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
