<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}


$buyer_id = $_SESSION['id'];
$cart_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND buyer_id = ?");
$stmt->bind_param("ii", $cart_id, $buyer_id);
$stmt->execute();

header("Location: cart.php");
exit();
?>
