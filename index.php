<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Simple routing logic
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Check if user is logged in for protected pages
if ($page !== 'login' && !is_logged_in()) {
    header("Location: login.php");
    exit();
}

// Define the whitelist of allowed pages
$allowed_pages = [
    'dashboard',
    'stock_view',
    'stock_purchase',
    'stock_sell',
    'medicine_products',
    'suppliers',
    'reports'
];

// Include the header
include 'includes/header.php';

// Include the page content if it's in the whitelist
if (in_array($page, $allowed_pages)) {
    include "pages/{$page}.php";
} else {
    // If page not found, show the dashboard or an error page
    include 'pages/dashboard.php';
}

// Include the footer
include 'includes/footer.php';