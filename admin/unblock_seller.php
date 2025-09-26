<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    // Update status to blocked
    $update = "UPDATE users SET status='approved' WHERE id=$id AND role='seller'";
    
    if(mysqli_query($conn, $update)){
        echo "<script>
                alert('Seller has been unblocked successfully!');
                window.location.href = 'sellers.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: ".mysqli_error($conn)."');
                window.location.href = 'sellers.php';
              </script>";
    }
} else {
    header("Location: sellers.php");
    exit;
}
?>
