<?php
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_dashboard_stats($conn) {
    $stats = [];

    // Low stock count (quantity < 50)
    $low_stock_query = "SELECT COUNT(*) as count FROM stock_batches WHERE quantity < 50";
    $stats['low_stock'] = $conn->query($low_stock_query)->fetch_assoc()['count'];

    // Expiring soon count (within 90 days)
    $expiring_soon_query = "SELECT COUNT(*) as count FROM stock_batches WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 90 DAY)";
    $stats['expiring_soon'] = $conn->query($expiring_soon_query)->fetch_assoc()['count'];

    // Expired count
    $expired_query = "SELECT COUNT(*) as count FROM stock_batches WHERE expiry_date < CURDATE()";
    $stats['expired'] = $conn->query($expired_query)->fetch_assoc()['count'];
    
    // Total products
    $products_query = "SELECT COUNT(*) as count FROM medicine_products";
    $stats['total_products'] = $conn->query($products_query)->fetch_assoc()['count'];

    return $stats;
}

function get_all_suppliers($conn) {
    $sql = "SELECT * FROM suppliers ORDER BY name ASC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function get_all_medicine_products($conn) {
    $sql = "SELECT * FROM medicine_products ORDER BY name ASC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}