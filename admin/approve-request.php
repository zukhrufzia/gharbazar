<?php
session_start();
include('../conn.php');

if (!isset($_GET['id'])) {
    $_SESSION['msg'] = "Invalid request.";
    header("Location: withdrawal.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch withdrawal request
$res = mysqli_query($conn, "SELECT seller_id, amount, status FROM withdrawals WHERE id = $id");
$row = mysqli_fetch_assoc($res);

if (!$row) {
    $_SESSION['msg'] = "Withdrawal not found.";
    header("Location: withdrawal.php");
    exit();
}

if ($row['status'] === 'pending') {
    $seller_id = $row['seller_id'];
    $amount = $row['amount'];

    mysqli_begin_transaction($conn);
    try {
        // Update withdrawal
        $update_withdrawal = mysqli_query($conn, "
            UPDATE withdrawals SET status='approved', payment_date=NOW() WHERE id=$id
        ");
        if(!$update_withdrawal) throw new Exception("Withdrawal update failed");

        // Deduct balance
        $update_balance = mysqli_query($conn, "
            UPDATE users SET balance = balance - $amount WHERE id=$seller_id
        ");
        if(!$update_balance) throw new Exception("Balance update failed");

        mysqli_commit($conn);
        $_SESSION['msg'] = "Withdrawal approved and seller balance updated!";
    } catch(Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['msg'] = "Error: ".$e->getMessage();
    }
} else {
    $_SESSION['msg'] = "Withdrawal already processed.";
}

header("Location: withdrawal.php");
exit();
?>
