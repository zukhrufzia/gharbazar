<?php
include('../conn.php');

if(isset($_POST['category_id'], $_POST['subcategory_name'])){
    $catId = intval($_POST['category_id']);
    $subName = trim($_POST['subcategory_name']);

    $stmt = $conn->prepare("SELECT id FROM subcategories WHERE category_id = ? AND subcategory_name = ?");
    $stmt->bind_param("is", $catId, $subName);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows == 0){
        $insert = $conn->prepare("INSERT INTO subcategories (category_id, subcategory_name) VALUES (?, ?)");
        $insert->bind_param("is", $catId, $subName);
        echo $insert->execute() ? 'success' : 'error';
    } else {
        echo 'exists';
    }
}
?>
