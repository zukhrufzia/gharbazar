<?php
session_start();
include('../conn.php'); 


if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}



$seller_id = $_SESSION['id'];
$seller_name = $_SESSION['name'];

// ✅ CHECK IF SELLER IS APPROVED
$status_check = mysqli_query($conn, "SELECT status FROM users WHERE id = '$seller_id'");
$status_data = mysqli_fetch_assoc($status_check);

if ($status_data['status'] != 'approved') {
    echo "<script>alert('Your account is not approved yet. Please wait for admin approval.'); window.location.href='../login.php';</script>";
    exit();
}

// ✅ FETCH COUNTS FROM DATABASE
$product_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE seller_id = '$seller_id'");
$total_products = mysqli_fetch_assoc($product_query)['total'];

// Total Orders (all orders of this seller’s products)
$order_query = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = '$seller_id'
");
$total_orders = mysqli_fetch_assoc($order_query)['total'];


// Pending Orders
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = '$seller_id' 
      AND oi.seller_status IN ('pending','in process')
"))['total'];
// completed Orders
$completed_orders = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = '$seller_id' 
      AND oi.seller_status = 'delivered'
"))['total'];

// ✅ Recent Orders (Last 5)
$recent_orders = mysqli_query($conn, "
    SELECT oi.*, o.order_date, 
           o.status AS admin_status,  
           p.name as product_name
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE p.seller_id = $seller_id 
    ORDER BY o.order_date DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>seller Dashboard</title>

    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
     <link rel="stylesheet" href="../style.css" />
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #F3F2EC;
    }
    .dashboard-card {
        border: none;
        border-radius: 10px;
        background: #ffffff;
        color: #333;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        padding: 20px;
        text-align: center;
    }
    .dashboard-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    .card-body h5 {
        font-size: 1rem;
        margin-bottom: 8px;
        text-transform: uppercase;
        font-weight: 600;
        color: #444;
    }
    .card-body h3 {
        font-weight: bold;
        font-size: 1.8rem;
        color: #000;
    }
    .card-icon {
        font-size: 40px;
        color: #6d5200;
        margin-bottom: 10px;
    }
    .dashboard-heading {
        text-align: center;
        margin-bottom: 40px;
        font-weight: bold;
        font-size: 2rem;
        color: #222;
        border-bottom: 2px solid #e0dcdc;
        padding-bottom: 10px;
    }
   .btn-group-center {
    display: flex !important;
    justify-content: center !important;
    gap: 15px !important;
    margin-top: 30px !important;
}
.btn-group-center .btn.btn-primary:hover {
    background-color: #6d5200 !important;
    border-color: #6d5200 !important;
}
.btn-group-center .btn.btn-success:hover {
    background-color: black !important;
    border-color: black !important;
}
.btn-group-center .btn.btn-danger:hover {
    background-color: #444 !important;
    border-color: #444 !important;
}

      .row.g-4 {
    display: flex;
    flex-wrap: wrap;
}
      /* Table Wrapper */
.table-responsive {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

/* Table Head */
.table thead th {
    background-color: #6d5200;
    color: #fff;
    text-transform: uppercase;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
}

/* Table Body */
.table tbody td {
    vertical-align: middle;
    text-align: center;
    font-size: 0.95rem;
    padding: 12px;
}

/* Hover effect on rows */
.table tbody tr:hover {
    background-color: #f9f2d3;
    transition: background 0.3s ease;
}

/* Status badge styling */
.table tbody td:nth-child(5) {
    font-weight: bold;
}

.status-pending {
    color: #856404;
    background-color: #fff3cd;
    padding: 5px 10px;
    border-radius: 20px;
    display: inline-block;
}

.status-completed{
    color: #155724;
    background-color: #d4edda;
    padding: 5px 10px;
    border-radius: 20px;
    display: inline-block;
}


.status-inprocess {
    color: #0c5460;
    background-color: #d1ecf1;
    padding: 5px 10px;
    border-radius: 20px;
    display: inline-block;
}

.status-rejected {
    color: #721c24;
    background-color: #f8d7da;
    padding: 5px 10px;
    border-radius: 20px;
    display: inline-block;
}

/* Mobile-friendly table (card view) */
@media(max-width: 768px) {
    .table thead { display: none; }
    .table, .table tbody, .table tr, .table td { display: block; width: 100%; }
    .table tr { 
        margin-bottom: 15px; 
        border: 1px solid #ccc; 
        border-radius: 12px; 
        padding: 10px; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
        border-top: none;
    }
    .table td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        text-align: left;
        font-weight: 600;
        text-transform: capitalize;
    }
}


  </style>
      <!-- FontAwesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
    <?php
