
<!-- Footer Styles -->
<style>
  .footer-link {
    color: #4b3e00;
    text-decoration: none;
    display: inline-block;
    padding: 3px 0;
    transition: color 0.3s ease, transform 0.2s ease;
  }
  .footer-link:hover {
    color: #a66f1e;
    transform: translateX(5px);
  }

  .contact-info li {
    margin-bottom: 8px;
    font-weight: 500;
  }

  .social-icons a {
    color: #6d5200;
    font-size: 1.1rem;
    transition: color 0.3s ease;
  }

  .social-icons a:hover {
    color: #a66f1e;
  }

  @media (max-width: 768px) {
    footer {
      text-align: center;
    }
    .social-icons {
      justify-content: center;
      margin-top: 10px;
    }
  }
</style>
<footer id="footer" class="pt-5 pb-0" style="color: #333;">
  <div class="container">
    <div class="row gy-4">

      <!-- Logo and About -->
      <div class="col-md-4">
        <div class="footer-item">
          <a class="navbar-brand d-flex align-items-center gap-2 mb-3" href="index.php" style="color:#6d5200; font-weight:700; font-size:24px; text-decoration:none;">
            <img src="../images/logi-image.png" alt="logo" style="width: 45px; height: auto;"> 
            <span>GHARBAZAAR</span>
          </a>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #4b3e00;">
            GharBazaar is your one-stop destination for quality home products and everyday essentials. 
            <br>Shop smart, live better — only at <strong>GharBazaar</strong>.
          </p>
        </div>
      </div>

 

     <!-- Quick Links -->
      <div class="col-md-2">
        <h5 class="mb-3" style="color:#6d5200; font-weight:700;">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="../index.php" class="footer-link">Home</a></li>
          <li><a href="../about.php" class="footer-link">About</a></li>
          <li><a href="../contact.php" class="footer-link">Contact</a></li>
          <li><a href="../blogs.php" class="footer-link">Blogs</a></li>
        </ul>
      </div>

      <!-- My Account -->
      <div class="col-md-2">
        <h5 class="mb-3" style="color:#6d5200; font-weight:700;">My Account</h5>
        <ul class="list-unstyled">
          <li><a href="../register.php" class="footer-link">Signup</a></li>
          <li><a href="../login.php" class="footer-link">Login</a></li>
        </ul>
      </div>

      <!-- Contact & Support -->
      <div class="col-md-4">
        <h5 class="mb-3" style="color:#6d5200; font-weight:700;">Contact & Support</h5>
        <ul class="list-unstyled ">
          <li><i class="fas fa-envelope me-2" style="color:#8b6500;"></i> support@gharbazaar.com</li>
          <li><i class="fas fa-phone me-2" style="color:#8b6500;"></i> +92 300 1234567</li>
          <li><i class="fas fa-map-marker-alt me-2" style="color:#8b6500;"></i> Karachi, Pakistan</li>
        </ul>
        <!-- <div class="social-icons mt-3">
          <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div> -->
      </div>

    </div>
  </div>
</footer>

<div id="footer-bottom" style="background-color:#6d5200; color:#fff; margin-top:0;">
  <div class="container text-center py-3">
    <p class="mb-0">&copy; 2025 <strong>GharBazaar</strong>. All rights reserved.</p>
  </div>
</div>

<!-- JS Files -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
        crossorigin="anonymous"></script>
<script src="/js/script.js"></script>
