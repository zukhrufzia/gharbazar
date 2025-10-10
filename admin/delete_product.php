
<?php
session_start();
include('../conn.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM products WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_products.php?msg=deleted");
    } else {
        echo "Error deleting product: " . mysqli_error($conn);
    }
} else {
    header("Location: manage_products.php");
}
?>
