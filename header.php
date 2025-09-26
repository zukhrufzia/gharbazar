<?php


// Role-based navbar include
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        include __DIR__ . '/admin/navbar.php';
    } elseif ($_SESSION['role'] === 'seller') {
        include __DIR__ . '/seller/navbar.php';
    } elseif ($_SESSION['role'] === 'user') {
        include __DIR__ . '/user/navbar.php';
    } else {
        include __DIR__ . '/navbar.php'; // guest navbar from root
    }
} else {
    include __DIR__ . '/navbar.php'; // guest navbar from root
}
?>
