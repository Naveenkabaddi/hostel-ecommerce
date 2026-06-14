<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$categories = getCategories($pdo);
$error = '';
$success = '';

// Handle product edit
$edit_mode = false;
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND user_id = ?");
    $stmt->execute([$edit_id, $_SESSION['user_id']]);
    $edit_product = $stmt->fetch();
    if ($edit_product) {
        $edit_mode = true;
    }
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $_SESSION['user_id']]);
    $prod = $stmt->fetch();
    if ($prod) {
        if ($prod['image'] && file_exists("uploads/" . $prod['image'])) {
            unlink("uploads/" . $prod['image']);
        }
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$delete_id]);
        redirect('add-product.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_product'])) {
    $name = trim($_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = max(0, (int)($_POST['stock'] ?? 1));
    $product_id = (int)($_POST['product_id'] ?? 0);

    if (empty($name) || empty($description) || $price <= 0 || $stock < 1) {
        $error = 'Please fill in all required fields with valid values.';
    } else {
        $image = $edit_product['image'] ?? '';

        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploaded = uploadImage($_FILES['image']);
            if ($uploaded) {
                if ($image && file_exists("uploads/" . $image)) {
                    unlink("uploads/" . $image);
                }
                $image = $uploaded;
            }
        }

        if ($edit_mode && $product_id > 0) {
            $stmt = $pdo->prepare("UPDATE products SET name=?, category_id=?, description=?, price=?, stock=?, image=? WHERE id=? AND user_id=?");
            $stmt->execute([$name, $category_id, $description, $price, $stock, $image, $product_id, $_SESSION['user_id']]);
            $success = 'Product updated successfully!';
            $edit_mode = false;
            $edit_product = null;
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (user_id, category_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $category_id, $name, $description, $price, $stock, $image]);
            $success = 'Product listed successfully!';
        }
    }
}

// Get user's products
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.user_id = ? ORDER BY p.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$my_products = $stmt->fetchAll();

$page_title = $edit_mode ? 'Edit Product' : 'Add Product';
include 'includes/header.php';
?>

<div class="add-product-page">
    <h1><i class="fas fa-<?php echo $edit_mode ? 'edit' : 'plus-circle'; ?>"></i> <?php echo $edit_mode ? 'Edit Product' : 'Sell a Product'; ?></h1>

    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
    <?php endif; ?>

    <div class="auth-card" style="max-width:100%;">
        <form method="POST" enctype="multipart/form-data" id="productForm" onsubmit="return validateForm('productForm')">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" required value="<?php echo $edit_mode ? htmlspecialchars($edit_product['name']) : ''; ?>" placeholder="e.g. Engineering Mathematics Book">
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_mode && $edit_product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" required placeholder="Describe your product..."><?php echo $edit_mode ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label>Price (&#8377;) *</label>
                <input type="number" name="price" required step="0.01" min="1" value="<?php echo $edit_mode ? $edit_product['price'] : ''; ?>" placeholder="e.g. 250">
            </div>
            <div class="form-group">
                <label>Stock *</label>
                <input type="number" name="stock" required min="1" value="<?php echo $edit_mode ? (int)$edit_product['stock'] : '1'; ?>" placeholder="e.g. 1">
            </div>
            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="image" accept="image/*">
                <?php if ($edit_mode && $edit_product['image']): ?>
                    <p style="margin-top:8px;color:var(--text-light);">Current image: <?php echo $edit_product['image']; ?></p>
                <?php endif; ?>
            </div>
            <button type="submit" name="save_product" class="btn btn-primary btn-block">
                <i class="fas fa-<?php echo $edit_mode ? 'save' : 'cloud-upload-alt'; ?>"></i>
                <?php echo $edit_mode ? 'Update Product' : 'List Product'; ?>
            </button>
        </form>
    </div>

    <?php if (!$edit_mode && !empty($my_products)): ?>
        <h2 style="font-size:1.4rem;font-weight:700;margin:40px 0 20px;display:flex;align-items:center;gap:10px;">
            <i class="fas fa-box"></i> My Products
        </h2>
        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($my_products as $prod): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($prod['name']); ?></strong></td>
                            <td><?php echo $prod['category_name']; ?></td>
                            <td><?php echo formatPrice($prod['price']); ?></td>
                            <td><?php echo (int)$prod['stock']; ?></td>
                            <td><?php echo date('d M Y', strtotime($prod['created_at'])); ?></td>
                            <td>
                                <a href="add-product.php?edit=<?php echo $prod['id']; ?>" class="action-btn edit"><i class="fas fa-edit"></i></a>
                                <a href="add-product.php?delete=<?php echo $prod['id']; ?>" class="action-btn delete" onclick="return confirmDelete('Delete this product?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
