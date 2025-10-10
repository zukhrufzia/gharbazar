<?php

session_start();
include('../conn.php'); 
 


if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php');
include('navtop.php');
if(isset($_POST['add_product'])) {
    $seller_id = $_SESSION['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category_id'];
    $subcategory = !empty($_POST['subcategory_id']) ? $_POST['subcategory_id'] : NULL;
    $condition = $_POST['condition'];
    
    // Handle Image Upload
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $upload_dir = "../images/";
    
    if(move_uploaded_file($image_tmp, $upload_dir . $image_name)) {
     $query = "INSERT INTO products 
    (seller_id, name, description, price, image, status, `condition`, category_id, subcategory_id) 
    VALUES 
    ('$seller_id', '$name', '$description', '$price', '$image_name', 'pending', '$condition', '$category', " . 
    ($subcategory !== NULL ? "'$subcategory'" : "NULL") . ")";

        if(mysqli_query($conn, $query)) {
            echo "<script>alert('Product added successfully'); window.location.href='products.php';</script>";
        } else {
            echo "<script>alert('Failed to add product');</script>";
        }
    } else {
        echo "<script>alert('Failed to upload image');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        .form-container {
            max-width: 600px;
            background-color: #fff;
            padding: 30px 25px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin: 40px auto;
        }
        h3 {
            font-weight: 600;
            color: #222;
            margin-bottom: 25px;
            text-align: center;
        }
        label {
            font-weight: 600;
            color: #444;
        }
        .form-control, .form-select {
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            padding: 10px 12px;
            transition: border-color 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 5px rgba(13, 110, 253, 0.5);
        }
     .btn-outline-dark{
     background-color: #C5A992 !important;   /* light coffee background */
    color: #fff !important;    
     border-color:#C5A992 !important;
      border-radius: 25px;
      font-weight: 600;
      padding: 10px 25px;
      width: 100%;
      transition: background-color 0.3s ease;
    }
    
.btn-outline-dark:hover,
.btn-outline-dark:focus {
    background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
    transform: translateY(-2px);            /* smooth hover lift */
}
        /* For subcategory select container spacing */
        #subcategoryDiv {
            margin-top: 1rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container shadow-sm">
        <h3>Add New Product</h3>
        <form method="POST" enctype="multipart/form-data" novalidate>
            <div class="mb-3">
                <label for="name" class="form-label">Product Name:</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter product name" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <textarea id="description" name="description" class="form-control" placeholder="Enter product description" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price:</label>
                <input type="number" id="price" name="price" class="form-control" placeholder="Enter price" min="0" step="0.01" required>
            </div>

            <div class="mb-3">
            <label>Category:</label>
            <select id="categorySelect" name="category_id" class="form-select" required>
                <option value="" selected disabled>Select Category</option>
                <?php
                $catQuery = $conn->query("SELECT id, category_name FROM categories");
                while($row = $catQuery->fetch_assoc()){
                    echo '<option value="'.$row['id'].'">'.htmlspecialchars($row['category_name']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="mb-3" id="subcategoryDiv" style="display:none;">
            <label>Subcategory:</label>
            <select id="subcategorySelect" name="subcategory_id" class="form-select">
                <option value="" selected disabled>Select Subcategory</option>
            </select>
            <div class="mt-2">
                <input type="text" id="newSubcategory" class="form-control" placeholder="Add new subcategory">
                <button type="button" id="addSubcategoryBtn" class="btn btn-sm btn-dark mt-2">+ Add Subcategory</button>
            </div>
        </div>
            <div class="mb-3">
                <label>Product Condition:</label><br>
<input class="form-check-input" type="radio" name="condition" value="new" checked> New
<input class="form-check-input" type="radio" name="condition" value="second_hand"> Second Hand
                
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Product Image:</label>
                <input type="file" id="image" name="image" class="form-control" required accept="image/*">
            </div>

            <div class="d-grid">
                <button type="submit" name="add_product" class="btn btn-outline-dark">Add Product</button>
            </div>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Load subcategories on category change
    $('#categorySelect').change(function(){
        let catId = $(this).val();
        if(catId){
            $.post('fetch_subcategories.php', {category_id: catId}, function(data){
                $('#subcategoryDiv').show();
                $('#subcategorySelect').html('<option value="" selected disabled>Select Subcategory</option>'+data);
            });
        } else {
            $('#subcategoryDiv').hide();
        }
    });

    // Add new subcategory
$('#addSubcategoryBtn').click(function(){
    let catId = $('#categorySelect').val();
    let subName = $('#newSubcategory').val().trim();
    if(catId && subName){
        $.post('add_subcategory.php', {category_id: catId, subcategory_name: subName}, function(data){
            if(data === 'exists'){
                alert('Subcategory already exists!');
            } else if(data === 'fail'){
                alert('Failed to add subcategory.');
            } else {
                // data = new subcategory id
              $('#subcategorySelect').append('<option value="'+data+'">'+subName+'</option>');
$('#subcategorySelect').val(data).trigger('change'); // ensure selection
$('#newSubcategory').val('');

            }
        });
    } else {
        alert('Please select category and enter subcategory name');
    }
});
});
</script>


</body>
</html>
