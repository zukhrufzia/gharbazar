<?php
session_start();
include('../conn.php');


if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php');
include('navtop.php');
$seller_id = $_SESSION['id'];

// Add category to DB
if (isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    
    if (!empty($category_name)) {
        $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $category_name);
        if ($stmt->execute()) {
            $success = "Category added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    } else {
        $error = "Please enter a category name.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        .form-container {
            max-width: 600px;
            background-color: #fff;
            padding: 30px 25px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin: 40px auto;
        }
        h3 {
            font-weight: 600;
            color: #222;
            margin-bottom: 25px;
            text-align: center;
        }
        label {
            font-weight: 600;
            color: #444;
        }
        .form-control {
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            padding: 10px 12px;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 5px rgba(13, 110, 253, 0.5);
        }
      .btn-outline-dark{
     background-color: #C5A992 !important;   /* light coffee background */
    color: #fff !important;    
     border-color:#C5A992 !important;
      border-radius: 25px;
      font-weight: 600;
      padding: 10px 25px;
      width: 100%;
      transition: background-color 0.3s ease;
    }
    
.btn-outline-dark:hover,
.btn-outline-dark:focus {
    background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
    transform: translateY(-2px);            /* smooth hover lift */
}
    </style>
</head>
<body>

<div class="container">
    <div class="form-container shadow-sm">
        <h3>Add New Category</h3>

        <?php if (isset($success)) echo "<p class='text-success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='text-danger'>$error</p>"; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="category_name" class="form-label">Category Name:</label>
                <input type="text" id="category_name" name="category_name" class="form-control" placeholder="Enter category name" required>
            </div>
            <div class="d-grid">
                <button type="submit" name="add_category" class="btn btn-outline-dark">Add Category</button>
            </div>
        </form>

        <div class="text-center mt-3">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
