<?php
$stats = get_dashboard_stats($conn);
?>
<h2>Dashboard</h2>
<div class="dashboard-grid">
    <div class="dashboard-card">
        <h3>Low Stock Items</h3>
        <p><?php echo $stats['low_stock']; ?></p>
        <a href="index.php?page=stock_view&filter=low_stock">View Items</a>
    </div>
    <div class="dashboard-card">
        <h3>Expiring Soon</h3>
        <p><?php echo $stats['expiring_soon']; ?></p>
        <a href="index.php?page=stock_view&filter=expiring_soon">View Items</a>
    </div>
    <div class="dashboard-card">
        <h3>Expired Items</h3>
        <p><?php echo $stats['expired']; ?></p>
        <a href="index.php?page=stock_view&filter=expired">View Items</a>
    </div>
    <div class="dashboard-card">
        <h3>Total Products</h3>
        <p><?php echo $stats['total_products']; ?></p>
        <a href="index.php?page=medicine_products">View Products</a>
    </div>
</div>