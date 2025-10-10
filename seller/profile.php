<?php
session_start();
include('../conn.php'); 

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$seller_id'");
$seller = mysqli_fetch_assoc($query);

$product_count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE seller_id = '$seller_id'");
$product_count = mysqli_fetch_assoc($product_count_query)['total'];

$booking_count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM order_items WHERE seller_id = '$seller_id'");
$booking_count = mysqli_fetch_assoc($booking_count_query)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Profile - GharBazaar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/normalize.css">
    <link rel="stylesheet" href="../icomoon/icomoon.css">
    <link rel="stylesheet" href="../css/vendor.css">
    <link rel="stylesheet" href="../css/style.css">

    <style>
       
        .profile-card {
            max-width: 600px;
            margin: auto;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            padding: 30px;
            transition: transform 0.3s ease;
        }
        .profile-card:hover {
            transform: translateY(-5px);
        }
        .profile-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #222;
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-info p {
            font-size: 1rem;
            margin-bottom: 10px;
        }
        .profile-info strong {
            color: #555;
        }
        .btn-custom {
            border-radius: 10px;
            font-weight: 500;
            padding: 10px 20px;
        }
        .btn-dark {
            background-color: #222;
            border: none;
        }
        .btn-dark:hover {
            background-color: #000;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
 
  .btn-outline-coffee {
    color: #6c757d;               /* grey text */
    border: 2px solid #6c757d;   /* grey border */
    border-radius: 30px;         /* rounded button */
    font-weight: 500;
    padding: 8px 20px;
    transition: all 0.3s ease;
    background-color: transparent;
}

.btn-outline-coffee:hover,
.btn-outline-coffee:focus {
    background-color: #6d5200 !important;   /* coffee background */
    color: #fff !important;                 /* white text */
    border-color: #6d5200;
}

    
    </style>
</head>
<body>
    
<?php
include('navbar.php');
include('navtop.php');
?>
<div class="container mt-5 mb-5">
    <div class="profile-card">
        <h2 class="profile-title">My Profile</h2>
        <div class="profile-info">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($seller['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($seller['email']); ?></p>
            <p><strong>Role:</strong> <?php echo ucfirst(htmlspecialchars($seller['role'])); ?></p>
            <p><strong>Member Since:</strong> <?php echo date('F d, Y', strtotime($seller['created_at'])); ?></p>
            <p><strong>Total Products:</strong> <?php echo $product_count; ?></p>
            <p><strong>Orders Received:</strong> <?php echo $booking_count; ?></p>
        </div>
        <div class="d-flex justify-content-center gap-2 mt-4 flex-wrap">
            <a href="update-profile.php" class="btn btn-dark btn-custom">Update Profile</a>
            <a href="products.php" class="btn btn-outline-coffee btn-custom">View My Products</a>
            <a href="orders.php" class="btn btn-secondary btn-custom">View Bookings</a>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
