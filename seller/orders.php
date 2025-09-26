<?php
session_start();
include('../conn.php'); 

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['id'];
// Total balance = sum of delivered orders minus total approved withdrawals
$balance_query = mysqli_query($conn, "
    SELECT 
        COALESCE(SUM(oi.price * oi.quantity),0) 
        - COALESCE((SELECT SUM(amount) FROM withdrawals WHERE seller_id=$seller_id AND status='approved'),0) AS total
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = $seller_id
      AND oi.seller_status='delivered'
");
$total_earning = mysqli_fetch_assoc($balance_query)['total'] ?? 0;

$total_earning = mysqli_fetch_assoc($balance_query)['total'] ?? 0;

// Fetch all orders for this seller
$orders = mysqli_query($conn, "
    SELECT oi.*, o.order_date, o.status AS admin_status, u.name as customer_name, p.name as product_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    JOIN users u ON o.buyer_id = u.id
    WHERE p.seller_id = $seller_id
    ORDER BY o.order_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders - Seller</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
<style>
body { font-family: Arial,sans-serif; background:#f3f2ec; color:#333; }
.content-card { background:#fff; border-radius:12px; padding:25px 20px; box-shadow:0 4px 12px rgba(0,0,0,0.08); }
h2 { text-align:center; font-size:1.8rem; font-weight:700; color:#222; margin-bottom:30px; border-bottom:2px solid #e0dcdc; padding-bottom:10px; }
.table { width:100%; border-collapse: separate; border-spacing:0; border-radius:12px; overflow:hidden; }
.table thead th { background-color:#856404; color:#fff; font-weight:600; padding:12px 15px; text-align:center; }
.table tbody td { padding:12px 10px; text-align:center; vertical-align:middle; border-top:1px solid #e0e0e0; }
.table tbody tr:hover { background-color:#f8f9fa; }
.badge { font-size:0.85rem; font-weight:600; padding:6px 12px; border-radius:20px; text-transform:capitalize; }
.badge.bg-warning { background-color:#ffc107; color:#212529; }
.badge.bg-info    { background-color:#17a2b8; color:#fff; }
.badge.bg-success { background-color:#28a745; color:#fff; }
.badge.bg-danger  { background-color:#dc3545; color:#fff; }
.btn-outline-success, .btn-outline-danger, .btn-outline-primary { border-radius:20px; font-size:0.85rem; padding:6px 14px; font-weight:600; margin:2px; }
.btn-outline-success:hover { background-color:#28a745; color:#fff; }
.btn-outline-danger:hover  { background-color:#dc3545; color:#fff; }
.btn-outline-primary:hover { background-color:#007bff; color:#fff; }
</style>
</head>
<body>
<?php include('navbar.php'); include('navtop.php'); ?>

<div class="container my-4">
    <div class="alert alert-info text-center">
        Total Balance: <strong><?php echo number_format($total_earning); ?> PKR</strong>
    </div>

    <div class="content-card">
        <h2>My Orders</h2>
        <div class="table-responsive">
            <table class="table align-middle table-bordered">
                <thead>
                    <tr>
                        <th>Order_ID</th>
                        <th>Product</th>
                        <th>Customer</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $counter = 1; ?>
                <?php while($row = mysqli_fetch_assoc($orders)): 
                    $admin_status  = strtolower(trim($row['admin_status']));
                    $seller_status = strtolower(trim($row['seller_status']));
                ?>
                    <tr>
                        <td><?php echo $counter++; ?></td>
                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo number_format($row['price'] * $row['quantity']); ?> PKR</td>
                        <td><?php echo date('d M, Y', strtotime($row['order_date'])); ?></td>
                        <td>
                            <?php 
                            if($admin_status == 'pending') echo '<span class="badge bg-warning">Wait for Admin</span>';
                            elseif($admin_status == 'approved') {
                                if($seller_status == 'pending') echo '<span class="badge bg-info">Pending</span>';
                                elseif($seller_status == 'in process') echo '<span class="badge bg-warning">In Process</span>';
                                elseif($seller_status == 'rejected') echo '<span class="badge bg-danger">Rejected</span>';
                                elseif($seller_status == 'delivered') echo '<span class="badge bg-success">Completed</span>';
                            }
                            elseif($admin_status == 'rejected') echo '<span class="badge bg-danger">Rejected by Admin</span>';
                            ?>
                        </td>
                        <td>
                            <?php if($admin_status=='approved'): ?>
                                <?php if($seller_status=='pending'): ?>
                                    <form method="POST" action="update_status.php" class="d-inline">
                                        <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="new_status" value="in process">
                                        <button type="submit" class="btn btn-outline-success btn-sm">Accept</button>
                                    </form>
                                    <form method="POST" action="update_status.php" class="d-inline">
                                        <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="new_status" value="rejected">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
                                    </form>
                                <?php elseif($seller_status=='in process'): ?>
                                    <form method="POST" action="update_status.php" class="d-inline">
                                        <input type="hidden" name="item_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="new_status" value="delivered">
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Mark Delivered</button>
                                    </form>
                                <?php elseif($seller_status=='delivered'): ?>
                                    <span class="badge bg-success">Completed</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
