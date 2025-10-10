<?php
session_start();
include('../conn.php'); 

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['id'];

// Fetch current data
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$seller_id'");
$seller = mysqli_fetch_assoc($query);

// Update Process
if (isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
 
    if (!empty($password)) {
        // Password hash karo
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $update = mysqli_query($conn, "UPDATE users SET name='$name', email='$email', password='$hashed' WHERE id='$seller_id'");
    } else {
        $update = mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id='$seller_id'");
    }

    if ($update) {
        echo "<script>alert('Profile Updated Successfully'); window.location.href='profile.php';</script>";
    } else {
        echo "<script>alert('Failed to update profile');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Profile - GharBazaar</title>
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
        .form-label {
            font-weight: 500;
            color: #444;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px;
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
    </style>
</head>
<body>
    <?php
include('navbar.php');
include('navtop.php');
?>

<div class="container mt-5 mb-5">
    <div class="profile-card">
        <h2 class="profile-title">Update Profile</h2>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($seller['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($seller['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password (Leave blank if not changing):</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="d-flex justify-content-center mt-4">
                <button type="submit" name="update_profile" class="btn btn-dark btn-custom">Update Profile</button>
            </div>
        </form>
    </div>
</div>

<?php include('../footer.php'); ?>
</body>
</html>
