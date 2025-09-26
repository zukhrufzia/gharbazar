<?php
session_start();
include('../conn.php');

if(!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller'){
    exit('Unauthorized');
}

if(isset($_POST['category_id'])){
    $cat_id = $_POST['category_id'];
    $stmt = $conn->prepare("SELECT id, subcategory_name FROM subcategories WHERE category_id=?");
    $stmt->bind_param("i", $cat_id);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<option value="" selected disabled>Select Subcategory</option>';
    while($row = $result->fetch_assoc()){
      echo '<option value="'. $row['id'] .'">'. htmlspecialchars($row['subcategory_name']) .'</option>';

    }
}
?>
