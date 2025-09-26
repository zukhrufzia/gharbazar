<?php 
include('header.php');
include('conn.php');

if (isset($_POST['register'])) {
    // Collect form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = strtolower($_POST['role']);
    $shop_name = ($role === 'seller') ? trim($_POST['shop_name']) : null;

    // Validate role
    $allowed_roles = ['buyer', 'seller'];
    if (!in_array($role, $allowed_roles)) {
        die("Invalid role selected.");
    }

    // Password hash
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Status
    $status = ($role === 'seller') ? 'pending' : 'approved';

    // Check duplicate email
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo "<script>alert('Email already exists. Please use another email.');</script>";
        exit;
    }

    // Insert query (Shop Name only for sellers)
    $sql = "INSERT INTO `users`(`name`, `email`, `role`, `password`, `status`, `shop_name`) VALUES (?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $name, $email, $role, $password, $status, $shop_name);

    if ($stmt->execute()) {
        if ($role === 'seller') {
            echo "<script>
                alert('Registration successful! Please wait for admin approval.');
                window.location.href = 'login.php';
            </script>";
        } else {
            echo "<script>
                alert('Registration successful! You can now log in.');
                window.location.href = 'login.php';
            </script>";
        }
    } else {
        echo "<script>alert('Error: Could not register. Please try again.');</script>";
    }
}
?>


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

  <style>

    body {
      background-color: #f7f5f0;
  
    }
    #contact {
      padding-top: 90px;
      padding-bottom: 90px;
     
    }

    form.p-4 {
      background-color: #fff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(109, 82, 0, 0.15);
      max-width: 500px;
      margin: 0 auto;
    }

    /* form h2 {
      font-weight: 700;
      font-size: 2rem;
      color: #4b3e00;
      text-align: center;
      margin-bottom: 30px;
    } */
       form h2 {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
            /* border-bottom: 2px solid #e0dcdc; */
            padding-bottom: 10px;
        }

    label.form-label {
      font-weight: 600;
      color: #4b3e00;
    }

    .form-control {
      border-radius: 6px;
      border: 1.5px solid #d2a100;
      box-shadow: none;
      transition: border-color 0.3s ease;
    }

    .form-control:focus {
      border-color: #6d5200;
      box-shadow: 0 0 8px rgba(109, 82, 0, 0.3);
      outline: none;
    }

    .btn-dark {
      background-color:black;
      border: none;
      border-radius: 25px;
      font-weight: 600;
      padding: 10px 25px;
      width: 100%;
      transition: background-color 0.3s ease;
    }

     .btn-dark:hover {
      background-color: #4b3e00;
    } 

    p.mt-3.text-dark {
      text-align: center;
      font-weight: 500;
      color: #4b3e00;
      margin-top: 20px;
    }

    p.mt-3.text-dark a {
      color: #d2a100;
      font-weight: 700;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    p.mt-3.text-dark a:hover {
      color: #6d5200;
      text-decoration: underline;
    }

    @media (max-width: 576px) {
      form.p-4 {
        padding: 30px 20px;
      }
    }
  </style>
</head>

<body>

<section id="contact">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-8 col-lg-6">
        <form method="POST" class="p-4 rounded shadow-sm">
          <h2>Register Here</h2>

          <div class="mb-4">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" required />
          </div>

          <div class="mb-4">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" required />
          </div>
  


          <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" required />
          </div>

          <div class="mb-4">
            <label for="role" class="form-label">Select Role</label>
            <select name="role" id="role" class="form-select" required>
              <option value="" disabled selected>Register As</option>
              <option value="buyer">Buyer</option>
              <option value="seller">Seller</option>
            </select>
          </div>
  <div class="mb-4" id="shop_name_div" style="display:none;">
    <label for="shop_name" class="form-label">Shop Name</label>
    <input type="text" id="shop_name" name="shop_name" class="form-control" />
  </div>
<!-- <div class="mb-4" id="shop_category_div" style="display:none;">
  <label for="shop_category" class="form-label">Shop Category</label>
  <select id="shop_category" name="shop_category" class="form-control">
    <option value="">-- Select Shop Category --</option>
    <option value="Clothes">Clothes</option>
    <option value="Jewelry">Jewelry</option>
    <option value="Electronics">Electronics</option>
    <option value="Handicrafts">Handicrafts</option>
     <option value="Homedecor">Home Decor</option>
      <option value="Food and Snacks">Food and Snacks</option>
  </select>
</div>

<div class="mb-4" id="second_hand_div" style="display:none;">
  <label class="form-label">Do you sell second-hand or old items?</label><br/>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="second_hand" id="second_hand_yes" value="yes">
    <label class="form-check-label" for="second_hand_yes">Yes</label>
  </div>
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="second_hand" id="second_hand_no" value="no" checked>
    <label class="form-check-label" for="second_hand_no">No</label>
  </div>
</div> -->
          <button type="submit" name="register" class="btn btn-dark">Register</button>

          <p class="mt-3 text-dark">
            Already registered? 
            <a href="login.php">Login here</a>
          </p>
        </form>
        
<script>
  const roleSelect = document.getElementById('role');
  const shopNameDiv = document.getElementById('shop_name_div');
  const shopInput = document.getElementById('shop_name');

  roleSelect.addEventListener('change', function() {
    if (this.value === 'seller') {
      shopNameDiv.style.display = 'block';
      shopInput.required = true;
    } else {
      shopNameDiv.style.display = 'none';
      shopInput.required = false;
      shopInput.value = '';
    }
  });
</script>

      </div>
    </div>
  </div>
</section>


<?php include 'footer.php'; ?>
</body>
</html>
