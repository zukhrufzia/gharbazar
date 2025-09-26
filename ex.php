<?php
session_start();
include('../conn.php'); 
include('navbar.php'); 
include('navtop.php'); 

// Ensure buyer is logged in
if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'buyer'){
    header("Location:../auth/login.php");
    exit();
}

// Fetch categories
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

// Fetch products grouped by category
$products_by_category = [];
$all_products = mysqli_query($conn, "SELECT * FROM products WHERE status='active' ORDER BY id DESC");
while($row = mysqli_fetch_assoc($all_products)){
    $cat_id = $row['category_id']; // make sure your products table has category_id
    $products_by_category[$cat_id][] = $row;
    $products_by_category['all'][] = $row; // for "All" tab
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
.product-item { margin-bottom: 30px; }
.product-style { position: relative; }
.add-to-cart-link {
    display:inline-block;text-decoration:none;background:#856404;color:#fff;
    padding:8px 15px;border-radius:5px;cursor:pointer;transition:0.3s;opacity:0;
    position:absolute;bottom:10px;left:50%;transform:translateX(-50%);
}
.product-style:hover .add-to-cart-link { opacity:1; }
.add-to-cart-link:hover { background:#6d5200; }
.tabs { list-style:none;display:flex;gap:10px;padding:0;margin-bottom:30px;flex-wrap:wrap; }
.tabs li { padding:8px 15px;cursor:pointer;border:1px solid #ccc;border-radius:5px; }
.tabs li.active { background:#856404;color:#fff;border-color:#856404; }
.tab-content > div { display:none; }
.tab-content > div.active { display:block; }
</style>
</head>
<body>

<section id="popular-products" class="py-5 my-5">
  <div class="container">
    <div class="section-header text-center mb-4">
        <div class="title"><span>Our Collection</span></div>
        <h2 class="section-title">Shop by Category</h2>
    </div>

    <!-- Tabs -->
    <ul class="tabs">
        <li class="active" data-tab-target="#tab-all">All</li>
        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
            <li data-tab-target="#tab-<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></li>
        <?php endwhile; ?>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- All Products -->
        <div id="tab-all" class="active">
            <div class="row">
                <?php if(!empty($products_by_category['all'])): 
                    foreach($products_by_category['all'] as $row): 
                        $name  = htmlspecialchars($row['name']);
                        $desc  = htmlspecialchars(substr($row['description'],0,50));
                        $price = number_format($row['price']);
                        $imgPath = "../images/".$row['image'];
                        if(empty($row['image']) || !file_exists($imgPath)){
                            $imgPath = "../images/placeholder.png";
                        }
                ?>
                <div class="col-md-3">
                    <div class="product-item">
                        <figure class="product-style">
                            <img src="<?= $imgPath ?>" alt="<?= $name ?>" style="width:100%;height:220px;object-fit:cover;">
                            <form action="<?= isset($_SESSION['id']) && $_SESSION['role'] === 'buyer' ? 'add-tocart.php' : 'login.php'; ?>" method="POST">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="add-to-cart-link">Add to Cart</button>
                            </form>
                        </figure>
                        <figcaption>
                            <h5><?= $name ?></h5>
                            <p><?= $desc ?>...</p>
                            <div class="item-price fw-bold">Rs <?= $price ?></div>
                            <a href="product-details.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2">View Details</a>
                        </figcaption>
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <p class="text-center">No products available.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Category wise products -->
        <?php 
        mysqli_data_seek($categories, 0); // reset pointer
        while($cat = mysqli_fetch_assoc($categories)): ?>
        <div id="tab-<?= $cat['id'] ?>">
            <div class="row">
                <?php if(!empty($products_by_category[$cat['id']])): 
                    foreach($products_by_category[$cat['id']] as $row): 
                        $name  = htmlspecialchars($row['name']);
                        $desc  = htmlspecialchars(substr($row['description'],0,50));
                        $price = number_format($row['price']);
                        $imgPath = "../images/".$row['image'];
                        if(empty($row['image']) || !file_exists($imgPath)){
                            $imgPath = "../images/placeholder.png";
                        }
                ?>
                <div class="col-md-3">
                    <div class="product-item">
                        <figure class="product-style">
                            <img src="<?= $imgPath ?>" alt="<?= $name ?>" style="width:100%;height:220px;object-fit:cover;">
                            <form action="<?= isset($_SESSION['id']) && $_SESSION['role'] === 'buyer' ? 'add-tocart.php' : 'login.php'; ?>" method="POST">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="add-to-cart-link">Add to Cart</button>
                            </form>
                        </figure>
                        <figcaption>
                            <h5><?= $name ?></h5>
                            <p><?= $desc ?>...</p>
                            <div class="item-price fw-bold">Rs <?= $price ?></div>
                            <a href="product-details.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2">View Details</a>
                        </figcaption>
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <p class="text-center">No products in <?= htmlspecialchars($cat['name']) ?>.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
  </div>
</section>

<script>
const tabs = document.querySelectorAll('.tabs li');
const tabContents = document.querySelectorAll('.tab-content > div');
tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        tabContents.forEach(c => c.classList.remove('active'));
        document.querySelector(tab.dataset.tabTarget).classList.add('active');
    });
});
</script>

<?php include('footer.php'); ?>
</body>
</html>
