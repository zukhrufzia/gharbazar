<?php
ob_start(); 
session_start();
include('../conn.php'); 


if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php'); 
$buyer_id = $_SESSION['id'];

$query = "SELECT cart.id AS cart_id, products.id as product_id, products.name, products.price, products.image, cart.quantity
          FROM cart
          JOIN products ON cart.product_id = products.id
          WHERE cart.buyer_id = '$buyer_id'";
$result = mysqli_query($conn, $query);

if (isset($_POST['place_order'])) {
    // new fields
    $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
    $email    = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone    = mysqli_real_escape_string($conn, $_POST["phone"]);
    $address  = mysqli_real_escape_string($conn, $_POST["address"]);
    $payment  = $_POST["payment"];
    
    // Bank Transfer Transaction ID (optional)
    $txn_id = null;
    if ($payment === "Bank" && !empty($_POST["txn_id"])) {
        $txn_id = mysqli_real_escape_string($conn, $_POST["txn_id"]);
    }
  // insert order into orders table
    $insert_order = "INSERT INTO `orders` 
        (`buyer_id`, `fullname`, `email`, `phone`, `address`, `payment_method`, `txn_id`, `order_date`, `status`) 
        VALUES 
        ('$buyer_id','$fullname','$email','$phone','$address','$payment','$txn_id',NOW(),'pending')";
    mysqli_query($conn, $insert_order);
    $order_id = mysqli_insert_id($conn);

    // insert order items
    mysqli_data_seek($result, 0);
    while ($row = mysqli_fetch_assoc($result)) {
        $insert_items = "INSERT INTO `order_items` 
            (`order_id`, `product_id`, `product_name`, `price`, `quantity`)
            VALUES 
            ('$order_id','{$row['product_id']}', '{$row['name']}', '{$row['price']}', '{$row['quantity']}')";
        mysqli_query($conn, $insert_items);
    }

    // clear cart
    mysqli_query($conn, "DELETE FROM cart WHERE buyer_id='$buyer_id'");

    // redirect to success page
    header("location:order_success.php?id=$order_id");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Checkout</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        /* Optional: Customize form width and center it */

        h3 {
            font-weight: 600;
            color: #222;
            margin-bottom: 25px;
            text-align: center;
        }
    .form-container {
        max-width: 600px;
        margin: 30px auto;
        padding: 25px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgb(0 0 0 / 0.1);
    }
  
    button.btn-success {
        background-color: #343a40;!important;
        border-color: #343a40; !important;
       
        width: 100%;
        font-weight: 600;
    }
    button.btn-success:hover {
        background-color: #5a4400 !important;
            border-color: #856404;
    }
    

    </style>
</head>
<body class="bg-light">

<div class="container form-container shadow-sm">
         <h3>Checkout</h3>
   
    <form method="post" novalidate>
        <div class="mb-3">
  <label for="fullname" class="form-label fw-semibold" >Full Name</label>
  <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Enter your full name" required>
</div>
<div class="mb-3">
  <label for="email" class="form-label fw-semibold">Email</label>
  <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
</div>
<div class="mb-3">
  <label for="phone" class="form-label fw-semibold">Phone Number</label>
  <input type="tel" name="phone" id="phone" class="form-control" placeholder="03xx-xxxxxxx" required>
</div>


        <div class="mb-3">
            <label for="address" class="form-label fw-semibold">Delivery Address</label>
            <textarea name="address" id="address" rows="4" class="form-control" placeholder="Enter your delivery address" required></textarea>
        </div>
        <div class="mb-4">
            <label for="payment" class="form-label fw-semibold">Payment Method</label>
            <select name="payment" id="payment" class="form-select" required>
                <option value="" disabled selected>Select a payment method</option>
                <option value="COD">Cash on Delivery</option>
                <option value="Bank">Bank Transfer</option>
            </select>
        </div>
        
<!-- Bank Transfer Details -->
<div id="bankDetails" class="p-3 border rounded bg-light" style="display:none;">
    <h6 class="fw-bold">Bank Account Details</h6>
    <p>Bank: HBL</p>
    <p>Account Title: GHARBAZAAR Pvt Ltd</p>
    <p>Account No: 0123456789</p>
    <p>IBAN: PK12HBL000123456789</p>
    

    <!-- Transaction ID (only for Bank Transfer) -->
    <div class="mb-3" id="txn_field" style="display:none;">
        <label class="form-label fw-semibold">Transaction ID</label>
        <input type="number" name="txn_id" class="form-control" placeholder="Enter Bank Transfer Reference Number">
</div>
</div>
        <button type="submit" name="place_order" class="btn btn-success btn-lg">Place Order</button>
    </form>
</div>
<?php
include('footer.php');
?>
<script>
document.getElementById('payment').addEventListener('change', function() {
    if (this.value === "Bank") {
        document.getElementById('bankDetails').style.display = "block";
        document.getElementById('txn_field').style.display = "block";
    } else {
        document.getElementById('bankDetails').style.display = "none";
        document.getElementById('txn_field').style.display = "none";
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
