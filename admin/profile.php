<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
$admin_id=$_SESSION['id'];
$query=mysqli_query($conn,"select * from users where id=$admin_id");
$admin=mysqli_fetch_assoc($query);
//  ✅ Count total products (by all sellers)
$product_count=mysqli_fetch_assoc(mysqli_query($conn,"select count(*) as total from products"))['total'];
//  ✅ Count total orders (by all sellers)
$order_count=mysqli_fetch_assoc(mysqli_query($conn,"select count(*) as total from orders"))['total'];
include('navbar.php');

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
        .btn-coffee{
              background-color: #5a4400 ;
                color: #fff !important; /* text visible rahe */
                border: none;
        }
        .btn-coffee:hover {
            background-color:  #5a4400;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="profile-card">
        <h2 class="profile-title">Admin Profile</h2>
        <div class="profile-info">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($admin['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
            <p><strong>Role:</strong> <?php echo ucfirst(htmlspecialchars($admin['role'])); ?></p>
            <p><strong>Member Since:</strong> <?php echo date('F d, Y', strtotime($admin['created_at'])); ?></p>
            <p><strong>Total Products in System:</strong> <?php echo $product_count; ?></p>
            <p><strong>Total Orders:</strong> <?php echo $order_count; ?></p>
        </div>
        <div class="d-flex justify-content-center gap-2 mt-4 flex-wrap">
            <a href="update-profile.php" class="btn btn-dark btn-custom">Update Profile</a>
            <a href="manage_products.php" class="btn btn-coffee btn-custom">Manage Products</a>
            <a href="orders.php" class="btn btn-secondary btn-custom">Manage Orders</a>
        </div>
    </div>
</div>


<?php include('footer.php'); ?>
    </body>
    </html>