<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Seller Approvals</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        body {
            background-color: #f4f4f9;
            font-family: Arial, sans-serif;
        }

        .container {
            margin-top: 30px;
        }

        .table-wrapper {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .table thead th {
            background-color: #6d5200;
            color: #fff;
            border: none;
            text-align: center;
            font-weight: 600;
        }

        .table tbody tr {
            background-color: #fafafa;
            transition: 0.3s ease-in-out;
        }

        .table tbody tr:hover {
            background-color: #f0e5cc;
            transform: scale(1.01);
        }

        .table td {
            vertical-align: middle !important;
            text-align: center;
        }

        .btn-sm {
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .btn-success {
            background-color: #198754;
            border: none;
        }
        .btn-success:hover {
            background-color: #146c43;
        }

        .btn-danger {
            background-color: #c82333;
            border: none;
        }
        .btn-danger:hover {
            background-color: #a71d2a;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="table-wrapper">
        <h3 class="mb-4 text-center">Pending Seller Approvals</h3>
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                     <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // ✅ Fetch only pending sellers
            $sql = "SELECT * FROM users WHERE role='seller' AND status='pending'";
            $result = mysqli_query($conn, $sql);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "
                    <tr>
                       <td>".htmlspecialchars($row['id'])."</td>
                        <td>".htmlspecialchars($row['name'])."</td>
                        <td>".htmlspecialchars($row['email'])."</td>
                           <td>".htmlspecialchars($row['role'])."</td>
                        <td>
                            <a href='approve_seller.php?id={$row['id']}'
                               onclick=\"return confirm('Approve this seller?')\"
                               class='btn btn-sm btn-success'>Approve</a>

                            <a href='reject_seller.php?id={$row['id']}'
                               onclick=\"return confirm('Reject this seller?')\"
                               class='btn btn-sm btn-danger'>Reject</a>
                        </td>
                    </tr>
                    ";
                }
            } else {
                echo "<tr><td colspan='6'>No pending sellers found.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