include('navbar.php'); 
include('navtop.php'); 
?>
<h2 class="dashboard-heading">Seller Dashboard Overview</h2>
<div class="container mt-5">
  
  <div class="row g-4">

    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <i class="fas fa-box card-icon"></i>
                <h5>Total Products</h5>
                <h3><?php echo $total_products; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <i class="fas fa-calendar-check card-icon"></i>
                <h5>Total Orders</h5>
                <h3><?php echo $total_orders; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <i class="fas fa-hourglass-half card-icon"></i>
                <h5>Pending Orders</h5>
                <h3><?php echo $pending_orders; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card dashboard-card">
            <div class="card-body">
                <i class="fas fa-check-circle card-icon"></i>
                <h5>Completed Orders</h5>
                <h3><?php echo $completed_orders; ?></h3>
            </div>
        </div>
    </div>

  </div>
</div>
<!-- Recent Orders Table -->
<h4 class="mb-3 mt-5 text-center">Recent Orders</h4>
<div class="row justify-content-center">
  <div class="col-lg-10 col-md-11">
    <div class="table-responsive mb-5">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Order Date</th>
                </tr>
            </thead>
      <tbody>
<?php $counter = 1; ?>
<?php if(mysqli_num_rows($recent_orders) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($recent_orders)): ?>
        <?php 
            $admin_status  = strtolower(trim($row['admin_status'] ?? ''));
            $seller_status = strtolower(trim($row['seller_status'] ?? ''));
            $status_text = "—";

            if ($admin_status == 'pending') {
                $status_text = "Waiting for Admin Approval";
            } elseif ($admin_status == 'approved') {
                if ($seller_status == 'pending') {
                    $status_text = "Pending";
                } elseif ($seller_status == 'in process') {
                    $status_text = "In Process";
                } elseif ($seller_status == 'rejected') {
                    $status_text = "Rejected";
                } elseif ($seller_status == 'delivered') {
                    $status_text = "Completed";
                }
            } elseif ($admin_status == 'rejected') {
                $status_text = "Rejected by Admin";
            }
        ?>
        <tr>
          
    <td data-label="Order ID"><?= $counter++; ?></td>
    <td data-label="Product"><?= htmlspecialchars($row['product_name']) ?></td>
    <td data-label="Quantity"><?= $row['quantity'] ?></td>
    <td data-label="Total Price">Rs <?= number_format($row['price'] * $row['quantity']) ?></td>
  <td data-label="Status">
    <?php 
        $status_class = '';

        if ($status_text == "Pending" || $status_text == "Waiting for Admin Approval") {
            $status_class = 'status-pending';
        } elseif ($status_text == "In Process") {
            $status_class = 'status-inprocess';
        } elseif ($status_text == "Completed") {
            $status_class = 'status-completed';
        } elseif ($status_text == "Rejected" || $status_text == "Rejected by Admin") {
            $status_class = 'status-rejected';
        }
    ?>
    <span class="<?= $status_class ?>"><?= $status_text ?></span>
</td>

    <td data-label="Order Date"><?= date('d-m-Y', strtotime($row['order_date'])) ?></td>

        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="text-center">No recent orders.</td>
    </tr>
<?php endif; ?>
</tbody>

        </table>
    </div>
  </div>
</div>

<!-- Quick Action Buttons -->
<div class="container text-center my-4">
  <div class="d-flex flex-wrap justify-content-center gap-3">

    <a href="products.php" class="btn btn-primary btn-lg px-4 py-2">
      Products
    </a>

    <a href="orders.php" class="btn btn-success btn-lg px-4 py-2">
      My Orders
    </a>

    <a href="../logout.php" class="btn btn-danger btn-lg px-4 py-2">
      Logout
    </a>

  </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
