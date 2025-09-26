<?php
session_start();
include('../conn.php');

if(!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $delete = mysqli_query($conn, "DELETE FROM users WHERE id='$id' AND role='seller'");
    if($delete){
        header("Location: sellers.php?msg=deleted");
        exit();
    } else {
        echo "Error deleting seller.";
    }
}
?>
