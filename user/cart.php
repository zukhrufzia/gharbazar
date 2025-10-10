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
$query = "
 SELECT 
    cart.id AS cart_id,
    cart.quantity,
    products.name,
    products.price,
    products.image
FROM cart
INNER JOIN products ON cart.product_id = products.id
WHERE cart.buyer_id = ? ";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $buyer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
         h2 {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0dcdc;
            padding-bottom: 10px;
        }

        table.table {
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        table.table thead th {
             background-color: #5a4400;
            
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
        }
        table.table tbody tr {
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        table.table tbody tr td {
            vertical-align: middle !important;
            border: none;
            padding: 10px 15px;
            text-align: center;
        }
        td img {
            max-width: 80px;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        input[name="quantity"] {
            max-width: 50px;
            text-align: center;
            border-radius: 5px;
            border: 1px solid #ced4da;
            padding: 3px 6px;
        }
/* Apply to all your buttons */
/* Normal buttons */
.btn-outline-secondary,
.btn-coffee,
.btn-primary {
    background-color: #6d5200;
    border-color: #6d5200;
    color: white;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

/* Hover */
.btn-outline-secondary:hover,
.btn-coffee:hover,
.btn-primary:hover {
    background-color: #6d5200 ;
    border-color: #6d5200 ;
    color: white;
}

/* Focus, Active & Focus-Visible — remove green outline/shadow */
.btn-outline-secondary:focus,
.btn-coffee:focus,
.btn-primary:focus,
.btn-outline-secondary:active,
.btn-coffee:active,
.btn-primary:active,
.btn-outline-secondary:focus-visible,
.btn-coffee:focus-visible,
.btn-primary:focus-visible {
    outline: none !important;
    box-shadow: none !important;
}

        /* Responsive Adjustments */
        @media (max-width: 767px) {
            table.table thead {
                display: none;
            }
            table.table tbody tr {
                display: block;
                margin-bottom: 15px;
            }
            table.table tbody tr td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 10px;
            }
            table.table tbody tr td img {
                max-width: 60px;
            }
            table.table tbody tr td:nth-child(2)::before { content: "Product: "; font-weight: bold; }
            table.table tbody tr td:nth-child(3)::before { content: "Price: "; font-weight: bold; }
            table.table tbody tr td:nth-child(4)::before { content: "Quantity: "; font-weight: bold; }
            table.table tbody tr td:nth-child(5)::before { content: "Total: "; font-weight: bold; }
            table.table tbody tr td:nth-child(6)::before { content: "Remove: "; font-weight: bold; }
            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
<div class="container py-4">
<h2 class="mb-4 text-center"><i class="fa-solid fa-cart-shopping"></i> My Cart</h2>

<?php if ($result && $result->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-bordered shadow-sm align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grand_total = 0;
                while($item = $result->fetch_assoc()):
                    $total_price = $item['price'] * $item['quantity'];
                    $grand_total += $total_price;
                ?>
                    <tr>
                        <td><img src="../images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>Rs <?php echo number_format($item['price']); ?></td>
                        <td>
                            <form action="update-cart.php" method="post" class="d-flex align-items-center justify-content-center flex-wrap" onsubmit="return true;">
                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                <button type="submit" name="decrease" class="btn btn-outline-secondary btn-sm me-1 mb-1">-</button>
                                <input type="text" name="quantity" value="<?php echo $item['quantity']; ?>" class="form-control form-control-sm text-center mb-1" style="width:50px;" pattern="\d+" required>
                                <button type="submit" name="increase" class="btn btn-outline-secondary btn-sm ms-1 mb-1">+</button>
                            </form>
                        </td>
                        <td>Rs <?php echo number_format($total_price); ?></td>
                        <td>
                            <a href="remove-from-cart.php?id=<?php echo $item['cart_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this item?')">Remove</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                    <td colspan="2"><strong>Rs <?php echo number_format($grand_total); ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-between flex-wrap gap-2">
        <a href="products.php" class="btn btn-primary">Continue Shopping</a>
        <a href="checkout.php" class="btn btn-coffee">Proceed to Checkout</a>
    </div>
<?php else: ?>
    <p class="alert alert-warning text-center">Your cart is empty!</p>
    <div class="text-center"><a href="products.php" class="btn btn-primary">Go Shopping</a></div>
<?php endif; ?>
</div>
<?php include('footer.php'); ?>
</body>
</html>
