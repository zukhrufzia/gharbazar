<?php
session_start();
include('conn.php');
include('navbar.php');

// Products fetch
$products = mysqli_query($conn, "
    SELECT p.*, s.subcategory_name
    FROM products p
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE p.status = 'approved'
    ORDER BY p.id DESC
");

// Fetch latest 3 blogs
$blogs = mysqli_query($conn, "
    SELECT b.*, c.category_name
    FROM blogs b
    LEFT JOIN categories c ON b.category_id = c.id
    ORDER BY b.created_at DESC
    LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?> - Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="css/normalize.css" />
    <link rel="stylesheet" href="icomoon/icomoon.css" />
    <link rel="stylesheet" href="css/vendor.css" />
    <link rel="stylesheet" href="css/style.css" />
 
    <link rel="stylesheet" href="../style.css" />
 
<style>
    #hero {
  min-height: 70vh;
}

@media (max-width: 768px) {
  #hero {
    min-height: 50vh;
  }
  #hero h1 {
    font-size: 2rem;
  }
  #hero p {
    font-size: 1rem;
  }
}

    .card {
  display: flex;
  flex-direction: column;
  height: 100%; /* make all cards same height */
}
.card-body {
  display: flex;
  flex-direction: column;
  flex: 1;
}
.card-body p {
  flex-grow: 1; /* push buttons to bottom */
}

    .add-to-cart-link {
    display: inline-block;
    text-decoration: none;
    background-color: #6d5200;
    color: #fff;
    padding: 8px 15px;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    transition: background 0.3s ease;
    opacity: 0;
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    text-align: center;
}
.product-style:hover .add-to-cart-link {
    opacity: 1;
}
.add-to-cart-link:hover {
    background-color: #6d5200;

  }
  /* testimonial */
  .section-title.divider {
    position: relative;
    display: inline-block; /* Heading width ke hisaab se line */
    margin-bottom: 30px;
    font-size: 28px;
    font-weight: 600;
}

.section-title.divider::after {
    content: "";
    position: absolute;
    left: 50%; /* Center horizontal */
    bottom: -10px; /* Heading ke neeche thodi gap */
    transform: translateX(-50%);
    width: 60px; /* Line ki width */
    height: 3px; /* Line ki height */
    background-color:#6d5200;; /* Line ka color */
    border-radius: 2px; /* Agar round edge chahiye */
}
       /* testimonial */
        .testimonial-slider { position: relative; overflow: hidden; }
        .testimonial-slide { display: none; text-align: center; padding: 20px; }
        .testimonial-slide.active { display: block; }
        .testimonial-img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; }
        #prev, #next { cursor: pointer; padding: 10px 20px; margin: 10px; }
       
