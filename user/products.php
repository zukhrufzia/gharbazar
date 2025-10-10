<?php
session_start();
include('../conn.php');
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}
include('navbar.php');
include('navtop.php');

// Make safe IDs for tabs
function sanitize_id($string){
    return strtolower(preg_replace('/[^a-z0-9]+/', '-', $string));
}

// 1) Fetch approved products with category + subcategory join
$query = "
    SELECT p.*, c.category_name, s.subcategory_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE p.status = 'approved'
    ORDER BY p.id DESC
";


$res = mysqli_query($conn, $query);

$all_products = [];
while($row = mysqli_fetch_assoc($res)){
    $cat = $row['category_name'] ?: 'Other';
    $sub = $row['subcategory_name'] ?: '';
    $row['category_name'] = $cat;
    $row['subcategory_name'] = $sub;
    $all_products[] = $row;
}

// 2) Group by category
$categories = [];
$products_by_cat = [];
foreach ($all_products as $row) {
    $cat = $row['category_name'];
    if (!in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
    $products_by_cat[$cat][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Explore Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../css/style.css" />
    <style>
   /* Category Tabs */
.tabs {
    list-style:none;
    padding:0;
    margin:0 0 1rem;
    display:flex;
    gap:.5rem;
    flex-wrap:wrap;
    justify-content:center;
}
.tab {
    cursor:pointer;
    padding:10px 18px;
    border-radius:25px;
    background:#f0f0f0;
    font-weight:600;
    transition: all 0.3s ease;
}
.tab:hover {
    background:#856404;
    color:#fff;
}
.tab.active {
    background:#6d5200;
    color:#fff;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}

        .add-to-cart-link {
            display:inline-block; text-decoration:none; background:#856404; color:#fff;
            padding:8px 15px; border-radius:5px; border:none; cursor:pointer; transition:.3s;
            opacity:0; position:absolute; bottom:10px; left:50%; transform:translateX(-50%);
        }
        .product-style:hover .add-to-cart-link { opacity:1; }
        .add-to-cart-link:hover { background:#6d5200; }
        .product-item { transition:.2s; }
        .product-item:hover { transform:translateY(-5px); box-shadow:0 6px 16px rgba(0,0,0,0.1); }
/* Subcategory pills */
.sub-filter {
      display: inline-flex;
       align-items: center;
    transition: all 0.3s ease;
     padding: 6px 12px;
    font-weight: 500;
    border-radius: 50px;
     background-color: #C5A992 !important;   /* light coffee background */
    color: #fff !important; 
    text-decoration: none;
}
.sub-filter:hover {
    transform: scale(1.05);
    background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
}
.sub-filter.active {
    background-color:  #C5A992 !important;
    color: #fff !important;
    border-color:  #C5A992 !important;
}




.btn-outline-coffee:hover,
.btn-outline-coffee:focus {
      background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
    transform: scale(1.05); /* small zoom effect */
}


   </style>
</head>
<body>

<section id="popular-products" class="bookshelf py-5 my-5">
    <div class="container">
        <div class="row">
            <div class="col-12">

                <div class="section-header text-center mb-4">
                    <div class="title"><span>Explore Our Products</span></div>
                    <h2 class="section-title">Browse by Category</h2>
                </div>

                <?php if (empty($categories)) : ?>
                    <p class="text-center">No approved products available.</p>
                <?php else : ?>

                <!-- Category Tabs -->
           <!-- Category Tabs -->
<ul class="tabs">
    <?php
    $first = true;
    foreach ($categories as $cat) {
        $active = $first ? 'active' : '';
        $id = sanitize_id($cat);
        echo '<li class="tab '.$active.'" data-tab-target="#cat-'.$id.'">'.htmlspecialchars($cat).'</li>';
        $first = false;
    }
    ?>
</ul>
    <!-- Tab Content -->
<div class="tab-content">
<?php
$first = true;
foreach ($categories as $cat) {
    $active = $first ? 'active' : '';
    $id = sanitize_id($cat);

    echo '<div id="cat-'.$id.'" data-tab-content class="'.$active.'">';

    // Subcategory buttons as pills
    $subcategories = array_unique(array_column($products_by_cat[$cat], 'subcategory_name'));
    if (!empty($subcategories)) {
        echo '<div class="mb-3 text-center">';
        echo '<button class="btn btn-sm btn-outline-coffee m-1 sub-filter rounded-pill px-3 py-1 active" data-sub="all">All</button>';
        foreach ($subcategories as $sub) {
            if ($sub !== '') {
                $sid = sanitize_id($sub);
                echo '<button class="btn btn-sm btn-outline-primary m-1 sub-filter rounded-pill px-3 py-1" data-sub="'.$sid.'">'.htmlspecialchars($sub).'</button>';
            }
        }
        echo '</div>';
    }

    echo '<div class="row g-4">';
    foreach ($products_by_cat[$cat] as $row) {
        $name  = htmlspecialchars($row['name']);
        $desc  = htmlspecialchars(substr((string)$row['description'], 0, 60));
        $price = number_format((float)$row['price']);
        $sub   = htmlspecialchars($row['subcategory_name']);
        $sid   = sanitize_id($sub);
        $imgPath = "../images/".($row['image'] ?? '');
        if (empty($row['image']) || !file_exists($imgPath)) {
            $imgPath = "../images/placeholder.png";
        }

        echo '
     <div class="col-12 col-sm-6 col-md-4 col-lg-3 product-card" data-sub="'.$sid.'">
    <div class="product-item h-100 d-flex flex-column position-relative border rounded shadow-sm">
        <figure class="product-style position-relative mb-0">
            <img src="'.$imgPath.'" alt="'.$name.'" style="height:220px; object-fit:cover; width:100%;">

            <!-- ✅ Condition Badge (only one, top-left) -->
            <span class="badge '.($row['condition']==='New'?'bg-dark':'bg-warning text-dark').' position-absolute top-0 start-0 m-2 p-2">'.htmlspecialchars($row['condition']).'</span>

            <!-- Add to Cart -->
            <form action="'.(isset($_SESSION['id']) && $_SESSION['role'] === 'buyer' ? 'add-to-cart.php' : 'login.php').'" method="POST" style="position:absolute; bottom:10px; left:50%; transform:translateX(-50%);">
                <input type="hidden" name="id" value="'.$row['id'].'">
                <button type="submit" class="add-to-cart-link">Add to Cart</button>
            </form>
        </figure>

        <figcaption class="d-flex flex-column flex-grow-1 p-2 text-center">
         <p class="mb-1 fw-semibold text-dark">'.$sub.'</p>
            <h5 class="mb-1">'.$name.'</h5>
            <div class="item-price fw-bold mb-1">Rs '.$price.'</div>
            <a href="product-details.php?id='.$row['id'].'" class="btn btn-outline-coffee  btn-sm mt-auto w-50 d-block mx-auto">View Details</a>
        </figcaption>
    </div>
</div>
';
    }

    echo '</div></div>';
    $first = false;
}
?>
</div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>
<script>
const tabs = document.querySelectorAll(".tab");
const tabContents = document.querySelectorAll("[data-tab-content]");
tabs.forEach(tab => {
    tab.addEventListener("click", () => {
        tabs.forEach(t => t.classList.remove("active"));
        tab.classList.add("active");
        const target = document.querySelector(tab.dataset.tabTarget);
        tabContents.forEach(tc => tc.classList.remove("active"));
        if (target) target.classList.add("active");
    });
});

// Subcategory filter
document.querySelectorAll(".sub-filter").forEach(btn => {
    btn.addEventListener("click", () => {
        const container = btn.closest("[data-tab-content]");
        // Toggle active class
        container.querySelectorAll(".sub-filter").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        const sub = btn.dataset.sub;
        container.querySelectorAll(".product-card").forEach(card => {
            card.style.display = (sub === 'all' || sub === card.dataset.sub) ? "block" : "none";
        });
    });
});

</script>
</body>
</html>
