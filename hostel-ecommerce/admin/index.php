<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Stats
$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$orders_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

$page_title = 'Admin Dashboard';
include '../includes/header.php';
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fas fa-shield-alt"></i> Admin Panel</h3>
        <a href="index.php" class="active"><i class="fas fa-chart-bar"></i> Dashboard</a>
        <a href="manage-users.php"><i class="fas fa-users"></i> Manage Users</a>
        <a href="manage-products.php"><i class="fas fa-box"></i> Manage Products</a>
        <a href="manage-orders.php"><i class="fas fa-truck"></i> Manage Orders</a>
        <hr style="border-color:var(--border);margin:12px 0;">
        <a href="../index.php"><i class="fas fa-home"></i> Back to Site</a>
    </div>

    <div class="admin-content">
        <h1><i class="fas fa-chart-bar"></i> Dashboard</h1>

        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-icon primary"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h4><?php echo $users_count; ?></h4>
                    <p>Total Users</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon success"><i class="fas fa-box"></i></div>
                <div class="stat-info">
                    <h4><?php echo $products_count; ?></h4>
                    <p>Total Products</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon warning"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-info">
                    <h4><?php echo $orders_count; ?></h4>
                    <p>Total Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon danger"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <h4><?php echo $pending_orders; ?></h4>
                    <p>Pending Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon primary"><i class="fas fa-rupee-sign"></i></div>
                <div class="stat-info">
                    <h4><?php echo formatPrice($revenue); ?></h4>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>

        <div class="admin-table">
            <table>
                <thead>
                    <tr>
                        <th>Recent Orders</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recent_orders = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();
                    if ($recent_orders):
                        foreach ($recent_orders as $order):
                    ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                            <td><?php echo formatPrice($order['total_amount']); ?></td>
                            <td><span class="status-badge <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php
                        endforeach;
                    else:
                    ?>
                        <tr><td colspan="5" style="text-align:center;color:var(--text-light);">No orders yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
