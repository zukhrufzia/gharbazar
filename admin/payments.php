<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php');
include('navtop.php');

// ✅ Fetch all sellers with their balances
$sellers_query = mysqli_query($conn, "
    SELECT u.id, u.name, u.email,
           COALESCE(SUM(CASE WHEN oi.payment_status='paid' THEN (oi.price * oi.quantity) END),0) AS total_paid,
           COALESCE((SELECT SUM(w.amount) FROM withdrawals w WHERE w.seller_id=u.id AND w.status='approved'),0) AS total_withdrawn
    FROM users u
    LEFT JOIN products p ON u.id = p.seller_id
    LEFT JOIN order_items oi ON p.id = oi.product_id
    WHERE u.role='seller'
    GROUP BY u.id
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        body { background-color: #f4f4f9;  font-family: Arial, sans-serif;}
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
        .card-box {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: 0.3s ease-in-out;
        }
         .card-box h4{
            
            color: #6d5200;
            font-size:20px;
             font-weight:500;
         }
        .card-box:hover { transform: translateY(-5px); }
       
        .badge { font-size: 0.9rem; padding: 6px 12px; border-radius: 12px; }
        .btn-sm { border-radius: 8px; padding: 4px 10px; font-size: 0.85rem; }
        .btn-danger { background-color: #c82333; border: none; }
        .btn-danger:hover { background-color: #a71d2a; }
        .btn-success { background-color: #198754; border: none; }
        .btn-success:hover { background-color: #146c43; }
    </style>
</head>
<body>
<div class="container">

    <!-- Seller Payments Overview -->
    <h3 class=" mb-4">Seller Payments Overview</h3>
    <div class="row g-4 mb-5">
        <?php while($row = mysqli_fetch_assoc($sellers_query)): 
            $available = $row['total_paid'] - $row['total_withdrawn'];
            $available = max(0, $available);
        ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card-box">
                    <h4 class="mb-2"><?= htmlspecialchars($row['name']) ?></h4>
                    <p class="text-muted mb-2"><?= htmlspecialchars($row['email']) ?></p>
                    <p><strong>Total Earned:</strong> <?= number_format($row['total_paid']) ?> PKR</p>
                    <p><strong>Total Withdrawn:</strong> <?= number_format($row['total_withdrawn']) ?> PKR</p>
                    <p><strong>Available Balance:</strong> <span class="text-success"><?= number_format($available) ?> PKR</span></p>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Withdrawal Requests -->
    <h3 class="mb-4">Withdrawal Requests</h3>
    <div class="row g-4">
        <?php
        $withdrawals = mysqli_query($conn, "
            SELECT w.*, u.name 
            FROM withdrawals w
            JOIN users u ON w.seller_id = u.id
            ORDER BY w.request_date DESC
        ");
        if (mysqli_num_rows($withdrawals) > 0):
            while($w = mysqli_fetch_assoc($withdrawals)): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card-box">
                        <h4 class="mb-2"><?= htmlspecialchars($w['name']) ?></h4>
                        <p><strong>Amount:</strong> <?= number_format($w['amount']) ?> PKR</p>
                        <p><strong>Requested:</strong> <?= date('d M Y', strtotime($w['request_date'])) ?></p>
                        <p><strong>Status:</strong>
                            <?php if ($w['status'] === 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php elseif ($w['status'] === 'approved'): ?>
                                <span class="badge bg-success">Approved</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Rejected</span>
                            <?php endif; ?>
                        </p>
                        <div class="d-flex justify-content-between mt-3">
                            <?php if ($w['status'] === 'pending'): ?>
                                <a href="approve-request.php?id=<?= $w['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                                <a href="reject-request.php?id=<?= $w['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                            <?php else: ?>
                                <span class="text-muted">No Action</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile;
        else: ?>
            <p class="text-center text-muted">No withdrawals yet.</p>
        <?php endif; ?>
    </div>

</div>
<?php include('footer.php'); ?>
</body>
</html>
