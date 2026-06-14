<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Delete product
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$delete_id]);
    $prod = $stmt->fetch();
    if ($prod && $prod['image'] && file_exists("../uploads/" . $prod['image'])) {
        unlink("../uploads/" . $prod['image']);
    }
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$delete_id]);
    redirect('manage-products.php');
}

$products = $pdo->query("SELECT p.*, c.name as category_name, u.name as seller_name FROM products p JOIN categories c ON p.category_id = c.id JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC")->fetchAll();

$page_title = 'Manage Products';
include '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fas fa-shield-alt"></i> Admin Panel</h3>
        <a href="index.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
        <a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a>
        <a href="manage-products.php" class="active"><i class="fas fa-box"></i> Manage Products</a>
        <a href="manage-orders.php"><i class="fas fa-truck"></i> Manage Orders</a>
        <hr style="border-color:var(--border);margin:12px 0;">
        <a href="../index.php"><i class="fas fa-home"></i> Back to Site</a>
    </div>

    <div class="admin-content">
        <h1><i class="fas fa-box"></i> Manage Products</h1>

        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Seller</th>
                        <th>Price</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>#<?php echo $product['id']; ?></td>
                            <td>
                                <?php if ($product['image'] && file_exists("../uploads/" . $product['image'])): ?>
                                    <img src="../uploads/<?php echo $product['image']; ?>" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                                <?php else: ?>
                                    <i class="fas fa-box" style="font-size:1.5rem;color:var(--text-light);opacity:0.3;"></i>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                            <td><?php echo $product['category_name']; ?></td>
                            <td><?php echo htmlspecialchars($product['seller_name']); ?></td>
                            <td><?php echo formatPrice($product['price']); ?></td>
                            <td><?php echo date('d M Y', strtotime($product['created_at'])); ?></td>
                            <td>
                                <a href="manage-products.php?delete=<?php echo $product['id']; ?>" class="action-btn delete" onclick="return confirmDelete('Delete this product listing?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
