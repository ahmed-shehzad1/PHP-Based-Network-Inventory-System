<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include config ONCE at the very top
require_once 'config/constants.php';
require_once 'config/functions.php';

$page = $_GET['page'] ?? 'home';

// Define available pages
$pages = [
    'home' => 'pages/home.php',
    'about' => 'pages/about.php',
    'login' => 'auth/login.php',
    'register' => 'auth/register.php',
    'logout' => 'auth/logout.php',
    'dashboard' => 'pages/dashboard.php',
    'inventory' => 'pages/inventory.php',
    'profile' => 'pages/profile.php',
    'add-product' => 'pages/add-product.php',
    'approve-orders' => 'pages/approve-orders.php',
    'place-order' => 'pages/place-order.php',
    'my-orders' => 'pages/my-orders.php',
];

// Sanitize page name
$page = preg_replace('/[^a-z-]/', '', strtolower($page));

// Include the page or 404
if (isset($pages[$page])) {
    include ROOT_PATH . '/' . $pages[$page];
} else {
    include ROOT_PATH . '/pages/404.php';
}
?>