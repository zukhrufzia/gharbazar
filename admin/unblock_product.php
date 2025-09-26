<?php
session_start();
include('../conn.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id']; // product id

    // Update product status to blocked
    $update = "UPDATE products SET status='approved' WHERE id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        echo "<script>
                alert('Product has been unblocked successfully!');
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
}
?>
