<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : null;

$featured_products = getProducts($pdo, '', null, 8);
$categories = getCategories($pdo);
$recent_products = getProducts($pdo, '', null, 4, true);

if ($search || $category) {
    $products = getProducts($pdo, $search, $category, 50);
}

$page_title = 'Home';
include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h1>Your Hostel Marketplace 🏪</h1>
        <p>Buy and sell books, electronics, clothes, snacks & more — all within your hostel community!</p>
        <a href="#featured" class="hero-btn">
            <i class="fas fa-shopping-bag"></i> Shop Now
        </a>
    </div>
    <div class="hero-image">
        <i class="fas fa-store"></i>
    </div>
</section>

<?php if ($search || $category): ?>
<section class="section">
    <div class="section-header">
        <h2><i class="fas fa-search"></i> Search Results</h2>
        <a href="index.php" class="view-all"><i class="fas fa-times"></i> Clear</a>
    </div>
    <?php if (empty($products)): ?>
        <div class="no-products">
            <i class="fas fa-box-open"></i>
            <h3>No products found</h3>
            <p>Try searching with different keywords.</p>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <?php $imgUrl = getImageUrl($product['image']); ?>
                        <?php if ($imgUrl): ?>
                            <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <i class="fas fa-box placeholder-icon"></i>
                        <?php endif; ?>
                        <?php if (isLoggedIn()): ?>
                            <button class="product-wishlist <?php echo isInWishlist($pdo, $_SESSION['user_id'], $product['id']) ? 'active' : ''; ?>"
                                    onclick="toggleWishlist(<?php echo $product['id']; ?>, this)">
                                <i class="fa<?php echo isInWishlist($pdo, $_SESSION['user_id'], $product['id']) ? 's' : 'r'; ?> fa-heart"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <span class="product-category"><i class="fas <?php echo $product['category_icon']; ?>"></i> <?php echo $product['category_name']; ?></span>
                        <h3><a href="product-details.php?id=<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                        <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                        <div class="product-rating">
                            <span class="stars"><?php echo displayStars($product['rating']); ?></span>
                            <span>(<?php echo $product['rating']; ?>)</span>
                        </div>
                        <p class="product-seller"><i class="fas fa-user"></i> <?php echo htmlspecialchars($product['seller_name']); ?></p>
                        <?php if (isLoggedIn()): ?>
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <a href="login.php" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> Add to Cart</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php endif; ?>

<section class="section" id="categories">
    <div class="section-header">
        <h2><i class="fas fa-th-large"></i> Categories</h2>
        <a href="index.php?category=all" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="categories-grid">
        <?php foreach ($categories as $cat): ?>
            <a href="index.php?category=<?php echo $cat['id']; ?>" class="category-card">
                <i class="fas <?php echo $cat['icon']; ?>"></i>
                <h4><?php echo $cat['name']; ?></h4>
                <p><?php echo $cat['product_count']; ?> items</p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section" id="featured">
    <div class="section-header">
        <h2><i class="fas fa-star"></i> Featured Products</h2>
        <a href="index.php?category=all" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="products-grid">
        <?php foreach ($featured_products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php $imgUrl = getImageUrl($product['image']); ?>
                    <?php if ($imgUrl): ?>
                        <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php else: ?>
                        <i class="fas fa-box placeholder-icon"></i>
                    <?php endif; ?>
                    <?php if (isLoggedIn()): ?>
                        <button class="product-wishlist <?php echo isInWishlist($pdo, $_SESSION['user_id'], $product['id']) ? 'active' : ''; ?>"
                                onclick="toggleWishlist(<?php echo $product['id']; ?>, this)">
                            <i class="fa<?php echo isInWishlist($pdo, $_SESSION['user_id'], $product['id']) ? 's' : 'r'; ?> fa-heart"></i>
                        </button>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <span class="product-category"><i class="fas <?php echo $product['category_icon']; ?>"></i> <?php echo $product['category_name']; ?></span>
                    <h3><a href="product-details.php?id=<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                    <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                    <div class="product-rating">
                        <span class="stars"><?php echo displayStars($product['rating']); ?></span>
                        <span>(<?php echo $product['rating']; ?>)</span>
                    </div>
                    <p class="product-seller"><i class="fas fa-user"></i> <?php echo htmlspecialchars($product['seller_name']); ?></p>
                    <?php if (isLoggedIn()): ?>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> Add to Cart</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-header">
        <h2><i class="fas fa-clock"></i> Recently Added</h2>
    </div>
    <div class="products-grid">
        <?php foreach ($recent_products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php $imgUrl = getImageUrl($product['image']); ?>
                    <?php if ($imgUrl): ?>
                        <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php else: ?>
                        <i class="fas fa-box placeholder-icon"></i>
                    <?php endif; ?>
                    <span class="product-badge">New</span>
                </div>
                <div class="product-info">
                    <span class="product-category"><i class="fas <?php echo $product['category_icon']; ?>"></i> <?php echo $product['category_name']; ?></span>
                    <h3><a href="product-details.php?id=<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                    <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                    <p class="product-seller"><i class="fas fa-user"></i> <?php echo htmlspecialchars($product['seller_name']); ?></p>
                    <?php if (isLoggedIn()): ?>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> Add to Cart</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
