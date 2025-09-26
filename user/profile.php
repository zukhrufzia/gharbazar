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
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$buyer_id'");
$buyer = mysqli_fetch_assoc($query);

$booking_count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE buyer_id = '$buyer_id'");
$booking_count = mysqli_fetch_assoc($booking_count_query)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buyer Profile - GharBazaar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />

    <style>
        body {
            background-color: #f8f9fa;
        }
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
       .btn-coffee {
            background-color: #198754;
            color: #fff !important;
            border: none;
        }
        .btn-coffee:hover {
           background-color: #856404; /* same as payments */
          
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="profile-card">
        <h2 class="profile-title">My Profile</h2>
        <div class="profile-info">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($buyer['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($buyer['email']); ?></p>
            <p><strong>Role:</strong> <?php echo ucfirst(htmlspecialchars($buyer['role'])); ?></p>
            <p><strong>Member Since:</strong> <?php echo date('F d, Y', strtotime($buyer['created_at'])); ?></p>
            <p><strong>Total Orders:</strong> <?php echo $booking_count; ?></p>
        </div>
        <div class="d-flex justify-content-center gap-2 mt-4">
            <a href="update_profile.php" class="btn btn-dark btn-custom">Update Profile</a>
            <a href="orders.php" class="btn btn-secondary btn-custom">View My Orders</a>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
