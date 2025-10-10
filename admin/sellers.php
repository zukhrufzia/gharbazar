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
    <title>Sellers List - Admin</title>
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
            border-radius: 12px;
            overflow: hidden;
        }

        .table thead th {
            background-color:#6d5200; 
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
        .btn-primary:hover {
            background-color: #5b4600;
        }

        .btn-danger {
            background-color: #c82333;
            border: none;
        }
        .btn-danger:hover {
            background-color: #a71d2a;
        }

        .btn-success {
            background-color: #198754;
            border: none;
        }
        .btn-success:hover {
            background-color: #146c43;
        }

        /* ✅ Mobile Responsive Table */
        @media(max-width: 768px) {
            .table-responsive {
                border: none;
            }

            .table thead {
                display: none;
            }

            .table, .table tbody, .table tr, .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 15px;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                padding: 10px;
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border: none;
                border-bottom: 1px solid #eee;
                font-size: 0.95rem;
            }

            .table td:last-child {
                border-bottom: none;
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                text-align: left;
                font-weight: 600;
                color: #555;
            }

            h2 {
                font-size: 1.5rem;
            }

            .btn-sm {
                font-size: 0.8rem;
                padding: 5px 8px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="content-card">
        <h2>Sellers List</h2>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Seller Name</th>
                        <th>Email</th>
                        <th>Shop Name</th>
                        <th>Date Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
              <?php 
$result = mysqli_query($conn, "SELECT * FROM users WHERE role='seller'");
$i = 1;
while($row = mysqli_fetch_assoc($result)){ ?>
    <tr>
        <td data-label="ID"><?= $i++ ?></td>
        <td data-label="Seller Name"><?= htmlspecialchars($row['name']) ?></td>
        <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
        <td data-label="Shop Name"><?= htmlspecialchars($row['shop_name']) ?></td>
        <td data-label="Joined"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
        
        <td data-label="Status">
                                      <?php if($row['status'] == 'approved'): ?>
                                <span class="badge bg-success">Approved</span>
                            <?php elseif($row['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif($row['status'] == 'blocked'): ?>
                                <span class="badge bg-dark">Blocked</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Rejected</span>
                            <?php endif; ?>
        </td>

        <td data-label="Actions">
            <a href="pending_sellers.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">View</a>
 <?php if($row['status'] == 'pending'): ?>
        <a href="approve_seller.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Approve</a>
        <a href="reject_seller.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
    <?php elseif($row['status'] == 'approved'): ?>
        <a href="reject_seller.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
        <a href="block_seller.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Block</a>
    <?php elseif($row['status'] == 'blocked'): ?>
        <a href="unblock_seller.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Unblock</a>
    <?php elseif($row['status'] == 'rejected'): ?>
        <a href="approve_seller.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Approve</a>
    <?php endif; ?>

            <a href="delete_seller.php?id=<?= $row['id'] ?>" 
               class="btn btn-sm btn-danger" 
               onclick="return confirm('Are you sure you want to delete this seller?');">
               Delete
            </a>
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
