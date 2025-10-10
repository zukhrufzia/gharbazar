<?php
session_start();
include('../conn.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php');
include('navtop.php');

// ============= OVERVIEW COUNTS ==============
// total sellers
$sellers_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='seller'");
$sellers = mysqli_fetch_assoc($sellers_q)['total'];

// pending sellers
$sellers_pen= mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE status='pending'");
$pending_sellers = mysqli_fetch_assoc($sellers_pen)['total'];

// total buyers
$buyers_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='buyer'");
$buyers = mysqli_fetch_assoc($buyers_q)['total'];

// total products
$products_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$products = mysqli_fetch_assoc($products_q)['total'];

// pending_products
$products_pen= mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE status='pending'");
$pending_products = mysqli_fetch_assoc($products_pen)['total'];

// total orders
$orders_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
$total_orders = mysqli_fetch_assoc($orders_q)['total'];

// Pending Orders (status='pending')
$pending_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='pending'");
$pending_orders = mysqli_fetch_assoc($pending_q)['total'];

// Completed Orders (status='approved')
$completed_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='approved'");
$completed_orders = mysqli_fetch_assoc($completed_q)['total'];

// Cancelled Orders (status='rejected')
$cancelled_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='cancelled'");
$cancelled_orders = mysqli_fetch_assoc($cancelled_q)['total'];

// Earnings (total sales from approved orders)
$earning_q = mysqli_query($conn, "
    SELECT SUM(oi.price * oi.quantity) AS sales
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status='approved'
");
$row = mysqli_fetch_assoc($earning_q);
$earnings = $row['sales'] ?? 0;

// ============= MONTHLY SALES DATA ==============
$months = [];
$sales = [];

$result = mysqli_query($conn, "
    SELECT DATE_FORMAT(o.order_date, '%Y-%m') as month, SUM(oi.price * oi.quantity) as total
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status='approved'
    GROUP BY month
    ORDER BY month ASC
");

while ($row = mysqli_fetch_assoc($result)) {
    $months[] = $row['month'];
    $sales[] = $row['total'];
}

// ============= TOP CATEGORIES DATA ==============
$category_labels = [];
$category_sales = [];

$result2 = mysqli_query($conn, "
    SELECT c.category_name AS category, SUM(oi.price * oi.quantity) as total
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    WHERE o.status='approved'
    GROUP BY c.category_name
    ORDER BY total DESC
    LIMIT 5
");

while ($row = mysqli_fetch_assoc($result2)) {
    $category_labels[] = $row['category'];
    $category_sales[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link rel="stylesheet" href="../css/normalize.css" />
<link rel="stylesheet" href="../icomoon/icomoon.css" />
<link rel="stylesheet" href="../css/vendor.css" />
<link rel="stylesheet" href="../css/style.css" />
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: 'Arial', sans-serif; background-color: #F3F2EC; }
.dashboard-card {
    border: none; border-radius: 10px; background: #ffffff; color: #333;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08); padding: 20px; text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.dashboard-card:hover { transform: translateY(-6px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
.dashboard-card h5 { font-size: 1rem; margin-bottom: 8px; text-transform: uppercase; font-weight: 600; color: #444; }
.dashboard-card h3, .big-number { font-weight: bold; font-size: 1.8rem; color: #000; }
.card-icon { font-size: 40px; color: #6d5200; margin-bottom: 10px; }
.dashboard-heading { text-align: center; margin-bottom: 40px; font-weight: bold; font-size: 2rem; color: #222; border-bottom: 2px solid #e0dcdc; padding-bottom: 10px; }
</style>
</head>
<body class="bg-light">
<div class="container mt-4">

<?php if ($pending_sellers > 0): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <i class="fa-solid fa-bell"></i> 
    You have <?= $pending_sellers ?> new seller(s) waiting for approval!
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if ($pending_products > 0): ?>
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <i class="fa-solid fa-bell"></i> 
    You have <?= $pending_products ?> new product(s) waiting for approval!
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if ($pending_orders > 0): ?>
<div class="alert alert-secondary alert-dismissible fade show" role="alert">
    <i class="fas fa-shopping-cart"></i>
    You have <?= $pending_orders ?> new order(s) waiting for approval!
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<h2 class="dashboard-heading">Admin Dashboard Overview</h2>

<!-- OVERVIEW CARDS -->
<div class="row g-4">
    <div class="col-md-3"><div class="card dashboard-card"><i class="fas fa-store card-icon"></i><h5>Sellers</h5><h3><?= $sellers ?></h3></div></div>
    <div class="col-md-3"><div class="card dashboard-card"><i class="fas fa-users card-icon"></i><h5>Buyers</h5><h3><?= $buyers ?></h3></div></div>
    <div class="col-md-3"><div class="card dashboard-card"><i class="fas fa-box card-icon"></i><h5>Products</h5><h3><?= $products ?></h3></div></div>
    <div class="col-md-3"><div class="card dashboard-card"><i class="fas fa-shopping-cart card-icon"></i><h5>Total Orders</h5><h3><?= $total_orders ?></h3></div></div>
    <div class="col-md-3"><div class="card dashboard-card"><i class="fas fa-hourglass-half card-icon"></i><h5>Pending Orders</h5><h3 class="text-warning"><?= $pending_orders ?></h3></div></div>
    <div class="col-md-3"><div class="card dashboard-card"><i class="fas fa-check-circle card-icon"></i><h5>Completed Orders</h5><h3 class="text-success"><?= $completed_orders ?></h3></div></div>
    <div class="col-md-3"><div class="card dashboard-card"><i class="fas fa-times-circle card-icon"></i><h5>Cancelled Orders</h5><h3 class="text-danger"><?= $cancelled_orders ?></h3></div></div>
    <div class="col-md-3"><div class="card dashboard-card bg-dark text-white"><i class="fas fa-sack-dollar card-icon"></i><h5>Total Earnings</h5><h3>PKR <?= number_format($earnings, 2) ?></h3></div></div>
</div>

<!-- GRAPHS -->
<div class="row mt-5">
    <div class="col-md-6">
        <div class="card dashboard-card">
            <h5 class="mb-3">Monthly Sales</h5>
            <canvas id="salesChart" height="200"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card dashboard-card">
            <h5 class="mb-3">Top 5 Categories</h5>
            <canvas id="categoriesChart" height="200"></canvas>
        </div>
    </div>
</div>
</div>
<script>
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Sales (PKR)',
            data: <?= json_encode($sales) ?>,
            borderColor: '#6d5200',
            backgroundColor: 'rgba(133,100,4,0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('categoriesChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($category_labels) ?>,
        datasets: [{
            label: 'Sales',
            data: <?= json_encode($category_sales) ?>,
            backgroundColor: '#6d5200',
            borderRadius: 8
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>

<?php include('footer.php'); ?>
</body>
</html>
