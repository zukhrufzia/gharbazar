<?php include('navbar.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - GharBazaar</title>

 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" type="text/css" href="css/normalize.css" />
  <link rel="stylesheet" type="text/css" href="icomoon/icomoon.css" />
  <link rel="stylesheet" type="text/css" href="css/vendor.css" />
  <link rel="stylesheet" type="text/css" href="css/style.css" />
  <link rel="stylesheet" type="text/css" href="style.css" />

  <!-- <style>
 
    /* Hero Section */
    .hero-about {
      background:
        linear-gradient(rgba(109, 82, 0, 0.6), rgba(109, 82, 0, 0.6)),
        url('images/about/banner.jpg') center/cover no-repeat;
      color: #fff;
      padding: 110px 0;
      text-align: center;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(109, 82, 0, 0.3);
    }
    .hero-about h1 {
      font-weight: 800;
      font-size: 3.2rem;
      letter-spacing: 1.2px;
      margin-bottom: 15px;
    }
    .hero-about p {
      font-size: 1.3rem;
      max-width: 700px;
      margin: 0 auto;
      font-weight: 500;
      line-height: 1.5;
      letter-spacing: 0.03em;
    }

    /* About Cards Section */
    .about-section {
      padding: 70px 0 90px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .about-section h2 {
      font-weight: 800;
      color: #6d5200;
      font-size: 2.5rem;
      margin-bottom: 15px;
      text-align: center;
      letter-spacing: 0.06em;
    }
    .about-section p.text-muted {
      font-size: 1.1rem;
      font-weight: 500;
      color: #6d5200cc;
      text-align: center;
      margin-bottom: 50px;
    }

    .about-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(109, 82, 0, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: none;
      padding: 20px;
    }
    .about-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(109, 82, 0, 0.3);
    }

    .about-card img {
      border-radius: 10px;
      height: 240px;
      object-fit: cover;
      box-shadow: 0 4px 12px rgba(109, 82, 0, 0.2);
      margin-bottom: 15px;
    }

    .about-card h5 {
      font-weight: 700;
      color: #6d5200;
      margin-bottom: 10px;
      font-size: 1.3rem;
      letter-spacing: 0.02em;
    }

    .about-card p {
      font-size: 1rem;
      font-weight: 500;
      color: #4b3e00dd;
      line-height: 1.5;
    }

    @media (max-width: 768px) {
      .hero-about {
        padding: 70px 20px;
      }
      .hero-about h1 {
        font-size: 2.2rem;
      }
      .about-section {
        padding: 50px 15px 70px;
      }
      .about-card img {
        height: 180px;
      }
    }
  </style> -->
  <style>
   .her0-about h1{
       text-align: center;
            font-size: 60px;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
            /* border-bottom: 2px solid #e0dcdc; */
            padding-bottom: 10px;
        }
         .hero-about p {
      font-size:20px;
      max-width: 700px;
      margin: 0 auto;
      font-weight: 500;
      line-height: 1.5;
     
    }
     .about-section h2 {
      font-weight: 700;
      color: #6d5200;
      font-size: 2.5rem;
      margin-bottom: 15px;
      text-align: center;
       font-size: 30px;
    }

  </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero-about">
  <div class="container">
    <h1>About GharBazaar</h1>
    <p>Your trusted online marketplace connecting buyers and sellers with ease, safety, and convenience.</p>
  </div>
</section>

<!-- About Content -->
<section class="about-section">
  <div class="container">
    <h2>Sellers & Buyers on GharBazaar</h2>
    <p class="text-muted">
      Whether you're selling or buying — we make online transactions smooth and secure for everyone.
    </p>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="card about-card h-100 text-center">
          <img src="images/about/about1.jpeg" alt="Buyer Image" />
          <div class="card-body">
            <h5>For Buyers</h5>
            <p>Discover a wide range of products, compare prices, and shop with confidence.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card about-card h-100 text-center">
          <img src="images/about/about2.jpeg" alt="Seller Image" />
          <div class="card-body">
            <h5>For Sellers</h5>
            <p>List your items easily and reach more customers, whether brand new or second-hand.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card about-card h-100 text-center">
          <img src="images/about/about3.png" alt="Online Store" />
          <div class="card-body">
            <h5>Easy Online Store</h5>
            <p>Create and manage your store in just a few clicks — track orders with ease.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card about-card h-100 text-center">
          <img src="images/about/about3.jpeg" alt="Delivery" />
          <div class="card-body">
            <h5>Fast & Safe Delivery</h5>
            <p>Enjoy quick and secure delivery with our trusted logistics partners.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>
</body>
</html>
