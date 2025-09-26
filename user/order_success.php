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
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ✅ Agar koi specific order_id nahi aya to user ka PEHLA order fetch karo
if ($order_id == 0) {
    $stmt_first = $conn->prepare("SELECT id FROM orders WHERE buyer_id = ? ORDER BY order_date ASC, id ASC LIMIT 1");
    $stmt_first->bind_param("i", $buyer_id);
    $stmt_first->execute();
    $res_first = $stmt_first->get_result();

    if ($res_first->num_rows > 0) {
        $first_order = $res_first->fetch_assoc();
        $order_id = $first_order['id'];
    }
}

// ✅ Check karo order buyer ka hai
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND buyer_id = ?");
$stmt->bind_param("ii", $order_id, $buyer_id);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows == 0) {
    echo "<div class='container mt-5 alert alert-danger'>Invalid order ID or you don't have permission to view this order.</div>";
    exit();
}

$order = $order_result->fetch_assoc();

// ✅ User ke saare orders ko date ke hisaab se number do
$stmt_num = $conn->prepare("
    SELECT id 
    FROM orders 
    WHERE buyer_id = ? 
    ORDER BY order_date ASC, id ASC
");
$stmt_num->bind_param("i", $buyer_id);
$stmt_num->execute();
$res_num = $stmt_num->get_result();

$order_number = 0;
$counter = 1;
while ($row = $res_num->fetch_assoc()) {
    if ($row['id'] == $order_id) {
        $order_number = $counter; // Yehi current order ka user-wise number hoga
        break;
    }
    $counter++;
}
// ✅ Order items fetch
$stmt2 = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt2->bind_param("i", $order_id);
$stmt2->execute();
$items_result = $stmt2->get_result();
// ✅ Check karo order buyer ka hai
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND buyer_id = ?");
$stmt->bind_param("ii", $order_id, $buyer_id);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows == 0) {
    echo "<div class='container mt-5 alert alert-danger'>Invalid order ID or you don't have permission to view this order.</div>";
    exit();
}

$order = $order_result->fetch_assoc();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        .row.g-4 { display: flex; flex-wrap: wrap; }

        .table-responsive {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }
        .table thead th {
          
                   background-color: #5a4400;
            color: #fff;
            text-transform: uppercase;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
        }
        .table tbody td {
            vertical-align: middle;
            text-align: center;
            font-size: 0.95rem;
            padding: 12px;
        }
        .table tbody tr:hover {
            background-color: #f9f2d3;
            transition: background 0.3s ease;
        }

        .order-header {
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
        }
        .order-header h2 { font-weight: 700; color: #3c3c3c; }
        .order-info p { font-size: 1.1rem; margin-bottom: 8px; color: #555; }

        .table thead th { background-color: #d8b96a; color: #fff; }
        .table tbody tr:hover { background-color: #f9f6f0; }

        .btn-primary {
            background-color: #d8b96a;
            border-color: #d8b96a;
        }
        .btn-primary:hover {
            background-color: #c7af5a;
            border-color: #c7af5a;
        }
    </style>
</head>
<body>
<div class="container py-4">
    
    <!-- Order Header -->
    <div class="order-header text-center">
        <h2>Thank You For Your Order!</h2>
    
        <p>Your order <strong>#<?php echo $order_number ?></strong> has been placed successfully.</p>

    </div>

    <!-- Order Info -->
    <div class="order-info mb-4 p-4 rounded shadow-sm border" 
         style="background-color:#d8b96a; border-color:#b7950b; color:#2c2c2c;">
        <h4 class="mb-3 fw-bold text-dark">Order Details</h4>

        <div class="row mb-2">
            <div class="col-md-6"><strong>Name:</strong></div>
            <div class="col-md-6 text-muted"><?php echo htmlspecialchars($order['fullname']); ?></div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6"><strong>Email Address:</strong></div>
            <div class="col-md-6 text-muted"><?php echo htmlspecialchars($order['email']); ?></div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6"><strong>Phone:</strong></div>
            <div class="col-md-6 text-muted"><?php echo htmlspecialchars($order['phone']); ?></div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6"><strong>Order Date:</strong></div>
            <div class="col-md-6 text-muted"><?php echo date('d M, Y', strtotime($order['order_date'])); ?></div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6"><strong>Status:</strong></div>
            <div class="col-md-6">
                <span class="badge bg-warning text-dark">
                    <?php echo htmlspecialchars($order['status']); ?>
                </span>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6"><strong>Delivery Address:</strong></div>
            <div class="col-md-6 text-muted"><?php echo nl2br(htmlspecialchars($order['address'])); ?></div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6"><strong>Payment Method:</strong></div>
            <div class="col-md-6 text-muted"><?php echo htmlspecialchars($order['payment_method']); ?></div>
        </div>
        <?php if ($order['payment_method'] == 'Bank' && !empty($order['txn_id'])): ?>
        <div class="row mb-2">
            <div class="col-md-6"><strong>Transaction ID:</strong></div>
            <div class="col-md-6 text-success fw-semibold"><?php echo htmlspecialchars($order['txn_id']); ?></div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Order Items Table -->
    <h4 class="mb-3 mt-5 text-center">Order Items</h4>
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-11">
            <div class="table-responsive mb-5">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price (each)</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        while($item = $items_result->fetch_assoc()):
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td class="text-center"><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                            <td class="text-center">Rs <?php echo number_format($item['price'], 2); ?></td>
                            <td class="text-center">Rs <?php echo number_format($subtotal, 2); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <tr class="table-secondary fw-bold">
                            <td colspan="3" class="text-end">Total:</td>
                            <td class="text-end">Rs <?php echo number_format($total, 2); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include('footer.php'); ?>
</body>
</html>
