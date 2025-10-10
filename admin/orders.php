<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php');
include('navtop.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        body { background-color: #f4f4f9; font-family: Arial, sans-serif; }
        .container { margin-top: 30px; }
              h3 {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0dcdc;
            padding-bottom: 10px;
        }
        .order-card {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: 0.3s ease-in-out;
        }
        .order-card:hover {
            transform: translateY(-5px);
        }
        .order-header {
            font-weight: 600;
            font-size: 1.1rem;
            color: #5a4400;
            margin-bottom: 10px;
        }
        .badge {
            font-size: 0.9rem;
            padding: 6px 12px;
            border-radius: 12px;
        }
        .btn-sm {
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 0.85rem;
        }
        .btn-primary { background-color: #6d5200; border: none; }
        .btn-primary:hover { background-color: #5a4400; }
        .btn-danger { background-color: #c82333; border: none; }
        .btn-danger:hover { background-color: #a71d2a; }
        .btn-success { background-color: #198754; border: none; }
        .btn-success:hover { background-color: #146c43; }
    </style>
</head>
<body>
    <div class="container">
        <h3 class="mb-4">Manage Orders</h3>
        <div class="row g-4">
            <?php 
            $query = "SELECT oi.*, o.order_date, o.status AS admin_status, 
                        u.name as buyer_name, p.name as product_name, s.name as seller_name
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.id
                      JOIN orders o ON oi.order_id = o.id
                      JOIN users u ON o.buyer_id = u.id
                      JOIN users s ON p.seller_id = s.id
                      ORDER BY o.order_date DESC";
               
            $result = mysqli_query($conn, $query);
            $i=1;
            while($row = mysqli_fetch_assoc($result)){ ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="order-card">
                        <div class="order-header">Order #<?= $i++ ?></div>
                        <p><strong>Buyer:</strong> <?= htmlspecialchars($row['buyer_name']) ?></p>
                        <p><strong>Seller:</strong> <?= htmlspecialchars($row['seller_name']) ?></p>
                        <p><strong>Product:</strong> <?= htmlspecialchars($row['product_name']) ?></p>
                        <p><strong>Quantity:</strong> <?= $row['quantity'] ?></p>
                        <p><strong>Total Price:</strong> <?= number_format($row['price']) ?> PKR</p>
                        <p><strong>Date:</strong> <?= date('d M Y', strtotime($row['order_date'])) ?></p>
                        <p><strong>Status:</strong> 
                            <?php
                            switch($row['admin_status']) {
                                case 'pending':
                                    echo '<span class="badge bg-warning text-dark">Pending</span>';
                                    break;
                                case 'approved':
                                    echo '<span class="badge bg-success">Approved</span>';
                                    break;
                                case 'rejected':
                                    echo '<span class="badge bg-danger">Rejected</span>';
                                    break;
                                default:
                                    echo '<span class="badge bg-secondary">'.htmlspecialchars($row['admin_status']).'</span>';
                            }
                            ?>
                        </p>
                        <div class="d-flex justify-content-between mt-3">
                            <?php if($row['admin_status'] == 'pending'): ?>
                                <a href="approve-order.php?id=<?= $row['order_id'] ?>" class="btn btn-sm btn-success">Approve</a>
                                <a href="reject-order.php?id=<?= $row['order_id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                            <?php else: ?>
                                <span class="text-muted">No Action</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
<?php include('footer.php'); ?>
</body>
</html>
