<?php include('navbar.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - GharBazaar</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" type="text/css" href="css/normalize.css" />
  <link rel="stylesheet" type="text/css" href="icomoon/icomoon.css" />
  <link rel="stylesheet" type="text/css" href="css/vendor.css" />
  <link rel="stylesheet" type="text/css" href="css/style.css" />

  <style>
    body {
      background-color: #f7f5f0;
  
    }

    #contact {
      padding-top: 90px;
      padding-bottom: 90px;
   
    }

    .contact-info {
      background-color: #fff;
      padding: 35px 30px;
      border-left: 6px solid #6d5200;
      border-radius: 10px;
      box-shadow: 0 6px 15px rgba(109, 82, 0, 0.15);
          color: #222;
    }

    .contact-info h3 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 25px;
      color: #222;
    }

    .contact-info p {
      font-size: 1rem;
      margin-bottom: 20px;
      font-weight: 500;
      line-height: 1.4;
    }

    .contact-info ul {
      list-style: none;
      padding-left: 0;
      font-size: 1rem;
      font-weight: 500;
      line-height: 1.6;
      color: #4b3e00;
    }

    .contact-info ul li strong {
      font-weight: 700;
      color: #222;
    }

    form.p-4 {
      background-color: #fff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(109, 82, 0, 0.15);
      max-width: 600px;
      margin: 0 auto;
    }

    form h2 {
      font-weight: 700;
      font-size: 2rem;
     color: #222;
      text-align: center;
      margin-bottom: 30px;
    }

    label.form-label {
      font-weight: 600;
      color: #222;
    }
    .form-control {
      border-radius: 6px;
      border: 1.5px solid   #222;;
      box-shadow: none;
      transition: border-color 0.3s ease;
    }

    .form-control:focus {
      border-color: #6d5200;
      box-shadow: 0 0 8px rgba(109, 82, 0, 0.3);
      outline: none;
    }

  .btn-outline-coffee{
     background-color: #C5A992 !important;   /* light coffee background */
    color: #fff !important;    
      border: none;
      border-radius: 25px;
      font-weight: 600;
      padding: 10px 25px;
      width: 100%;
      transition: background-color 0.3s ease;
    }
    
.btn-outline-coffee:hover,
.btn-outline-coffee:focus {
    background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
    transform: translateY(-2px);            /* smooth hover lift */
}
    .text-muted {
         color: #222; !important;
      font-weight: 600;
      font-size: 1.1rem;
    }

    h2.fw-bold {
         color: #222;
      font-weight: 800;
    }

    p.lead {
      font-size: 1.1rem;
      color: #4b3e00;
      font-weight: 500;
      margin-top: 10px;
    }

    @media (max-width: 768px) {
      #contact {
        padding-top: 50px;
        padding-bottom: 50px;
      }
      form.p-4 {
        padding: 30px 20px;
      }
    }



    
  </style>
</head>

<body>



<section id="contact">
  <div class="container">
    <div class="row text-center mb-5 justify-content-center">
      <div class="col-lg-8">
        <span class="text-muted">Get in Touch</span>
        <h2 class="fw-bold mt-2">Contact Us</h2>
        <p class="lead">Feel free to reach out with any questions, ideas or feedback!</p>
      </div>
    </div>

    <div class="row align-items-center justify-content-center">
      <!-- Left info -->
      <div class="col-md-5 mb-4 mb-md-0">
        <div class="contact-info shadow-sm">
          <h3>Let's Talk</h3>
          <p>We're here to help you. Reach out to us via phone, email or the form.</p>
          <ul>
            <li><strong><i class="fas fa-map-marker-alt"></i>Address:</strong>Karachi, Pakistan</li>
            <li><strong><i class="fas fa-phone-alt"></i> Phone:</strong> +92 300 1234567</li>
            <li><strong><i class="fas fa-envelope"></i> Email:</strong> support@gharbazaar.com</li>
          </ul>
        </div>
      </div>

      <!-- Right form -->
      <div class="col-md-7">
        <form action="contact_process.php" method="POST" class="p-4 rounded shadow-sm">
          <h2>Send Us a Message</h2>

          <div class="mb-4">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" required />
          </div>

          <div class="mb-4">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email"  class="form-control" required />
          </div>

          <div class="mb-4">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" id="subject" name="subject" class="form-control" />
          </div>

          <div class="mb-4">
            <label for="message" class="form-label">Your Message</label>
            <textarea id="message" name="message" rows="5" class="form-control" required></textarea>
          </div>

          <button type="submit" name="save" class="btn-outline-coffee px-4">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php include('footer.php'); ?>
</body>
</html>
