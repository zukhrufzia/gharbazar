<?php
session_start();
include('../conn.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}

$buyer_id = $_SESSION['id'];
$cart_id = $_POST['cart_id'] ?? 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if (isset($_POST['increase'])) {
    $quantity++;
} elseif (isset($_POST['decrease'])) {
    $quantity--;
    if ($quantity < 1) $quantity = 1;
}

// Update quantity in database, ensure buyer owns this cart item
$stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND buyer_id = ?");
$stmt->bind_param("iii", $quantity, $cart_id, $buyer_id);
$stmt->execute();

header("Location: cart.php");
exit();
?>
