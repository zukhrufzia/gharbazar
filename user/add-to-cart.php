<?php
session_start();
include('../conn.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}


$buyer_id = $_SESSION['id'];

if (isset($_POST['id'])) {
    $product_id = intval($_POST['id']);

    // Check if product is already in cart
    $check_query = "SELECT id, quantity FROM cart WHERE buyer_id = ? AND product_id = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("ii", $buyer_id, $product_id);
    $stmt->execute();
    $check_result = $stmt->get_result();

    if ($check_result->num_rows > 0) {
        // Product exists - update quantity
        $row = $check_result->fetch_assoc();
        $new_quantity = $row['quantity'] + 1;

        $update_query = "UPDATE cart SET quantity = ? WHERE id = ?";
        $stmt_update = $conn->prepare($update_query);
        $stmt_update->bind_param("ii", $new_quantity, $row['id']);
        $stmt_update->execute();
    } else {
        // Insert new cart item
        $insert_query = "INSERT INTO cart (buyer_id, product_id, quantity, added_date) VALUES (?, ?, 1, NOW())";
        $stmt_insert = $conn->prepare($insert_query);
        $stmt_insert->bind_param("ii", $buyer_id, $product_id);
        $stmt_insert->execute();
    }
}

header("Location: cart.php");
exit();
?>
