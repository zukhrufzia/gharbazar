<?php 
// This line should ONLY be called ONCE (usually in dashboard.php)
if (!isset($_SESSION)) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Navigation</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>

    <!-- Correct Font Awesome CDN (v6) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="../css/normalize.css">
    <link rel="stylesheet" type="text/css" href="../icomoon/icomoon.css">
    <link rel="stylesheet" type="text/css" href="../css/vendor.css">
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <style>
        .top-content {
            
            padding: 10px 0;
        }
        .right-element a {
            margin-left: 15px;
            color: #333;
            text-decoration: none;
        }
        .right-element a:hover {
            text-decoration: underline;
        }
        .welcome-text {
            font-weight: bold;
        }
.right-element a i.fa-user {
    color: #6d5200;
    transition: color 0.3s ease, transform 0.3s ease;
}

.right-element a:hover i.fa-user {
    color: #5a4400;
    transform: scale(1.1);
}
/* Logout button */
.btn-outline-coffee {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background-color: #C5A992 !important;   /* light coffee background */
    color: #fff !important; 
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: background-color 0.3s ease, transform 0.2s ease;
}


.btn-outline-coffee:hover,
.btn-outline-coffee:focus {
      background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
    transform: scale(1.05); /* small zoom effect */
}




    </style>
</head>
<body>

    <div class="top-content">
        <div class="container-fluid">
            <div class="row justify-content-end">
              <div class="col-md-6 d-flex justify-content-end align-items-center">
    <div class="right-element d-flex align-items-center gap-3">
        <?php if(isset($_SESSION['name']) && $_SESSION['name'] != ''): ?>
            <span>
                <a href="profile.php"><i class="fa-solid fa-user"></i></a>
                Welcome <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!
                <?php if(isset($_SESSION['shop_name']) && $_SESSION['shop_name'] != ''): ?>
                    | Shop: <strong><?php echo htmlspecialchars($_SESSION['shop_name']); ?></strong>
                <?php endif; ?>
            </span>

            <!-- Logout Button -->
            <a href="../logout.php" class="btn-outline-coffee">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        <?php else: ?>
            <a href="../login.php"><i class="fa fa-sign-in-alt"></i> Login</a>
        <?php endif; ?>
    </div>
</div>

            </div>
        </div>
    </div>

</body>
</html>
