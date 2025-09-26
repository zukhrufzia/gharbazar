<?php
if (!isset($_SESSION)) {
    session_start();
}
include('../conn.php');

// Cart count for buyer
$cart_count = 0;
if(isset($_SESSION['id']) && $_SESSION['role'] === 'buyer') {
    $buyer_id = $_SESSION['id'];
    $stmt = $conn->prepare("SELECT SUM(quantity) AS total_items FROM cart WHERE buyer_id=?");
    $stmt->bind_param("i", $buyer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($row = $result->fetch_assoc()) {
        $cart_count = $row['total_items'] ?? 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>GHARBAZAAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="../css/normalize.css">
    <link rel="stylesheet" href="../icomoon/icomoon.css">
    <link rel="stylesheet" href="../css/vendor.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .top-content {
            background: #f8f9fa;
            padding: 8px 15px;
            font-size: 14px;
        }
        .top-content a {
            margin-left: 12px;
            color: #333;
            text-decoration: none;
        }
        .top-content a:hover {
            text-decoration: underline;
        }
        .menu-list li {
            display: inline-block;
            margin: 0 10px;
        }
        .menu-list a {
            text-decoration: none;
            font-weight: 500;
            color: #333;
        }
        .menu-list a:hover {
            color: #a66f1e;
        }
    </style>
</head>
<body>

<!-- 🔹 Top Nav -->
<div class="top-content">
    <div class="container-fluid d-flex justify-content-end align-items-center">
        <?php if(isset($_SESSION['name']) && $_SESSION['name'] != ''): ?>
            <span><a href="profile.php"><i class="fa-solid fa-user"></i></a> 
                Welcome <strong><?php echo $_SESSION['name']; ?></strong>!</span>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        <?php else: ?>
            <a href="login.php"><i class="fa fa-sign-in-alt"></i> Login</a>
        <?php endif; ?>

        <!-- Search -->
        <div class="ms-3">
            <form role="search" method="get" class="d-inline-block">
                <input class="form-control form-control-sm" style="display:inline-block; width:auto;" placeholder="Search products..." type="search" name="q">
            </form>
        </div>
    </div>
</div>

<!-- 🔹 Main Navigation -->
<div id="header-wrap" class="border-bottom">
    <header id="header" class="py-2">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php" style="color:#a66f1e; font-weight:600; font-size:22px;">
                <img src="../images/logi-image.png" alt="logo" style="width: 40px; height:auto;">
                <span>GHARBAZAAR</span>
            </a>

            <!-- Menu -->
            <ul class="menu-list mb-0">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="products.php">My Products</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li>
                    <a href="cart.php" class="position-relative">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <?php if($cart_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">
                            <?php echo $cart_count; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>
    </header>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
