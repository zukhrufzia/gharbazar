<?php
session_start();
include('../conn.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['id'];
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;

if ($amount > 0) {
    // Save withdrawal request with status = pending
    $stmt = $conn->prepare("INSERT INTO withdrawals (seller_id, amount, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("id", $seller_id, $amount);
    $stmt->execute();

    echo "<script>alert('Withdrawal request submitted. Waiting for admin approval.'); window.location.href='payments.php';</script>";
} else {
    echo "<script>alert('No balance available to withdraw.'); window.location.href='payments.php';</script>";
}
?>
<?php
include('footer.php');
?>
