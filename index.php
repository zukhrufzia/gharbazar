<?php
session_start();
include('conn.php');
include('navbar.php');

// Products fetch
$products = mysqli_query($conn, "SELECT * FROM products WHERE status='approved' ORDER BY id DESC ");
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
    background-color: #856404;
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
    background-color: #856404; /* Line ka color */
    border-radius: 2px; /* Agar round edge chahiye */
}
       /* testimonial */
        .testimonial-slider { position: relative; overflow: hidden; }
        .testimonial-slide { display: none; text-align: center; padding: 20px; }
        .testimonial-slide.active { display: block; }
        .testimonial-img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; }
        #prev, #next { cursor: pointer; padding: 10px 20px; margin: 10px; }
       
.btn-coffee {
     background-color: #222; 
   /* coffee brown background */
    color: #fff;               /* text white */
    border: none;
    padding: 8px 20px;
    border-radius: 25px;
    font-weight: 500;
    transition: 0.3s;
}
.btn-coffee:hover {
   background-color: #4b3e00;   /* hover par background white */
     color: #fff;             /* text coffee color */
    border: 1px solid #4b3e00;
}


</style>
</head>
<!-- Hero Banner -->
<section id="hero" class="py-5 text-center" style="background: url('images/baner.png') no-repeat center center/cover; height: 300px;">
    <div class="container h-100 d-flex flex-column justify-content-center align-items-center text-white">
        <h1 class="display-4 fw-bold">Welcome to GharBazaar</h1>
        <p class="lead">Explore the best products at amazing prices</p>
        <a href="login.php" class="btn btn-primary mt-3">Shop Now</a>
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
      <figure class="product-style position-relative mb-0">
        <img src="<?php echo $imgPath; ?>" alt="<?php echo $name; ?>" class="product-item-img" style="height:220px; object-fit:cover; width:100%;">

        <form action="<?php echo isset($_SESSION['id']) && $_SESSION['role'] === 'buyer' ? 'add-tocart.php' : 'login.php'; ?>" method="POST" style="position:absolute; bottom:10px; left:50%; transform:translateX(-50%); width:auto;">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button type="submit" class="add-to-cart-link">Add to Cart</button>
        </form>
      </figure>

      <figcaption class="d-flex flex-column flex-grow-1 p-2">
        <h5 class="mb-1"><?php echo $name; ?></h5>
        <p class="mb-2 flex-grow-1"><?php echo $desc; ?>...</p>
        <div class="item-price fw-bold mb-2">Rs <?php echo $price; ?></div>
        <!-- <a href="product-details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-secondary btn-sm mt-auto w-100">View Details</a> -->
      </figcaption>
    </div>
  </div>
<?php } } else { ?>
  <p class="text-center">No products available.</p>
<?php } ?>
</div>

        <div class="text-end mt-4">
          <a href="login.php" class="btn btn-outline-primary">
            View all products
          </a>
        </div>

      </div>
    </div>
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
        <button id="prev" class="btn btn-coffee me-2">
            <i class="fas fa-chevron-left"></i> Previous
        </button>
        <button id="next" class="btn btn-coffee">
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