.btn-coffee {
      background-color: black;           
   
    color: #fff;  
     padding: 10px 0;
      font-size: 1rem;
    border-radius: 25px;
   font-weight: 600;
    transition: background-color 0.3s ease;
}
.btn-coffee:hover {
    background-color: #6d5200;
     color: #fff;    
       border-color:#856404;      
    border: 1px solid #6d5200;
}
.badge-condition {
    background-color: #6d5200; /* coffee brown */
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
.btn-outline-coffee {
    background-color: #C5A992 !important;   /* light coffee background */
    color: #fff !important;                 /* white text */
    border: 2px solid #C5A992 !important;   /* same color border */
    border-radius: 20px;                    /* rounded button */
    font-weight: 500;
    padding: 8px 20px;
    transition: all 0.3s ease;
}

.btn-outline-coffee:hover,
.btn-outline-coffee:focus {
    background-color: #6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color: #6d5200 !important;
    transform: translateY(-2px);            /* smooth hover lift */
}

</style>
</head>
<section id="hero" class="text-center py-5">
    <img src="images/banner.png" alt="GharBazaar Banner" class="img-fluid">
    <div class="mt-4">
        <h1 class="display-4 fw-bold">Welcome to GharBazaar</h1>
        <p class="lead">Explore the best products at amazing prices</p>
        <a href="login.php" class="btn btn-coffee mt-3">Shop Now</a>
    </div>
</section>

<!-- cards -->

<section id="all-products" class="py-5 my-4">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="section-header text-center mb-4">
          <div class="title"><span>Explore Our Products</span></div>
          <h2 class="section-title">All Products</h2>
        </div>

        <div class="product-list">
       <div class="row g-4">
<?php if(mysqli_num_rows($products) > 0){ 
    while($row = mysqli_fetch_assoc($products)){ 
        $name  = htmlspecialchars($row['name']);
        $desc  = htmlspecialchars(substr($row['description'],0,50));
        $price = number_format($row['price']);

        $imgPath = "images/".$row['image'];
        if(empty($row['image']) || !file_exists($imgPath)){
            $imgPath = "images/placeholder.png";
        }
?>
  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
    <div class="product-item h-100 d-flex flex-column position-relative border rounded shadow-sm">
           
 <?php if($cond = strtolower($row['condition'])): ?>
   <span class="position-absolute top-0 start-0 m-2 badge-condition 
       <?= $cond=='new' ? 'bg-dark' : 'bg-danger' ?>">
       <?= $cond=='new' ? 'New' : 'Second Hand'; ?>
   </span>
<?php endif; ?>


     <figure class="product-style position-relative mb-0">
          <img src="<?php echo $imgPath; ?>" alt="<?php echo $name; ?>" class="product-item-img" style="height:220px; object-fit:cover; width:100%;">

          <form action="<?php echo isset($_SESSION['id']) && $_SESSION['role'] === 'buyer' ? 'add-tocart.php' : 'login.php'; ?>" method="POST" style="position:absolute; bottom:10px; left:50%; transform:translateX(-50%); width:auto;">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <button type="submit" class="add-to-cart-link">Add to Cart</button>
          </form>
      </figure>
<figcaption class="d-flex flex-column flex-grow-1 p-2">
    <?php if(!empty($row['subcategory_name'])): ?>
        <p class="mb-1 fw-semibold text-dark">
            <?php echo htmlspecialchars($row['subcategory_name']); ?>
        </p>
    <?php endif; ?>

    <h5 class="mb-1"><?php echo $name; ?></h5>
    <div class="item-price fw-bold mb-2">Rs <?php echo $price; ?></div>
</figcaption>

  </div>
</div>
<?php } } else { ?>
  <p class="text-center">No products available.</p>
<?php } ?>
</div>

        <div class="text-end mt-4">
          <a href="login.php"  class="btn btn-coffee">
            View all products
          </a>
        </div>

      </div>
    </div>
  </div>
</section>
<section id="latest-blog" class="py-5 my-5">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header text-center mb-5">
            <div class="title"><span>Read our articles</span></div>
            <h2 class="section-title">Latest Articles</h2>
        </div>

        <div class="row g-4">
            <?php while($row = mysqli_fetch_assoc($blogs)) { ?>
                <div class="col-md-4">
                    <article class="blog-article card h-100 border-0 shadow-sm">
                        <figure class="m-0">
                            <img src="images/<?php echo $row['image']; ?>" 
                                 alt="Article Image" 
                                 class="img-fluid rounded-top" style="height:220px; object-fit:cover; width:100%;">
                        </figure>
                        <div class="post-item card-body d-flex flex-column">
                            <div class="meta-date text-muted mb-2" style="font-size:0.85rem;">
                                <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                            </div>
                            <h5 class="card-title mb-3">
                                <a href="blog_details.php?id=<?php echo $row['id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo $row['title']; ?>
                                </a>
                            </h5>
                            <div class="mt-auto text-center">
                                <a href="blog_details.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-outline-coffee btn-sm">
                                   Read More
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php } ?>
        </div>

        <!-- View All Articles Button -->
        
    </div>
</section>

<!-- testimonial -->
<section id="testimonial" class="py-5 my-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <!-- ✅ Blog wali heading style -->
                <div class="section-header text-center mb-5">
                    <div class="title"><span>What our clients say</span></div>
                    <h2 class="section-title">Testimonials</h2>
                </div>

                <!-- ✅ Old slider waisa hi rakha -->
                <div class="testimonial-slider">
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM testimonial ORDER BY created_at DESC");
                    while($row = mysqli_fetch_assoc($result)) {
                        $imgPath = "images/".$row['image'];
                        if(!file_exists($imgPath)) $imgPath = "images/placeholder.png";
                    ?>
                    <div class="testimonial-slide">
                        <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($row['customer_name']) ?>" class="testimonial-img">
                        <blockquote><q><?= htmlspecialchars($row['review']) ?></q></blockquote>
                        <div class="author-name"><?= htmlspecialchars($row['customer_name']) ?></div>
                    </div>
                    <?php } ?>
                </div>

                <!-- Previous / Next Buttons -->
              <div class="row mt-4 text-center">
    <div class="col">
          <button id="prev" class="btn btn-outline-coffee btn-custom">
    <i class="fas fa-chevron-left"></i> Previous
</button>
<button id="next" class="btn btn-outline-coffee btn-custom">
    Next <i class="fas fa-chevron-right"></i>
</button>
    </div>
</div>


            </div>
        </div>
    </div>
</section>


<?php include('footer.php'); ?>
<script>
// ✅ Same slider JS
let slides = document.querySelectorAll('.testimonial-slide');
let current = 0;
slides[current].classList.add('active');

document.getElementById('next').addEventListener('click', () => {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
});

document.getElementById('prev').addEventListener('click', () => {
    slides[current].classList.remove('active');
    current = (current - 1 + slides.length) % slides.length;
    slides[current].classList.add('active');
});

// Auto-slide every 5 seconds
setInterval(() => {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
}, 5000);
</script>
</body>
</html>