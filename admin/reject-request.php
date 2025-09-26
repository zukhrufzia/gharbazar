<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
if (!isset($_GET['id'])) {
    $_SESSION['msg'] = "Invalid request.";
    header("Location: withdrawal.php");
    exit();
}

$id = (int)$_GET['id'];

// Update status to rejected
$update = mysqli_query($conn, "UPDATE withdrawals SET status='rejected', payment_date=NOW() WHERE id=$id");

if($update){
    $_SESSION['msg'] = "Withdrawal rejected!";
}else{
    $_SESSION['msg'] = "Error: ".mysqli_error($conn);
}

header("Location: withdrawal.php");
exit();
?>
