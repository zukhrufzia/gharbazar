<?php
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
    
    <!-- Correct Font Awesome CDN (v6) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="icomoon/icomoon.css">
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="css/style.css">
       <style>
        /* Navbar styling */
        #header {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 10px 0;
        }
        .navbar-brand span {
            color: #a66f1e;
        }
        .main-menu .menu-list {
            display: flex;
            align-items: center;
            gap: 25px;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .menu-list .menu-item .nav-link {
            color: #333;
            font-weight: 500;
            text-transform: capitalize;
            transition: all 0.3s ease;
        }
        .menu-list .menu-item .nav-link:hover,
        .menu-list .menu-item .nav-link.active {
            color: #a66f1e;
        }

        /* Cart badge */
        .fa-cart-shopping {
            font-size: 18px;
        }
        .badge {
            font-size: 12px;
            background-color: #a66f1e !important;
            color: #fff;
        }

        /* Responsive hamburger */
        .hamburger {
            display: none;
            cursor: pointer;
            flex-direction: column;
            gap: 4px;
        }
        .hamburger .bar {
            width: 25px;
            height: 3px;
            background-color: #333;
        }

        @media (max-width: 992px) {
            .main-menu .menu-list {
                display: none;
                flex-direction: column;
                background: #fff;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.1);
                position: absolute;
                top: 70px;
                right: 15px;
                z-index: 1000;
            }
            .hamburger {
                display: flex;
            }
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#header" tabindex="0">
<div id="header-wrap">
    <header id="header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-md-2 col-6">
                    <a class="navbar-brand d-flex align-items-center gap-2" href="/" style="font-weight:600; font-size:24px;">
                        <img src="../images/logi-image.png" alt="logo" style="width: 40px; height: auto;">
                        <span>GHARBAZAAR</span>
                    </a>
                </div>

                <!-- Navbar -->
                <div class="col-md-10 col-6 d-flex justify-content-end">
                    <nav id="navbar" class="main-menu">
                        <ul class="menu-list">
                            <li class="menu-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                            <li class="menu-item"><a class="nav-link" href="products.php">My Products</a></li>
                            <li class="menu-item"><a class="nav-link" href="orders.php">Orders</a></li>
                             <li class="menu-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
                            <li class="menu-item">
                                <a class="nav-link position-relative" href="cart.php">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                    <?php if($cart_count > 0): ?>
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill">
                                            <?php echo $cart_count; ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            </li>
                        </ul>
                        <!-- Hamburger -->
                        <div class="hamburger" onclick="document.querySelector('.menu-list').classList.toggle('d-flex')">
                            <span class="bar"></span>
                            <span class="bar"></span>
                            <span class="bar"></span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
</div>









