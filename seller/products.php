<?php
session_start();
include('../conn.php'); 

if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'seller') {
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['id'];

$query = "
SELECT p.*, 
       c.category_name, 
       s.subcategory_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN subcategories s ON p.subcategory_id = s.id
WHERE p.seller_id = '$seller_id'
ORDER BY c.category_name ASC, s.subcategory_name ASC, p.name ASC;
";
$res = mysqli_query($conn, $query);

$all_products = [];
while($row = mysqli_fetch_assoc($res)){
    $row['category_name'] = $row['category_name'] ?: 'Other';
    $row['subcategory_name'] = $row['subcategory_name'] ?: 'General';
    $all_products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
<style>
.category-heading { font-size:1.8rem; font-weight:700; border-bottom:3px solid #6d5200; margin-top:40px; margin-bottom:20px; padding-bottom:8px; color:#3e3e3e;}
.subcategory-heading { font-size:1.3rem; font-weight:600; margin-top:25px; margin-bottom:15px; border-left:5px solid #d2a100; padding-left:12px; color:#5a5a5a;}
.product-card { border:1px solid #ddd; border-radius:12px; overflow:hidden; display:flex; flex-direction:column; background:#fff; transition:0.3s;}
.product-card:hover { box-shadow:0 6px 16px rgba(109,82,0,0.25); transform:translateY(-5px);}
.product-card img { width:100%; height:280px; object-fit:contain; background:#faf6e6; padding:15px; border-bottom:1px solid #eee;}
.product-card h5 { font-weight:700; margin-bottom:0.3rem; color:#3a3a3a;}
.product-card p { font-size:0.9rem; color:#666; flex-grow:1;}
.product-card .price { font-weight:600; font-size:1rem; color:#6d5200; margin-top:10px;}
.product-actions { margin-top:15px; display:flex; justify-content:space-between; gap:10px;}
.badge-condition {
    background-color:black; /* coffee brown */
    color: #fff;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 8px;
    border-radius: 5px;
    text-transform: uppercase;
}
.badge-condition {
    z-index: 10;
    position: absolute;
}
</style>
</head>
<body>

<?php include('navbar.php'); include('navtop.php'); ?>

<div class="container mt-5">
<h2 class="text-center mb-4" style="font-weight:700; color:#4b3e00;">My Products</h2>

<?php
$currentCategory = '';
$currentSubcategory = '';

foreach($all_products as $row){

    if($currentCategory != $row['category_name']){
        $currentCategory = $row['category_name'];
        echo "<h3 class='category-heading'>$currentCategory</h3>";
        $currentSubcategory = '';
    }

    if($currentSubcategory != $row['subcategory_name']){
        $currentSubcategory = $row['subcategory_name'];
        echo "<h5 class='subcategory-heading'>$currentSubcategory</h5>";
        echo "<div class='row'>";
    }
?>


    <div class="col-md-4 mb-4 d-flex align-items-stretch">
        <div class="product-card p-3 shadow-sm">
            <?php
  

               echo " "; // space
   $condition = $row['condition'];
   if($condition=='New') echo "<span class='position-absolute  badge-condition '>New</span>";
   elseif($condition=='Second Hand') echo "<span class=' position-absolute badge bg-danger'>Second Hand</span>";
   ?>
            <img src="../images/<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
            <div class="mt-3 d-flex flex-column flex-grow-1">
                <h5><?php echo htmlspecialchars($row['name']); ?></h5>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <div class="price">Rs. <?php echo number_format($row['price']); ?></div>

               <div class="mt-2">
   <?php 
   $status = $row['status'];
   if($status=='approved') echo "<span class='badge bg-success'>Approved</span>";
   elseif($status=='rejected') echo "<span class='badge bg-danger'>Rejected</span>";
   else echo "<span class='badge bg-warning text-dark'>Pending</span>";

 
   ?>
</div>


                <div class="product-actions">
                    <a href="edit-product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                    <a href="delete-product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this product?')" class="btn btn-sm btn-danger">Delete</a>
                </div>
            </div>
        </div>
    </div>

<?php
    // Check next product's subcategory to close row
    $nextIndex = array_search($row, $all_products) + 1;
    if(!isset($all_products[$nextIndex]) || $all_products[$nextIndex]['subcategory_name'] != $currentSubcategory){
        echo "</div>"; // Close row
    }
}


?>
</div>

<?php include('footer.php'); ?>
</body>
</html>
