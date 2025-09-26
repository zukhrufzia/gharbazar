<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php'); 
include('navtop.php');
$seller_id = $_SESSION['id'];

// Total earnings = sum of delivered orders minus approved withdrawals
$earning_stmt = $conn->prepare("
    SELECT 
        COALESCE(SUM(oi.price * oi.quantity),0) 
        - COALESCE((SELECT SUM(amount) FROM withdrawals WHERE seller_id=? AND status='approved'),0) AS total
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id=? AND oi.seller_status='delivered'
");
$earning_stmt->bind_param("ii", $seller_id, $seller_id);
$earning_stmt->execute();
$earning_result = $earning_stmt->get_result();
$total_earning = 0;
if($earning_result->num_rows > 0){
    $total_earning = $earning_result->fetch_assoc()['total'] ?? 0;
}

// Delivered orders list
$payments_query = "
    SELECT 
        oi.id AS order_item_id,
        o.id AS order_id,
        o.order_date,
        u.name AS customer_name,
        p.name AS product_name,
        oi.quantity,
        oi.price,
        oi.payment_status
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    JOIN users u ON o.buyer_id = u.id
    WHERE p.seller_id = ?
      AND oi.seller_status = 'delivered'
    ORDER BY o.order_date DESC
";
$stmt = $conn->prepare($payments_query);
$stmt->bind_param("i", $seller_id);
$stmt->execute();
$payments = $stmt->get_result();

// Pending withdrawal request
$pending_query = $conn->prepare("SELECT amount, status, request_date FROM withdrawals WHERE seller_id = ? AND status = 'pending'");
$pending_query->bind_param("i", $seller_id);
$pending_query->execute();
$pending = $pending_query->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Payments - Seller</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous" />
   <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
<style>
<style>
body { font-family: Arial, sans-serif; background:#f3f2ec; color:#333; }
.content-card { background:#fff; border-radius:12px; padding:25px 20px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
h2 { text-align:center; font-size:1.8rem; font-weight:700; color:#222; margin-bottom:30px; border-bottom:2px solid #e0dcdc; padding-bottom:10px; }
.table { width:100%; border-collapse: separate; border-spacing:0; border-radius:12px; overflow:hidden; }
.table thead th { background-color:#856404; color:#fff; font-weight:600; padding:12px 15px; text-align:center; }
.table tbody td { padding:12px 10px; text-align:center; vertical-align:middle; border-top:1px solid #e0e0e0; }
.table tbody tr:hover { background-color:#f8f9fa; }
.badge { font-size:0.85rem; font-weight:600; padding:6px 12px; border-radius:20px; text-transform:capitalize; }
.badge.bg-success { background-color:#28a745; color:#fff; }
.badge.bg-warning { background-color:#ffc107; color:#212529; }
.earnings-card { background-color:#fff3cd; border:2px solid #856404; color:#533f03; padding:15px 20px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.08); margin-bottom:20px; }
.earnings-card strong { color:#856404; }
</style>
</head>
<body>

<div class="container py-4">
  <div class="content-card">
    <h2>My Payments</h2>

    <!-- Earnings Card -->
    <div class="earnings-card text-center fw-bold fs-5">
      Total Earnings: <strong><?php echo number_format($total_earning); ?> PKR</strong>
    </div>

    <!-- Pending Withdrawal Notice -->
    <?php if ($pending->num_rows > 0): 
        $pending_row = $pending->fetch_assoc(); ?>
        <div class="alert alert-warning text-center fw-semibold">
            You have a pending withdrawal request of 
            <strong><?php echo number_format($pending_row['amount']); ?> PKR</strong> 
            (waiting for admin approval).
        </div>
    <?php endif; ?>

    <!-- Withdrawal Request Form -->
    <div class="text-center mb-4">
        <form action="withdraw-request.php" method="post">
            <input type="hidden" name="amount" value="<?php echo $total_earning; ?>">
            <button type="submit" class="btn btn-lg btn-dark px-4"
                <?php echo ($total_earning <= 0 || $pending->num_rows > 0) ? 'disabled' : ''; ?>>
                Request Withdrawal
            </button>
        </form>
        <?php if ($total_earning <= 0): ?>
            <small class="text-muted d-block mt-2">You don’t have enough balance to withdraw.</small>
        <?php elseif ($pending->num_rows > 0): ?>
            <small class="text-muted d-block mt-2">You already have a pending withdrawal request.</small>
        <?php endif; ?>
    </div>

    <!-- Payments Table -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Order Date</th>
                    <th>Payment Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($payments->num_rows > 0): ?>
                <?php while ($row = $payments->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['order_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo number_format($row['price'] * $row['quantity']); ?> PKR</td>
                        <td><?php echo date('d M, Y', strtotime($row['order_date'])); ?></td>
                        <td>
                            <?php if ($row['payment_status'] === 'paid'): ?>
                                <span class="badge bg-success">Paid</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                  <td colspan="7" class="text-center">No delivered orders yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

  </div> <!-- /.content-card -->
</div> <!-- /.container -->

<?php include('footer.php'); ?>
</body>
</html>
