<!DOCTYPE html>
<html>
<head>
    <title>Medicine Inventory System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="main-container">
    <div class="sidebar">
        <h3>Inventory System</h3>
        <ul>
            <li><a href="index.php?page=dashboard" class="<?php echo ($page === 'dashboard' ? 'active' : ''); ?>">Dashboard</a></li>
            <li><a href="index.php?page=stock_view" class="<?php echo ($page === 'stock_view' ? 'active' : ''); ?>">View Stock</a></li>
            <li><a href="index.php?page=stock_purchase" class="<?php echo ($page === 'stock_purchase' ? 'active' : ''); ?>">Purchase Stock</a></li>
            <li><a href="index.php?page=stock_sell" class="<?php echo ($page === 'stock_sell' ? 'active' : ''); ?>">Sell Stock</a></li>
            <li><a href="index.php?page=medicine_products" class="<?php echo ($page === 'medicine_products' ? 'active' : ''); ?>">Medicine Products</a></li>
            <li><a href="index.php?page=suppliers" class="<?php echo ($page === 'suppliers' ? 'active' : ''); ?>">Suppliers</a></li>
            <li><a href="index.php?page=reports" class="<?php echo ($page === 'reports' ? 'active' : ''); ?>">Reports</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="main-content">