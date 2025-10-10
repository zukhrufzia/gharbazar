<?php
session_start();
include('../conn.php'); 

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'seller') {
    header("Location:../login.php");
    exit();
}

$seller_id = $_SESSION['id'];

// Get product id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Product ID missing'); window.location.href='products.php';</script>";
    exit();
}

$product_id = intval($_GET['id']);

// Fetch current product data
$query = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
$query->bind_param("ii", $product_id, $seller_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Product not found or you do not have permission'); window.location.href='products.php';</script>";
    exit();
}

$product = $result->fetch_assoc();

// Determine selected category (for subcategory fetch)
$selectedCategory = isset($_POST['category']) ? intval($_POST['category']) : $product['category_id'];

// Fetch subcategories for the selected category
$subQuery = $conn->prepare("SELECT id, subcategory_name FROM subcategories WHERE category_id = ?");
$subQuery->bind_param("i", $selectedCategory);
$subQuery->execute();
$subResult = $subQuery->get_result();

if (isset($_POST['update_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category']);
    $subcategory = isset($_POST['subcategory']) && $_POST['subcategory'] !== '' ? intval($_POST['subcategory']) : NULL;
    $condition = $_POST['condition'];

    // Image handling
    $image_name = $product['image'];
    $upload_dir = "../images/";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_size = $_FILES['image']['size'];
        $image_original_name = $_FILES['image']['name'];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($image_original_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_ext)) {
            echo "<script>alert('Only JPG, JPEG, PNG, GIF files are allowed');</script>";
            exit();
        }

        if ($image_size > 2 * 1024 * 1024) {
            echo "<script>alert('Image size should be less than 2MB');</script>";
            exit();
        }

        $new_image_name = uniqid('prod_', true) . '.' . $file_ext;

        if (move_uploaded_file($image_tmp, $upload_dir . $new_image_name)) {
            if (!empty($product['image']) && file_exists($upload_dir . $product['image'])) {
                unlink($upload_dir . $product['image']);
            }
            $image_name = $new_image_name;
        } else {
            echo "<script>alert('Failed to upload new image');</script>";
            exit();
        }
    }

    // Update product
    $updateQuery = $conn->prepare("UPDATE products SET name=?, description=?, price=?, category_id=?, subcategory_id=?, image=?, `condition`=? WHERE id=? AND seller_id=?");
    $updateQuery->bind_param("ssdisssii", $name, $description, $price, $category_id, $subcategory, $image_name, $condition, $product_id, $seller_id);

    if ($updateQuery->execute()) {
        echo "<script>alert('Product updated successfully'); window.location.href='products.php';</script>";
        exit();
    } else {
        echo "<script>alert('Failed to update product');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Update Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        .form-container { max-width: 600px; background-color: #fff; padding: 30px 25px; border-radius: 8px; border: 1px solid #ddd; margin: 40px auto; }
        h3 { font-weight: 600; color: #222; margin-bottom: 25px; text-align: center; }
        label { font-weight: 600; color: #444; }
        .form-control, .form-select { border: 1px solid #ccc; border-radius: 6px; font-size: 1rem; padding: 10px 12px; }
        .form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 5px rgba(13, 110, 253, 0.5); }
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
        #subcategoryDiv { margin-top: 1rem; }
        .current-image { max-width: 150px; margin-bottom: 1rem; display: block; }
    </style>
</head>
<body>
<?php include('navbar.php'); include('navtop.php'); ?>
<div class="container">
    <div class="form-container shadow-sm">
        <h3>Update Product</h3>
        <form method="POST" enctype="multipart/form-data" novalidate>
            <div class="mb-3">
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name" class="form-control" value="<?=htmlspecialchars($product['name'])?>" required>
            </div>

            <div class="mb-3">
                <label for="description">Description:</label>
                <textarea id="description" name="description" class="form-control" rows="3" required><?=htmlspecialchars($product['description'])?></textarea>
            </div>

            <div class="mb-3">
                <label for="price">Price:</label>
                <input type="number" id="price" name="price" class="form-control" value="<?=htmlspecialchars($product['price'])?>" min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label for="categorySelect">Category:</label>
                <select id="categorySelect" name="category" class="form-select" required>
                    <option value="" disabled>Select Category</option>
                    <?php
                    $catQuery = $conn->prepare("SELECT id, category_name FROM categories");
                    $catQuery->execute();
                    $catResult = $catQuery->get_result();
                    while ($row = $catResult->fetch_assoc()) {
                        $selected = ($row['id'] == $selectedCategory) ? 'selected' : '';
                        echo '<option value="'.$row['id'].'" '.$selected.'>'.htmlspecialchars($row['category_name']).'</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3" id="subcategoryDiv">
                <label for="subcategorySelect">Subcategory:</label>
                <select id="subcategorySelect" name="subcategory" class="form-select">
                    <option value="">Select Subcategory</option>
                    <?php
                    while ($sub = $subResult->fetch_assoc()) {
                        $selected = ($sub['id'] == $product['subcategory_id']) ? 'selected' : '';
                        echo '<option value="'.$sub['id'].'" '.$selected.'>'.htmlspecialchars($sub['subcategory_name']).'</option>';
                    }
                    ?>
                </select>
            </div>

<div class="mb-3">
    <label>Product Condition:</label><br>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="condition" id="conditionNew" value="New" <?=($product['condition']==='New')?'checked':''?> required>
        <label class="form-check-label" for="conditionNew">New</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="condition" id="conditionSecond" value="Second Hand" <?=($product['condition']==='Second Hand')?'checked':''?> required>
        <label class="form-check-label" for="conditionSecond">Second Hand</label>
    </div>
</div>


            <div class="mb-3">
                <label>Current Image:</label>
                <?php if(!empty($product['image']) && file_exists('../images/'.$product['image'])): ?>
                    <img src="../images/<?=htmlspecialchars($product['image'])?>" class="current-image"/>
                <?php else: ?>
                    <p>No image uploaded</p>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="image">Change Image (optional):</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>


            <div class="d-grid">
                <button type="submit" name="update_product"  style="font-weight:600;"class="btn btn-outline-dark">Update Product</button>
            </div>
        </form>
    </div>
</div>
<?php include('footer.php'); ?>
</body>
</html>