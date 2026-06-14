<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Update order status
if (isset($_GET['update_status']) && isset($_GET['order_id'])) {
    $order_id = (int)$_GET['order_id'];
    $new_status = $_GET['update_status'];
    $allowed = ['pending', 'confirmed', 'delivered', 'cancelled'];

    if (in_array($new_status, $allowed)) {
        $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$new_status, $order_id]);
    }
    redirect('manage-orders.php');
}

// Delete order
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$delete_id]);
    redirect('manage-orders.php');
}

$orders = $pdo->query("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC")->fetchAll();

$page_title = 'Manage Orders';
include '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fas fa-shield-alt"></i> Admin Panel</h3>
        <a href="index.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
        <a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a>
        <a href="manage-products.php"><i class="fas fa-box"></i> Manage Products</a>
        <a href="manage-orders.php" class="active"><i class="fas fa-truck"></i> Manage Orders</a>
        <hr style="border-color:var(--border);margin:12px 0;">
        <a href="../index.php"><i class="fas fa-home"></i> Back to Site</a>
    </div>

    <div class="admin-content">
        <h1><i class="fas fa-truck"></i> Manage Orders</h1>

        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($order['user_name']); ?></strong>
                                <br><small style="color:var(--text-light);"><?php echo htmlspecialchars($order['user_email']); ?></small>
                            </td>
                            <td><?php echo formatPrice($order['total_amount']); ?></td>
                            <td><span class="status-badge <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            <td style="max-width:200px;font-size:0.85rem;">
                                <?php echo htmlspecialchars($order['address']); ?>
                                <?php if ($order['phone']): ?><br><small>📞 <?php echo htmlspecialchars($order['phone']); ?></small><?php endif; ?>
                            </td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                            <td>
                                <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                    <?php if ($order['status'] === 'pending'): ?>
                                        <a href="manage-orders.php?update_status=confirmed&order_id=<?php echo $order['id']; ?>" class="action-btn edit"><i class="fas fa-check"></i></a>
                                    <?php endif; ?>
                                    <?php if ($order['status'] === 'confirmed'): ?>
                                        <a href="manage-orders.php?update_status=delivered&order_id=<?php echo $order['id']; ?>" class="action-btn edit"><i class="fas fa-truck"></i></a>
                                    <?php endif; ?>
                                    <?php if ($order['status'] !== 'cancelled' && $order['status'] !== 'delivered'): ?>
                                        <a href="manage-orders.php?update_status=cancelled&order_id=<?php echo $order['id']; ?>" class="action-btn delete" onclick="return confirmDelete('Cancel this order?')"><i class="fas fa-times"></i></a>
                                    <?php endif; ?>
                                    <a href="manage-orders.php?delete=<?php echo $order['id']; ?>" class="action-btn delete" onclick="return confirmDelete('Delete this order?')"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
