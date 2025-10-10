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

// Fetch orders with items
$query = "
    SELECT 
        orders.id AS order_id, orders.order_date,
        order_items.product_name, order_items.quantity, order_items.price,
        order_items.status AS item_status,
        order_items.seller_status
    FROM orders
    JOIN order_items ON orders.id = order_items.order_id
    WHERE orders.buyer_id = ?
    ORDER BY orders.order_date DESC, orders.id DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while($row = $result->fetch_assoc()) {
    $order_id = $row['order_id'];
    if (!isset($orders[$order_id])) {
        $orders[$order_id] = [
            'order_date' => $row['order_date'],
            'items' => []
        ];
    }
    $orders[$order_id]['items'][] = [
        'product_name' => $row['product_name'],
        'quantity' => $row['quantity'],
        'price' => $row['price'],
        'seller_status' => strtolower($row['seller_status'] ?? 'pending')
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />

    <style>
        body { background-color: #f4f4f9; font-family: Arial, sans-serif; }
        .container { margin-top: 30px; }
        h3 { text-align: center; font-size: 1.8rem; font-weight: 700; color: #222; margin-bottom: 30px; border-bottom: 2px solid #e0dcdc; padding-bottom: 10px; }

     .order-card {
         background-color: #fff;
    padding: 10px 15px; /* pehle zyada ho sakta tha */
    margin-bottom: 15px; /* row spacing ka alternative */
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
}
.order-card p {
    margin-bottom: 5px; /* paragraphs ke beech ka space kam kare */
}
.order-card hr {
    margin: 5px 0; /* hr ke top/bottom space kam kare */
}

        .order-card:hover { transform: translateY(-5px); }
        .order-header { font-weight: 600; font-size: 1.1rem; color: #5a4400; margin-bottom: 15px; }
        .badge { font-size: 0.9rem; padding: 6px 12px; border-radius: 12px; }
        .btn-sm { border-radius: 8px; padding: 4px 10px; font-size: 0.85rem; }
        .btn-primary { background-color: #6d5200; border: none; }
        .btn-primary:hover { background-color: #5a4400; }
        .btn-danger { background-color: #c82333; border: none; }
        .btn-danger:hover { background-color: #a71d2a; }
        .btn-success { background-color: #198754; border: none; }
        .btn-success:hover { background-color: #146c43; }

        .status-pending { color: #856404; background-color: #fff3cd; padding: 5px 10px; border-radius: 20px; display: inline-block; }
        .status-processing { color: #0c5460; background-color: #d1ecf1; padding: 5px 10px; border-radius: 20px; display: inline-block; }
        .status-completed { color: #155724; background-color: #d4edda; padding: 5px 10px; border-radius: 20px; display: inline-block; }
        .status-rejected { color: #721c24; background-color: #f8d7da; padding: 5px 10px; border-radius: 20px; display: inline-block; }

    </style>
</head>
<body>
<div class="container">
    <h3>My Orders</h3>
    <?php if(count($orders) > 0): ?>
        <div class="row g-2">
            <?php 
            $order_counter = 1; // numbering start
            foreach($orders as $order_id => $order): 
                $order_total = 0;
                // determine overall order status
                $final_status = 'pending';
                foreach($order['items'] as $itm){
                    $status = $itm['seller_status'];
                    if($status=='delivered') $final_status='completed';
                    elseif($status=='in process' && $final_status!='completed') $final_status='processing';
                    elseif($status=='rejected') { $final_status='rejected'; break; }
                }
            ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="order-card">
                        <div class="order-header">Order #<?= $order_counter ?></div>
                        <p><strong>Date:</strong> <?= date('d M Y', strtotime($order['order_date'])) ?></p>
                        <p><strong>Status:</strong> 
                            <?php
                            switch($final_status){
                                case 'pending': echo '<span class="status-pending">Pending</span>'; break;
                                case 'processing': echo '<span class="status-processing">In Process</span>'; break;
                                case 'completed': echo '<span class="status-completed">Completed</span>'; break;
                                case 'rejected': echo '<span class="status-rejected">Rejected</span>'; break;
                            }
                            ?>
                        </p>
                        <hr>
                        <?php foreach($order['items'] as $item): 
                            $subtotal = $item['quantity']*$item['price'];
                            $order_total += $subtotal;
                        ?>
                            <p><strong>Product:</strong> <?= htmlspecialchars($item['product_name']) ?></p>
                            <p><strong>Quantity:</strong> <?= $item['quantity'] ?></p>
                            <p><strong>Price:</strong> PKR <?= number_format($item['price'],2) ?></p>
                            <p><strong>Subtotal:</strong> PKR <?= number_format($subtotal,2) ?></p>
                            <hr>
                        <?php endforeach; ?>
                        <p class="text-end"><strong>Order Total: PKR <?= number_format($order_total,2) ?></strong></p>
                        <div class="d-flex justify-content-between mt-2">
                            <a href="products.php" class="btn btn-primary btn-sm">Shop More</a>
                        </div>
                    </div>
                </div>
            <?php 
            $order_counter++; // increment order number
            endforeach; 
            ?>
        </div>
    <?php else: ?>
        <p class="alert alert-warning text-center fs-5">You have no orders yet.</p>
        <div class="text-center"><a href="products.php" class="btn btn-primary">Shop Now</a></div>
    <?php endif; ?>
</div>
<?php include('footer.php'); ?>
</body>
</html>
