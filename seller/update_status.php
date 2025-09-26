<?php
session_start();
include('../conn.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = intval($_POST['item_id']);
    $new_status = $_POST['new_status'];
    $seller_id = $_SESSION['id'];

    $allowed_status = ['in process', 'delivered', 'rejected'];
    if (!in_array($new_status, $allowed_status)) {
        $_SESSION['msg'] = "Invalid status update.";
        header("Location: orders.php");
        exit();
    }

    // Check ownership & admin approval
    $check = $conn->prepare("
        SELECT oi.seller_status, o.status AS admin_status, oi.price, oi.quantity, oi.product_id
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        JOIN orders o ON oi.order_id = o.id
        WHERE oi.id = ? AND p.seller_id = ?
    ");
    $check->bind_param("ii", $item_id, $seller_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows == 0) {
        $_SESSION['msg'] = "Unauthorized action.";
        header("Location: orders.php");
        exit();
    }

    $row = $res->fetch_assoc();
    $current_status = $row['seller_status'];
    $admin_status = $row['admin_status'];

    if ($admin_status !== 'approved') {
        $_SESSION['msg'] = "You cannot update order until Admin approves it.";
        header("Location: orders.php");
        exit();
    }

    if ($new_status == 'delivered' && $current_status != 'in process') {
        $_SESSION['msg'] = "You can only mark order as Delivered after it is In Process.";
        header("Location: orders.php");
        exit();
    }

    $payment_status = ($new_status == 'delivered') ? 'paid' : 'pending';

    // Update seller_status and payment_status
    $stmt = $conn->prepare("UPDATE order_items SET seller_status = ?, payment_status = ? WHERE id = ?");
    $stmt->bind_param("ssi", $new_status, $payment_status, $item_id);

    if ($stmt->execute()) {
        // Update balance if delivered
        if ($new_status == 'delivered') {
            $amount = $row['price'] * $row['quantity'];
            $update_balance = mysqli_query($conn, "
                UPDATE users 
                SET balance = balance + $amount 
                WHERE id = $seller_id
            ");
            if ($update_balance) {
                $_SESSION['msg'] = "Order status updated & balance added successfully!";
            } else {
                $_SESSION['msg'] = "Order updated, but balance update failed!";
            }
        } else {
            $_SESSION['msg'] = "Order status updated successfully!";
        }
    } else {
        $_SESSION['msg'] = "Error: " . $stmt->error;
    }

    header("Location: orders.php");
    exit();
}
?>
