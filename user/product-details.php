<!-- buyer/product-details.php -->
<?php
session_start();
include('../conn.php'); 
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php'); 
include('navtop.php'); 



if(isset($_GET['id'])) {
    $product_id = $_GET['id'];
  $product_query = mysqli_query($conn, "
    SELECT p.*, 
           c.category_name AS category, 
           s.subcategory_name AS subcategory
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE p.id = '$product_id'
");
$product = mysqli_fetch_assoc($product_query);


    if(!$product) {
        echo "<h3 class='text-center mt-5'>Product not found.</h3>";
        exit();
    }
} else {
    header("location: view-products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?> - Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
        .product-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            background: #fff;
        }
        .product-img {
            max-height: 500px;
            object-fit: contain;
            background-color: #f9f9f9;
        }
        .product-info h2 {
            font-size: 2rem;
            font-weight: bold;
        }
        .product-info p {
            font-size: 1.1rem;
            margin-bottom: 8px;
        }
        .btn-custom {
            padding: 10px 20px;
            font-size: 1.1rem;
            border-radius: 8px;
        }
		.btn-coffee {
    background-color: #6d5200 !important;
    border-color: #6d5200 ;
    color: white !important; /* ensure text is visible */
    transition: 0.3s ease; /* smooth hover */
}

.btn-coffee:hover {
    background-color: #5a4400 ; /* slightly darker for hover effect */
    border-color: #5a4400 ;
    color: white; /* text remains white */
}

    </style>
</head>
<body>


<div class="container mt-5">
    <div class="product-card p-4">
        <div class="row g-4">
            <div class="col-md-6 text-center">
                <img src="../images/<?php echo $product['image']; ?>" 
                     class="img-fluid border rounded product-img" 
                     alt="<?php echo $product['name']; ?>">
            </div>
            <div class="col-md-6 product-info">
                <h2><?php echo $product['name']; ?></h2>
                <p><strong>Price:</strong> Rs. <?php echo $product['price']; ?></p>
                <p><strong>Category:</strong> <?php echo $product['category']; ?></p>
                <?php if(!empty($product['subcategory'])): ?>
                    <p><strong>Subcategory:</strong> <?php echo $product['subcategory']; ?></p>
                <?php endif; ?>
                <p><?php echo $product['description']; ?></p>

                <form method="POST" action="add-to-cart.php">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="btn btn-coffee btn-custom mt-3">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
