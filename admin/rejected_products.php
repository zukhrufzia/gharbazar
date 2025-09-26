<?php
session_start();

include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    
    // Update product status to approved
    $update = "UPDATE products SET status='rejected' WHERE id=$id";

    if(mysqli_query($conn, $update)){
        echo "<script>
                alert('Product rejected successfully!');
                window.location.href = 'manage_products.php';
              </script>";
    } else {
        echo "<script>
                alert('Error: ".mysqli_error($conn)."');
                window.location.href = 'manage_products.php';
              </script>";
    }
} else {
    header("Location: manage_products.php");
    exit;
}
?>
