<?php
session_start();
include('conn.php');
include('navbar.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Testimonials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/normalize.css" />
    <link rel="stylesheet" href="icomoon/icomoon.css" />
    <link rel="stylesheet" href="css/vendor.css" />
    <link rel="stylesheet" href="css/style.css" />
   
    <style>
        /* testimonial */
        .testimonial-slider { position: relative; overflow: hidden; }
        .testimonial-slide { display: none; text-align: center; padding: 20px; }
        .testimonial-slide.active { display: block; }
        .testimonial-img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; }
        #prev, #next { cursor: pointer;  margin: 10px; }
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
    background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
    transform: translateY(-2px);            /* smooth hover lift */
}



 
    </style>
</head>
<body>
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
