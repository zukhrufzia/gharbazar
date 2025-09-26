<?php
session_start();
include('../conn.php'); 
include('navbar.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$admin_id = $_SESSION['id'];
include('navtop.php'); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Withdrawal Request - GharBazaar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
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
        .request-card {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: 0.3s ease-in-out;
        }
        .request-card:hover {
            transform: translateY(-5px);
        }
        .request-header {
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
<?php
if(isset($_SESSION['msg'])){
    echo '<div class="alert alert-info mb-3">'.$_SESSION['msg'].'</div>';
    unset($_SESSION['msg']);
}
?>
<div class="container">
    <h3 class="mb-4">Withdrawal Requests</h3>
    <div class="row g-4">
        <?php
        $request = mysqli_query($conn," 
            SELECT w.*, u.name AS seller_name 
            FROM withdrawals w 
            JOIN users u ON w.seller_id=u.id 
            ORDER BY w.request_date DESC, w.payment_date DESC
        ");
        $i=1;
        while($row=mysqli_fetch_assoc($request)){ ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="request-card">
                    <div class="request-header">Request #<?= $i++ ?></div>
                    <p><strong>Seller:</strong> <?= htmlspecialchars($row['seller_name']) ?></p>
                    <p><strong>Amount:</strong> <?= number_format($row['amount'],2) ?> PKR</p>
                    <p><strong>Requested:</strong> <?= date('d M Y', strtotime($row['request_date'])) ?></p>
                    <p><strong>Payment Date:</strong> 
                        <?= $row['payment_date'] ? date('d M Y', strtotime($row['payment_date'])) : '-' ?>
                    </p>
                    <p><strong>Status:</strong>
                        <?php if($row['status'] == 'approved'): ?>
                            <span class="badge bg-success">Approved</span>
                        <?php elseif($row['status'] == 'rejected'): ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php endif; ?>
                    </p>
                    <div class="d-flex justify-content-between mt-3">
                        <?php if($row['status'] == 'pending'): ?>
                            <a href="approve-request.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Approve</a>
                            <a href="reject-request.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                        <?php else: ?>
                            <span class="text-muted">No Action</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php
include('footer.php');
?>
</body>
</html>
