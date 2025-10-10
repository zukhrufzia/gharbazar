<?php
session_start();
include('../conn.php'); 
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}

include('navbar.php');
include('navtop.php');


$buyer_id = $_SESSION['id'];
$buyer_name = $_SESSION['name'];


// -----------------------------
// 1️⃣ Total Orders Count
// -----------------------------
$total_orders_query = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.buyer_id='$buyer_id'
");
$total_orders = mysqli_fetch_assoc($total_orders_query)['total'];

// -----------------------------
// 2️⃣ Pending Orders Count
// -----------------------------
$pending = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.buyer_id=$buyer_id
      AND (o.status='pending' OR oi.seller_status IN ('pending','in process'))
"))['total'];

// -----------------------------
// 3️⃣ Completed Orders Count
// -----------------------------
$completed = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.buyer_id=$buyer_id
      AND oi.seller_status='delivered'
"))['total'];

// -----------------------------
// 4️⃣ Total Spent (only delivered orders)
// -----------------------------
$total_spent_query = mysqli_query($conn, "
    SELECT IFNULL(SUM(oi.price * oi.quantity),0) AS spent
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.buyer_id=$buyer_id
      AND oi.seller_status='delivered'
");
$total_spent = mysqli_fetch_assoc($total_spent_query)['spent'];

// -----------------------------
// 5️⃣ Recent 5 Orders (with product name)
// -----------------------------
// -----------------------------
// 5️⃣ Recent Orders (with product name)
// -----------------------------
$orders = mysqli_query($conn, "
    SELECT oi.*, o.order_date, o.status AS order_status, 
           p.name AS product_name, s.name AS seller_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN users s ON p.seller_id = s.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.buyer_id = $buyer_id
    ORDER BY o.order_date DESC
    LIMIT 5
");

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Buyer Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />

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
          color: #856404;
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
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
}

.btn-group-center .btn {
    width: auto;       /* Let buttons take only the space they need */
    max-width: 180px;  /* Optional: limit maximum width */
    padding: 10px 20px; /* Adjust padding for size */
    transition: all 0.3s ease;
}

.btn-group-center .btn-primary:hover {
    background-color: #856404;
    border-color: #856404;
}

.btn-group-center .btn-success:hover {
    background-color: black;
    border-color: black;
}

.btn-group-center .btn-danger:hover {
    background-color: #444;
    border-color: #444;
}

/* Mobile-friendly stacking */
@media(max-width: 576px){
    .btn-group-center {
        flex-direction: column;
        gap: 10px;
    }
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
    background-color: #856404;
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

.status-completed {
    color: #155724;
    background-color: #d4edda;
    padding: 5px 10px;
    border-radius: 20px;
    display: inline-block;
}

.status-delivered {
    color: #0c5460;
    background-color: #d1ecf1;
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

<h2 class="dashboard-heading">Buyer Dashboard Overview</h2>

<div class="container mt-5">
   
    <!-- Dashboard Cards -->
<div class="row g-4 mb-5">
    <div class="col-12 col-md-6 col-lg-3 d-flex">
        <div class="card dashboard-card flex-fill text-center">
            <div class="card-body">
                <i class="fas fa-shopping-cart card-icon"></i>
                <h5>Total Orders</h5>
                <h3><?php echo $total_orders; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3 d-flex">
        <div class="card dashboard-card flex-fill text-center">
            <div class="card-body">
                <i class="fas fa-hourglass-half card-icon"></i>
                <h5>Pending Orders</h5>
                <h3><?php echo $pending; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3 d-flex">
        <div class="card dashboard-card flex-fill text-center">
            <div class="card-body">
                <i class="fas fa-check-circle card-icon"></i>
                <h5>Completed Orders</h5>
                <h3><?php echo $completed; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3 d-flex">
        <div class="card dashboard-card flex-fill text-center">
            <div class="card-body">
                <i class="fas fa-wallet card-icon"></i>
                <h5>Total Spent</h5>
                <h3>Rs <?php echo number_format($total_spent); ?></h3>
            </div>
        </div>
    </div>
</div>


    <!-- Recent Orders Table -->
     <div class="row">
  <div class="col-12">
 <h4 class="mb-3 mt-5 text-center">Recent Orders</h4>
    <div class="table-responsive mb-5">
        <table class="table table-bordered table-hover align-middle">
            <thead>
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
            <?php if(mysqli_num_rows($orders) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($orders)): ?>
     <tr>
    <td data-label="Order ID"><?php echo $row['id']; ?></td>
    <td data-label="Product"><?php echo htmlspecialchars($row['product_name']); ?></td>
    <td data-label="Quantity"><?php echo $row['quantity']; ?></td>
    <td data-label="Total Price">Rs <?php echo number_format($row['price'] * $row['quantity']); ?></td>
    <td data-label="Status">
        <?php 
        $status = strtolower($row['seller_status']);
        if ($status == 'pending') {
            echo '<span class="status-pending">Pending</span>';
        } elseif ($status == 'in process') {
            echo '<span class="status-delivered">In Process</span>';
        } elseif ($status == 'delivered') {
            echo '<span class="status-completed">Completed</span>';
        } elseif ($status == 'rejected') {
            echo '<span class="status-pending">Rejected</span>';
        }
        ?>
    </td>
    <td data-label="Order Date"><?php echo date('d-m-Y', strtotime($row['order_date'])); ?></td>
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
<div class="btn-group-center my-4">
    <a href="products.php" class="btn btn-primary btn-lg">Shop Products</a>
    <a href="orders.php" class="btn btn-success btn-lg">My Orders</a>
    <a href="../logout.php" class="btn btn-danger btn-lg">Logout</a>
</div>


</div>

<?php include('footer.php'); ?>

</body>
</html>
