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
    <meta charset="UTF-8" />
    <title>Manage Products - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        body {
            background-color: #f3f2ec;
            font-family: 'Arial', sans-serif;
            color: #333;
        }

        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border: none;
            margin-top: 30px;
        }

        h2 {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0dcdc;
            padding-bottom: 10px;
        }

        .table {
            width: 100%;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        .table thead th {
            background-color: #5a4400;
            color: #fff;
            font-weight: 600;
            padding: 12px 15px;
            text-align: center;
        }

        .table tbody td {
            padding: 12px 10px;
            text-align: center;
            vertical-align: middle;
            border-top: 1px solid #e0e0e0;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .badge {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            text-transform: capitalize;
        }

        .btn-sm {
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 0.85rem;
            transition: 0.2s;
        }

        .btn-primary {
            background-color: #6d5200;
            border: none;
        }
        .btn-primary:hover { background-color: #5a4400; }

        .btn-danger {
            background-color: #c82333;
            border: none;
        }
        .btn-danger:hover { background-color: #a71d2a; }

        .btn-success {
            background-color: #198754;
            border: none;
        }
        .btn-success:hover { background-color: #146c43; }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: #000;
        }
        .btn-warning:hover { background-color: #e0a800; }

        /* Responsive table */
        @media(max-width: 768px) {
            .table thead { display: none; }
            .table, .table tbody, .table tr, .table td { display: block; width: 100%; }
            .table tr { margin-bottom: 15px; }
            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                text-align: left;
                font-weight: 600;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="content-card">
        <h2>Manage Products</h2>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Seller</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Date Added</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $query = "SELECT p.*, u.name as seller_name
                          FROM products p 
                          JOIN users u ON p.seller_id=u.id";
                $result = mysqli_query($conn, $query);
                $i=1;
                while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td data-label="ID"><?= $i++ ?></td>
                        <td data-label="Product"><?= htmlspecialchars($row['name']) ?></td>
                        <td data-label="Seller"><?= htmlspecialchars($row['seller_name']) ?></td>
                        <td data-label="Price">Rs <?= number_format($row['price']) ?></td>
                        <td data-label="Stock"><?= ($row['stock']) ?></td>
                        <td data-label="Date"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                        <td data-label="Status">
                            <?php if($row['status'] == 'approved'): ?>
                                <span class="badge bg-success">Approved</span>
                            <?php elseif($row['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif($row['status'] == 'blocked'): ?>
                                <span class="badge bg-secondary">Blocked</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Rejected</span>
                            <?php endif; ?>
                        </td>
                        <td data-label="Actions">
                            <?php if($row['status'] == 'pending'): ?>
                                <a href="approve_products.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                                <a href="rejected_products.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                            <?php elseif($row['status'] == 'approved'): ?>
                                <a href="rejected_products.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                                <a href="block_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Block</a>
                            <?php elseif($row['status'] == 'blocked'): ?>
                                <a href="unblock_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Unblock</a>
                            <?php elseif($row['status'] == 'rejected'): ?>
                                <a href="approve_products.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include('footer.php'); ?>
</body>
</html>
